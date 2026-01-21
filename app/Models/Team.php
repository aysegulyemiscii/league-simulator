<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = [
        'name',
        'played',
        'won',
        'draw',
        'lost',
        'goals_for',
        'goals_against',
        'points',
    ];
    
}
