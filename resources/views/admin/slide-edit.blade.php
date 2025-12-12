@extends('layouts.admin')

@section('title', 'Edit Slide')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/admin-unified.css') }}">
@endpush

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Edit Slide</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><a href="{{ route('admin.slides', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Slider</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><div class="text-tiny">Edit</div></li>
            </ul>
        </div>

        <div class="form-card">
            <h4 class="form-card-title">Slide Details</h4>
            <form method="POST" action="{{ route('admin.slide.update', ['locale' => app()->getLocale()]) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{ $slide->id }}">
                <div class="row">
                    <div class="col-md-6">
                        <!-- Title - Bilingual -->
                        <div class="mb-3">
                            <label class="form-label">Title <span class="text-danger">*</span></label>
                            <ul class="nav nav-tabs nav-tabs-sm mb-2" role="tablist">
                                <li class="nav-item"><button class="nav-link active small" data-bs-toggle="tab" data-bs-target="#title-en" type="button">EN</button></li>
                                <li class="nav-item"><button class="nav-link small" data-bs-toggle="tab" data-bs-target="#title-ar" type="button">AR</button></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="title-en"><input type="text" class="form-control" name="title_en" value="{{ old('title_en', $slide->title_en) }}" required></div>
                                <div class="tab-pane fade" id="title-ar"><input type="text" class="form-control" dir="rtl" name="title_ar" value="{{ old('title_ar', $slide->title_ar) }}"></div>
                            </div>
                        </div>

                        <!-- Subtitle - Bilingual -->
                        <div class="mb-3">
                            <label class="form-label">Subtitle <span class="text-danger">*</span></label>
                            <ul class="nav nav-tabs nav-tabs-sm mb-2" role="tablist">
                                <li class="nav-item"><button class="nav-link active small" data-bs-toggle="tab" data-bs-target="#subtitle-en" type="button">EN</button></li>
                                <li class="nav-item"><button class="nav-link small" data-bs-toggle="tab" data-bs-target="#subtitle-ar" type="button">AR</button></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="subtitle-en"><input type="text" class="form-control" name="subtitle_en" value="{{ old('subtitle_en', $slide->subtitle_en) }}" required></div>
                                <div class="tab-pane fade" id="subtitle-ar"><input type="text" class="form-control" dir="rtl" name="subtitle_ar" value="{{ old('subtitle_ar', $slide->subtitle_ar) }}"></div>
                            </div>
                        </div>

                        <!-- Tagline - Bilingual -->
                        <div class="mb-3">
                            <label class="form-label">Tagline</label>
                            <ul class="nav nav-tabs nav-tabs-sm mb-2" role="tablist">
                                <li class="nav-item"><button class="nav-link active small" data-bs-toggle="tab" data-bs-target="#tagline-en" type="button">EN</button></li>
                                <li class="nav-item"><button class="nav-link small" data-bs-toggle="tab" data-bs-target="#tagline-ar" type="button">AR</button></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="tagline-en"><input type="text" class="form-control" name="tagline_en" value="{{ old('tagline_en', $slide->tagline_en) }}"></div>
                                <div class="tab-pane fade" id="tagline-ar"><input type="text" class="form-control" dir="rtl" name="tagline_ar" value="{{ old('tagline_ar', $slide->tagline_ar) }}"></div>
                            </div>
                        </div>

                        <div class="mb-3"><label for="link" class="form-label">Button Link <span class="text-danger">*</span></label><input type="text" class="form-control" id="link" name="link" value="{{ old('link', $slide->link) }}" required></div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="1" {{ old('status', $slide->status) == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', $slide->status) == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Slide Image</label>
                        <div class="upload-preview" id="image_preview">
                            <img src="{{ asset('uploads/slides/' . $slide->image) }}" alt="Current slide image">
                        </div>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <div class="form-text">Upload a new image to replace the current one.</div>
                        @error('image')<div class="text-danger mt-1 small">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="d-flex justify-content-end border-top pt-4 mt-3">
                    <a href="{{ route('admin.slides', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn primary-submit-btn"><i class="fas fa-save me-1"></i> Update Slide</button>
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
    $('#image').on('change', function(event) {
        const previewContainer = $('#image_preview');
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (e) => previewContainer.html($('<img>').attr('src', e.target.result));
            reader.readAsDataURL(file);
        }
    });
});
</script>
@endpush
