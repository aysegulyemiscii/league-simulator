<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\LeagueService;
use App\Models\Fixture;
use App\Models\Team;

class LeagueController extends Controller
{
   public function index(LeagueService $service)
    {
       return view('league.index');
    }

    public function weeklyResults()
    {
        $results = Fixture::with(['homeTeam', 'awayTeam'])
            ->where('played', true)
            ->orderBy('week')
            ->get()
            ->groupBy('week');

        return response()->json([
            'data' => $results
        ]);
    }

    public function playNextWeek(LeagueService $service)
    {
        $service->playNextWeek();

        return response()->json([
            'message' => 'Next week played successfully'
        ]);
    }

    public function playAll(LeagueService $service)
    {
        $service->playAll();

        return response()->json([
            'message' => 'All weeks played successfully'
        ]);
    }

    public function reset(LeagueService $service)
    {
        $service->resetLeague();

        return response()->json([
            'message' => 'League reset successfully'
        ]);
    }

    public function standings(LeagueService $service)
    {
        return response()->json([
            'data' => $service->standings()
        ]);
    }

    public function championshipProbabilities(LeagueService $service)
    {
        return response()->json([
            'data' => $service->championshipProbabilities()
        ]);
    }
}

