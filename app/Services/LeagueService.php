<?php

namespace App\Services;

use App\Models\Fixture;
use App\Models\Team;
use Illuminate\Support\Facades\DB;

class LeagueService
{
    public function playNextWeek(): bool
    {
        $nextWeek = Fixture::where('played', false)->min('week');

        if (!$nextWeek) {
            return false;
        }

        $this->playWeek((int) $nextWeek);

        return true;
    }

    private function playWeek(int $week): void
    {
        $fixtures = Fixture::where('week', $week)->where('played', false)->get();

        if ($fixtures->isEmpty()) {
            return;
        }

        DB::transaction(function () use ($fixtures) {
            foreach ($fixtures as $fixture) {
                $homeGoals = rand(0, 5);
                $awayGoals = rand(0, 5);

                $fixture->update([
                    'home_score' => $homeGoals,
                    'away_score' => $awayGoals,
                    'played' => true,
                ]);

                $this->updateStandings($fixture->home_team_id, $fixture->away_team_id, $homeGoals, $awayGoals);
            }
        });
    }

    public function playAll(): void
    {
        while ($this->playNextWeek()) {}
    }

    public function resetLeague(): void
    {
        DB::transaction(function () {
            Team::query()->update([
                'played' => 0,
                'won' => 0,
                'draw' => 0,
                'lost' => 0,
                'goals_for' => 0,
                'goals_against' => 0,
                'points' => 0,
            ]);

            Fixture::query()->update([
                'home_score' => 0,
                'away_score' => 0,
                'played' => false,
            ]);
        });
    }

    public function standings(): array
    {
        return Team::query()
            ->select([
                'id',
                'name',
                'played',
                'won',
                'draw',
                'lost',
                'goals_for',
                'goals_against',
                'points',
            ])
            ->orderByDesc('points')
            ->orderByRaw('(goals_for - goals_against) DESC')
            ->orderByDesc('goals_for')
            ->get()
            ->map(fn ($team) => [
                'teamId' => $team->id,
                'team' => $team->name,
                'played' => (int) $team->played,
                'won' => (int) $team->won,
                'draw' => (int) $team->draw,
                'lost' => (int) $team->lost,
                'goalsFor' => (int) $team->goals_for,
                'goalsAgainst' => (int) $team->goals_against,
                'goalDifference' => (int) ($team->goals_for - $team->goals_against),
                'points' => (int) $team->points,
            ])
            ->toArray();
    }

    private function updateStandings(int $homeTeamId, int $awayTeamId, int $homeGoals, int $awayGoals): void
    {
        $teams = Team::whereIn('id', [$homeTeamId, $awayTeamId])->get()->keyBy('id');
        $homeTeam = $teams[$homeTeamId];
        $awayTeam = $teams[$awayTeamId];

        $homeTeam->played++;
        $awayTeam->played++;

        $homeTeam->goals_for += $homeGoals;
        $homeTeam->goals_against += $awayGoals;

        $awayTeam->goals_for += $awayGoals;
        $awayTeam->goals_against += $homeGoals;

        $this->applyResult($homeTeam, $awayTeam, $homeGoals, $awayGoals);

        $homeTeam->save();
        $awayTeam->save();
    }
    
    public function championshipProbabilities(): array
    {
        $teams = Team::query()
            ->select(['id', 'name', 'points'])
            ->get();

        if ($teams->isEmpty()) {
            return [];
        }

        $totalPoints = $teams->sum('points');

        if ($totalPoints === 0) {
            $equalProbability = round(100 / $teams->count(), 2);

            return $teams->map(fn ($team) => [
                'teamId' => $team->id,
                'team' => $team->name,
                'points' => 0,
                'probability' => $equalProbability,
            ])->toArray();
        }

        return $teams->map(fn ($team) => [
            'teamId' => $team->id,
            'team' => $team->name,
            'points' => (int) $team->points,
            'probability' => round(($team->points / $totalPoints) * 100, 2),
        ])->toArray();
    }

    private function applyResult(Team $homeTeam, Team $awayTeam, int $homeGoals, int $awayGoals): void
    {
        if ($homeGoals > $awayGoals) {
            $homeTeam->won++;
            $homeTeam->points += 3;
            $awayTeam->lost++;
            return;
        }

        if ($homeGoals < $awayGoals) {
            $awayTeam->won++;
            $awayTeam->points += 3;
            $homeTeam->lost++;
            return;
        }

        $homeTeam->draw++;
        $awayTeam->draw++;
        $homeTeam->points += 1;
        $awayTeam->points += 1;
    }
}
