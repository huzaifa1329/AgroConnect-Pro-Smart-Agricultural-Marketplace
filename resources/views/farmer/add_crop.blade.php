@extends('layouts.sidebar')
@section('title','Add Crop')

@section('styles')
<style>
 .form-card {
     border: none;
     border-radius: 16px;
     box-shadow: 0 4px 24px rgba(0, 0, 0, 0.04);
     border-top: 4px solid var(--green);
     transition: transform 0.2s ease, box-shadow 0.2s ease;
 }
 .form-card:hover {
     box-shadow: 0 6px 30px rgba(0, 0, 0, 0.07);
 }
 .form-label {
     font-size: 0.9rem;
     color: #495057;
 }
 .upload-box {
     border-style: dashed !important;
     border-width: 2px !important;
     border-color: #ced4da !important;
     position: relative;
     background: #fdfdfd;
     border-radius: 12px;
     transition: all 0.2s ease;
 }
 .upload-box:hover {
     border-color: var(--green-light) !important;
     background: #f8faf9;
 }
 .upload-box.dragover {
     border-color: var(--green) !important;
     background: var(--green-pale) !important;
 }
 .form-control, .form-select, .input-group-text {
     border-radius: 8px;
 }
</style>
@endsection

@section('sidebar-links')
<a href="{{ route('farmer.dashboard') }}"><i class="bi bi-speedometer2"></i>Dashboard</a>
<a href="{{ route('farmer.crops') }}"><i class="bi bi-flower2"></i>My Crops</a>
<a href="{{ route('farmer.crops.create') }}" class="active"><i class="bi bi-plus-circle"></i>Add Crop</a>
<a href="{{ route('farmer.orders') }}"><i class="bi bi-receipt"></i>Orders</a>
@endsection

@section('content')
<div class="topbar">
    <h5 class="mb-0 fw-bold">Add New Crop</h5>
    <a href="{{ route('farmer.crops') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="content-area">
    <div class="card p-4 form-card" style="max-width:680px">
        <form method="POST" action="{{ route('farmer.crops.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="row g-3 mb-3">
                <div class="col-sm-8">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-tag-fill me-1" style="color: var(--green);"></i>Crop Name <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. Premium Basmati Rice" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-geo-alt-fill me-1" style="color: var(--green);"></i>Delivery Zone
                    </label>
                    <select name="zone_id" class="form-select">
                        <option value="">No zone</option>
                        @foreach($zones as $z)
                            <option value="{{ $z->id }}" {{ old('zone_id')==$z->id?'selected':'' }}>{{ $z->name }} — {{ $z->city }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="bi bi-card-text-fill me-1" style="color: var(--green);"></i>Description
                </label>
                <textarea name="description" class="form-control" rows="3" placeholder="Describe the quality, growing method, and organic features of your crop...">{{ old('description') }}</textarea>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-cash-stack me-1" style="color: var(--green);"></i>Price (per kg) <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted fw-medium">PKR</span>
                        <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" min="1" step="0.01" value="{{ old('price') }}" placeholder="0.00" required>
                    </div>
                    @error('price')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-layers-fill me-1" style="color: var(--green);"></i>Quantity <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror" min="1" value="{{ old('quantity') }}" placeholder="0" required>
                        <span class="input-group-text bg-light text-muted fw-medium">kg</span>
                    </div>
                    @error('quantity')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-calendar-check-fill me-1" style="color: var(--green);"></i>Harvest Date
                    </label>
                    <input type="date" name="harvest_date" class="form-control" value="{{ old('harvest_date') }}">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">
                    <i class="bi bi-image-fill me-1" style="color: var(--green);"></i>Crop Image
                </label>
                
                <div class="upload-box text-center p-4 border border-dashed rounded-3 bg-light" id="uploadBox" style="cursor: pointer;">
                    <input type="file" name="image" id="imgInput" class="d-none @error('image') is-invalid @enderror" accept="image/*">
                    
                    <div class="upload-placeholder">
                        <i class="bi bi-cloud-arrow-up text-muted" style="font-size: 2.5rem; color: var(--green) !important;"></i>
                        <p class="mb-1 fw-semibold text-secondary">Click to upload crop image</p>
                        <small class="text-muted d-block">Max 2MB — JPG, PNG, WEBP</small>
                    </div>
                    
                    <div class="preview-wrapper" style="display: none;">
                        <img id="preview" src="" class="img-thumbnail mb-2" style="max-height: 140px; object-fit: cover; border-radius: 8px;">
                        <div>
                            <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" id="removeImgBtn">
                                <i class="bi bi-trash me-1"></i>Remove Image
                            </button>
                        </div>
                    </div>
                </div>
                @error('image')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex gap-2 pt-3 border-top">
                <button type="submit" class="btn btn-green px-4 py-2 fw-semibold">
                    <i class="bi bi-plus-circle me-2"></i>Publish Crop
                </button>
                <a href="{{ route('farmer.crops') }}" class="btn btn-outline-secondary px-4 py-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const imgInput = document.getElementById('imgInput');
    const preview = document.getElementById('preview');
    const previewWrapper = document.querySelector('.preview-wrapper');
    const uploadPlaceholder = document.querySelector('.upload-placeholder');
    const removeImgBtn = document.getElementById('removeImgBtn');
    const uploadBox = document.getElementById('uploadBox');

    uploadBox.addEventListener('click', function(e) {
        if (e.target.closest('#removeImgBtn')) {
            return;
        }
        imgInput.click();
    });

    imgInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                previewWrapper.style.display = 'block';
                uploadPlaceholder.style.display = 'none';
            }
            reader.readAsDataURL(this.files[0]);
        }
    });

    removeImgBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        imgInput.value = '';
        preview.src = '';
        previewWrapper.style.display = 'none';
        uploadPlaceholder.style.display = 'block';
    });

    // Drag and drop styles
    ['dragenter', 'dragover'].forEach(eventName => {
        uploadBox.addEventListener(eventName, (e) => {
            e.preventDefault();
            uploadBox.classList.add('dragover');
        }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        uploadBox.addEventListener(eventName, (e) => {
            e.preventDefault();
            uploadBox.classList.remove('dragover');
        }, false);
    });
});
</script>
@endsection
