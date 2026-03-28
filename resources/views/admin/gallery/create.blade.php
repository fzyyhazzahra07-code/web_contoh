@extends('layouts.admin')

@section('title', 'Add Gallery Image')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Add New Gallery Image</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Image *</label>
                <input type="file" name="image" class="form-control" accept="image/*" required>
                <small class="text-muted">Recommended: 1200x800 pixels</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Title (Optional)</label>
                <input type="text" name="title" class="form-control" placeholder="Image description">
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Upload Image</button>
                <a href="{{ route('gallery.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection