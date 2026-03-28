<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Models\Gallery;

class DashboardController extends Controller
{
    public function index()
    {
        $totalVideos = Video::count();
        $totalGalleries = Gallery::count();

        return view('admin.dashboard', compact('totalVideos', 'totalGalleries'));
    }
}
