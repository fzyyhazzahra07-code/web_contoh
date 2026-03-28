@extends('layouts.admin')

@section('title', 'Video Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Video List</h5>
        <a href="{{ route('admin.video.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Add New Video
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th width="50">ID</th>
                        <th width="100">Thumbnail</th>
                        <th>Title</th>
                        <th>Artist</th>
                        <th width="100">Year</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($videos as $video)
                    <tr>
                        <td>{{ $video->id }}</td>
                        <td>
                            <img src="{{ asset('storage/'.$video->thumbnail) }}" width="80" height="60" style="object-fit: cover;">
                        </td>
                        <td>{{ $video->title }}</td>
                        <td>{{ $video->artist ?? '-' }}</td>
                        <td>{{ $video->year }}</td>
                        <td>
                            <a href="{{ route('admin.video.edit', $video->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('admin.video.destroy', $video->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this video?')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <i class="fas fa-video fa-3x text-muted mb-3 d-block"></i>
                            No videos found. Click "Add New Video" to create one.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection