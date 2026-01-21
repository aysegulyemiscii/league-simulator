<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fixture extends Model
{
       protected $fillable = [
        'home_team_id',
        'away_team_id',
        'home_score',
        'away_score',
        'week',
        'played',
    ];

    // Ev sahibi takım
    public function homeTeam()
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    // Deplasman takımı
    public function awayTeam()
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }
}
