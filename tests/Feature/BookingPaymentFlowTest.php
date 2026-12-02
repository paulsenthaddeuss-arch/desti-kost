<?php

namespace Tests\Feature;

use App\Models\Kos;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\Room;
use App\Models\RoomApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookingPaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_end_to_end_room_registration_payment_rental_and_review_flow(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $penyewa = User::factory()->penyewa()->create();

        $kos = Kos::factory()->create([
            'owner_id' => $admin->id,
            'name' => 'DestiKost',
            'slug' => 'destikost',
            'is_active' => true,
        ]);

        $room = Room::factory()->create([
            'kos_id' => $kos->id,
            'room_number' => '101',
            'price' => 1500000,
            'status' => Room::STATUS_TERSEDIA,
        ]);

        // 1. User (Penyewa) submits room registration
        $bookingResponse = $this->actingAs($penyewa)->post(route('penyewa.bookings.store'), [
            'room_id' => $room->id,
            'start_date' => now()->addDays(2)->toDateString(),
            'duration_months' => 2,
            'notes' => 'Pendaftaran kamar uji coba',
        ]);
        $bookingResponse->assertRedirect(route('penyewa.rentals.index'));

        $application = RoomApplication::firstOrFail();
        $this->assertSame(RoomApplication::STATUS_PENDING, $application->status);
        $this->assertEquals(3000000.00, (float) $application->total_price);

        // 2. Admin approves registration -> invoice INV-YYYYMMDD-XXXX generated
        $approveResponse = $this->actingAs($admin)->patch(route('admin.bookings.approve', $application));
        $approveResponse->assertSessionHasNoErrors();

        $application->refresh();
        $this->assertSame(RoomApplication::STATUS_APPROVED, $application->status);
        $payment = $application->payment;
        $this->assertNotNull($payment);
        $this->assertMatchesRegularExpression('/^INV-\d{8}-[A-Z0-9]{4}$/', $payment->invoice_number);
        $this->assertSame(Payment::STATUS_UNPAID, $payment->status);

        // 3. Penyewa uploads payment proof
        $proofFile = UploadedFile::fake()->create('bukti-transfer.pdf', 100, 'application/pdf');
        $uploadResponse = $this->actingAs($penyewa)->post(route('penyewa.payments.store', $payment), [
            'payment_method' => 'transfer_bank',
            'proof' => $proofFile,
            'notes' => 'Transfer BCA',
        ]);
        $uploadResponse->assertRedirect(route('penyewa.rentals.index'));

        $payment->refresh();
        $this->assertSame(Payment::STATUS_PENDING, $payment->status);
        $this->assertNotNull($payment->proof_path);
        Storage::disk('public')->assertExists($payment->proof_path);

        // 4. Admin verifies payment -> Rental created & room marked terisi
        $verifyResponse = $this->actingAs($admin)->patch(route('admin.payments.verify', $payment), [
            'action' => 'verify',
            'notes' => 'Lunas terverifikasi',
        ]);
        $verifyResponse->assertSessionHasNoErrors();

        $payment->refresh();
        $room->refresh();
        $this->assertSame(Payment::STATUS_VERIFIED, $payment->status);
        $this->assertSame(Room::STATUS_TERISI, $room->status);

        $rental = Rental::where('payment_id', $payment->id)->firstOrFail();
        $this->assertSame(Rental::STATUS_ACTIVE, $rental->status);

        // 5. Penyewa cannot review while rental is still active
        $earlyReviewResponse = $this->actingAs($penyewa)->post(route('penyewa.reviews.store', $rental), [
            'rating' => 5,
            'comment' => 'Terlalu cepat',
        ]);
        $earlyReviewResponse->assertSessionHas('error');
        $this->assertDatabaseCount('reviews', 0);

        // 6. Admin completes rental -> room returns to tersedia, penyewa can review
        $this->actingAs($admin)->patch(route('admin.rentals.complete', $rental))
            ->assertSessionHasNoErrors();

        $rental->refresh();
        $room->refresh();
        $this->assertSame(Rental::STATUS_COMPLETED, $rental->status);
        $this->assertSame(Room::STATUS_TERSEDIA, $room->status);

        $reviewResponse = $this->actingAs($penyewa)->post(route('penyewa.reviews.store', $rental), [
            'rating' => 5,
            'comment' => 'DestiKost sangat nyaman dan bersih!',
        ]);
        $reviewResponse->assertSessionHasNoErrors();
        $this->assertDatabaseHas('reviews', [
            'rental_id' => $rental->id,
            'kos_id' => $kos->id,
            'rating' => 5,
        ]);
    }

    public function test_role_authorization_and_public_admin_pages_work_correctly(): void
    {
        $admin = User::factory()->admin()->create();
        $penyewa = User::factory()->penyewa()->create();

        $kos = Kos::factory()->create([
            'owner_id' => $admin->id,
            'name' => 'DestiKost',
            'slug' => 'destikost',
            'is_active' => true,
        ]);

        $room = Room::factory()->create([
            'kos_id' => $kos->id,
            'room_number' => 'A01',
            'type' => 'Deluxe AC',
            'price' => 1400000,
            'status' => Room::STATUS_TERSEDIA,
        ]);

        // Penyewa cannot access admin endpoints
        $this->actingAs($penyewa)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($penyewa)->get(route('admin.rooms.index'))->assertForbidden();
        $this->actingAs($penyewa)->get(route('admin.bookings.index'))->assertForbidden();

        // Public DestiKost room catalog & detail
        $this->get(route('home', ['room_type' => 'Deluxe AC']))
            ->assertOk()
            ->assertSee('DestiKost')
            ->assertSee('Kamar A01');

        $this->get(route('kamar.show', $room))
            ->assertOk()
            ->assertSee('Kamar A01');

        // Admin pages
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.kos-profile.edit'))->assertOk();
        $this->actingAs($admin)->get(route('admin.rooms.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.facilities.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.bookings.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.payments.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.rentals.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.complaints.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk();

        // Penyewa page
        $this->actingAs($penyewa)->get(route('penyewa.rentals.index'))->assertOk();
    }
}
