{{-- resources/views/admin/product-add.blade.php --}}

@extends('layouts.admin')

{{-- Page Title --}}
@section('title', 'Add New Elevator/Escalator Solution')

{{-- Custom Styles for this page --}}
@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
{{-- FilePond CSS --}}
<link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
<link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.css" rel="stylesheet">
<style>
    /* =================================================================
       Admin Form Design System
    ================================================================= */
    :root {
        --brand-red: #A52A2A;
        --brand-red-dark: #842222;
        --text-dark: #1f2937;
        --text-light: #6b7280;
        --surface-bg: #ffffff;
        --section-bg: #f9fafb;
        --border-color: #e5e7eb;
        --primary-accent-light: rgba(165, 42, 42, 0.1);
        --alert-danger-bg: #fef2f2;
        --alert-danger-text: #991b1b;
        --alert-danger-border: #fecaca;
    }

    /* Styles for the new error alert box */
    .validation-errors-alert {
        background-color: var(--alert-danger-bg);
        border: 1px solid var(--alert-danger-border);
        color: var(--alert-danger-text);
        border-radius: 0.5rem;
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
    }
    .validation-errors-alert .alert-heading {
        color: inherit;
        font-weight: 600;
        font-size: 1.1rem;
    }
    .validation-errors-alert ul {
        padding-left: 1.25rem;
        margin-top: 0.5rem;
        margin-bottom: 0;
    }

    /* Main layout and card styling */
    .form-section-card {
        background-color: var(--surface-bg);
        border: 1px solid var(--border-color);
        border-radius: 0.75rem;
        margin-bottom: 2rem;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    }
    .form-section-card .card-header {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--border-color);
        background-color: var(--section-bg);
    }
    .form-section-card .card-header h4 {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-dark);
        margin: 0;
    }
    .form-section-card .card-header h4 i {
        color: var(--brand-red);
        margin-right: 0.75rem;
    }
    .form-section-card .card-body {
        padding: 1.5rem;
    }

    /* Form elements styling */
    .form-label {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }
    .form-control, .form-select {
        border: 1px solid var(--border-color);
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--brand-red);
        box-shadow: 0 0 0 3px var(--primary-accent-light);
        background-color: var(--surface-bg);
    }
    .form-text {
        color: var(--text-light);
        font-size: 0.875rem;
    }

    /* Custom Themed Switch */
    .themed-form-switch {
        display: flex;
        align-items: center;
        background-color: var(--section-bg);
        padding: 0.75rem 1rem;
        border-radius: 0.5rem;
    }
    .themed-form-switch .form-check-input {
        width: 3em;
        height: 1.5em;
        cursor: pointer;
        margin-left: 0;
    }
    .themed-form-switch .form-check-input:focus {
        border-color: var(--brand-red-dark);
        box-shadow: 0 0 0 3px var(--primary-accent-light);
    }
    .themed-form-switch .form-check-input:checked {
        background-color: var(--brand-red);
        border-color: var(--brand-red);
    }
    .themed-form-switch .form-check-label {
        margin-left: 0.75rem;
    }

    /* Repeater styles */
    .repeater-container { margin-top: 1rem; }
    .repeater-item {
        background-color: var(--section-bg);
        border: 1px solid var(--border-color);
        border-radius: 0.5rem;
        padding: 1.25rem;
        margin-bottom: 1rem;
        position: relative;
    }
    .remove-repeater-item {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
    }

    /* Button styles */
    .btn-submit-fixed {
        background-color: var(--brand-red);
        color: white;
        transition: background-color 0.3s, transform 0.3s;
    }
    .btn-submit-fixed:hover {
        background-color: var(--brand-red-dark);
        transform: translateY(-2px);
    }
    /* Red nav tabs */
    .nav-tabs .nav-link {
        color: #6b7280;
        border: none;
        background: transparent;
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
    }
    .nav-tabs .nav-link:hover {
        color: #A52A2A;
        background: rgba(165, 42, 42, 0.1);
        border: none;
    }
    .nav-tabs .nav-link.active {
        color: #ffffff;
        background-color: #A52A2A;
        border: none;
        font-weight: 600;
    }
    .nav-tabs .nav-link.active:hover {
        background-color: #842222;
        color: #ffffff;
    }

    /* Icon Picker Styles */
    .icon-picker-wrapper {
        position: relative;
    }
    .icon-picker-select {
        padding-left: 2.5rem;
    }
    .icon-picker-preview {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
        font-size: 1rem;
        color: var(--text-light);
        z-index: 10;
    }
    .icon-picker-select:focus + .icon-picker-preview,
    .icon-picker-select:not([value=""]) + .icon-picker-preview {
        color: var(--brand-red);
    }
    /* Feature Indicator Dot */
    .feature-indicator-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: #6b7280;
        margin-right: 8px;
        transition: background-color 0.3s, transform 0.3s;
        vertical-align: middle;
    }
    #is_featured:checked ~ .form-check-label .feature-indicator-dot {
        background-color: #22c55e;
        box-shadow: 0 0 8px rgba(34, 197, 94, 0.5);
        transform: scale(1.2);
    }
    #is_featured:not(:checked) ~ .form-check-label .feature-indicator-dot {
        background-color: #6b7280;
    }
    /* Icon Picker Dropdown with Icons - Custom Dropdown */
    .icon-picker-custom {
        position: relative;
        display: inline-block;
        width: 100%;
    }
    .icon-picker-custom-toggle {
        width: 100%;
        padding: 0.375rem 2.5rem 0.375rem 2.5rem;
        border: 1px solid var(--border-color);
        border-radius: 0.375rem;
        background-color: var(--surface-bg);
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
    }
    .icon-picker-custom-toggle:hover {
        border-color: var(--brand-red);
    }
    .icon-picker-custom-toggle:focus {
        border-color: var(--brand-red);
        box-shadow: 0 0 0 3px var(--primary-accent-light);
    }
    .icon-picker-custom-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: var(--surface-bg);
        border: 1px solid var(--border-color);
        border-radius: 0.375rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        max-height: 300px;
        overflow-y: auto;
        display: none;
        margin-top: 2px;
    }
    .icon-picker-custom-dropdown.show {
        display: block;
    }
    .icon-picker-option {
        padding: 0.5rem 1rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        transition: background-color 0.2s;
    }
    .icon-picker-option:hover {
        background-color: var(--section-bg);
    }
    .icon-picker-option.selected {
        background-color: var(--primary-accent-light);
        color: var(--brand-red);
    }
    .icon-picker-option i {
        width: 20px;
        text-align: center;
        color: var(--brand-red);
    }
    .icon-picker-option span {
        flex: 1;
    }
</style>
@endpush


@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
            <h3>Add New Solution</h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.products', ['locale' => app()->getLocale()]) }}">Solutions</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Add New</li>
                </ol>
            </nav>
        </div>

        <form method="POST" action="{{ route('admin.product.store', ['locale' => app()->getLocale()]) }}" enctype="multipart/form-data">
            @csrf

            @if ($errors->any())
                <div class="alert validation-errors-alert" role="alert">
                    <h4 class="alert-heading">There were some problems with your input.</h4>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">
                <div class="col-lg-8">
                    <div class="form-section-card">
                        <div class="card-header"><h4><i class="fas fa-info-circle"></i> Core Information</h4></div>
                        <div class="card-body">
                            <!-- Product Name - Bilingual -->
                            <div class="mb-3">
                                <label class="form-label">Product Model Name <span class="text-danger">*</span></label>
                                <ul class="nav nav-tabs mb-2" role="tablist">
                                    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#name-en" type="button">English</button></li>
                                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#name-ar" type="button">Arabic</button></li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="name-en"><input type="text" class="form-control" name="name_en" placeholder="e.g., White Alshahab 5500" value="{{ old('name_en') }}" required></div>
                                    <div class="tab-pane fade" id="name-ar"><input type="text" class="form-control" dir="rtl" name="name_ar" placeholder="مثال: وايت الشهاب 5500" value="{{ old('name_ar') }}"></div>
                                </div>
                            </div>

                            <!-- URL Slug -->
                            <div class="mb-3"><label for="slug" class="form-label">URL Slug <span class="text-danger">*</span></label><input type="text" class="form-control" id="slug" name="slug" placeholder="e.g., white-alshahab-5500" value="{{ old('slug') }}" required><div class="form-text">This will be the unique URL for the product.</div></div>

                            <!-- Tagline - Bilingual -->
                            <div>
                                <label class="form-label">Tagline / Short Description</label>
                                <ul class="nav nav-tabs mb-2" role="tablist">
                                    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tagline-en" type="button">English</button></li>
                                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tagline-ar" type="button">Arabic</button></li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="tagline-en"><input type="text" class="form-control" name="tagline_en" placeholder="e.g., The Pinnacle of High-Rise Performance" value="{{ old('tagline_en') }}"></div>
                                    <div class="tab-pane fade" id="tagline-ar"><input type="text" class="form-control" dir="rtl" name="tagline_ar" placeholder="مثال: قمة الأداء للمباني العالية" value="{{ old('tagline_ar') }}"></div>
                                </div>
                            </div>
                        </div>
                    </div>
{{--  

                    <div class="form-section-card">
                        <div class="card-header"><h4><i class="fas fa-file-alt"></i> Detailed Overview (Internal Notes)</h4></div>
                        <div class="card-body"><textarea class="form-control summernote" id="overview" name="overview" rows="8">{{ old('overview') }}</textarea><div class="form-text">This content is for internal reference or highly detailed information and will not be publicly displayed on the product page.</div></div>
                    </div>--}}

                    <div class="form-section-card">
                        <div class="card-header"><h4><i class="fas fa-star"></i> Key Benefits</h4></div>
                        <div class="card-body">
                            <div id="key_benefits_container" class="repeater-container"></div>
                            <button type="button" class="btn btn-sm btn-outline-secondary w-100" id="add_benefit_button"><i class="fas fa-plus"></i> Add Benefit</button>
                        </div>
                    </div>

                    <div class="form-section-card">
                        <div class="card-header"><h4><i class="fas fa-cogs"></i> Technical Specifications</h4></div>
                        <div class="card-body">
                            <p class="form-text mb-4">Enter technical data. Leave fields blank if not applicable. You can add specific notes for each field.</p>

                            <h6 class="fw-bold">Product Type</h6><hr class="mt-1 mb-3">
                            <div class="row align-items-end mb-3">
                                <div class="col-md-8">
                                    <label class="form-label">Solution Type (e.g., Passenger Elevator, Cargo Lift, Dumbwaiter)</label>
                                    <input type="text" class="form-control" name="product_type" placeholder="e.g., Passenger Elevator" value="{{ old('product_type') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Note</label>
                                    <input type="text" class="form-control form-control-sm" name="product_type_note" placeholder="Specific note for type" value="{{ old('product_type_note') }}">
                                </div>
                                <div class="col-12"><div class="form-text">Specify the primary application or type of this solution.</div></div>
                            </div>

                            <h6 class="fw-bold mt-3">General Specifications</h6><hr class="mt-1 mb-3">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Capacity (kg)</label>
                                    <input type="text" class="form-control" name="capacity_kg" placeholder="e.g., 450 - 1600" value="{{ old('capacity_kg') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Note</label>
                                    <input type="text" class="form-control form-control-sm" name="capacity_kg_note" placeholder="Specific note for capacity" value="{{ old('capacity_kg_note') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Number of People</label>
                                    <input type="text" class="form-control" name="num_people" placeholder="e.g., 6 persons" value="{{ old('num_people') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Note</label>
                                    <input type="text" class="form-control form-control-sm" name="num_people_note" placeholder="Specific note for people" value="{{ old('num_people_note') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Motor Type</label>
                                    <input type="text" class="form-control" name="motor_type" placeholder="e.g., Geared, Gearless PM" value="{{ old('motor_type') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Note</label>
                                    <input type="text" class="form-control form-control-sm" name="motor_type_note" placeholder="Specific note for motor type" value="{{ old('motor_type_note') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Speed (m/s)</label>
                                    <input type="text" class="form-control" name="max_speed_mps" placeholder="e.g., 1.0 - 3.0" value="{{ old('max_speed_mps') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Note</label>
                                    <input type="text" class="form-control form-control-sm" name="max_speed_mps_note" placeholder="Specific note for speed" value="{{ old('max_speed_mps_note') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Max Travel (m)</label>
                                    <input type="text" class="form-control" name="max_travel_m" placeholder="e.g., 90" value="{{ old('max_travel_m') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Note</label>
                                    <input type="text" class="form-control form-control-sm" name="max_travel_m_note" placeholder="Specific note for travel" value="{{ old('max_travel_m_note') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Pit Depth (mm)</label>
                                    <input type="text" class="form-control" name="pit_depth_mm" value="{{ old('pit_depth_mm') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Note</label>
                                    <input type="text" class="form-control form-control-sm" name="pit_depth_mm_note" placeholder="Specific note for pit depth" value="{{ old('pit_depth_mm_note') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Headroom (mm)</label>
                                    <input type="text" class="form-control" name="headroom_mm" value="{{ old('headroom_mm') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Note</label>
                                    <input type="text" class="form-control form-control-sm" name="headroom_mm_note" placeholder="Specific note for headroom" value="{{ old('headroom_mm_note') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Room Size</label>
                                    <input type="text" class="form-control" name="room_size" placeholder="e.g., 1200x1400 mm" value="{{ old('room_size') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Note</label>
                                    <input type="text" class="form-control form-control-sm" name="room_size_note" placeholder="Specific note for room size" value="{{ old('room_size_note') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="form-section-card">
                        <div class="card-header"><h4><i class="fas fa-paper-plane"></i> Publish</h4></div>
                        <div class="card-body">
                            <div class="mb-3"><label for="status" class="form-label">Status</label><select class="form-select" id="status" name="status"><option value="published">Published</option><option value="draft" selected>Draft</option></select></div>
                            <div class="form-check form-switch themed-form-switch mb-3">
                                <input class="form-check-input" type="checkbox" role="switch" id="is_featured" name="is_featured" value="1">
                                <label class="form-check-label" for="is_featured">
                                    <span class="feature-indicator-dot"></span>
                                    Feature on Homepage
                                </label>
                            </div>
                            <div class="d-grid"><button type="submit" class="btn btn-submit-fixed"><i class="fas fa-plus-circle me-2"></i> Add Solution</button></div>
                        </div>
                    </div>

                    <div class="form-section-card">
                        <div class="card-header"><h4><i class="fas fa-sitemap"></i> Classification</h4></div>
                        <div class="card-body">
                            <div class="mb-3"><label for="category_id" class="form-label">Application <span class="text-danger">*</span></label><select class="form-select" id="category_id" name="category_id" required><option value="">Select Application</option>@foreach ($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></div>
                            <div><label for="brand_id" class="form-label">Manufacturer <span class="text-danger">*</span></label><select class="form-select" id="brand_id" name="brand_id" required><option value="">Select Manufacturer</option>@foreach ($brands as $brand)<option value="{{ $brand->id }}">{{ $brand->name }}</option>@endforeach</select></div>
                        </div>
                    </div>

                    <div class="form-section-card">
                        <div class="card-header"><h4><i class="fas fa-images"></i> Visuals</h4></div>
                        <div class="card-body">
                            <div class="mb-4">
                                <label class="form-label">Main Image <span class="text-danger">*</span></label>
                                <input type="file" id="main_image_filepond" required>
                                <input type="hidden" name="main_image" id="main_image_path">
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Image Gallery</label>
                                <input type="file" id="gallery_images_filepond" multiple>
                                <div id="gallery_images_paths"></div>
                            </div>

                            <div>
                                <label class="form-label">360° Interactive Views</label>
                                <div id="images_360_container" class="repeater-container"></div>
                                <button type="button" class="btn btn-sm btn-outline-secondary w-100 mt-2" id="add_360_view_button">
                                    <i class="fas fa-plus"></i> Add 360° View
                                </button>
                                <div class="form-text mt-1">Add one or more interactive 360° views. Each view requires a panoramic image.</div>
                            </div>
                        </div>
                    </div>

                    <div class="form-section-card">
                        <div class="card-header"><h4><i class="fas fa-folder-open"></i> Documents</h4></div>
                        <div class="card-body">
                            <div id="documents_container" class="repeater-container"></div>
                            <button type="button" class="btn btn-sm btn-outline-secondary w-100" id="add_document_button"><i class="fas fa-plus"></i> Add Document</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
{{-- Required for Summernote & AJAX --}}
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>

{{-- FilePond JS --}}
<script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.js"></script>
<script src="https://unpkg.com/filepond/dist/filepond.js"></script>

<script>
$(document).ready(function() {
    // ---- INITIALIZERS ---- //
    $('.summernote').summernote({
        placeholder: 'Provide a detailed overview...',
        tabsize: 2, height: 250,
        toolbar: [['style', ['style']],['font', ['bold', 'italic', 'underline', 'clear']],['para', ['ul', 'ol', 'paragraph']],['table', ['table']],['insert', ['link']],['view', ['fullscreen', 'codeview']]]
    });

    // ---- HELPERS ---- //
    $('input[name="name_en"]').on('keyup change', function() {
        $('#slug').val($(this).val().toLowerCase().replace(/[^\w\s-]/g, '').replace(/[\s_-]+/g, '-').replace(/^-+|-+$/g, ''));
    });

    // ---- FILEPOND SETUP ---- //
    FilePond.registerPlugin(FilePondPluginImagePreview);

    const csrfToken = '{{ csrf_token() }}';

    function setupFilePond(elementId, targetContainerId, inputName, isMultiple = false, isRequired = false) {
        const inputElement = document.querySelector(elementId);
        const pond = FilePond.create(inputElement, {
            name: 'file',
            allowMultiple: isMultiple,
            required: isRequired,
            allowRemove: true,
            instantUpload: false,
            credits: false,
            server: {
                url: '{{ route("admin.product.upload.temp", ["locale" => app()->getLocale()]) }}',
                process: {
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    onerror: (response) => {
                        console.error('Server error:', response);
                        return 'Error during upload';
                    }
                },
                revert: (uniqueFileId, load, error) => {
                    fetch('{{ route("admin.product.delete.temp", ["locale" => app()->getLocale()]) }}', {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'text/plain',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: uniqueFileId
                    })
                    .then(res => {
                        if (res.ok) {
                            load();
                        } else {
                            error('Could not delete temporary file.');
                        }
                    });
                },
            }
        });

        const targetContainer = document.querySelector(targetContainerId);

        pond.on('processfile', (error, file) => {
            if (error) {
                return;
            }
            const path = file.serverId;

            if (isMultiple) {
                const hiddenInput = `<input type="hidden" name="${inputName}[]" value="${path}" data-filepond-id="${file.id}">`;
                $(targetContainer).append(hiddenInput);
            } else {
                targetContainer.value = path;
            }
        });

        pond.on('removefile', (error, file) => {
            if (isMultiple) {
                $(`input[data-filepond-id="${file.id}"]`).remove();
            } else {
                targetContainer.value = '';
            }
        });
    }

    // Initialize all FilePond instances
    setupFilePond('#main_image_filepond', '#main_image_path', 'main_image', false, true);
    setupFilePond('#gallery_images_filepond', '#gallery_images_paths', 'gallery_images', true, false);

    // ---- ICON PICKER DATA ---- //
    const iconOptions = [
        { value: '', label: 'Select Icon', icon: '' },
        { value: 'fas fa-leaf', label: 'Leaf / Nature', icon: 'fas fa-leaf' },
        { value: 'fas fa-bolt', label: 'Lightning / Energy', icon: 'fas fa-bolt' },
        { value: 'fas fa-shield-alt', label: 'Shield / Safety', icon: 'fas fa-shield-alt' },
        { value: 'fas fa-users', label: 'Users / People', icon: 'fas fa-users' },
        { value: 'fas fa-star', label: 'Star / Quality', icon: 'fas fa-star' },
        { value: 'fas fa-trophy', label: 'Trophy / Award', icon: 'fas fa-trophy' },
        { value: 'fas fa-heart', label: 'Heart / Favorite', icon: 'fas fa-heart' },
        { value: 'fas fa-check-circle', label: 'Check / Verified', icon: 'fas fa-check-circle' },
        { value: 'fas fa-cog', label: 'Settings / Customizable', icon: 'fas fa-cog' },
        { value: 'fas fa-tools', label: 'Tools / Maintenance', icon: 'fas fa-tools' },
        { value: 'fas fa-rocket', label: 'Rocket / Fast', icon: 'fas fa-rocket' },
        { value: 'fas fa-clock', label: 'Clock / Time Efficient', icon: 'fas fa-clock' },
        { value: 'fas fa-dollar-sign', label: 'Dollar / Cost Effective', icon: 'fas fa-dollar-sign' },
        { value: 'fas fa-award', label: 'Award / Excellence', icon: 'fas fa-award' },
        { value: 'fas fa-fire', label: 'Fire / Hot Deal', icon: 'fas fa-fire' },
        { value: 'fas fa-thumbs-up', label: 'Thumbs Up / Recommended', icon: 'fas fa-thumbs-up' },
        { value: 'fas fa-gem', label: 'Gem / Premium', icon: 'fas fa-gem' },
        { value: 'fas fa-building', label: 'Building / Architecture', icon: 'fas fa-building' },
        { value: 'fas fa-home', label: 'Home / Residential', icon: 'fas fa-home' },
        { value: 'fas fa-industry', label: 'Industry / Commercial', icon: 'fas fa-industry' },
        { value: 'fas fa-hospital', label: 'Hospital / Medical', icon: 'fas fa-hospital' },
        { value: 'fas fa-shopping-cart', label: 'Shopping / Retail', icon: 'fas fa-shopping-cart' },
        { value: 'fas fa-hotel', label: 'Hotel / Hospitality', icon: 'fas fa-hotel' },
        { value: 'fas fa-arrow-up', label: 'Arrow Up / Upgrade', icon: 'fas fa-arrow-up' },
        { value: 'fas fa-chart-line', label: 'Chart / Performance', icon: 'fas fa-chart-line' },
        { value: 'fas fa-lock', label: 'Lock / Secure', icon: 'fas fa-lock' },
        { value: 'fas fa-wifi', label: 'WiFi / Smart', icon: 'fas fa-wifi' },
        { value: 'fas fa-mobile-alt', label: 'Mobile / App Control', icon: 'fas fa-mobile-alt' },
        { value: 'fas fa-palette', label: 'Palette / Design Options', icon: 'fas fa-palette' },
        { value: 'fas fa-arrows-alt', label: 'Resize / Flexible', icon: 'fas fa-arrows-alt' },
        { value: 'fas fa-eye', label: 'Eye / Visibility', icon: 'fas fa-eye' },
        { value: 'fas fa-lightbulb', label: 'Lightbulb / Innovation', icon: 'fas fa-lightbulb' },
        { value: 'fas fa-handshake', label: 'Handshake / Partnership', icon: 'fas fa-handshake' },
        { value: 'fas fa-globe', label: 'Globe / Global', icon: 'fas fa-globe' },
        { value: 'fas fa-certificate', label: 'Certificate / Certified', icon: 'fas fa-certificate' },
        { value: 'fas fa-recycle', label: 'Recycle / Eco-Friendly', icon: 'fas fa-recycle' },
        { value: 'fas fa-battery-full', label: 'Battery / Energy Efficient', icon: 'fas fa-battery-full' },
        { value: 'fas fa-stethoscope', label: 'Health Check', icon: 'fas fa-stethoscope' }
    ];

    function generateIconPickerHTML(index, selectedIcon = '') {
        const selectedOption = iconOptions.find(opt => opt.value === selectedIcon) || iconOptions[0];
        let optionsHtml = iconOptions.map(opt => {
            const selected = opt.value === selectedIcon ? 'selected' : '';
            const iconClass = opt.icon || 'fas fa-question-circle';
            return `<option value="${opt.value}" ${selected} data-icon="${iconClass}">${opt.label}</option>`;
        }).join('');
        
        return `
            <div class="icon-picker-wrapper">
                <select class="form-control form-control-sm icon-picker-select" name="key_benefits[${index}][icon]" id="icon_picker_${index}">
                    ${optionsHtml}
                </select>
                <i class="icon-picker-preview ${selectedIcon || 'fas fa-question-circle'}"></i>
            </div>`;
    }
    
    // Function to create custom icon dropdown (alternative to select)
    function createCustomIconPicker(index, selectedIcon = '') {
        const selectedOption = iconOptions.find(opt => opt.value === selectedIcon) || iconOptions[0];
        const dropdownId = `icon_picker_custom_${index}`;
        const inputId = `icon_picker_input_${index}`;
        
        let optionsHtml = iconOptions.map(opt => {
            const selected = opt.value === selectedIcon ? 'selected' : '';
            return `
                <div class="icon-picker-option ${selected}" data-value="${opt.value}">
                    <i class="${opt.icon || 'fas fa-question-circle'}"></i>
                    <span>${opt.label}</span>
                </div>`;
        }).join('');
        
        return `
            <div class="icon-picker-custom">
                <input type="hidden" name="key_benefits[${index}][icon]" id="${inputId}" value="${selectedIcon}">
                <div class="icon-picker-custom-toggle" data-target="${dropdownId}">
                    <i class="${selectedOption.icon || 'fas fa-question-circle'}"></i>
                    <span>${selectedOption.label}</span>
                    <i class="fas fa-chevron-down ms-auto"></i>
                </div>
                <div class="icon-picker-custom-dropdown" id="${dropdownId}">
                    ${optionsHtml}
                </div>
            </div>`;
    }

    function updateIconPreview(selectElement) {
        const selectedValue = selectElement.value;
        const previewIcon = selectElement.parentElement.querySelector('.icon-picker-preview');
        if (selectedValue) {
            previewIcon.className = `icon-picker-preview ${selectedValue}`;
        } else {
            previewIcon.className = 'icon-picker-preview fas fa-question-circle';
        }
    }

    // ---- DYNAMIC REPEATERS ---- //
    let benefitIndex = 0;
    $('#add_benefit_button').on('click', function() {
        const iconPickerHtml = createCustomIconPicker(benefitIndex);
        const benefitHtml = `
            <div class="repeater-item" id="benefit_item_${benefitIndex}">
                <button type="button" class="btn-close btn-sm remove-repeater-item" data-target="#benefit_item_${benefitIndex}"></button>
                <div class="row">
                    <div class="col-md-5 mb-2"><input type="text" class="form-control form-control-sm" name="key_benefits[${benefitIndex}][title]" placeholder="Benefit Title"></div>
                    <div class="col-md-7 mb-2"><input type="text" class="form-control form-control-sm" name="key_benefits[${benefitIndex}][text]" placeholder="Benefit Description"></div>
                    <div class="col-12">${iconPickerHtml}</div>
                </div>
            </div>`;
        $('#key_benefits_container').append(benefitHtml);
        benefitIndex++;
    });

    // Update icon preview when selection changes
    $(document).on('change', '.icon-picker-select', function() {
        updateIconPreview(this);
    });
    
    // Initialize feature indicator and custom icon picker handlers
    $(document).ready(function() {
        // Update feature indicator on page load
        updateFeatureIndicator();
        
        // Update feature indicator when checkbox changes
        $('#is_featured').on('change', function() {
            updateFeatureIndicator();
        });
        
        // Custom icon picker dropdown handlers
        $(document).on('click', '.icon-picker-custom-toggle', function(e) {
            e.stopPropagation();
            const targetId = $(this).data('target');
            $('.icon-picker-custom-dropdown').not(`#${targetId}`).removeClass('show');
            $(`#${targetId}`).toggleClass('show');
        });
        
        $(document).on('click', '.icon-picker-option', function(e) {
            e.stopPropagation();
            const value = $(this).data('value');
            const customPicker = $(this).closest('.icon-picker-custom');
            const input = customPicker.find('input[type="hidden"]');
            const toggle = customPicker.find('.icon-picker-custom-toggle');
            const icon = $(this).find('i').first().attr('class');
            const label = $(this).find('span').text();
            
            input.val(value);
            toggle.find('i').first().attr('class', icon);
            toggle.find('span').text(label);
            
            customPicker.find('.icon-picker-option').removeClass('selected');
            $(this).addClass('selected');
            customPicker.find('.icon-picker-custom-dropdown').removeClass('show');
        });
        
        // Close dropdown when clicking outside
        $(document).on('click', function() {
            $('.icon-picker-custom-dropdown').removeClass('show');
        });
    });
    
    function updateFeatureIndicator() {
        const isChecked = $('#is_featured').is(':checked');
        const dot = $('.feature-indicator-dot');
        if (isChecked) {
            dot.css({
                'background-color': '#22c55e',
                'box-shadow': '0 0 8px rgba(34, 197, 94, 0.5)',
                'transform': 'scale(1.2)'
            });
        } else {
            dot.css({
                'background-color': '#6b7280',
                'box-shadow': 'none',
                'transform': 'scale(1)'
            });
        }
    }

    let documentIndex = 0;
    $('#add_document_button').on('click', function() {
        const documentHtml = `
            <div class="repeater-item" id="doc_item_${documentIndex}">
                <button type="button" class="btn-close btn-sm remove-repeater-item" data-target="#doc_item_${documentIndex}"></button>
                <div class="mb-2"><input type="text" class="form-control form-control-sm" name="document_titles[${documentIndex}]" placeholder="Document Title"></div>
                <div><input type="file" class="form-control form-control-sm" name="document_files[${documentIndex}]" accept=".pdf,.dwg,.zip"></div>
            </div>`;
        $('#documents_container').append(documentHtml);
        documentIndex++;
    });

    $(document).on('click', '.remove-repeater-item', function() {
        $(this).closest('.repeater-item').remove();
    });

    $('#add_360_view_button').on('click', function() {
        if ($('#images_360_container').children().length === 0) {
            const viewHtml = `
                <div class="repeater-item">
                    <button type="button" class="btn-close btn-sm remove-repeater-item remove-360-item"></button>
                    <div class="row g-2 align-items-center">
                        <div class="col-12">
                            <label class="form-label small ps-1">Panoramic Image <span class="text-danger">*</span></label>
                            <input type="file" class="form-control form-control-sm" name="images_360[0][file]" accept="image/jpeg,image/png" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small ps-1">Cabin Name</label>
                            <input type="text" class="form-control form-control-sm" name="images_360[0][cabin_name]" placeholder="e.g., Crystal Vision">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small ps-1">Model Number</label>
                            <input type="text" class="form-control form-control-sm" name="images_360[0][model_number]" placeholder="e.g., CV-001">
                        </div>
                    </div>
                </div>`;
            $('#images_360_container').append(viewHtml);
            $(this).hide();
        }
    });

    $(document).on('click', '.remove-360-item', function() {
        $(this).closest('.repeater-item').remove();
        $('#add_360_view_button').show();
    });
});
</script>
@endpush