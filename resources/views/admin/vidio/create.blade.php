@extends('layouts.admin')

@section('title', 'Add New Video')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Add New Video</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.video.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Artist</label>
                    <input type="text" name="artist" class="form-control" placeholder="Fauziyyah Azzahra">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Year *</label>
                    <input type="number" name="year" class="form-control" value="{{ date('Y') }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Thumbnail *</label>
                    <input type="file" name="thumbnail" class="form-control" accept="image/*" required>
                    <small class="text-muted">Recommended: 1280x720 pixels (16:9)</small>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">YouTube Link *</label>
                    <input type="url" name="youtube_link" class="form-control" placeholder="https://www.youtube.com/watch?v=..." required>
                    <small class="text-muted">Example: https://www.youtube.com/watch?v=XXXXXXXXXXX</small>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Save Video</button>
                <a href="{{ route('admin.video.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection