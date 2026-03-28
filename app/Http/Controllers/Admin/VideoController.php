<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::latest()->get();
        return view('admin.video.index', compact('videos'));
    }

    public function create()
    {
        return view('admin.video.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'artist' => 'nullable',
            'year' => 'required|integer',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'youtube_link' => 'required|url'
        ]);

        $data = $request->all();

        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('video-thumbnails', 'public');
            $data['thumbnail'] = $thumbnailPath;
        }

        Video::create($data);

        return redirect()->route('admin.video.index')->with('success', 'Video added successfully');
    }

    public function edit($id)
    {
        $video = Video::findOrFail($id);
        return view('admin.video.edit', compact('video'));
    }

    public function update(Request $request, $id)
    {
        $video = Video::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'artist' => 'nullable',
            'year' => 'required|integer',
            'thumbnail' => 'image|mimes:jpeg,png,jpg|max:2048',
            'youtube_link' => 'required|url'
        ]);

        $data = $request->all();

        if ($request->hasFile('thumbnail')) {
            if ($video->thumbnail) {
                Storage::disk('public')->delete($video->thumbnail);
            }
            $thumbnailPath = $request->file('thumbnail')->store('video-thumbnails', 'public');
            $data['thumbnail'] = $thumbnailPath;
        }

        $video->update($data);

        return redirect()->route('admin.video.index')->with('success', 'Video updated successfully');
    }

    public function destroy($id)
    {
        $video = Video::findOrFail($id);
        if ($video->thumbnail) {
            Storage::disk('public')->delete($video->thumbnail);
        }
        $video->delete();

        return redirect()->route('admin.video.index')->with('success', 'Video deleted successfully');
    }
}
