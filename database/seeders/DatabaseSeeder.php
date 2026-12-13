<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan WAJIB mengikuti foreign key:
        // kategori sebelum buku, anggota dan user sebelum peminjaman
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            BookSeeder::class,
            MemberSeeder::class,
            LoanSeeder::class,
        ]);
    }
}