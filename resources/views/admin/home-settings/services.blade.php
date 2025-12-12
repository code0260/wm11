@extends('layouts.admin')

@section('title', 'Services Settings')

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

/* Icon Preview */
.icon-preview-box {
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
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

/* Form Switch */
.form-switch-lg .form-check-input {
    width: 3rem;
    height: 1.5rem;
    cursor: pointer;
}
.form-check-input:checked {
    background-color: var(--brand-red);
    border-color: var(--brand-red);
}

/* Status Indicator */
.status-indicator {
    display: inline-flex;
    align-items: center;
    transition: all 0.3s ease;
}
.status-indicator.active {
    color: var(--status-active-text);
}
.status-indicator.inactive {
    color: var(--status-inactive-text);
}
.status-icon {
    font-size: 1.2rem;
    margin-right: 0.5rem;
    transition: all 0.3s ease;
}
.status-icon.active {
    color: var(--status-active-text);
    transform: scale(1.2);
}
.status-icon.inactive {
    color: var(--status-inactive-text);
}

/* Modal */
.modal-xl {
    max-width: 1200px;
}

/* Modal Styling - Centered and Professional */
.modal-dialog-centered {
    display: flex;
    align-items: center;
    min-height: calc(100% - 1rem);
}

.modal-content {
    border-radius: var(--border-radius);
    border: 1px solid var(--border-color);
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
}

.modal-header {
    border-bottom: 1px solid var(--border-color);
    padding: 1.25rem 1.5rem;
    background-color: var(--surface-secondary);
}

.modal-footer {
    border-top: 1px solid var(--border-color);
    padding: 1rem 1.5rem;
    background-color: var(--surface-secondary);
}

.modal-body {
    padding: 1.5rem;
    max-height: calc(100vh - 250px);
    overflow-y: auto;
}

/* Icon Picker Modal - Higher z-index to appear above Add Item Modal */
#iconPickerModal {
    z-index: 1060 !important;
}

/* When multiple modals are open, ensure proper stacking */
.modal.show {
    z-index: 1050;
}

#iconPickerModal.show {
    z-index: 1060 !important;
}

/* Backdrop handling for nested modals */
.modal-backdrop {
    z-index: 1040;
}

.modal-backdrop.show ~ .modal-backdrop.show {
    z-index: 1055;
}

/* Icon Card */
.icon-card:hover {
    border-color: var(--brand-red) !important;
    box-shadow: 0 4px 12px rgba(165, 42, 42, 0.15);
}

/* Icon Box */
.icon-box {
    background-color: var(--brand-red-light) !important;
    border-radius: var(--border-radius-sm);
}
.icon-box i {
    color: var(--brand-red) !important;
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
</style>
@endpush

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="page-header d-flex justify-content-between align-items-center">
            <div>
                <h3>Services Settings</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10 mb-0">
                    <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><a href="{{ route('admin.home-settings.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Home Settings</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><div class="text-tiny">Services</div></li>
                </ul>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#resetConfirmModal">
                    <i class="fas fa-undo me-1"></i> Reset to Default
                </button>
                <button type="button" class="btn primary-action-btn" data-bs-toggle="modal" data-bs-target="#addItemModal">
                    <i class="icon-plus me-1"></i> Add New Service
                </button>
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

        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
            @forelse($items as $item)
            <div class="col">
                <div class="card resource-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-start mb-3">
                            <div class="icon-box me-3 flex-shrink-0" style="width: 60px; height: 60px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);">
                                <i class="{{ $item->icon }} fa-lg text-white"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="card-title mb-2 fw-semibold">{{ app()->getLocale() == 'ar' ? $item->title_ar : $item->title_en }}</h5>
                                <p class="card-text text-muted small mb-2">{{ Str::limit(app()->getLocale() == 'ar' ? $item->description_ar : $item->description_en, 120) }}</p>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge" style="background-color: var(--brand-red); color: #fff;">
                                        <i class="fas fa-link me-1"></i> {{ $item->slug }}
                                    </span>
                                    @if($item->is_active)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i> Active
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-times-circle me-1"></i> Inactive
                                        </span>
                                    @endif
                                    <span class="badge bg-info">
                                        <i class="fas fa-sort-numeric-up me-1"></i> Order: {{ $item->display_order }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-light">
                        <div class="d-flex gap-2">
                            <button type="button" class="action-btn flex-grow-1" onclick="editItem({{ $item->id }})" title="Edit">
                                <i class="fas fa-edit me-1"></i> Edit
                            </button>
                            <a href="#" class="action-btn delete-btn" title="Delete" data-form-id="delete-form-{{ $item->id }}">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                            <form id="delete-form-{{ $item->id }}" action="{{ route('admin.home-settings.services.destroy', ['locale' => app()->getLocale(), 'id' => $item->id]) }}" method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="empty-state">
                    <h4>No Services Found</h4>
                    <p>Get started by adding your first service.</p>
                    <button type="button" class="btn primary-action-btn" data-bs-toggle="modal" data-bs-target="#addItemModal">
                        <i class="icon-plus me-1"></i> Add First Service
                    </button>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Add/Edit Modal - Centered Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1" aria-labelledby="addItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="icon-box p-2 rounded">
                        <i class="fas fa-tools"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0 fw-bold" id="modalTitle" style="color: var(--text-dark);">Add New Service</h5>
                        <small class="text-muted">Fill in the details below to add a new service</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="itemForm" method="POST">
                @csrf
                <div id="methodField"></div>
                <div class="modal-body p-4">
                    <!-- Icon & Slug Section -->
                    <div class="form-section mb-4">
                        <div class="section-header mb-3">
                            <h6 class="section-title mb-1">
                                <i class="fas fa-icons" style="color: var(--brand-red);"></i> Icon & URL Settings
                            </h6>
                            <small class="text-muted">Choose an icon and set the URL slug for this service</small>
                        </div>
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="icon" class="form-label fw-semibold">Icon <span class="text-danger">*</span></label>
                                <div class="icon-selector-wrapper">
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-light">
                                            <i class="fas fa-icons text-muted"></i>
                                        </span>
                                        <input type="text" class="form-control form-control-lg" id="icon" name="icon" placeholder="Click 'Choose Icon' to select" required readonly>
                                        <button type="button" class="btn primary-action-btn" id="iconPickerBtn" onclick="openIconPicker()">
                                            <i class="fas fa-search me-1"></i> Choose Icon
                                        </button>
                                    </div>
                                    <div class="selected-icon-preview mt-3" id="selectedIconPreview" style="display: none;">
                                        <div class="alert alert-light border d-flex align-items-center gap-3 p-3">
                                            <div class="icon-preview-box bg-white border rounded p-3">
                                                <i id="previewIcon" class="fa-3x" style="color: var(--brand-red);"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <strong id="previewIconName" class="d-block mb-1"></strong>
                                                <small class="text-muted">Selected icon will be displayed on the homepage</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="slug" class="form-label fw-semibold">URL Slug <span class="text-danger">*</span></label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-link text-muted"></i>
                                    </span>
                                    <input type="text" class="form-control form-control-lg" id="slug" name="slug" placeholder="repair" required pattern="[a-z0-9-]+" title="Only lowercase letters, numbers, and hyphens">
                                </div>
                                <small class="text-muted">URL-friendly identifier (e.g., repair, maintenance)</small>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Title Section -->
                    <div class="form-section mb-4">
                        <div class="section-header mb-3">
                            <h6 class="section-title mb-1">
                                <i class="fas fa-heading" style="color: var(--brand-red);"></i> Service Title
                            </h6>
                            <small class="text-muted">Enter the service title in both languages</small>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Title (English) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg" id="title_en" name="title_en" placeholder="e.g., Repair Services" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Title (Arabic) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg" id="title_ar" name="title_ar" dir="rtl" placeholder="مثال: خدمات الإصلاح" required>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Description Section -->
                    <div class="form-section mb-4">
                        <div class="section-header mb-3">
                            <h6 class="section-title mb-1">
                                <i class="fas fa-align-left" style="color: var(--brand-red);"></i> Service Description
                            </h6>
                            <small class="text-muted">Provide a detailed description in both languages</small>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Description (English) <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="description_en" name="description_en" rows="4" placeholder="Enter a detailed description in English..." required></textarea>
                                <small class="text-muted">Recommended: 50-150 characters</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Description (Arabic) <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="description_ar" name="description_ar" rows="4" dir="rtl" placeholder="أدخل وصفاً مفصلاً بالعربية..." required></textarea>
                                <small class="text-muted">مُوصى به: 50-150 حرف</small>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Link & Order Section -->
                    <div class="form-section mb-4">
                        <div class="section-header mb-3">
                            <h6 class="section-title mb-1">
                                <i class="fas fa-cog" style="color: var(--brand-red);"></i> Additional Settings
                            </h6>
                            <small class="text-muted">Configure link and display order</small>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="link" class="form-label fw-semibold">Custom Link <small class="text-muted">(Optional)</small></label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-external-link-alt text-muted"></i>
                                    </span>
                                    <input type="text" class="form-control form-control-lg" id="link" name="link" placeholder="Leave empty to use slug route">
                                </div>
                                <small class="text-muted">Custom URL or leave empty to use slug-based route</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="display_order" class="form-label fw-semibold">Display Order</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-sort-numeric-up text-muted"></i>
                                    </span>
                                    <input type="number" class="form-control form-control-lg" id="display_order" name="display_order" value="0" min="0">
                                </div>
                                <small class="text-muted">Lower numbers appear first</small>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Status Section -->
                    <div class="form-section">
                        <div class="section-header mb-3">
                            <h6 class="section-title mb-1">
                                <i class="fas fa-toggle-on" style="color: var(--brand-red);"></i> Status
                            </h6>
                            <small class="text-muted">Control the visibility of this service</small>
                        </div>
                        <div class="form-check form-switch form-switch-lg">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                            <label class="form-check-label fw-semibold" for="is_active">
                                <span class="status-indicator active" id="statusIndicator">
                                    <i class="fas fa-check-circle status-icon active" id="statusIcon"></i>
                                    <span id="statusText">Active</span>
                                </span>
                                <small class="text-muted d-block mt-1" id="statusDescription">This service will be visible on the homepage</small>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn primary-submit-btn">
                        <i class="fas fa-save me-1"></i> Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editItem(id) {
    fetch(`/{{ app()->getLocale() }}/admin/home-settings/services/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('icon').value = data.icon;
            // Update icon preview
            if (data.icon) {
                const iconClass = data.icon;
                const icon = popularIcons.find(i => i.class === iconClass);
                if (icon) {
                    previewIcon.className = iconClass + ' fa-2x';
                    previewIcon.style.color = 'var(--brand-red)';
                    previewIconName.textContent = icon.name + ' (' + iconClass + ')';
                    selectedIconPreview.style.display = 'block';
                }
            }
            document.getElementById('slug').value = data.slug;
            document.getElementById('title_en').value = data.title_en;
            document.getElementById('title_ar').value = data.title_ar;
            document.getElementById('description_en').value = data.description_en;
            document.getElementById('description_ar').value = data.description_ar;
            document.getElementById('link').value = data.link || '';
            document.getElementById('display_order').value = data.display_order;
            document.getElementById('is_active').checked = data.is_active;
            
            document.getElementById('itemForm').action = `/{{ app()->getLocale() }}/admin/home-settings/services/${id}`;
            document.getElementById('methodField').innerHTML = '@method("PUT")';
            document.getElementById('modalTitle').textContent = 'Edit Service';
            
            // Update status indicator
            setTimeout(() => {
                if (typeof updateStatusIndicator === 'function') {
                    updateStatusIndicator();
                }
            }, 200);
            
            new bootstrap.Modal(document.getElementById('addItemModal')).show();
        });
}

document.getElementById('addItemModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('itemForm').reset();
    document.getElementById('itemForm').action = '{{ route("admin.home-settings.services.store", ["locale" => app()->getLocale()]) }}';
    document.getElementById('methodField').innerHTML = '';
    document.getElementById('modalTitle').textContent = 'Add New Service';
});

// SweetAlert for delete confirmation
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const formId = this.getAttribute('data-form-id');
            swal({
                title: "Are you sure?",
                text: "This service will be permanently deleted.",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    document.getElementById(formId).submit();
                }
            });
        });
    });
});

// Icon Picker Functionality
const iconPickerModal = document.getElementById('iconPickerModal');
const iconInput = document.getElementById('icon');
const previewIcon = document.getElementById('previewIcon');
const previewIconName = document.getElementById('previewIconName');
const selectedIconPreview = document.getElementById('selectedIconPreview');

// Function to open icon picker with proper z-index handling
function openIconPicker() {
    // Ensure the add item modal backdrop is at correct z-index
    const existingBackdrop = document.querySelector('.modal-backdrop');
    if (existingBackdrop) {
        existingBackdrop.style.zIndex = '1040';
    }
    
    // Show icon picker modal
    const iconPicker = new bootstrap.Modal(iconPickerModal, {
        backdrop: true,
        keyboard: true
    });
    
    iconPicker.show();
}

// Popular icons for Services section
const popularIcons = [
    { class: 'fas fa-wrench', name: 'Wrench', category: 'Repair' },
    { class: 'fas fa-tools', name: 'Tools', category: 'Maintenance' },
    { class: 'fas fa-arrow-up', name: 'Arrow Up', category: 'Installation' },
    { class: 'fas fa-cog', name: 'Cog', category: 'Service' },
    { class: 'fas fa-screwdriver', name: 'Screwdriver', category: 'Repair' },
    { class: 'fas fa-hammer', name: 'Hammer', category: 'Repair' },
    { class: 'fas fa-clipboard-check', name: 'Clipboard Check', category: 'Maintenance' },
    { class: 'fas fa-toolbox', name: 'Toolbox', category: 'Service' },
    { class: 'fas fa-building', name: 'Building', category: 'Installation' },
    { class: 'fas fa-home', name: 'Home', category: 'Installation' },
    { class: 'fas fa-industry', name: 'Industry', category: 'Commercial' },
    { class: 'fas fa-warehouse', name: 'Warehouse', category: 'Commercial' },
    { class: 'fas fa-hospital', name: 'Hospital', category: 'Healthcare' },
    { class: 'fas fa-hotel', name: 'Hotel', category: 'Hospitality' },
    { class: 'fas fa-shopping-cart', name: 'Shopping Cart', category: 'Retail' },
    { class: 'fas fa-briefcase', name: 'Briefcase', category: 'Business' },
    { class: 'fas fa-chart-line', name: 'Chart Line', category: 'Growth' },
    { class: 'fas fa-bolt', name: 'Bolt', category: 'Speed' },
    { class: 'fas fa-shield-alt', name: 'Shield', category: 'Safety' },
    { class: 'fas fa-check-circle', name: 'Check Circle', category: 'Quality' },
];

function renderIcons() {
    const iconGrid = document.getElementById('iconGrid');
    const searchTerm = document.getElementById('iconSearch').value.toLowerCase();
    
    iconGrid.innerHTML = '';
    
    const filteredIcons = popularIcons.filter(icon => 
        icon.name.toLowerCase().includes(searchTerm) || 
        icon.category.toLowerCase().includes(searchTerm) ||
        icon.class.toLowerCase().includes(searchTerm)
    );
    
    if (filteredIcons.length === 0) {
        iconGrid.innerHTML = '<div class="col-12 text-center text-muted py-4">No icons found</div>';
        return;
    }
    
    filteredIcons.forEach(icon => {
        const iconCard = document.createElement('div');
        iconCard.className = 'col-3 col-md-2 mb-3';
        iconCard.innerHTML = `
            <div class="icon-card text-center p-3 border rounded bg-white" 
                 data-icon-class="${icon.class}" 
                 data-icon-name="${icon.name}"
                 style="cursor: pointer; transition: all 0.3s ease; height: 100%;">
                <div class="mb-2">
                    <i class="${icon.class} fa-2x" style="color: var(--brand-red);"></i>
                </div>
                <div class="small fw-semibold text-dark mb-1">${icon.name}</div>
                <div class="badge bg-light text-dark" style="font-size: 10px;">${icon.category}</div>
            </div>
        `;
        
        iconCard.querySelector('.icon-card').addEventListener('click', function() {
            selectIcon(icon.class, icon.name);
        });
        
        iconCard.querySelector('.icon-card').addEventListener('mouseenter', function() {
            this.style.background = '#f8f9fa';
            this.style.transform = 'scale(1.05)';
        });
        
        iconCard.querySelector('.icon-card').addEventListener('mouseleave', function() {
            this.style.background = '';
            this.style.transform = '';
        });
        
        iconGrid.appendChild(iconCard);
    });
}

function selectIcon(iconClass, iconName) {
    iconInput.value = iconClass;
    previewIcon.className = iconClass + ' fa-2x';
    previewIcon.style.color = 'var(--brand-red)';
    previewIconName.textContent = iconName + ' (' + iconClass + ')';
    selectedIconPreview.style.display = 'block';
    
    // Close icon picker modal
    const modal = bootstrap.Modal.getInstance(iconPickerModal);
    if (modal) {
        modal.hide();
    }
    
    // Restore z-index of add item modal backdrop
    setTimeout(() => {
        const backdrops = document.querySelectorAll('.modal-backdrop');
        if (backdrops.length > 0) {
            backdrops[0].style.zIndex = '1040';
        }
    }, 300);
}

// Initialize icon picker
document.getElementById('iconSearch').addEventListener('input', renderIcons);
if (iconPickerModal) {
    iconPickerModal.addEventListener('shown.bs.modal', function() {
        renderIcons();
        // Ensure icon picker modal is above add item modal
        iconPickerModal.style.zIndex = '1060';
        iconPickerModal.classList.add('show');
        
        // Handle multiple backdrops
        setTimeout(() => {
            const backdrops = document.querySelectorAll('.modal-backdrop');
            if (backdrops.length > 1) {
                // Set the last backdrop (icon picker) to higher z-index
                backdrops[backdrops.length - 1].style.zIndex = '1055';
                backdrops[backdrops.length - 1].classList.add('show');
            }
        }, 10);
    });
    
    // When icon picker is hidden, restore z-index
    iconPickerModal.addEventListener('hidden.bs.modal', function() {
        const backdrops = document.querySelectorAll('.modal-backdrop');
        if (backdrops.length > 0) {
            // Restore first backdrop (add item modal) z-index
            backdrops[0].style.zIndex = '1040';
        }
    });
}

// Update preview when editing
if (iconInput && iconInput.value) {
    const iconClass = iconInput.value;
    const icon = popularIcons.find(i => i.class === iconClass);
    if (icon) {
        previewIcon.className = iconClass + ' fa-2x';
        previewIcon.style.color = 'var(--brand-red)';
        previewIconName.textContent = icon.name + ' (' + iconClass + ')';
        selectedIconPreview.style.display = 'block';
    }
}
</script>
@push('scripts')
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
@endpush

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
                Reset all services to defaults? This will delete custom services.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Cancel
                </button>
                <form action="{{ route('admin.home-settings.services.reset', ['locale' => app()->getLocale()]) }}" method="POST" class="d-inline">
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

<!-- Icon Picker Modal - Higher z-index to appear above Add Item Modal -->
<div class="modal fade" id="iconPickerModal" tabindex="-1" aria-labelledby="iconPickerModalLabel" aria-hidden="true" data-bs-backdrop="static" style="z-index: 1060;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="icon-box p-2 rounded">
                        <i class="fas fa-icons"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0 fw-bold" id="iconPickerModalLabel" style="color: var(--text-dark);">Choose an Icon</h5>
                        <small class="text-muted">Select an icon that best represents your service</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-4">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control" id="iconSearch" placeholder="Search icons by name or category (e.g., Wrench, Repair, Service)...">
                    </div>
                </div>
                <div class="row g-3" id="iconGrid" style="max-height: 450px; overflow-y: auto; padding: 10px;">
                    <!-- Icons will be rendered here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

