<?php

namespace Database\Seeders;

use App\Models\Sparepart;
use Illuminate\Database\Seeder;

class SparepartSeeder extends Seeder
{
    public function run(): void
    {
        Sparepart::create([
            'kode_part' => 'SP-001',
            'nama_part' => 'Kampas Rem Depan Honda Beat',
            'kategori_id' => 5, // Pengereman
            'supplier_id' => 1, // Astra
            'merek_motor_id' => 1, // Honda
            'deskripsi' => 'Kampas rem asli Honda Genuine Parts',
            'harga_beli' => 35000,
            'harga_jual' => 45000,
            'stok' => 20,
            'stok_minimum' => 5,
        ]);

        Sparepart::create([
            'kode_part' => 'SP-002',
            'nama_part' => 'Busi NGK CPR9EA-9',
            'kategori_id' => 2, // Kelistrikan
            'supplier_id' => 2, // Maju Motor
            'merek_motor_id' => 5, // Universal
            'deskripsi' => 'Busi standar berkualitas tinggi',
            'harga_beli' => 15000,
            'harga_jual' => 20000,
            'stok' => 50,
            'stok_minimum' => 10,
        ]);
    }
}
