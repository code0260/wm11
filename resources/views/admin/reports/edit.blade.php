@extends('layouts.admin')

@section('title', 'Edit Report')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<style>
    /* These styles ensure consistency with your create page */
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
    .primary-submit-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background-color: var(--brand-red);
        border-color: var(--brand-red);
        color: #fff;
        padding: 0.6rem 1.2rem;
        border-radius: 0.375rem;
        font-weight: 500;
        transition: background-color 0.2s;
    }
    .primary-submit-btn:hover { background-color: #842222; }
</style>
@endpush

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Edit Report: {{ $report->title }}</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><a href="{{ route('admin.reports.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Reports</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><div class="text-tiny">Edit</div></li>
            </ul>
        </div>

        <div class="form-card">
            <h4 class="form-card-title"><i class="fas fa-edit"></i> Edit Report Details</h4>

            <form method="POST" action="{{ route('admin.reports.update', ['locale' => app()->getLocale(), 'report' => $report->id]) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="contract_id" class="form-label">Contract</label>
                        <select class="form-select @error('contract_id') is-invalid @enderror" id="contract_id" name="contract_id" required>
                            @foreach ($contracts as $contract)
                                <option value="{{ $contract->id }}" {{ old('contract_id', $report->contract_id) == $contract->id ? 'selected' : '' }}>
                                    #{{ $contract->contract_number }} ({{ $contract->user->name }})
                                </option>
                            @endforeach
                        </select>
                        @error('contract_id')<span class="text-danger small mt-1">{{ $message }}</span>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="report_date" class="form-label">Report Date</label>
                        <input type="date" class="form-control @error('report_date') is-invalid @enderror" name="report_date" value="{{ old('report_date', $report->report_date->format('Y-m-d')) }}" required>
                        @error('report_date')<span class="text-danger small mt-1">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label">Report Title</label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title', $report->title) }}" required>
                    @error('title')<span class="text-danger small mt-1">{{ $message }}</span>@enderror
                </div>

                <div class="mb-3">
                    <label for="report_file" class="form-label">Upload New File (Optional)</label>
                    <input type="file" class="form-control @error('report_file') is-invalid @enderror" name="report_file">
                    <div class="form-text">
                        Leave blank to keep the current file:
                        <a href="{{ route('admin.reports.show', ['locale' => app()->getLocale(), 'report' => $report->id]) }}" target="_blank" style="text-decoration: underline; color: var(--brand-red);">View Current File</a>
                    </div>
                    @error('report_file')<span class="text-danger small mt-1">{{ $message }}</span>@enderror
                </div>

                <div class="d-flex justify-content-end border-top pt-4 mt-3">
                    <a href="{{ route('admin.reports.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn primary-submit-btn">
                        <i class="fas fa-save"></i> Update Report
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection