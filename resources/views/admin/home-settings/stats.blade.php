@extends('layouts.admin')

@section('title', 'Statistics Settings')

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
                <h3>Statistics Settings</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10 mb-0">
                    <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><a href="{{ route('admin.home-settings.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Home Settings</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><div class="text-tiny">Statistics</div></li>
                </ul>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#resetConfirmModal">
                    <i class="fas fa-undo me-1"></i> Reset to Default
                </button>
                <button type="button" class="btn primary-action-btn" data-bs-toggle="modal" data-bs-target="#addItemModal">
                    <i class="icon-plus me-1"></i> Add New Stat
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
                    <div class="card-body text-center">
                        <div class="stat-value-box mb-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 16px; padding: 30px; box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);">
                            <h2 class="text-white mb-0 fw-bold" style="font-size: 3rem;">{{ number_format($item->value) }}{{ $item->suffix }}</h2>
                        </div>
                        <h5 class="card-title fw-semibold mb-3">{{ app()->getLocale() == 'ar' ? $item->title_ar : $item->title_en }}</h5>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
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
                    <div class="card-footer bg-light">
                        <div class="d-flex gap-2">
                            <button type="button" class="action-btn flex-grow-1" onclick="editItem({{ $item->id }})" title="Edit">
                                <i class="fas fa-edit me-1"></i> Edit
                            </button>
                            <a href="#" class="action-btn delete-btn" title="Delete" data-form-id="delete-form-{{ $item->id }}">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                            <form id="delete-form-{{ $item->id }}" action="{{ route('admin.home-settings.stats.destroy', ['locale' => app()->getLocale(), 'id' => $item->id]) }}" method="POST" class="d-none">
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
                    <h4>No Statistics Found</h4>
                    <p>Get started by adding your first statistic.</p>
                    <button type="button" class="btn primary-action-btn" data-bs-toggle="modal" data-bs-target="#addItemModal">
                        <i class="icon-plus me-1"></i> Add First Stat
                    </button>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Add/Edit Modal - Centered Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1" aria-labelledby="addItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="icon-box p-2 rounded">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0 fw-bold" id="modalTitle" style="color: var(--text-dark);">Add New Statistic</h5>
                        <small class="text-muted">Add a statistic or number to display on the homepage</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="itemForm" method="POST">
                @csrf
                <div id="methodField"></div>
                <div class="modal-body p-4">
                    <!-- Value Section -->
                    <div class="form-section mb-4">
                        <div class="section-header mb-3">
                            <h6 class="section-title mb-1">
                                <i class="fas fa-hashtag" style="color: var(--brand-red);"></i> Statistic Value
                            </h6>
                            <small class="text-muted">Enter the numeric value and optional suffix</small>
                        </div>
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="value" class="form-label fw-semibold">Value <span class="text-danger">*</span></label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-calculator text-muted"></i>
                                    </span>
                                    <input type="number" class="form-control form-control-lg" id="value" name="value" placeholder="e.g., 1500" required min="0">
                                </div>
                                <small class="text-muted">Enter the numeric value (e.g., 1500, 99, 10)</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="suffix" class="form-label fw-semibold">Suffix</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-plus text-muted"></i>
                                    </span>
                                    <input type="text" class="form-control form-control-lg" id="suffix" name="suffix" value="+" placeholder="+, %, etc." maxlength="5">
                                </div>
                                <small class="text-muted">Optional suffix (e.g., +, %, K, M)</small>
                            </div>
                        </div>
                        <div class="alert alert-info d-flex align-items-center gap-2 mb-0">
                            <i class="fas fa-info-circle"></i>
                            <div>
                                <strong>Preview:</strong> <span id="valuePreview" class="fw-bold" style="color: var(--brand-red);">0+</span>
                                <small class="d-block text-muted">This is how it will appear on the homepage</small>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Title Section -->
                    <div class="form-section mb-4">
                        <div class="section-header mb-3">
                            <h6 class="section-title mb-1">
                                <i class="fas fa-heading" style="color: var(--brand-red);"></i> Statistic Title
                            </h6>
                            <small class="text-muted">Enter the title in both languages</small>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Title (English) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg" id="title_en" name="title_en" placeholder="e.g., Projects Completed" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Title (Arabic) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg" id="title_ar" name="title_ar" dir="rtl" placeholder="مثال: المشاريع المكتملة" required>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Settings Section -->
                    <div class="form-section">
                        <div class="section-header mb-3">
                            <h6 class="section-title mb-1">
                                <i class="fas fa-cog" style="color: var(--brand-red);"></i> Display Settings
                            </h6>
                            <small class="text-muted">Configure display order and status</small>
                        </div>
                        <div class="row">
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
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Status</label>
                                <div class="form-check form-switch form-switch-lg mt-3">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                                    <label class="form-check-label fw-semibold" for="is_active">
                                        <span class="status-indicator active" id="statusIndicator">
                                            <i class="fas fa-check-circle status-icon active" id="statusIcon"></i>
                                            <span id="statusText">Active</span>
                                        </span>
                                        <small class="text-muted d-block mt-1" id="statusDescription">This statistic will be visible</small>
                                    </label>
                                </div>
                            </div>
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
    fetch(`/{{ app()->getLocale() }}/admin/home-settings/stats/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('value').value = data.value;
            document.getElementById('suffix').value = data.suffix;
            document.getElementById('title_en').value = data.title_en;
            document.getElementById('title_ar').value = data.title_ar;
            document.getElementById('display_order').value = data.display_order;
            document.getElementById('is_active').checked = data.is_active;
            
            document.getElementById('itemForm').action = `/{{ app()->getLocale() }}/admin/home-settings/stats/${id}`;
            document.getElementById('methodField').innerHTML = '@method("PUT")';
            document.getElementById('modalTitle').textContent = 'Edit Statistic';
            
            // Update value preview
            setTimeout(() => {
                updateValuePreview();
            }, 100);
            
            new bootstrap.Modal(document.getElementById('addItemModal')).show();
        });
    }

document.getElementById('addItemModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('itemForm').reset();
    document.getElementById('itemForm').action = '{{ route("admin.home-settings.stats.store", ["locale" => app()->getLocale()]) }}';
    document.getElementById('methodField').innerHTML = '';
    document.getElementById('modalTitle').textContent = 'Add New Stat';
    
    // Update value preview when editing
    if (data.value !== undefined) {
        updateValuePreview();
    }
});

// Value Preview for Stats
const valueInput = document.getElementById('value');
const suffixInput = document.getElementById('suffix');
const valuePreview = document.getElementById('valuePreview');

function updateValuePreview() {
    if (valueInput && suffixInput && valuePreview) {
        const value = valueInput.value || '0';
        const suffix = suffixInput.value || '+';
        valuePreview.textContent = parseFloat(value).toLocaleString() + suffix;
    }
}

if (valueInput && suffixInput && valuePreview) {
    valueInput.addEventListener('input', updateValuePreview);
    suffixInput.addEventListener('input', updateValuePreview);
    updateValuePreview();
}

// Status Toggle Indicator
const statusToggle = document.getElementById('is_active');
const statusIndicator = document.getElementById('statusIndicator');
const statusIcon = document.getElementById('statusIcon');
const statusText = document.getElementById('statusText');
const statusDescription = document.getElementById('statusDescription');

function updateStatusIndicator() {
    if (statusToggle && statusIndicator && statusIcon && statusText && statusDescription) {
        if (statusToggle.checked) {
            statusIndicator.className = 'status-indicator active';
            statusIcon.className = 'fas fa-check-circle status-icon active';
            statusText.textContent = 'Active';
            statusDescription.textContent = 'This statistic will be visible';
        } else {
            statusIndicator.className = 'status-indicator inactive';
            statusIcon.className = 'fas fa-times-circle status-icon inactive';
            statusText.textContent = 'Inactive';
            statusDescription.textContent = 'This statistic will be hidden';
        }
    }
}

if (statusToggle) {
    statusToggle.addEventListener('change', updateStatusIndicator);
    updateStatusIndicator(); // Initialize on page load
}

// SweetAlert for delete confirmation
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const formId = this.getAttribute('data-form-id');
            swal({
                title: "Are you sure?",
                text: "This statistic will be permanently deleted.",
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
                Reset all stats to defaults? This will delete custom stats.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Cancel
                </button>
                <form action="{{ route('admin.home-settings.stats.reset', ['locale' => app()->getLocale()]) }}" method="POST" class="d-inline">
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

