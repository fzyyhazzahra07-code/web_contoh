@extends('layouts.admin')

@section('title', 'Edit Video')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Video</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.video.update', $video->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="form-control" value="{{ $video->title }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Artist</label>
                    <input type="text" name="artist" class="form-control" value="{{ $video->artist }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Year *</label>
                    <input type="number" name="year" class="form-control" value="{{ $video->year }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Current Thumbnail</label><br>
                    <img src="{{ asset('storage/'.$video->thumbnail) }}" width="200" class="mb-2">
                    <input type="file" name="thumbnail" class="form-control" accept="image/*">
                    <small class="text-muted">Leave empty to keep current thumbnail</small>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">YouTube Link *</label>
                    <input type="url" name="youtube_link" class="form-control" value="{{ $video->youtube_link }}" required>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ $video->description }}</textarea>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-warning">Update Video</button>
                <a href="{{ route('admin.video.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection