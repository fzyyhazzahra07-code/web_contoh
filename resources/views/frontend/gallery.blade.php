@extends('layouts.app')

@section('title', 'Gallery - Fauziyyah Azzahra')

@section('content')
<section class="page-header">
    <div class="container">
        <h1>Gallery</h1>
        <p class="text-white-50">Moments captured through the lens</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row">
            @forelse($galleries as $gallery)
            <div class="col-md-4 mb-4">
                <div class="gallery-card">
                    <img src="{{ asset('storage/' . $gallery->image) }}" class="w-100" style="height: 300px; object-fit: cover; cursor: pointer;" alt="{{ $gallery->title }}" onclick="openModal(this.src)">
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
    </div>
</section>

<!-- Modal for image preview -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark">
            <div class="modal-header border-0">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" class="img-fluid" style="max-height: 80vh;">
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openModal(imageSrc) {
        document.getElementById('modalImage').src = imageSrc;
        var myModal = new bootstrap.Modal(document.getElementById('imageModal'));
        myModal.show();
    }
</script>
@endpush
@endsection