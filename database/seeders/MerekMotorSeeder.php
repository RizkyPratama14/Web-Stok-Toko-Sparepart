<?php

namespace Database\Seeders;

use App\Models\MerekMotor;
use Illuminate\Database\Seeder;

class MerekMotorSeeder extends Seeder
{
    public function run(): void
    {
        $mereks = [
            ['nama_merek' => 'Honda'],
            ['nama_merek' => 'Yamaha'],
            ['nama_merek' => 'Suzuki'],
            ['nama_merek' => 'Kawasaki'],
            ['nama_merek' => 'Universal'],
        ];

        foreach ($mereks as $merek) {
            MerekMotor::create($merek);
        }
    }
}
