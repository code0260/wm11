@extends('layouts.admin')

@section('title', 'CTA Section Settings')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/admin-unified.css') }}">
<style>
/* Form Sections */
.form-section {
    background: var(--surface-secondary);
    border-radius: var(--border-radius);
    padding: var(--spacing-lg);
    border: 1px solid var(--border-color);
    margin-bottom: var(--spacing-lg);
}
.section-header {
    border-bottom: 2px solid var(--border-color);
    padding-bottom: var(--spacing-sm);
    margin-bottom: var(--spacing-md);
}
.section-title {
    color: var(--text-dark);
    font-weight: 600;
    font-size: 1.1rem;
    margin-bottom: 0.25rem;
}
.section-title i {
    color: var(--brand-red);
    margin-right: 0.5rem;
}

/* Form Card Title Override */
.form-card-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
}
.form-card-title i {
    color: var(--brand-red);
    margin-right: 0.5rem;
}

/* Navigation Pills (Language Tabs) - Match nav-tabs style */
.nav-pills-sm {
    border-bottom: 1px solid var(--border-color);
    margin-bottom: var(--spacing-sm);
}
.nav-pills-sm .nav-link {
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
    border-radius: var(--border-radius-sm) var(--border-radius-sm) 0 0;
    font-weight: 500;
    color: var(--text-light);
    background-color: transparent;
    border: none;
    margin-right: 0.25rem;
    transition: all 0.2s ease;
}
.nav-pills-sm .nav-link:hover {
    color: var(--brand-red);
    background-color: var(--brand-red-light);
    border: none;
}
.nav-pills-sm .nav-link.active {
    color: #ffffff;
    background-color: var(--brand-red);
    border: none;
    font-weight: 600;
}
.nav-pills-sm .nav-link.active:hover {
    background-color: var(--brand-red-dark);
    color: #ffffff;
}

/* Input Groups */
.input-group-text {
    background-color: var(--surface-secondary);
    border: 1px solid var(--border-color);
    color: var(--text-light);
}
.input-group .form-control:focus + .input-group-text,
.input-group .form-control:focus ~ .input-group-text {
    border-color: var(--brand-red);
}

/* Form Controls Large */
.form-control-lg {
    padding: 0.875rem 1.125rem;
    font-size: 1.05rem;
}

/* Reset Button */
.btn-outline-danger {
    border-color: var(--brand-red);
    color: var(--brand-red);
    font-weight: 500;
    padding: 0.5rem 1.25rem;
    border-radius: var(--border-radius-sm);
    transition: all 0.2s ease;
}
.btn-outline-danger:hover {
    background-color: var(--brand-red);
    border-color: var(--brand-red);
    color: #fff;
}

/* Cancel Button */
.btn-light {
    background-color: var(--surface-bg);
    border-color: var(--border-color);
    color: var(--text-medium);
    font-weight: 500;
    padding: 0.5rem 1.2rem;
    border-radius: var(--border-radius-sm);
    transition: all 0.2s ease;
}
.btn-light:hover {
    background-color: var(--surface-secondary);
    border-color: var(--border-color);
    color: var(--text-dark);
}

/* Upload Preview */
.upload-preview {
    border: 2px dashed var(--border-color) !important;
    border-radius: var(--border-radius-sm) !important;
    background: var(--surface-secondary) !important;
    transition: all 0.2s ease;
}
.upload-preview:hover {
    border-color: var(--brand-red) !important;
}

/* Alert Info */
.alert-info {
    background-color: #eff6ff;
    color: #1e40af;
    border-left: 4px solid #3b82f6;
}

/* Icon Box */
.icon-box {
    background-color: var(--brand-red-light) !important;
    border-radius: var(--border-radius-sm);
}
.icon-box i {
    color: var(--brand-red) !important;
}

/* Page Header Enhancement */
.page-header {
    border-bottom: 2px solid var(--border-color);
    padding-bottom: var(--spacing-lg);
    margin-bottom: var(--spacing-xl);
}
.page-header h3 {
    font-size: 1.75rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
}

/* HR */
hr {
    border-color: var(--border-color);
    opacity: 0.5;
}
</style>
@endpush

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="page-header d-flex justify-content-between align-items-center">
            <div>
                <h3>Call to Action (CTA) Settings</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10 mb-0">
                    <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><a href="{{ route('admin.home-settings.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Home Settings</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><div class="text-tiny">CTA Section</div></li>
                </ul>
            </div>
        </div>

        @if(Session::has('status'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ Session::get('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(Session::has('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ Session::get('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="form-card">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <div>
                    <h4 class="form-card-title mb-1">
                        <i class="fas fa-bullhorn"></i> Call to Action (CTA) Section
                    </h4>
                    <small class="text-muted">Configure the call-to-action section at the bottom of the homepage</small>
                </div>
                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#resetConfirmModal">
                    <i class="fas fa-undo me-1"></i> Reset to Default
                </button>
            </div>
            <form action="{{ route('admin.home-settings.cta.update', ['locale' => app()->getLocale()]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Background Image Section -->
                <div class="form-section mb-4">
                    <div class="section-header mb-3">
                        <h6 class="section-title mb-1">
                            <i class="fas fa-image"></i> Background Image
                        </h6>
                        <small class="text-muted">Upload a background image for the CTA section</small>
                    </div>
                    <div class="row">
                        <div class="col-md-8">
                            <label for="background_image" class="form-label fw-semibold">Background Image</label>
                            <div class="upload-preview mb-3" id="image_preview" style="min-height: 250px; border: 2px dashed #dee2e6; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: #f8f9fa; overflow: hidden;">
                                @if($cta && $cta->background_image)
                                    <img src="{{ asset('storage/' . $cta->background_image) }}" alt="Current Background" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                @else
                                    <div class="text-center text-muted">
                                        <i class="fas fa-image fa-4x mb-3"></i>
                                        <p class="mb-0">Default background image</p>
                                    </div>
                                @endif
                            </div>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-upload text-muted"></i>
                                </span>
                                <input type="file" class="form-control @error('background_image') is-invalid @enderror" id="background_image" name="background_image" accept="image/*">
                                @error('background_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="alert alert-info mt-3 mb-0">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Recommended:</strong> 1200x500px resolution, JPG or WebP format, max 5MB file size
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Title Section -->
                <div class="form-section mb-4">
                    <div class="section-header mb-3">
                        <h6 class="section-title mb-1">
                            <i class="fas fa-heading"></i> CTA Title
                        </h6>
                        <small class="text-muted">Enter the main title in both languages</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Title (English) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" id="title_en" name="title_en" value="{{ old('title_en', $cta->title_en ?? '') }}" placeholder="e.g., Ready to Get Started?" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Title (Arabic) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" id="title_ar" name="title_ar" dir="rtl" value="{{ old('title_ar', $cta->title_ar ?? '') }}" placeholder="مثال: هل أنت مستعد للبدء؟" required>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Subtitle Section -->
                <div class="form-section mb-4">
                    <div class="section-header mb-3">
                        <h6 class="section-title mb-1">
                            <i class="fas fa-align-left"></i> CTA Subtitle
                        </h6>
                        <small class="text-muted">Enter a compelling subtitle or description</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Subtitle (English) <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="subtitle_en" name="subtitle_en" rows="3" placeholder="Enter a compelling subtitle..." required>{{ old('subtitle_en', $cta->subtitle_en ?? '') }}</textarea>
                            <small class="text-muted">Recommended: 50-150 characters</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Subtitle (Arabic) <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="subtitle_ar" name="subtitle_ar" rows="3" dir="rtl" placeholder="أدخل عنواناً فرعياً جذاباً..." required>{{ old('subtitle_ar', $cta->subtitle_ar ?? '') }}</textarea>
                            <small class="text-muted">مُوصى به: 50-150 حرف</small>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Button Section -->
                <div class="form-section mb-4">
                    <div class="section-header mb-3">
                        <h6 class="section-title mb-1">
                            <i class="fas fa-mouse-pointer"></i> Button Settings
                        </h6>
                        <small class="text-muted">Configure the CTA button text and link</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Button Text (English) <span class="text-danger">*</span></label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-hand-pointer text-muted"></i>
                                </span>
                                <input type="text" class="form-control form-control-lg" id="button_text_en" name="button_text_en" value="{{ old('button_text_en', $cta->button_text_en ?? '') }}" placeholder="e.g., Contact Us Now" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Button Text (Arabic) <span class="text-danger">*</span></label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-hand-pointer text-muted"></i>
                                </span>
                                <input type="text" class="form-control form-control-lg" id="button_text_ar" name="button_text_ar" dir="rtl" value="{{ old('button_text_ar', $cta->button_text_ar ?? '') }}" placeholder="مثال: اتصل بنا الآن" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="button_link" class="form-label fw-semibold">Button Link <span class="text-danger">*</span></label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-link text-muted"></i>
                                </span>
                                <input type="text" class="form-control form-control-lg" id="button_link" name="button_link" value="{{ old('button_link', $cta->button_link ?? route('home.contact', ['locale' => app()->getLocale()])) }}" placeholder="/contact or #section-id" required>
                            </div>
                            <small class="text-muted d-block mt-2">
                                <i class="fas fa-info-circle me-1"></i> Use relative URL (e.g., /contact) or section anchor (e.g., #contact)
                            </small>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center border-top pt-4 mt-4">
                    <a href="{{ route('admin.home-settings.index', ['locale' => app()->getLocale()]) }}" class="btn btn-light">
                        <i class="fas fa-times me-1"></i> Cancel
                    </a>
                    <button type="submit" class="btn primary-submit-btn">
                        <i class="fas fa-save me-1"></i> Save Changes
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
    $('#background_image').on('change', function(event) {
        const previewContainer = $('#image_preview');
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (e) => previewContainer.html($('<img>').attr('src', e.target.result));
            reader.readAsDataURL(file);
        } else {
            @if($cta && $cta->background_image)
                previewContainer.html($('<img>').attr('src', '{{ asset("storage/" . $cta->background_image) }}'));
            @else
                previewContainer.html($('<img>').attr('src', '{{ asset("assets/images/cta-business.jpg") }}'));
            @endif
        }
    });
});
</script>

<!-- Reset Confirmation Modal -->
<div class="modal fade confirm-modal" id="resetConfirmModal" tabindex="-1" aria-labelledby="resetConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="resetConfirmModalLabel">
                    <i class="fas fa-exclamation-triangle"></i> Confirm Reset
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <i class="fas fa-question-circle"></i>
                Are you sure you want to reset CTA settings to defaults? This will delete all custom content and images.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Cancel
                </button>
                <form action="{{ route('admin.home-settings.cta.reset', ['locale' => app()->getLocale()]) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-confirm">
                        <i class="fas fa-check me-1"></i> Confirm Reset
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endpush

