<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Team A','Team B','Team C','Team D'] as $name) {
            \App\Models\Team::firstOrCreate(['name' => $name]);
        }
    }
}
