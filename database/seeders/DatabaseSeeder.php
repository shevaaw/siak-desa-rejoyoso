<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // 1. Data Referensi (Fondasi Master)
            ReferensiAgamaSeeder::class,
            ReferensiHubunganKeluargaSeeder::class,
            ReferensiPekerjaanSeeder::class,
            ReferensiStatusKawinSeeder::class,
            ReferensiSebabKematianSeeder::class,
            ReferensiStatusKependudukanSeeder::class,
            ReferensiDokumenHilangSeeder::class,

            // 2. Data Master Independen Lanjut
            WilayahAdministratifSeeder::class,
            JenisSuratSeeder::class,
            UserSeeder::class,
        ]);
    }
}