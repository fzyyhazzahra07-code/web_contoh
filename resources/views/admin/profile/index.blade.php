@extends('layouts.admin')

@section('title', 'Profile Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Profile Information</h5>
        @if(!$profile)
        <a href="{{ route('profile.create') }}" class="btn btn-primary btn-sm">Create Profile</a>
        @endif
    </div>
    <div class="card-body">
        @if($profile)
        <div class="row">
            <div class="col-md-4 text-center">
                @if($profile->avatar)
                <img src="{{ asset('storage/'.$profile->avatar) }}" class="img-fluid rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                @else
                <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 150px; height: 150px;">
                    <i class="fas fa-user fa-4x text-white"></i>
                </div>
                @endif
            </div>
            <div class="col-md-8">
                <table class="table">
                    <tr>
                        <th width="150">Name</th>
                        <td>{{ $profile->name }}</td>
                    </tr>
                    <tr>
                        <th>Bio</th>
                        <td>{{ $profile->bio }}</td>
                    </tr>
                    <tr>
                        <th>Instagram</th>
                        <td><a href="{{ $profile->instagram_url }}" target="_blank">{{ $profile->instagram_url }}</a></td>
                    </tr>
                    <tr>
                        <th>Twitter</th>
                        <td><a href="{{ $profile->twitter_url }}" target="_blank">{{ $profile->twitter_url }}</a></td>
                    </tr>
                    <tr>
                        <th>YouTube</th>
                        <td><a href="{{ $profile->youtube_url }}" target="_blank">{{ $profile->youtube_url }}</a></td>
                    </tr>
                    <tr>
                        <th>Spotify</th>
                        <td><a href="{{ $profile->spotify_url }}" target="_blank">{{ $profile->spotify_url }}</a></td>
                    </tr>
                </table>
                <a href="{{ route('profile.edit', $profile->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit Profile
                </a>
                <form action="{{ route('profile.destroy', $profile->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-user-circle fa-5x text-muted mb-3"></i>
            <h5>No Profile Found</h5>
            <p>Create a profile to display on your website</p>
            <a href="{{ route('profile.create') }}" class="btn btn-primary">Create Profile</a>
        </div>
        @endif
    </div>
</div>
@endsection