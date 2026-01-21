<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeagueController;

Route::get('/', [LeagueController::class, 'index']);

/*Route::get('/', function () {
    return view('welcome');
});*/
