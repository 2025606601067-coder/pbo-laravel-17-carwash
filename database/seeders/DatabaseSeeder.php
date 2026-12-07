<?php

namespace Database\Seeders;

use App\Models\Membership;
use App\Models\ServicePackage;
use App\Models\Staff;
use App\Models\User;
use App\Models\VehicleType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin CarWash',
            'email' => 'admin@carwash.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Operator Kasir',
            'email' => 'user@carwash.test',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $vehicles = [
            ['name' => 'City Car / Hatchback', 'price_multiplier' => 1.00, 'description' => 'Brio, Yaris, Jazz'],
            ['name' => 'Sedan / Compact SUV', 'price_multiplier' => 1.20, 'description' => 'Civic, HR-V, Corolla'],
            ['name' => 'MPV / Big SUV', 'price_multiplier' => 1.40, 'description' => 'Innova, Fortuner, Pajero'],
            ['name' => 'Luxury / Supercar', 'price_multiplier' => 1.75, 'description' => 'Alphard, BMW, Mercedes'],
        ];
        foreach ($vehicles as $v) {
            VehicleType::create($v);
        }

        $packages = [
            ['name' => 'Express Snow Wash', 'category' => 'express_wash', 'base_price' => 50000, 'base_duration_minutes' => 30, 'description' => 'Cuci salju cepat + semir ban'],
            ['name' => 'Express Wash + Interior Vacuum', 'category' => 'express_wash', 'base_price' => 85000, 'base_duration_minutes' => 45, 'description' => 'Cuci salju + vakum kabin menyeluruh'],
            ['name' => 'Nano Ceramic Coating 9H', 'category' => 'ceramic_coating', 'base_price' => 1500000, 'base_duration_minutes' => 180, 'description' => 'Poles 2 step + perlindungan ceramic 9H'],
            ['name' => 'Diamond Graphene Detailing', 'category' => 'ceramic_coating', 'base_price' => 2800000, 'base_duration_minutes' => 240, 'description' => 'Full interior detailing + graphene coating'],
        ];
        foreach ($packages as $p) {
            ServicePackage::create($p);
        }

        $staffs = [
            ['name' => 'Rizky Pratama', 'specialty' => 'Express Wash Specialist', 'status' => 'available'],
            ['name' => 'Dimas Saputra', 'specialty' => 'Master Auto Detailer', 'status' => 'available'],
            ['name' => 'Andi Wijaya', 'specialty' => 'Coating Technician', 'status' => 'available'],
            ['name' => 'Fajar Nugroho', 'specialty' => 'Wash & Interior Crew', 'status' => 'available'],
        ];
        foreach ($staffs as $s) {
            Staff::create($s);
        }

        Membership::create([
            'member_code' => 'CW-GOLD-001',
            'customer_name' => 'Budi Santoso',
            'plate_number' => 'B 1234 XYZ',
            'phone' => '081234567890',
            'tier' => 'gold',
            'wash_count' => 7,
        ]);

        Membership::create([
            'member_code' => 'CW-PLAT-002',
            'customer_name' => 'Siti Aminah',
            'plate_number' => 'BE 9988 AA',
            'phone' => '089876543210',
            'tier' => 'platinum',
            'wash_count' => 15,
        ]);
    }
}