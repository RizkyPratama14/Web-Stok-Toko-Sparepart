<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        Supplier::create([
            'nama_supplier' => 'PT Astra Honda Motor',
            'kontak_person' => 'Budi Santoso',
            'no_telp' => '081234567890',
            'email' => 'contact@astra.co.id',
            'alamat' => 'Jl. Laksda Yos Sudarso, Sunter',
            'kota' => 'Jakarta Utara'
        ]);

        Supplier::create([
            'nama_supplier' => 'CV Maju Motor',
            'kontak_person' => 'Agus',
            'no_telp' => '082233445566',
            'email' => 'sales@majumotor.com',
            'alamat' => 'Jl. Veteran No 10',
            'kota' => 'Bandung'
        ]);
    }
}
