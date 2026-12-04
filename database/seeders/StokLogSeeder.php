<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StokLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Log stok sudah otomatis dibuat di dalam TransaksiSeeder (stok keluar)
        // dan SparepartSeeder (stok masuk) untuk memastikan validitas data log.
    }
}
