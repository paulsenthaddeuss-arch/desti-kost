<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Rental;
use App\Models\Room;
use App\Models\RoomApplication;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingPaymentService
{
    public function createApplication(User $tenant, Room $room, array $data): RoomApplication
    {
        return DB::transaction(function () use ($tenant, $room, $data): RoomApplication {
            /** @var Room $lockedRoom */
            $lockedRoom = Room::lockForUpdate()->findOrFail($room->id);

            if (! $lockedRoom->isAvailable()) {
                throw ValidationException::withMessages([
                    'room_id' => 'Maaf, kamar ini sedang tidak tersedia untuk disewa.',
                ]);
            }

            $existingPending = RoomApplication::where('user_id', $tenant->id)
                ->where('room_id', $lockedRoom->id)
                ->whereIn('status', [RoomApplication::STATUS_PENDING, RoomApplication::STATUS_APPROVED])
                ->whereDoesntHave('rental', fn ($q) => $q->where('status', Rental::STATUS_COMPLETED))
                ->exists();

            if ($existingPending) {
                throw ValidationException::withMessages([
                    'room_id' => 'Anda sudah memiliki pengajuan aktif untuk kamar ini.',
                ]);
            }

            $duration = (int) $data['duration_months'];
            $totalPrice = (float) $lockedRoom->price * $duration;

            return RoomApplication::create([
                'user_id' => $tenant->id,
                'room_id' => $lockedRoom->id,
                'application_date' => now(),
                'start_date' => $data['start_date'],
                'duration_months' => $duration,
                'total_price' => $totalPrice,
                'status' => RoomApplication::STATUS_PENDING,
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }

    public function approveApplication(RoomApplication $application, User $owner): RoomApplication
    {
        return DB::transaction(function () use ($application, $owner): RoomApplication {
            /** @var RoomApplication $locked */
            $locked = RoomApplication::with('room')->lockForUpdate()->findOrFail($application->id);

            if ($locked->status !== RoomApplication::STATUS_PENDING) {
                throw ValidationException::withMessages([
                    'status' => 'Hanya pengajuan berstatus menunggu yang dapat disetujui.',
                ]);
            }

            if (! $locked->room->isAvailable()) {
                throw ValidationException::withMessages([
                    'room_id' => 'Kamar sudah tidak tersedia.',
                ]);
            }

            $locked->update([
                'status' => RoomApplication::STATUS_APPROVED,
                'reviewed_by' => $owner->id,
                'reviewed_at' => now(),
                'rejection_reason' => null,
            ]);

            if (! $locked->payment) {
                Payment::create([
                    'application_id' => $locked->id,
                    'user_id' => $locked->user_id,
                    'invoice_number' => Payment::generateInvoiceNumber(),
                    'amount' => $locked->total_price,
                    'payment_method' => 'transfer_bank',
                    'status' => Payment::STATUS_UNPAID,
                ]);
            }

            return $locked->fresh(['payment', 'room']);
        });
    }

    public function rejectApplication(RoomApplication $application, User $owner, string $reason): RoomApplication
    {
        return DB::transaction(function () use ($application, $owner, $reason): RoomApplication {
            $locked = RoomApplication::lockForUpdate()->findOrFail($application->id);

            if (! in_array($locked->status, [RoomApplication::STATUS_PENDING, RoomApplication::STATUS_APPROVED], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan ini tidak dapat ditolak.',
                ]);
            }

            $locked->update([
                'status' => RoomApplication::STATUS_REJECTED,
                'rejection_reason' => $reason,
                'reviewed_by' => $owner->id,
                'reviewed_at' => now(),
            ]);

            return $locked->fresh();
        });
    }

    public function cancelApplication(RoomApplication $application): RoomApplication
    {
        return DB::transaction(function () use ($application): RoomApplication {
            $locked = RoomApplication::with('rental')->lockForUpdate()->findOrFail($application->id);

            if ($locked->rental && $locked->rental->status === Rental::STATUS_ACTIVE) {
                throw ValidationException::withMessages([
                    'status' => 'Kontrak sewa sudah aktif, batalkan melalui manajemen kontrak.',
                ]);
            }

            if (! in_array($locked->status, [RoomApplication::STATUS_PENDING, RoomApplication::STATUS_APPROVED], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan ini tidak dapat dibatalkan.',
                ]);
            }

            $locked->update([
                'status' => RoomApplication::STATUS_CANCELLED,
            ]);

            return $locked->fresh();
        });
    }

    public function uploadPaymentProof(Payment $payment, UploadedFile $file, array $data): Payment
    {
        return DB::transaction(function () use ($payment, $file, $data): Payment {
            $locked = Payment::with('application')->lockForUpdate()->findOrFail($payment->id);

            if ($locked->application->status !== RoomApplication::STATUS_APPROVED) {
                throw ValidationException::withMessages([
                    'payment' => 'Pengajuan booking belum disetujui pemilik kos.',
                ]);
            }

            if ($locked->status === Payment::STATUS_VERIFIED) {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran ini sudah terverifikasi.',
                ]);
            }

            $path = $file->store('payments', 'public');

            $locked->update([
                'payment_method' => $data['payment_method'],
                'proof_path' => $path,
                'payment_date' => now(),
                'status' => Payment::STATUS_PENDING,
                'notes' => $data['notes'] ?? $locked->notes,
            ]);

            return $locked->fresh();
        });
    }

    public function verifyPayment(Payment $payment, User $owner, string $action, ?string $notes = null): Payment
    {
        return DB::transaction(function () use ($payment, $owner, $action, $notes): Payment {
            /** @var Payment $locked */
            $locked = Payment::with(['application.room', 'rental'])->lockForUpdate()->findOrFail($payment->id);

            if (! in_array($locked->status, [Payment::STATUS_PENDING, Payment::STATUS_UNPAID], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Status pembayaran tidak valid untuk diproses.',
                ]);
            }

            if ($action === 'reject') {
                $locked->update([
                    'status' => Payment::STATUS_REJECTED,
                    'verified_by' => $owner->id,
                    'verified_at' => now(),
                    'notes' => $notes ?? 'Bukti pembayaran ditolak oleh pemilik.',
                ]);

                return $locked->fresh();
            }

            $locked->update([
                'status' => Payment::STATUS_VERIFIED,
                'verified_by' => $owner->id,
                'verified_at' => now(),
                'payment_date' => $locked->payment_date ?? now(),
                'notes' => $notes ?? $locked->notes,
            ]);

            $application = $locked->application;
            $room = $application->room;

            if (! $locked->rental) {
                $startDate = Carbon::parse($application->start_date);
                $endDate = $startDate->copy()->addMonths($application->duration_months);

                Rental::create([
                    'application_id' => $application->id,
                    'payment_id' => $locked->id,
                    'room_id' => $room->id,
                    'user_id' => $application->user_id,
                    'contract_number' => Rental::generateContractNumber(),
                    'start_date' => $startDate->toDateString(),
                    'end_date' => $endDate->toDateString(),
                    'status' => Rental::STATUS_ACTIVE,
                ]);
            }

            $room->update(['status' => Room::STATUS_TERISI]);

            return $locked->fresh(['rental', 'application.room']);
        });
    }

    public function completeRental(Rental $rental): Rental
    {
        return DB::transaction(function () use ($rental): Rental {
            $locked = Rental::with('room')->lockForUpdate()->findOrFail($rental->id);

            if ($locked->status !== Rental::STATUS_ACTIVE) {
                throw ValidationException::withMessages([
                    'status' => 'Hanya kontrak aktif yang dapat diselesaikan.',
                ]);
            }

            $locked->update([
                'status' => Rental::STATUS_COMPLETED,
            ]);

            $locked->room->update([
                'status' => Room::STATUS_TERSEDIA,
            ]);

            return $locked->fresh('room');
        });
    }
}
