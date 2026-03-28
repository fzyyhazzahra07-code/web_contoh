@extends('layouts.app')

@section('title', 'Home - Fauziyyah Azzahra')

@section('content')
<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('{{ asset('storage/' . ($profile->cover_image ?? 'covers/default.jpg')) }}'); background-size: cover; background-position: center;">
    <div class="hero-overlay"></div>
    <div class="container hero-content text-center">
        <img src="{{ asset('storage/' . ($profile->avatar ?? 'avatars/default.jpg')) }}" alt="Fauziyyah Azzahra" class="profile-img">
        <h1 class="hero-title">{{ $profile->name ?? 'Fauziyyah Azzahra' }}</h1>
        <p class="hero-subtitle">{{ $profile->bio ?? 'Singer-Songwriter | Music Producer' }}</p>
        <div class="social-links mb-4">
            @if($profile && $profile->instagram_url)
            <a href="{{ $profile->instagram_url }}" target="_blank"><i class="fab fa-instagram"></i></a>
            @endif
            @if($profile && $profile->twitter_url)
            <a href="{{ $profile->twitter_url }}" target="_blank"><i class="fab fa-twitter"></i></a>
            @endif
            @if($profile && $profile->youtube_url)
            <a href="{{ $profile->youtube_url }}" target="_blank"><i class="fab fa-youtube"></i></a>
            @endif
            @if($profile && $profile->spotify_url)
            <a href="{{ $profile->spotify_url }}" target="_blank"><i class="fab fa-spotify"></i></a>
            @endif
        </div>
        <div class="hero-buttons">
            <a href="{{ route('video') }}" class="btn btn-primary btn-lg me-3">Watch Videos</a>
        </div>
    </div>
</section>

<!-- Latest Videos Section -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title">Latest Videos</h2>
        <div class="row">
            @forelse($latestVideos as $video)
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
                        <a href="{{ $video->youtube_link }}" target="_blank" class="btn btn-danger btn-sm">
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
        <div class="text-center mt-4">
            <a href="{{ route('video') }}" class="btn btn-primary">View All Videos</a>
        </div>
    </div>
</section>

<!-- Gallery Preview Section -->
<section class="py-5 bg-dark">
    <div class="container">
        <h2 class="section-title">Gallery</h2>
        <div class="row">
            @forelse($gallery as $item)
            <div class="col-md-4 mb-4">
                <div class="gallery-card">
                    <img src="{{ asset('storage/' . $item->image) }}" class="w-100" style="height: 250px; object-fit: cover; cursor: pointer;" alt="{{ $item->title }}" onclick="window.open(this.src)">
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-image fa-4x mb-3 text-white-50"></i>
                <h3 class="text-white-50">No Gallery Images</h3>
                <p class="text-white-50">Check back soon for gallery updates!</p>
            </div>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('gallery') }}" class="btn btn-primary">View Full Gallery</a>
        </div>
    </div>
</section>
@endsection