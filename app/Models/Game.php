<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'title', 
        'description', 
        'cover_image',
        'screenshot1',
        'screenshot2',
        'screenshot3'
    ];
}