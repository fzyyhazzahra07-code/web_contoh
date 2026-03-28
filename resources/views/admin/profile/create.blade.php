@extends('layouts.admin')

@section('title', 'Create Profile')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Create New Profile</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('profile.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Avatar</label>
                    <input type="file" name="avatar" class="form-control @error('avatar') is-invalid @enderror" accept="image/*">
                    @error('avatar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <small class="text-muted">Recommended: 200x200 pixels</small>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Bio *</label>
                    <textarea name="bio" class="form-control @error('bio') is-invalid @enderror" rows="3" required></textarea>
                    @error('bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Cover Image</label>
                    <input type="file" name="cover_image" class="form-control @error('cover_image') is-invalid @enderror" accept="image/*">
                    @error('cover_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <small class="text-muted">Recommended: 1920x1080 pixels</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Instagram URL</label>
                    <input type="url" name="instagram_url" class="form-control" placeholder="https://instagram.com/username">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Twitter URL</label>
                    <input type="url" name="twitter_url" class="form-control" placeholder="https://twitter.com/username">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">YouTube URL</label>
                    <input type="url" name="youtube_url" class="form-control" placeholder="https://youtube.com/@username">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Spotify URL</label>
                    <input type="url" name="spotify_url" class="form-control" placeholder="https://open.spotify.com/artist/...">
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Save Profile</button>
                <a href="{{ route('profile.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection