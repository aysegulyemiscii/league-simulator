<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeagueController;

Route::prefix('league')->group(function () {
    Route::post('/play-next-week', [LeagueController::class, 'playNextWeek']);
    Route::post('/play-all', [LeagueController::class, 'playAll']);
    Route::post('/reset', [LeagueController::class, 'reset']);
    Route::get('/standings', [LeagueController::class, 'standings']);
    Route::get('/weekly-results', [LeagueController::class, 'weeklyResults']);
    Route::get('/championship-probabilities', [LeagueController::class, 'championshipProbabilities']);
});