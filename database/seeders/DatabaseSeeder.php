<?php

use Illuminate\Database\Seeder;
use App\Models\Pasien;

public function run(): void
{
    $this->call([
        UserSeeder::class,
        RumahSakitSeeder::class,
        PasienSeeder::class,
    ]);
}
