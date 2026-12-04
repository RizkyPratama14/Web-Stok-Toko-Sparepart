<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DetailTransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Detail transaksi sudah otomatis dibuat di dalam TransaksiSeeder
        // untuk menjaga relasi data agar konsisten dengan total belanja.
    }
}
