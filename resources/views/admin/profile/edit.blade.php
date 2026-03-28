@extends('layouts.admin')

@section('title', 'Edit Profile')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Profile</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('profile.update', $profile->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ $profile->name }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Current Avatar</label><br>
                    @if($profile->avatar)
                    <img src="{{ asset('storage/'.$profile->avatar) }}" width="100" class="mb-2">
                    @endif
                    <input type="file" name="avatar" class="form-control" accept="image/*">
                    <small class="text-muted">Leave empty to keep current avatar</small>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Bio *</label>
                    <textarea name="bio" class="form-control" rows="3" required>{{ $profile->bio }}</textarea>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Current Cover Image</label><br>
                    @if($profile->cover_image)
                    <img src="{{ asset('storage/'.$profile->cover_image) }}" width="200" class="mb-2">
                    @endif
                    <input type="file" name="cover_image" class="form-control" accept="image/*">
                    <small class="text-muted">Leave empty to keep current cover image</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Instagram URL</label>
                    <input type="url" name="instagram_url" class="form-control" value="{{ $profile->instagram_url }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Twitter URL</label>
                    <input type="url" name="twitter_url" class="form-control" value="{{ $profile->twitter_url }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">YouTube URL</label>
                    <input type="url" name="youtube_url" class="form-control" value="{{ $profile->youtube_url }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Spotify URL</label>
                    <input type="url" name="spotify_url" class="form-control" value="{{ $profile->spotify_url }}">
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-warning">Update Profile</button>
                <a href="{{ route('profile.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection