@extends('layouts.admin')

@section('title', 'Hero Section Settings')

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
                <h3>Hero Section Settings</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10 mb-0">
                    <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><a href="{{ route('admin.home-settings.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Home Settings</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><div class="text-tiny">Hero Section</div></li>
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
                        <i class="fas fa-image"></i> Hero Section Settings
                    </h4>
                    <small class="text-muted">Configure the main hero section of your homepage</small>
                </div>
                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#resetConfirmModal">
                    <i class="fas fa-undo me-1"></i> Reset to Default
                </button>
            </div>
            <form action="{{ route('admin.home-settings.hero.update', ['locale' => app()->getLocale()]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Background Image Section -->
                <div class="form-section mb-4">
                    <div class="section-header mb-3">
                        <h6 class="section-title mb-1">
                            <i class="fas fa-image"></i> Background Image
                        </h6>
                        <small class="text-muted">Upload a high-quality background image for the hero section</small>
                    </div>
                    <div class="row">
                        <div class="col-md-8">
                            <label for="background_image" class="form-label fw-semibold">Background Image</label>
                            <div class="upload-preview mb-3" id="image_preview" style="min-height: 300px; border: 2px dashed #dee2e6; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: #f8f9fa; overflow: hidden; position: relative;">
                                @php
                                    $defaultImageUrl = asset('assets/images/hero-background-riyadh.webp');
                                    $currentImageUrl = null;
                                    if (isset($hero) && $hero && !empty($hero->background_image)) {
                                        $path = ltrim($hero->background_image, '/');
                                        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
                                            $currentImageUrl = asset('storage/' . $path) . '?v=' . time();
                                        }
                                    }
                                @endphp

                                @if($currentImageUrl)
                                    <img src="{{ $currentImageUrl }}" alt="Current Background" id="currentHeroImage" style="max-width: 100%; max-height: 100%; object-fit: contain;" onerror="this.onerror=null; this.src='{{ $defaultImageUrl }}';">
                                    <div class="position-absolute top-0 end-0 m-2">
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i> Image Loaded
                                        </span>
                                    </div>
                                @else
                                    <img src="{{ $defaultImageUrl }}" alt="Default Background" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                    <div class="position-absolute top-0 end-0 m-2">
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-info-circle me-1"></i> Default Image
                                        </span>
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
                                <strong>Recommended:</strong> 1920x960px resolution, JPG or WebP format, max 5MB file size
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Slogan Section -->
                <div class="form-section mb-4">
                    <div class="section-header mb-3">
                        <h6 class="section-title mb-1">
                            <i class="fas fa-quote-left"></i> Hero Slogans
                        </h6>
                        <small class="text-muted">Enter custom slogans or leave empty to use default translations</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Main Slogan</label>
                            <ul class="nav nav-pills nav-pills-sm mb-2" role="tablist">
                                <li class="nav-item">
                                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#slogan-en" type="button">
                                        <i class="fas fa-language me-1"></i> English
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#slogan-ar" type="button">
                                        <i class="fas fa-language me-1"></i> العربية
                                    </button>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="slogan-en">
                                    <input type="text" class="form-control form-control-lg" name="slogan_en" value="{{ old('slogan_en', isset($hero) && $hero ? $hero->slogan_en : '') }}" placeholder="Leave empty to use default translation">
                                </div>
                                <div class="tab-pane fade" id="slogan-ar">
                                    <input type="text" class="form-control form-control-lg" dir="rtl" name="slogan_ar" value="{{ old('slogan_ar', isset($hero) && $hero ? $hero->slogan_ar : '') }}" placeholder="اتركه فارغاً لاستخدام الترجمة الافتراضية">
                                </div>
                            </div>
                            <small class="text-muted d-block mt-2">
                                <i class="fas fa-lightbulb me-1"></i> Leave empty to use: "{{ __('main.home_hero_slogan') }}"
                            </small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Sub Slogan</label>
                            <ul class="nav nav-pills nav-pills-sm mb-2" role="tablist">
                                <li class="nav-item">
                                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#subslogan-en" type="button">
                                        <i class="fas fa-language me-1"></i> English
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#subslogan-ar" type="button">
                                        <i class="fas fa-language me-1"></i> العربية
                                    </button>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="subslogan-en">
                                    <input type="text" class="form-control form-control-lg" name="sub_slogan_en" value="{{ old('sub_slogan_en', isset($hero) && $hero ? $hero->sub_slogan_en : '') }}" placeholder="Leave empty to use default translation">
                                </div>
                                <div class="tab-pane fade" id="subslogan-ar">
                                    <input type="text" class="form-control form-control-lg" dir="rtl" name="sub_slogan_ar" value="{{ old('sub_slogan_ar', isset($hero) && $hero ? $hero->sub_slogan_ar : '') }}" placeholder="اتركه فارغاً لاستخدام الترجمة الافتراضية">
                                </div>
                            </div>
                            <small class="text-muted d-block mt-2">
                                <i class="fas fa-lightbulb me-1"></i> Leave empty to use: "{{ __('main.home_hero_sub_slogan') }}"
                            </small>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Button Section -->
                <div class="form-section mb-4">
                    <div class="section-header mb-3">
                        <h6 class="section-title mb-1">
                            <i class="fas fa-mouse-pointer"></i> Call to Action Button
                        </h6>
                        <small class="text-muted">Configure the main CTA button text and link</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Button Text</label>
                            <ul class="nav nav-pills nav-pills-sm mb-2" role="tablist">
                                <li class="nav-item">
                                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#buttontext-en" type="button">
                                        <i class="fas fa-language me-1"></i> English
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#buttontext-ar" type="button">
                                        <i class="fas fa-language me-1"></i> العربية
                                    </button>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="buttontext-en">
                                    <input type="text" class="form-control form-control-lg" name="button_text_en" value="{{ old('button_text_en', isset($hero) && $hero ? $hero->button_text_en : '') }}" placeholder="Leave empty to use default translation">
                                </div>
                                <div class="tab-pane fade" id="buttontext-ar">
                                    <input type="text" class="form-control form-control-lg" dir="rtl" name="button_text_ar" value="{{ old('button_text_ar', isset($hero) && $hero ? $hero->button_text_ar : '') }}" placeholder="اتركه فارغاً لاستخدام الترجمة الافتراضية">
                                </div>
                            </div>
                            <small class="text-muted d-block mt-2">
                                <i class="fas fa-lightbulb me-1"></i> Leave empty to use: "{{ __('main.home_hero_button') }}"
                            </small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="button_link" class="form-label fw-semibold">Button Link</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-link text-muted"></i>
                                </span>
                                <input type="text" class="form-control form-control-lg" id="button_link" name="button_link" value="{{ old('button_link', isset($hero) && $hero && $hero->button_link ? $hero->button_link : '#why-choose-us') }}" placeholder="#why-choose-us">
                            </div>
                            <small class="text-muted d-block mt-2">
                                <i class="fas fa-info-circle me-1"></i> Use #section-id for page sections or full URL for external links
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
    const previewContainer = $('#image_preview');
    @php
        $defaultImageUrl = asset('assets/images/hero-background-riyadh.webp');
        $currentImageUrl = null;
        if (isset($hero) && $hero && !empty($hero->background_image)) {
            $path = ltrim($hero->background_image, '/');
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
                $currentImageUrl = asset('storage/' . $path) . '?v=' . time();
            }
        }
    @endphp
    const defaultImageUrl = '{{ $defaultImageUrl }}';
    const currentImageUrl = @if($currentImageUrl) '{{ $currentImageUrl }}' @else null @endif;
    
    $('#background_image').on('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            // Validate file size (5MB max)
            if (file.size > 5 * 1024 * 1024) {
                alert('File size exceeds 5MB limit. Please choose a smaller image.');
                $(this).val('');
                return;
            }
            
            // Validate file type
            const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
            if (!validTypes.includes(file.type)) {
                alert('Invalid file type. Please upload JPG, PNG, or WebP image.');
                $(this).val('');
                return;
            }
            
            // Show preview with loading indicator
            previewContainer.html('<div class="text-center p-4"><div class="spinner-border text-danger mb-2" role="status" style="color: #D32F2F;"><span class="visually-hidden">Loading...</span></div><p class="mb-0 small">Loading preview...</p></div>');
            
            const reader = new FileReader();
            reader.onload = function(e) {
                previewContainer.html(
                    $('<div>').css('position', 'relative').append(
                        $('<img>')
                            .attr('src', e.target.result)
                            .attr('alt', 'Image Preview')
                            .css({
                                'max-width': '100%',
                                'max-height': '100%',
                                'object-fit': 'contain'
                            })
                    ).append(
                        $('<div>').addClass('position-absolute top-0 end-0 m-2').append(
                            $('<span>').addClass('badge bg-info').html('<i class="fas fa-eye me-1"></i> Preview')
                        )
                    )
                );
            };
            reader.onerror = function() {
                alert('Error reading file. Please try again.');
                resetPreview();
            };
            reader.readAsDataURL(file);
        } else {
            resetPreview();
        }
    });
    
    function resetPreview() {
        if (currentImageUrl) {
            previewContainer.html(
                $('<div>').css('position', 'relative').append(
                    $('<img>')
                        .attr('src', currentImageUrl)
                        .attr('alt', 'Current Background')
                        .css({
                            'max-width': '100%',
                            'max-height': '100%',
                            'object-fit': 'contain'
                        })
                ).append(
                    $('<div>').addClass('position-absolute top-0 end-0 m-2').append(
                        $('<span>').addClass('badge bg-success').html('<i class="fas fa-check-circle me-1"></i> Image Loaded')
                    )
                )
            );
        } else {
                previewContainer.html(
                    $('<div>').css('position', 'relative').append(
                        $('<img>')
                            .attr('src', defaultImageUrl)
                            .attr('alt', 'Default Background')
                            .css({
                                'max-width': '100%',
                                'max-height': '100%',
                                'object-fit': 'contain'
                            })
                    ).append(
                        $('<div>').addClass('position-absolute top-0 end-0 m-2').append(
                            $('<span>').addClass('badge bg-secondary').html('<i class="fas fa-info-circle me-1"></i> Default Image')
                        )
                    )
                );
        }
    }
        
        // Initialize preview on first load
        resetPreview();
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
                Are you sure you want to reset hero settings to defaults? This will delete all custom content and images.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Cancel
                </button>
                <form action="{{ route('admin.home-settings.hero.reset', ['locale' => app()->getLocale()]) }}" method="POST" class="d-inline">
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

