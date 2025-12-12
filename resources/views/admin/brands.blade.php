@extends('layouts.admin')

@section('title', 'Manage Manufacturers')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/admin-unified.css') }}">
@endpush

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        {{-- Header --}}
        <div class="page-header d-flex justify-content-between align-items-center">
            <div>
                <h3>Manufacturers</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10 mb-0">
                    <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><div class="text-tiny">Manufacturers</div></li>
                </ul>
            </div>
            <a class="btn primary-action-btn" href="{{ route('admin.brand.add', ['locale' => app()->getLocale()]) }}">
                <i class="icon-plus me-1"></i> Add New Manufacturer
            </a>
        </div>

        @if(Session::has('status'))
            <div class="alert alert-success mb-4">{{ Session::get('status') }}</div>
        @endif

        {{-- Cards Grid --}}
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-4">
            @forelse ($brands as $brand)
            <div class="col">
                <div class="manufacturer-card resource-card">
                    <div class="brand-logo-card">
                        <img src="{{ asset('uploads/brands/' . $brand->image) }}"
                             onerror="this.src='https://placehold.co/400x200/f8f9fa/ccc?text=Logo'"
                             alt="{{ $brand->name }}"
                             class="brand-logo-image"
                             loading="lazy"
                             decoding="async">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $brand->name }}</h5>
                        <p class="card-text">Slug: {{ $brand->slug }}</p>
                        <div class="mt-auto">
                            <span class="badge bg-light text-dark">{{ $brand->products_count ?? 0 }} Solutions</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('admin.brand.edit', ['locale' => app()->getLocale(), 'id' => $brand->id]) }}" class="action-btn" title="Edit">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="#" class="action-btn delete-btn" title="Delete" data-form-id="delete-form-{{ $brand->id }}">
                            <i class="fas fa-trash-alt"></i> Delete
                        </a>
                        <form id="delete-form-{{ $brand->id }}" action="{{ route('admin.brand.delete', ['locale' => app()->getLocale(), 'id' => $brand->id]) }}" method="POST" class="d-none">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="empty-state">
                    <h4>No Manufacturers Found</h4>
                    <p>Get started by adding your first manufacturer.</p>
                    <a href="{{ route('admin.brand.add', ['locale' => app()->getLocale()]) }}" class="btn primary-action-btn">Add Manufacturer</a>
                </div>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-5 d-flex justify-content-center">
            {{ $brands->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const formId = this.getAttribute('data-form-id');
                swal({
                    title: "Are you sure?",
                    text: "Deleting this manufacturer will not delete their solutions, but the solutions will no longer be assigned to this manufacturer.",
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
@endpush
