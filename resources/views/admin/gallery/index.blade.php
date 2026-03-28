@extends('layouts.admin')

@section('title', 'Gallery Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Gallery Images</h5>
        <a href="{{ route('gallery.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Add New Image
        </a>
    </div>
    <div class="card-body">
        <div class="row">
            @forelse($galleries as $gallery)
            <div class="col-md-3 mb-3">
                <div class="card">
                    <img src="{{ asset('storage/'.$gallery->image) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <div class="card-body p-2 text-center">
                        <p class="mb-2">{{ $gallery->title ?? 'Untitled' }}</p>
                        <form action="{{ route('gallery.destroy', $gallery->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this image?')">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-image fa-4x text-muted mb-3"></i>
                <h5>No Gallery Images</h5>
                <p>Click "Add New Image" to upload images</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection