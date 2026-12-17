<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Membership;
use App\Models\ServicePackage;
use App\Models\User;
use App\Models\VehicleType;
use App\Models\WashBay;
use App\Models\WashOrder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Revianda Yulistyo',
            'email' => 'admin@hydroshield.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'shift' => 'Full Day Management',
            'phone' => '0812-8890-1067',
        ]);

        $petugas1 = User::create([
            'name' => 'Dimas Pratama',
            'email' => 'petugas@hydroshield.test',
            'password' => Hash::make('password123'),
            'role' => 'petugas',
            'shift' => 'Pagi (08:00 - 16:00)',
            'phone' => '0813-4421-9012',
        ]);

        $petugas2 = User::create([
            'name' => 'Raka Mahendra',
            'email' => 'raka@hydroshield.test',
            'password' => Hash::make('password123'),
            'role' => 'petugas',
            'shift' => 'Siang (13:00 - 21:00)',
            'phone' => '0857-1102-3344',
        ]);

        $cityCar = VehicleType::create([
            'code' => 'VEH-S',
            'name' => 'City Car & Hatchback (Brio, Yaris, Jazz)',
            'price_multiplier' => 1.00,
            'extra_minutes' => 0,
            'description' => 'Dimensi kompak standar.',
        ]);

        $sedan = VehicleType::create([
            'code' => 'VEH-M',
            'name' => 'Sedan & Crossover (Civic, HR-V, Camry)',
            'price_multiplier' => 1.15,
            'extra_minutes' => 10,
            'description' => 'Permukaan panel bodi menengah.',
        ]);

        $suv = VehicleType::create([
            'code' => 'VEH-L',
            'name' => 'Full-Size SUV & MPV (Fortuner, Pajero, Alphard)',
            'price_multiplier' => 1.35,
            'extra_minutes' => 20,
            'description' => 'Dimensi bodi besar & atap tinggi.',
        ]);

        $expressSnow = ServicePackage::create([
            'code' => 'EXP-01',
            'name' => 'Hydro Snow Foam Express',
            'category' => 'express_wash',
            'base_price' => 65000,
            'duration_minutes' => 35,
            'coating_layers' => 0,
            'description' => 'Cuci eksterior pH-neutral snow foam, kolong sasis, dan vacuum kabin cepat.',
            'is_active' => true,
        ]);

        $expressWax = ServicePackage::create([
            'code' => 'EXP-02',
            'name' => 'Hydro Sealant & Interior Sanitizing',
            'category' => 'express_wash',
            'base_price' => 115000,
            'duration_minutes' => 55,
            'coating_layers' => 0,
            'description' => 'Cuci hidrolik + spray hydrophobic sealant + fogging interior.',
            'is_active' => true,
        ]);

        $ceramic2L = ServicePackage::create([
            'code' => 'CRT-02',
            'name' => '9H Nano Ceramic Coating (2 Layers)',
            'category' => 'ceramic_coating',
            'base_price' => 1250000,
            'duration_minutes' => 180,
            'coating_layers' => 2,
            'description' => 'Paint correction 2-step + aplikasi 2 lapisan Nano Ceramic 9H garansi 2 tahun.',
            'is_active' => true,
        ]);

        $ceramic3L = ServicePackage::create([
            'code' => 'CRT-03',
            'name' => 'Diamond Graphene Ceramic (3 Layers)',
            'category' => 'ceramic_coating',
            'base_price' => 1850000,
            'duration_minutes' => 240,
            'coating_layers' => 3,
            'description' => 'Full exterior & glass graphene ceramic protection 3 layer + infrared curing.',
            'is_active' => true,
        ]);

        $bay1 = WashBay::create([
            'bay_code' => 'BAY-01',
            'name' => 'Hydraulic Wash Bay 1',
            'bay_type' => 'wash',
            'status' => 'occupied',
        ]);

        $bay2 = WashBay::create([
            'bay_code' => 'BAY-02',
            'name' => 'Hydraulic Wash Bay 2',
            'bay_type' => 'wash',
            'status' => 'available',
        ]);

        $bay3 = WashBay::create([
            'bay_code' => 'BAY-03',
            'name' => 'Dust-Free Detailing Studio A',
            'bay_type' => 'detailing',
            'status' => 'occupied',
        ]);

        WashBay::create([
            'bay_code' => 'BAY-04',
            'name' => 'Infrared Curing Studio B',
            'bay_type' => 'detailing',
            'status' => 'available',
        ]);

        $memberPlatinum = Membership::create([
            'member_code' => 'MBR-PLT001',
            'customer_name' => 'Bagas Wijaya',
            'phone' => '0811-9001-2211',
            'plate_number' => 'B 1928 KJH',
            'tier' => 'platinum',
            'total_visits' => 14,
            'expires_at' => now()->addMonths(8),
        ]);

        $memberGold = Membership::create([
            'member_code' => 'MBR-GLD002',
            'customer_name' => 'Nadia Kusuma',
            'phone' => '0812-7733-4510',
            'plate_number' => 'BE 1402 AM',
            'tier' => 'gold',
            'total_visits' => 7,
            'expires_at' => now()->addMonths(5),
        ]);

        // Transaksi Aktif di Bay
        WashOrder::create([
            'queue_number' => 'HS-' . now()->format('ymd') . '-A101',
            'plate_number' => 'B 1928 KJH',
            'customer_name' => 'Bagas Wijaya',
            'vehicle_type_id' => $suv->id,
            'service_package_id' => $ceramic2L->id,
            'wash_bay_id' => $bay3->id,
            'membership_id' => $memberPlatinum->id,
            'staff_id' => $petugas1->id,
            'subtotal' => 2037500,
            'discount_amount' => 407500,
            'total_price' => 1630000,
            'estimated_minutes' => 270,
            'status' => 'in_progress',
            'notes' => 'Fokus hilangkan swirl mark pada kap mesin.',
            'started_at' => now()->subMinutes(40),
        ]);

        WashOrder::create([
            'queue_number' => 'HS-' . now()->format('ymd') . '-A102',
            'plate_number' => 'BE 1402 AM',
            'customer_name' => 'Nadia Kusuma',
            'vehicle_type_id' => $sedan->id,
            'service_package_id' => $expressSnow->id,
            'wash_bay_id' => $bay1->id,
            'membership_id' => $memberGold->id,
            'staff_id' => $petugas2->id,
            'subtotal' => 84750,
            'discount_amount' => 10170,
            'total_price' => 74580,
            'estimated_minutes' => 45,
            'status' => 'waiting',
            'notes' => 'Semir ban satin finish.',
        ]);

        // Transaksi Selesai Hari Ini (untuk Dashboard & Laporan)
        WashOrder::create([
            'queue_number' => 'HS-' . now()->format('ymd') . '-A100',
            'plate_number' => 'B 2741 TYX',
            'customer_name' => 'Fajar Nugroho',
            'vehicle_type_id' => $cityCar->id,
            'service_package_id' => $expressWax->id,
            'wash_bay_id' => $bay2->id,
            'membership_id' => null,
            'staff_id' => $admin->id,
            'subtotal' => 125000,
            'discount_amount' => 0,
            'total_price' => 125000,
            'estimated_minutes' => 55,
            'status' => 'completed',
            'started_at' => now()->subHours(2),
            'completed_at' => now()->subHour(),
        ]);
    }
}