<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\LandingSlider;
use App\Models\LandingProgram;
use App\Models\LandingLeader;
use App\Models\LandingNews;

class LandingContentController extends Controller
{
    public function index()
    {
        return response()->json([
            'sliders' => LandingSlider::where('is_active', true)->orderBy('order')->get(),
            'programs' => LandingProgram::where('is_active', true)->orderBy('order')->get(),
            'leaders' => LandingLeader::where('is_active', true)->orderBy('order')->get(),
            'news' => LandingNews::where('is_active', true)->orderBy('published_at', 'desc')->take(6)->get(),
            'gallery' => \App\Models\LandingGallery::where('is_active', true)->orderBy('order')->orderBy('likes', 'desc')->take(9)->get(),
        ]);
    }
}
