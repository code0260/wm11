@extends('layouts.admin')

@section('title', 'Edit Application: ' . $category->name)

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/admin-unified.css') }}">
@endpush

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        {{-- Header --}}
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Edit Application</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><a href="{{ route('admin.categories', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Applications</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><div class="text-tiny">Edit: {{ $category->name }}</div></li>
            </ul>
        </div>

        {{-- Form Card --}}
        <div class="form-card">
            <h4 class="form-card-title"><i class="fas fa-building"></i> Application Information</h4>
            <form method="POST" action="{{ route('admin.category.update', ['locale' => app()->getLocale()]) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{ $category->id }}">

                <div class="row">
                    {{-- Left Column for Text Inputs --}}
                    <div class="col-md-6">
                        <!-- Application Name - Bilingual -->
                        <div class="mb-4">
                            <label class="form-label">Application Name <span class="text-danger">*</span></label>
                            <ul class="nav nav-tabs nav-tabs-sm mb-2" role="tablist">
                                <li class="nav-item"><button class="nav-link active small" data-bs-toggle="tab" data-bs-target="#cat-name-en" type="button">English</button></li>
                                <li class="nav-item"><button class="nav-link small" data-bs-toggle="tab" data-bs-target="#cat-name-ar" type="button">Arabic</button></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="cat-name-en">
                                    <input type="text" class="form-control" name="name_en" placeholder="e.g., Hospital Elevators" value="{{ old('name_en', $category->name_en) }}" required>
                                    @error('name_en')<div class="text-danger mt-1 small">{{ $message }}</div>@enderror
                                </div>
                                <div class="tab-pane fade" id="cat-name-ar">
                                    <input type="text" class="form-control" dir="rtl" name="name_ar" placeholder="مثال: مصاعد المستشفيات" value="{{ old('name_ar', $category->name_ar) }}">
                                    @error('name_ar')<div class="text-danger mt-1 small">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                        
                        <!-- URL Slug -->
                        <div class="mb-4">
                            <label for="slug" class="form-label">URL Slug <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="slug" name="slug" placeholder="auto-generated-from-name" value="{{ old('slug', $category->slug) }}" required>
                            @error('slug')<div class="text-danger mt-1 small">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    {{-- Right Column for Image Upload --}}
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label class="form-label">Application Image</label>
                            <div class="upload-preview" id="image_preview">
                                @if($category->image)
                                    <img src="{{ asset('uploads/categories/' . $category->image) }}" alt="Current image preview">
                                @else
                                    <i class="fas fa-image icon"></i>
                                @endif
                            </div>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <div class="form-text">Upload a new image to replace the current one.</div>
                            @error('image')<div class="text-danger mt-1 small">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                {{-- Form Actions --}}
                <div class="d-flex justify-content-end border-top pt-4 mt-3">
                    <a href="{{ route('admin.categories', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn primary-submit-btn">
                        <i class="fas fa-save me-1"></i> Update Application
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
$(document).ready(function() {
    // Function to generate a URL-friendly slug
    function stringToSlug(str) {
        return str.toLowerCase()
            .replace(/[^\w\s-]/g, '') // remove non-word chars
            .replace(/[\s_-]+/g, '-') // collapse whitespace and replace by -
            .replace(/^-+|-+$/g, ''); // remove leading/trailing dashes
    }

    // Auto-generate Slug from Name (English)
    $('input[name="name_en"]').on('keyup change', function() {
        $('#slug').val(stringToSlug($(this).val()));
    });

    // Image Preview
    $('#image').on('change', function(event) {
        const previewContainer = $('#image_preview');
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewContainer.html($('<img>').attr('src', e.target.result));
            }
            reader.readAsDataURL(file);
        }
        // No 'else' block needed, so if no file is chosen, the existing preview remains
    });
});
</script>
@endpush
