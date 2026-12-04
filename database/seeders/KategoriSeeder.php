<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            ['nama_kategori' => 'Mesin', 'deskripsi' => 'Komponen mesin motor', 'icon' => 'bi-gear'],
            ['nama_kategori' => 'Kelistrikan', 'deskripsi' => 'Aki, lampu, kabel', 'icon' => 'bi-lightning'],
            ['nama_kategori' => 'Body', 'deskripsi' => 'Cover body, fairing', 'icon' => 'bi-shield-shaded'],
            ['nama_kategori' => 'Ban & Velg', 'deskripsi' => 'Ban luar, dalam, velg', 'icon' => 'bi-circle'],
            ['nama_kategori' => 'Pengereman', 'deskripsi' => 'Kampas rem, cakram', 'icon' => 'bi-stop-circle'],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }
    }
}
