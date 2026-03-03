<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingLeader extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'education' => 'array',
        'experience' => 'array',
        'social_links' => 'array',
        'is_active' => 'boolean',
    ];
}
