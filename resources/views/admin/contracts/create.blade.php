@extends('layouts.admin')

@section('title', 'Create New Contract')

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
            <h3>Create New Contract</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><a href="{{ route('admin.contracts.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Contracts</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><div class="text-tiny">Create Contract</div></li>
            </ul>
        </div>

        <div class="form-card">
            <h4 class="form-card-title"><i class="fas fa-file-contract"></i> New Contract Details</h4>

            <form method="POST" action="{{ route('admin.contracts.store', ['locale' => app()->getLocale(), 'user' => $selectedUserId]) }}">
                @csrf

                <div class="mb-3">
                    <label for="contract_type" class="form-label">Contract Type <span class="text-danger">*</span></label>
                    <select class="form-select @error('contract_type') is-invalid @enderror" id="contract_type" name="contract_type" required>
                        <option value="warranty" {{ old('contract_type', 'warranty') == 'warranty' ? 'selected' : '' }}>Warranty Contract</option>
                        <option value="maintenance" {{ old('contract_type') == 'maintenance' ? 'selected' : '' }}>Maintenance Contract</option>
                    </select>
                    @error('contract_type') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label for="user_id" class="form-label">Customer <span class="text-danger">*</span></label>
                    <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id" required>
                        <option value="">Select Customer</option>
                        @foreach($users as $userOption)
                            <option value="{{ $userOption->id }}" {{ old('user_id', $selectedUserId) == $userOption->id ? 'selected' : '' }}>
                                {{ $userOption->name }} ({{ $userOption->email }})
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
                            <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('product_id') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>
                
                <div class="mb-3">
                    <label for="external_product_name" class="form-label">External Product Name</label>
                    <input type="text" class="form-control @error('external_product_name') is-invalid @enderror" id="external_product_name" name="external_product_name" value="{{ old('external_product_name') }}" placeholder="Enter product name if not in the list above">
                    @error('external_product_name') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>

                <hr class="my-4">

                <div class="mb-3">
                    <label for="contract_number" class="form-label">Contract Number <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('contract_number') is-invalid @enderror" id="contract_number" name="contract_number" value="{{ old('contract_number') }}" required>
                    @error('contract_number') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>
                
                <div class="mb-3">
                    <label for="motor_type" class="form-label">Motor Type</label>
                    <input type="text" list="product_names_list" class="form-control @error('motor_type') is-invalid @enderror" id="motor_type" name="motor_type" value="{{ old('motor_type') }}" placeholder="Select or type motor type">
                    @error('motor_type') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label for="control_panel" class="form-label">Control Panel</label>
                    <input type="text" list="product_names_list" class="form-control @error('control_panel') is-invalid @enderror" id="control_panel" name="control_panel" value="{{ old('control_panel') }}" placeholder="Select or type control panel">
                    @error('control_panel') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label for="elevator_condition" class="form-label">Elevator Condition</label>
                    <input type="text" class="form-control @error('elevator_condition') is-invalid @enderror" id="elevator_condition" name="elevator_condition" value="{{ old('elevator_condition') }}" placeholder="e.g., New, Good, Needs repair">
                    @error('elevator_condition') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>

                <div id="warranty_fields_container">
                    <hr class="my-4">
                    <h5 class="mb-3">Warranty Details</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="warranty_start_date" class="form-label">Warranty Start Date</label>
                            <input type="date" class="form-control @error('warranty_start_date') is-invalid @enderror" id="warranty_start_date" name="warranty_start_date" value="{{ old('warranty_start_date') }}">
                            @error('warranty_start_date') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="warranty_end_date" class="form-label">Warranty End Date</label>
                            <input type="date" class="form-control @error('warranty_end_date') is-invalid @enderror" id="warranty_end_date" name="warranty_end_date" value="{{ old('warranty_end_date') }}">
                            @error('warranty_end_date') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="warranty_type" class="form-label">Warranty Type</label>
                        <select class="form-select @error('warranty_type') is-invalid @enderror" id="warranty_type" name="warranty_type">
                            <option value="">Select Type</option>
                            <option value="Full" {{ old('warranty_type') == 'Full' ? 'selected' : '' }}>Full Warranty</option>
                            <option value="Limited" {{ old('warranty_type') == 'Limited' ? 'selected' : '' }}>Limited Warranty</option>
                            <option value="Extended" {{ old('warranty_type') == 'Extended' ? 'selected' : '' }}>Extended Warranty</option>
                        </select>
                        @error('warranty_type') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <hr class="my-4">
                <h5 class="mb-3">Scheduled Maintenance Details</h5>

                <div class="mb-3">
                    <label for="number_of_scheduled_maintenances" class="form-label">Number of Scheduled Maintenances (Annual)</label>
                    <input type="number" class="form-control @error('number_of_scheduled_maintenances') is-invalid @enderror" id="number_of_scheduled_maintenances" name="number_of_scheduled_maintenances" value="{{ old('number_of_scheduled_maintenances', 0) }}" min="0">
                    <div class="form-text">Specify the number of periodic maintenance visits included per year in this contract.</div>
                    @error('number_of_scheduled_maintenances') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="maintenance_frequency_value" class="form-label">Maintenance Frequency (Value)</label>
                        <input type="number" class="form-control @error('maintenance_frequency_value') is-invalid @enderror" id="maintenance_frequency_value" name="maintenance_frequency_value" value="{{ old('maintenance_frequency_value') }}" placeholder="e.g., 3, 6">
                        @error('maintenance_frequency_value') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="maintenance_frequency_unit" class="form-label">Maintenance Frequency (Unit)</label>
                        <select name="maintenance_frequency_unit" id="maintenance_frequency_unit" class="form-select @error('maintenance_frequency_unit') is-invalid @enderror">
                            <option value="">Select Unit</option>
                            <option value="day" {{ old('maintenance_frequency_unit') == 'day' ? 'selected' : '' }}>Day(s)</option>
                            <option value="week" {{ old('maintenance_frequency_unit') == 'week' ? 'selected' : '' }}>Week(s)</option>
                            <option value="month" {{ old('maintenance_frequency_unit') == 'month' ? 'selected' : '' }}>Month(s)</option>
                            <option value="quarter" {{ old('maintenance_frequency_unit') == 'quarter' ? 'selected' : '' }}>Quarter(s) (3 Months)</option>
                            <option value="year" {{ old('maintenance_frequency_unit') == 'year' ? 'selected' : '' }}>Year(s)</option>
                        </select>
                        @error('maintenance_frequency_unit') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end border-top pt-4 mt-3">
                    <a href="{{ route('admin.contracts.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn primary-submit-btn">
                        <i class="fas fa-check-circle me-1"></i> Create Contract
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- قائمة لمساعدة الإدخال التلقائي --}}
<datalist id="product_names_list">
    @foreach($products as $product)
        <option value="{{ $product->name }}">
    @endforeach
</datalist>

@endsection
 