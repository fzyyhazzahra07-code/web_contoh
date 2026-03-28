@extends('layouts.app')

@section('title', 'Video - Fauziyyah Azzahra')

@section('content')
<section class="page-header">
    <div class="container">
        <h1>All Videos</h1>
        <p class="text-white-50">Watch my latest music videos and performances</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row">
            @forelse($videos as $video)
            <div class="col-md-4 mb-4">
                <div class="video-card">
                    <div class="position-relative">
                        <img src="{{ asset('storage/' . $video->thumbnail) }}" class="w-100" style="height: 300px; object-fit: cover;" alt="{{ $video->title }}">
                        <div class="position-absolute top-50 start-50 translate-middle">
                            <a href="{{ $video->youtube_link }}" target="_blank" class="btn btn-danger btn-lg rounded-circle" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-play"></i>
                            </a>
                        </div>
                    </div>
                    <div class="p-4">
                        <h5>{{ $video->title }}</h5>
                        <p class="text-white-50">{{ $video->artist }} • {{ $video->year }}</p>
                        <a href="{{ $video->youtube_link }}" target="_blank" class="btn btn-danger">
                            <i class="fab fa-youtube"></i> Watch on YouTube
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-video fa-4x mb-3 text-white-50"></i>
                <h3 class="text-white-50">No Videos Yet</h3>
                <p class="text-white-50">Check back soon for new videos!</p>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection