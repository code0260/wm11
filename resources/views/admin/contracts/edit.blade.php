@extends('layouts.admin')

@section('title', 'Edit Contract: ' . $contract->contract_number)

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<style>
    /* Your existing styles remain here */
    :root {
        --brand-red: #A52A2A;
        --card-bg: #ffffff;
        --card-border: #e5e7eb;
        --input-bg: #f9fafb;
        --label-color: #374151;
    }
    .form-card { background-color: var(--card-bg); border: 1px solid var(--card-border); border-radius: 0.75rem; padding: 2rem; max-width: 800px; margin: 0 auto; }
    .form-card-title { font-size: 1.25rem; font-weight: 600; color: var(--brand-red); margin-bottom: 1.5rem; padding-bottom: 0.75rem; border-bottom: 1px solid var(--card-border); }
    .form-label { font-weight: 600; color: var(--label-color); }
    .form-control, .form-select { background-color: var(--input-bg); border-color: var(--card-border); }
    .primary-submit-btn { background-color: var(--brand-red); border-color: var(--brand-red); color: #fff; }
    .primary-submit-btn:hover { background-color: #842222; }
</style>
@endpush

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Edit Contract</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><a href="{{ route('admin.contracts.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Contracts</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><div class="text-tiny">Edit: {{ $contract->contract_number }}</div></li>
            </ul>
        </div>

        <div class="form-card">
            <h4 class="form-card-title"><i class="fas fa-edit"></i> Edit Contract Details</h4>

            <form method="POST" action="{{ route('admin.contracts.update', ['locale' => app()->getLocale(), 'contract' => $contract->id]) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="contract_type" class="form-label">Contract Type <span class="text-danger">*</span></label>
                    <select class="form-select @error('contract_type') is-invalid @enderror" id="contract_type" name="contract_type" required>
                        <option value="warranty" {{ old('contract_type', $contract->contract_type) == 'warranty' ? 'selected' : '' }}>Warranty Contract</option>
                        <option value="maintenance" {{ old('contract_type', $contract->contract_type) == 'maintenance' ? 'selected' : '' }}>Maintenance Contract</option>
                    </select>
                    @error('contract_type') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label for="user_id" class="form-label">Customer <span class="text-danger">*</span></label>
                    <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id" required>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id', $contract->user_id) == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label for="product_id" class="form-label">Company Product</label>
                    <select class="form-select @error('product_id') is-invalid @enderror" id="product_id" name="product_id">
                        <option value="">Select a product (if applicable)</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ old('product_id', $contract->product_id) == $product->id ? 'selected' : '' }}>
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('product_id') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>
                
                <div class="mb-3" id="external_product_name_container">
                    <label for="external_product_name" class="form-label">External Product Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('external_product_name') is-invalid @enderror" id="external_product_name" name="external_product_name" value="{{ old('external_product_name', $contract->external_product_name) }}" placeholder="Enter product name if not in the list above">
                    @error('external_product_name') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>

                <hr class="my-4">

                <div class="mb-3">
                    <label for="contract_number" class="form-label">Contract Number <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('contract_number') is-invalid @enderror" id="contract_number" name="contract_number" value="{{ old('contract_number', $contract->contract_number) }}" required>
                    @error('contract_number') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>
                
                <div class="mb-3">
                    <label for="motor_type" class="form-label">Motor Type</label>
                    <input type="text" list="product_names_list" class="form-control @error('motor_type') is-invalid @enderror" id="motor_type" name="motor_type" value="{{ old('motor_type', $contract->motor_type) }}" placeholder="Select or type motor type">
                    @error('motor_type') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label for="control_panel" class="form-label">Control Panel</label>
                    <input type="text" list="product_names_list" class="form-control @error('control_panel') is-invalid @enderror" id="control_panel" name="control_panel" value="{{ old('control_panel', $contract->control_panel) }}" placeholder="Select or type control panel">
                    @error('control_panel') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label for="elevator_condition" class="form-label">Elevator Condition</label>
                    <input type="text" class="form-control @error('elevator_condition') is-invalid @enderror" id="elevator_condition" name="elevator_condition" value="{{ old('elevator_condition', $contract->elevator_condition) }}" placeholder="e.g., New, Good, Needs repair">
                    @error('elevator_condition') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>

                <div id="warranty_fields_container">
                    <hr class="my-4">
                    <h5 class="mb-3">Warranty Details</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="warranty_start_date" class="form-label">Warranty Start Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('warranty_start_date') is-invalid @enderror" id="warranty_start_date" name="warranty_start_date" value="{{ old('warranty_start_date', $contract->warranty_start_date ? \Carbon\Carbon::parse($contract->warranty_start_date)->format('Y-m-d') : '') }}">
                            @error('warranty_start_date') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="warranty_end_date" class="form-label">Warranty End Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('warranty_end_date') is-invalid @enderror" id="warranty_end_date" name="warranty_end_date" value="{{ old('warranty_end_date', $contract->warranty_end_date ? \Carbon\Carbon::parse($contract->warranty_end_date)->format('Y-m-d') : '') }}">
                            @error('warranty_end_date') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="warranty_type" class="form-label">Warranty Type <span class="text-danger">*</span></label>
                        <select class="form-select @error('warranty_type') is-invalid @enderror" id="warranty_type" name="warranty_type">
                            <option value="">Select Type</option>
                            <option value="Full" {{ old('warranty_type', $contract->warranty_type) == 'Full' ? 'selected' : '' }}>Full Warranty</option>
                            <option value="Limited" {{ old('warranty_type', $contract->warranty_type) == 'Limited' ? 'selected' : '' }}>Limited Warranty</option>
                            <option value="Extended" {{ old('warranty_type', $contract->warranty_type) == 'Extended' ? 'selected' : '' }}>Extended Warranty</option>
                        </select>
                        @error('warranty_type') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <hr class="my-4">

                <div class="mb-3">
                    <label for="number_of_scheduled_maintenances" class="form-label">Number of Scheduled Maintenances (Annual)</label>
                    <input type="number" class="form-control @error('number_of_scheduled_maintenances') is-invalid @enderror" id="number_of_scheduled_maintenances" name="number_of_scheduled_maintenances" value="{{ old('number_of_scheduled_maintenances', $contract->number_of_scheduled_maintenances ?? 0) }}" min="0">
                    @error('number_of_scheduled_maintenances') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="d-flex justify-content-end border-top pt-4 mt-3">
                    <a href="{{ route('admin.contracts.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn primary-submit-btn">
                        <i class="fas fa-save me-1"></i> Update Contract
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<datalist id="product_names_list">
    @foreach($products as $product)
        <option value="{{ $product->name }}">
    @endforeach
</datalist>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const contractTypeSelect = document.getElementById('contract_type');
    const warrantyFieldsContainer = document.getElementById('warranty_fields_container');
    const productIdSelect = document.getElementById('product_id');
    const externalProductNameContainer = document.getElementById('external_product_name_container');

    function toggleWarrantyFields() {
        if (contractTypeSelect.value === 'maintenance') {
            warrantyFieldsContainer.style.display = 'none';
        } else {
            warrantyFieldsContainer.style.display = 'block';
        }
    }

    function toggleExternalProductField() {
        if (productIdSelect.value) {
             externalProductNameContainer.style.display = 'none';
        } else {
             externalProductNameContainer.style.display = 'block';
        }
    }

    contractTypeSelect.addEventListener('change', toggleWarrantyFields);
    productIdSelect.addEventListener('change', toggleExternalProductField);

    toggleWarrantyFields();
    toggleExternalProductField();
});
</script>
@endpush