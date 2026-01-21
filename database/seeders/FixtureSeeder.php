<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Fixture;

class FixtureSeeder extends Seeder
{
    public function run(): void
    {
        Fixture::truncate();

        Fixture::insert([
            // Week 1
            [
                'home_team_id' => 1,
                'away_team_id' => 2,
                'week' => 1,
                'played' => false,
            ],
            [
                'home_team_id' => 3,
                'away_team_id' => 4,
                'week' => 1,
                'played' => false,
            ],

            // Week 2
            [
                'home_team_id' => 1,
                'away_team_id' => 3,
                'week' => 2,
                'played' => false,
            ],
            [
                'home_team_id' => 2,
                'away_team_id' => 4,
                'week' => 2,
                'played' => false,
            ],
        ]);
    }
}
