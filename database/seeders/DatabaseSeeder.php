<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(MasterDataSeeder::class);
        if (filter_var(env('ASPIRASI_DATA_SIMULASI', true), FILTER_VALIDATE_BOOL)) {
            $this->call(DataSimulasiSeeder::class);
        }
    }
}
