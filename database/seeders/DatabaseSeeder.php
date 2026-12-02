<?php

namespace Database\Seeders;

use App\Models\Complaint;
use App\Models\Facility;
use App\Models\Kos;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\Review;
use App\Models\Room;
use App\Models\RoomApplication;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1 Admin (Pengelola DestiKost)
        $admin = User::create([
            'name' => 'Admin DestiKost',
            'email' => 'admin@destikost.test',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
            'phone' => '081100000001',
            'address' => 'Kantor Pengelola DestiKost, Jl. Harmoni No. 18',
            'is_verified' => true,
            'verified_at' => now(),
        ]);

        // 3 Penyewa (User)
        $penyewa1 = User::create([
            'name' => 'Andi Wijaya',
            'email' => 'penyewa1@destikost.test',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => User::ROLE_PENYEWA,
            'phone' => '081300000001',
            'address' => 'Bekasi Barat',
            'is_verified' => true,
            'verified_at' => now(),
        ]);

        $penyewa2 = User::create([
            'name' => 'Rina Kusuma',
            'email' => 'penyewa2@destikost.test',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => User::ROLE_PENYEWA,
            'phone' => '081300000002',
            'address' => 'Tangerang Selatan',
            'is_verified' => true,
            'verified_at' => now(),
        ]);

        $penyewa3 = User::create([
            'name' => 'Dimas Pratama',
            'email' => 'penyewa3@destikost.test',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => User::ROLE_PENYEWA,
            'phone' => '081300000003',
            'address' => 'Bandung Timur',
            'is_verified' => true,
            'verified_at' => now(),
        ]);

        // Fasilitas Umum & Kamar
        $umumFacilities = collect([
            ['name' => 'WiFi Fiber 100 Mbps', 'type' => 'umum', 'icon' => 'wifi'],
            ['name' => 'Parkir Motor & Mobil', 'type' => 'umum', 'icon' => 'parking'],
            ['name' => 'Dapur Bersama', 'type' => 'umum', 'icon' => 'kitchen'],
            ['name' => 'CCTV 24 Jam', 'type' => 'umum', 'icon' => 'shield'],
            ['name' => 'Area Laundry & Jemur', 'type' => 'umum', 'icon' => 'laundry'],
            ['name' => 'Ruang Santai Bersama', 'type' => 'umum', 'icon' => 'sofa'],
        ])->map(fn ($item) => Facility::create($item));

        $kamarFacilities = collect([
            ['name' => 'AC', 'type' => 'kamar', 'icon' => 'snowflake'],
            ['name' => 'Kamar Mandi Dalam', 'type' => 'kamar', 'icon' => 'bath'],
            ['name' => 'Kasur Springbed', 'type' => 'kamar', 'icon' => 'bed'],
            ['name' => 'Lemari Pakaian', 'type' => 'kamar', 'icon' => 'cabinet'],
            ['name' => 'Meja & Kursi Kerja', 'type' => 'kamar', 'icon' => 'desk'],
            ['name' => 'Water Heater', 'type' => 'kamar', 'icon' => 'flame'],
        ])->map(fn ($item) => Facility::create($item));

        // 1 Kos Tunggal: DestiKost
        $destiKost = Kos::create([
            'owner_id' => $admin->id,
            'name' => 'DestiKost',
            'slug' => 'destikost',
            'address' => 'Jl. Harmoni Raya No. 18, Kemang',
            'city' => 'Jakarta Selatan',
            'description' => 'DestiKost adalah hunian kos modern dan nyaman dengan akses 24 jam, keamanan CCTV, WiFi cepat, dan pilihan tipe kamar lengkap untuk mahasiswa maupun pekerja.',
            'gender_type' => 'campur',
            'is_active' => true,
        ]);

        $destiKost->facilities()->attach($umumFacilities->pluck('id'));

        // 10 Kamar di DestiKost
        $roomSpecs = [
            ['number' => '101', 'type' => 'Standard', 'price' => 1100000, 'status' => Room::STATUS_TERSEDIA, 'desc' => 'Lantai 1, ukuran 3x3m, ventilasi alami, nyaman untuk mahasiswa/pekerja.', 'fac_count' => 3],
            ['number' => '102', 'type' => 'Standard', 'price' => 1150000, 'status' => Room::STATUS_TERSEDIA, 'desc' => 'Lantai 1 dekat taman, ukuran 3x3.5m dengan jendela menghadap halaman.', 'fac_count' => 3],
            ['number' => '103', 'type' => 'Deluxe AC', 'price' => 1550000, 'status' => Room::STATUS_TERISI, 'desc' => 'Lantai 1, ukuran 3.5x4m lengkap dengan AC dan kamar mandi dalam.', 'fac_count' => 5],
            ['number' => '104', 'type' => 'Deluxe AC', 'price' => 1600000, 'status' => Room::STATUS_TERSEDIA, 'desc' => 'Lantai 1 sudut tenang, AC inverter, meja kerja ergonomis.', 'fac_count' => 5],
            ['number' => '201', 'type' => 'Deluxe AC', 'price' => 1650000, 'status' => Room::STATUS_TERSEDIA, 'desc' => 'Lantai 2 dengan pencahayaan alami optimal dan sirkulasi udara baik.', 'fac_count' => 5],
            ['number' => '202', 'type' => 'Deluxe AC', 'price' => 1650000, 'status' => Room::STATUS_TERSEDIA, 'desc' => 'Lantai 2 strategis dekat ruang santai bersama.', 'fac_count' => 5],
            ['number' => '203', 'type' => 'VIP Suite', 'price' => 2200000, 'status' => Room::STATUS_TERSEDIA, 'desc' => 'Lantai 2 kamar luas 4x5m dilengkapi water heater dan lemari besar.', 'fac_count' => 6],
            ['number' => '204', 'type' => 'VIP Suite', 'price' => 2300000, 'status' => Room::STATUS_TERSEDIA, 'desc' => 'Lantai 2 menghadap balkon utama dengan fasilitas lengkap.', 'fac_count' => 6],
            ['number' => '301', 'type' => 'VIP Balkon', 'price' => 2450000, 'status' => Room::STATUS_TERSEDIA, 'desc' => 'Lantai 3 private balcony, tenang, cocok untuk WFH.', 'fac_count' => 6],
            ['number' => '302', 'type' => 'Standard', 'price' => 1100000, 'status' => Room::STATUS_MAINTENANCE, 'desc' => 'Lantai 3 sedang dalam peremajaan cat dan instalasi lampu.', 'fac_count' => 3],
        ];

        $rooms = collect();
        foreach ($roomSpecs as $spec) {
            $room = Room::create([
                'kos_id' => $destiKost->id,
                'room_number' => $spec['number'],
                'type' => $spec['type'],
                'price' => $spec['price'],
                'status' => $spec['status'],
                'description' => $spec['desc'],
            ]);

            $attachIds = $spec['fac_count'] === 3
                ? $kamarFacilities->slice(2, 3)->pluck('id')
                : $kamarFacilities->take($spec['fac_count'])->pluck('id');
            $room->facilities()->attach($attachIds);

            $rooms->push($room);
        }

        // 1) Kontrak selesai + Review (Penyewa 1 - Kamar 101)
        $room101 = $rooms[0];
        $app1 = RoomApplication::create([
            'user_id' => $penyewa1->id,
            'room_id' => $room101->id,
            'application_date' => now()->subMonths(4),
            'start_date' => now()->subMonths(3)->startOfMonth()->toDateString(),
            'duration_months' => 3,
            'total_price' => $room101->price * 3,
            'status' => RoomApplication::STATUS_APPROVED,
            'notes' => 'Pindah awal bulan.',
            'reviewed_by' => $admin->id,
            'reviewed_at' => now()->subMonths(4)->addHours(3),
        ]);

        $pay1 = Payment::create([
            'application_id' => $app1->id,
            'user_id' => $penyewa1->id,
            'invoice_number' => 'INV-'.now()->subMonths(4)->format('Ymd').'-0001',
            'amount' => $app1->total_price,
            'payment_date' => now()->subMonths(4)->addDay(),
            'payment_method' => 'transfer_bank',
            'status' => Payment::STATUS_VERIFIED,
            'verified_by' => $admin->id,
            'verified_at' => now()->subMonths(4)->addDay()->addHours(2),
            'notes' => 'Transfer BCA lunas 3 bulan.',
        ]);

        $rental1 = Rental::create([
            'application_id' => $app1->id,
            'payment_id' => $pay1->id,
            'room_id' => $room101->id,
            'user_id' => $penyewa1->id,
            'contract_number' => 'KTR-'.now()->subMonths(4)->format('Ymd').'-0001',
            'start_date' => now()->subMonths(3)->startOfMonth()->toDateString(),
            'end_date' => now()->subDays(2)->toDateString(),
            'status' => Rental::STATUS_COMPLETED,
        ]);

        Review::create([
            'user_id' => $penyewa1->id,
            'kos_id' => $destiKost->id,
            'rental_id' => $rental1->id,
            'rating' => 5,
            'comment' => 'DestiKost sangat bersih, WiFi stabil, dan admin pengelola responsif.',
        ]);

        // 2) Kontrak aktif + Keluhan (Penyewa 2 - Kamar 103 terisi)
        $room103 = $rooms[2];
        $app2 = RoomApplication::create([
            'user_id' => $penyewa2->id,
            'room_id' => $room103->id,
            'application_date' => now()->subDays(20),
            'start_date' => now()->subDays(15)->toDateString(),
            'duration_months' => 2,
            'total_price' => $room103->price * 2,
            'status' => RoomApplication::STATUS_APPROVED,
            'reviewed_by' => $admin->id,
            'reviewed_at' => now()->subDays(19),
        ]);

        $pay2 = Payment::create([
            'application_id' => $app2->id,
            'user_id' => $penyewa2->id,
            'invoice_number' => 'INV-'.now()->subDays(19)->format('Ymd').'-0002',
            'amount' => $app2->total_price,
            'payment_date' => now()->subDays(18),
            'payment_method' => 'transfer_bank',
            'status' => Payment::STATUS_VERIFIED,
            'verified_by' => $admin->id,
            'verified_at' => now()->subDays(18)->addHours(2),
            'notes' => 'Transfer Mandiri terverifikasi.',
        ]);

        $rental2 = Rental::create([
            'application_id' => $app2->id,
            'payment_id' => $pay2->id,
            'room_id' => $room103->id,
            'user_id' => $penyewa2->id,
            'contract_number' => 'KTR-'.now()->subDays(18)->format('Ymd').'-0002',
            'start_date' => now()->subDays(15)->toDateString(),
            'end_date' => now()->subDays(15)->addMonths(2)->toDateString(),
            'status' => Rental::STATUS_ACTIVE,
        ]);

        Complaint::create([
            'user_id' => $penyewa2->id,
            'rental_id' => $rental2->id,
            'room_id' => $room103->id,
            'title' => 'AC kurang dingin',
            'description' => 'Sejak kemarin sore AC terasa kurang dingin, mohon dicek filter atau freon.',
            'status' => Complaint::STATUS_OPEN,
        ]);

        // 3) Disetujui + Pembayaran menunggu verifikasi Admin (Penyewa 3 - Kamar 201)
        $room201 = $rooms[4];
        $app3 = RoomApplication::create([
            'user_id' => $penyewa3->id,
            'room_id' => $room201->id,
            'application_date' => now()->subDays(2),
            'start_date' => now()->addDays(2)->toDateString(),
            'duration_months' => 1,
            'total_price' => $room201->price,
            'status' => RoomApplication::STATUS_APPROVED,
            'reviewed_by' => $admin->id,
            'reviewed_at' => now()->subDay(),
        ]);

        Payment::create([
            'application_id' => $app3->id,
            'user_id' => $penyewa3->id,
            'invoice_number' => 'INV-'.now()->subDay()->format('Ymd').'-0003',
            'amount' => $app3->total_price,
            'payment_date' => now()->subHours(4),
            'payment_method' => 'qris',
            'status' => Payment::STATUS_PENDING,
            'notes' => 'Sudah bayar via QRIS, menunggu verifikasi Admin.',
        ]);

        // 4) Disetujui + Belum bayar (Penyewa 1 - Kamar 203)
        $room203 = $rooms[6];
        $app4 = RoomApplication::create([
            'user_id' => $penyewa1->id,
            'room_id' => $room203->id,
            'application_date' => now()->subDay(),
            'start_date' => now()->addDays(5)->toDateString(),
            'duration_months' => 1,
            'total_price' => $room203->price,
            'status' => RoomApplication::STATUS_APPROVED,
            'reviewed_by' => $admin->id,
            'reviewed_at' => now()->subHours(8),
        ]);

        Payment::create([
            'application_id' => $app4->id,
            'user_id' => $penyewa1->id,
            'invoice_number' => 'INV-'.now()->format('Ymd').'-0004',
            'amount' => $app4->total_price,
            'payment_method' => 'transfer_bank',
            'status' => Payment::STATUS_UNPAID,
        ]);

        // 5) Menunggu persetujuan Admin (Penyewa 2 - Kamar 204)
        RoomApplication::create([
            'user_id' => $penyewa2->id,
            'room_id' => $rooms[7]->id,
            'application_date' => now()->subHours(2),
            'start_date' => now()->addDays(7)->toDateString(),
            'duration_months' => 3,
            'total_price' => $rooms[7]->price * 3,
            'status' => RoomApplication::STATUS_PENDING,
            'notes' => 'Mohon info apakah bisa masuk tanggal 10.',
        ]);
    }
}
