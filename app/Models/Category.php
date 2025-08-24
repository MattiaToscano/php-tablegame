<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'description',
        'min_age',
        'complexity_level',
        'game_type',
        'requires_cards',
        'requires_dice',
        'requires_board',
    ];

    protected $casts = [
        'requires_cards' => 'boolean',
        'requires_dice' => 'boolean',
        'requires_board' => 'boolean',
    ];
}
