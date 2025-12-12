@extends('layouts.admin')

@section('title', 'Login Page Settings')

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
    min-height: 400px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
}
.upload-preview:hover {
    border-color: var(--brand-red) !important;
}
.upload-preview img {
    max-width: 100%;
    max-height: 100%;
    object-fit: cover;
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
                <h3>Login Page Settings</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10 mb-0">
                    <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><div class="text-tiny">Login Page Settings</div></li>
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
                        <i class="fas fa-sign-in-alt"></i> Login Page Background Image
                    </h4>
                    <small class="text-muted">Configure the background image for the login page</small>
                </div>
                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#resetConfirmModal">
                    <i class="fas fa-undo me-1"></i> Reset to Default
                </button>
            </div>
            <form action="{{ route('admin.login-settings.update', ['locale' => app()->getLocale()]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Background Image Section -->
                <div class="form-section mb-4">
                    <div class="section-header mb-3">
                        <h6 class="section-title mb-1">
                            <i class="fas fa-image"></i> Background Image
                        </h6>
                        <small class="text-muted">Upload a high-quality background image for the login page</small>
                    </div>
                    <div class="row">
                        <div class="col-md-8">
                            <label for="background_image" class="form-label fw-semibold">Background Image</label>
                            <div class="upload-preview mb-3" id="image_preview">
                                @php
                                    $defaultImageUrl = asset('assets/images/backgrounds/brand-bg.jpg');
                                    $currentImageUrl = null;
                                    if (isset($login) && $login && !empty($login->background_image)) {
                                        $path = ltrim($login->background_image, '/');
                                        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
                                            $currentImageUrl = asset('storage/' . $path) . '?v=' . time();
                                        }
                                    }
                                @endphp

                                @if($currentImageUrl)
                                    <img src="{{ $currentImageUrl }}" alt="Current Background" id="currentLoginImage" style="max-width: 100%; max-height: 100%; object-fit: cover;" onerror="this.onerror=null; this.src='{{ $defaultImageUrl }}';">
                                    <div class="position-absolute top-0 end-0 m-2">
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i> Image Loaded
                                        </span>
                                    </div>
                                @else
                                    <img src="{{ $defaultImageUrl }}" alt="Default Background" style="max-width: 100%; max-height: 100%; object-fit: cover;">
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
                                <strong>Recommended:</strong> 1920x1080px resolution, JPG or WebP format, max 5MB file size. The image will be displayed on the left side of the login page with a dark red overlay.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center border-top pt-4 mt-4">
                    <a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}" class="btn btn-light">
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
        $defaultImageUrl = asset('assets/images/backgrounds/brand-bg.jpg');
        $currentImageUrl = null;
        if (isset($login) && $login && !empty($login->background_image)) {
            $path = ltrim($login->background_image, '/');
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
                $currentImageUrl = asset('storage/' . $path) . '?v=' . time();
            }
        }
    @endphp
    const defaultImageUrl = '{{ $defaultImageUrl }}';
    const currentImageUrl = @if($currentImageUrl) '{{ $currentImageUrl }}' @else null @endif;
    
    // Function to display the current/default image
    function displayCurrentImage() {
        if (currentImageUrl) {
            previewContainer.html(
                $('<div>').css('position', 'relative').append(
                    $('<img>')
                        .attr('src', currentImageUrl)
                        .attr('alt', 'Current Background')
                        .css({
                            'max-width': '100%',
                            'max-height': '100%',
                            'object-fit': 'cover'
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
                            'object-fit': 'cover'
                        })
                ).append(
                    $('<div>').addClass('position-absolute top-0 end-0 m-2').append(
                        $('<span>').addClass('badge bg-secondary').html('<i class="fas fa-info-circle me-1"></i> Default Image')
                    )
                )
            );
        }
    }

    displayCurrentImage(); // Call on page load

    $('#background_image').on('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            // Validate file size (5MB max)
            if (file.size > 5 * 1024 * 1024) {
                alert('File size exceeds 5MB limit. Please choose a smaller image.');
                $(this).val('');
                displayCurrentImage(); // Revert to current/default image
                return;
            }
            
            // Validate file type
            const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
            if (!validTypes.includes(file.type)) {
                alert('Invalid file type. Please upload JPG, PNG, or WebP image.');
                $(this).val('');
                displayCurrentImage(); // Revert to current/default image
                return;
            }
            
            // Show preview with loading indicator
            previewContainer.html('<div class="text-center p-4"><div class="spinner-border text-danger mb-2" role="status" style="color: var(--brand-red);"><span class="visually-hidden">Loading...</span></div><p class="mb-0 small">Loading preview...</p></div>');
            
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
                                'object-fit': 'cover'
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
                displayCurrentImage(); // Revert to current/default image
            };
            reader.readAsDataURL(file);
        } else {
            displayCurrentImage(); // Revert to current/default image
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
                Are you sure you want to reset login page settings to defaults? This will delete the custom background image.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Cancel
                </button>
                <form action="{{ route('admin.login-settings.reset', ['locale' => app()->getLocale()]) }}" method="POST" class="d-inline">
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

