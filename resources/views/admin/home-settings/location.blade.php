@extends('layouts.admin')

@section('title', 'Location Settings')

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
                <h3>Location Settings</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10 mb-0">
                    <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><a href="{{ route('admin.home-settings.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Home Settings</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><div class="text-tiny">Location</div></li>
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
                        <i class="fas fa-map-marker-alt"></i> Location & Contact Information
                    </h4>
                    <small class="text-muted">Configure the location section with address, contact details, and map coordinates</small>
                </div>
                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#resetConfirmModal">
                    <i class="fas fa-undo me-1"></i> Reset to Default
                </button>
            </div>
            <form action="{{ route('admin.home-settings.location.update', ['locale' => app()->getLocale()]) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Address Section -->
                <div class="form-section mb-4">
                    <div class="section-header mb-3">
                        <h6 class="section-title mb-1">
                            <i class="fas fa-map-marked-alt"></i> Address Information
                        </h6>
                        <small class="text-muted">Enter the physical address in both languages</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Address (English) <span class="text-danger">*</span></label>
                            <textarea class="form-control form-control-lg" id="address_en" name="address_en" rows="4" placeholder="Enter full address in English..." required>{{ old('address_en', $location->address_en ?? '') }}</textarea>
                            <small class="text-muted">Include street, district, city, and postal code</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Address (Arabic) <span class="text-danger">*</span></label>
                            <textarea class="form-control form-control-lg" id="address_ar" name="address_ar" rows="4" dir="rtl" placeholder="أدخل العنوان الكامل بالعربية..." required>{{ old('address_ar', $location->address_ar ?? '') }}</textarea>
                            <small class="text-muted">يُفضل تضمين الشارع، الحي، المدينة، والرمز البريدي</small>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Contact Information Section -->
                <div class="form-section mb-4">
                    <div class="section-header mb-3">
                        <h6 class="section-title mb-1">
                            <i class="fas fa-phone"></i> Contact Information
                        </h6>
                        <small class="text-muted">Enter phone number and email address</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-phone text-muted"></i>
                                </span>
                                <input type="text" class="form-control form-control-lg" id="phone" name="phone" value="{{ old('phone', $location->phone ?? '+966 59 998 3855') }}" placeholder="+966 59 998 3855" required>
                            </div>
                            <small class="text-muted">Include country code (e.g., +966)</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-envelope text-muted"></i>
                                </span>
                                <input type="email" class="form-control form-control-lg" id="email" name="email" value="{{ old('email', $location->email ?? 'INFO@WMELEVATORS.COM') }}" placeholder="info@example.com" required>
                            </div>
                            <small class="text-muted">Official business email address</small>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Map Coordinates Section -->
                <div class="form-section mb-4">
                    <div class="section-header mb-3">
                        <h6 class="section-title mb-1">
                            <i class="fas fa-map"></i> Map Coordinates
                        </h6>
                        <small class="text-muted">Set the latitude and longitude for Google Maps</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="map_latitude" class="form-label fw-semibold">Latitude</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-globe text-muted"></i>
                                </span>
                                <input type="number" step="any" class="form-control form-control-lg" id="map_latitude" name="map_latitude" value="{{ old('map_latitude', $location->map_latitude ?? '24.7438695') }}" placeholder="24.7438695">
                            </div>
                            <small class="text-muted">Get coordinates from <a href="https://www.google.com/maps" target="_blank">Google Maps</a></small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="map_longitude" class="form-label fw-semibold">Longitude</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-globe text-muted"></i>
                                </span>
                                <input type="number" step="any" class="form-control form-control-lg" id="map_longitude" name="map_longitude" value="{{ old('map_longitude', $location->map_longitude ?? '46.7765479') }}" placeholder="46.7765479">
                            </div>
                            <small class="text-muted">Right-click on Google Maps → "What's here?" to get coordinates</small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="google_maps_link" class="form-label fw-semibold">Google Maps Link <small class="text-muted">(Optional)</small></label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-external-link-alt text-muted"></i>
                                </span>
                                <textarea class="form-control" id="google_maps_link" name="google_maps_link" rows="2" placeholder="https://maps.google.com/...">{{ old('google_maps_link', $location->google_maps_link ?? '') }}</textarea>
                            </div>
                            <small class="text-muted">Full Google Maps URL for "Get Directions" link</small>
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
                Are you sure you want to reset location settings to defaults? This will delete all custom location information.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Cancel
                </button>
                <form action="{{ route('admin.home-settings.location.reset', ['locale' => app()->getLocale()]) }}" method="POST" class="d-inline">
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

@endsection

