<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Nice Park',
            'email' => 'admin@nicepark.test',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
        ]);

        User::create([
            'name' => 'Pelanggan Uji',
            'email' => 'pelanggan@nicepark.test',
            'phone' => '081234567890',
            'password' => 'password',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $terms = "Tiket berlaku untuk tanggal kunjungan yang dipilih.\nTiket tidak dapat diuangkan kembali.";

        foreach ([
            ['Tiket Masuk Weekday', 'ticket', 'Tiket masuk umum hari Senin-Jumat.', 35000, null, $terms],
            ['Tiket Masuk Weekend', 'ticket', 'Tiket masuk umum hari Sabtu-Minggu dan libur.', 50000, null, $terms],
            ['Paket Sekolah TK/PAUD', 'school_package', 'Paket kunjungan edukasi untuk TK/PAUD.', 45000, 30, 'Minimal 30 peserta. Pengajuan ditinjau admin sebelum pembayaran.'],
            ['Paket Sekolah SD/SMP', 'school_package', 'Paket kunjungan edukasi untuk SD dan SMP.', 55000, 40, 'Minimal 40 peserta. Pengajuan ditinjau admin sebelum pembayaran.'],
        ] as [$name, $type, $description, $price, $min, $terms]) {
            Product::create([
                'name' => $name,
                'type' => $type,
                'description' => $description,
                'price' => $price,
                'min_participants' => $min,
                'terms' => $terms,
                'is_active' => true,
            ]);
        }
    }
}
