<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Video;
use App\Models\Gallery;

class HomeController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $latestVideos = Video::latest()->take(3)->get();
        $gallery = Gallery::latest()->take(6)->get();

        return view('frontend.home', compact('profile', 'latestVideos', 'gallery'));
    }
}
