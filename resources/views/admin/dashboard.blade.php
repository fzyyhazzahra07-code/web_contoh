@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2 class="mb-4">Dashboard</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Videos</h6>
                        <h2 class="mb-0">{{ $totalVideos ?? 0 }}</h2>
                    </div>
                    <div class="bg-danger bg-opacity-10 p-3 rounded-circle">
                        <i class="fas fa-video fa-2x text-danger"></i>
                    </div>
                </div>
                <a href="{{ route('admin.video.index') }}" class="btn btn-sm btn-outline-danger mt-3">Manage Videos</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Gallery</h6>
                        <h2 class="mb-0">{{ $totalGalleries ?? 0 }}</h2>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                        <i class="fas fa-images fa-2x text-success"></i>
                    </div>
                </div>
                <a href="{{ route('gallery.index') }}" class="btn btn-sm btn-outline-success mt-3">Manage Gallery</a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('profile.index') }}" class="btn btn-outline-primary w-100 py-3">
                            <i class="fas fa-user me-2"></i> Edit Profile
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('admin.video.create') }}" class="btn btn-outline-danger w-100 py-3">
                            <i class="fas fa-plus me-2"></i> Add New Video
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('gallery.create') }}" class="btn btn-outline-success w-100 py-3">
                            <i class="fas fa-plus me-2"></i> Add New Gallery
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection