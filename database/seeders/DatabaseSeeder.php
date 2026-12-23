<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Kasir bawaan (Operator/Admin)
        User::updateOrCreate(
            ['email' => 'kasir@smartlaundry.com'],
            [
                'name' => 'Admin Kasir SmartLaundry',
                'password' => Hash::make('password'),
                'role' => User::ROLE_KASIR,
                'phone' => '081234567890',
                'address' => 'Jl. Merdeka No. 10, Outlet Pusat SmartLaundry',
            ]
        );

        // 2. Akun Pelanggan uji coba
        $customer1 = User::updateOrCreate(
            ['email' => 'pelanggan@smartlaundry.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CUSTOMER,
                'phone' => '081298765432',
                'address' => 'Jl. Melati Indah No. 24, RT 03/RW 05, Bandung',
            ]
        );

        $customer2 = User::updateOrCreate(
            ['email' => 'siti@smartlaundry.com'],
            [
                'name' => 'Siti Aminah',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CUSTOMER,
                'phone' => '085611223344',
                'address' => 'Perumahan Griya Asri Blok B2 No. 8, Bandung',
            ]
        );

        // 3. 4 Paket Laundry realistis
        $packages = [
            [
                'name' => 'Cuci Komplit Kiloan',
                'unit' => 'kg',
                'price' => 7000,
                'estimated_days' => 2,
            ],
            [
                'name' => 'Cuci Kering',
                'unit' => 'kg',
                'price' => 5000,
                'estimated_days' => 1,
            ],
            [
                'name' => 'Setrika Saja',
                'unit' => 'kg',
                'price' => 4500,
                'estimated_days' => 1,
            ],
            [
                'name' => 'Bed Cover',
                'unit' => 'pcs',
                'price' => 25000,
                'estimated_days' => 3,
            ],
        ];

        $seededPackages = [];
        foreach ($packages as $packageData) {
            $seededPackages[] = Package::updateOrCreate(
                ['name' => $packageData['name']],
                $packageData
            );
        }

        // 4. Contoh Transaksi awal agar dashboard langsung informatif
        if (Transaction::count() === 0) {
            Transaction::create([
                'invoice_code' => 'INV-20260001',
                'customer_id' => $customer1->id,
                'package_id' => $seededPackages[0]->id,
                'weight_or_qty' => 4.50,
                'total_price' => 31500,
                'is_pickup' => true,
                'pickup_address' => $customer1->address,
                'notes' => 'Pisahkan pakaian putih dan berikan pewangi lembut.',
                'status' => Transaction::STATUS_PROSES,
                'payment_status' => Transaction::PAYMENT_BELUM,
            ]);

            Transaction::create([
                'invoice_code' => 'INV-20260002',
                'customer_id' => $customer1->id,
                'package_id' => $seededPackages[3]->id,
                'weight_or_qty' => 2.00,
                'total_price' => 50000,
                'is_pickup' => false,
                'pickup_address' => null,
                'notes' => 'Bed cover ukuran king 2 buah.',
                'status' => Transaction::STATUS_SELESAI,
                'payment_status' => Transaction::PAYMENT_LUNAS,
            ]);

            Transaction::create([
                'invoice_code' => 'INV-20260003',
                'customer_id' => $customer2->id,
                'package_id' => $seededPackages[1]->id,
                'weight_or_qty' => null,
                'total_price' => 0,
                'is_pickup' => true,
                'pickup_address' => $customer2->address,
                'notes' => 'Tolong jemput sore hari pukul 16.00 WIB.',
                'status' => Transaction::STATUS_MENUNGGU,
                'payment_status' => Transaction::PAYMENT_BELUM,
            ]);
        }
    }
}
