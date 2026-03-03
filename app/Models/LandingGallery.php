<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingGallery extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'likes' => 'integer',
        'order' => 'integer',
    ];
}
