@extends('layouts.admin')

@section('title', 'All Elevator & Escalator Solutions')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/admin-unified.css') }}">
@endpush

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="page-header d-flex justify-content-between align-items-center">
            <div>
                <h3>All Solutions</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10 mb-0">
                    <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><div class="text-tiny">Solutions</div></li>
                </ul>
            </div>
            <a class="btn primary-action-btn" href="{{ route('admin.product.add', ['locale' => app()->getLocale()]) }}">
                <i class="icon-plus me-1"></i> Add New Solution
            </a>
        </div>

        @if(Session::has('status'))
            <div class="alert alert-success mb-4">{{ Session::get('status') }}</div>
        @endif

        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
            @forelse ($products as $product)
            <div class="col">
                <div class="solution-card resource-card product-card">
                    <img src="{{ asset('uploads/products/thumbnails/' . ($product->main_image ?? 'default.png')) }}"
                         onerror="this.src='https://placehold.co/600x400/f8f9fa/ccc?text=Image'"
                         class="card-img-top" alt="{{ $product->name }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text">Application: {{ $product->category->name ?? 'N/A' }}</p>
                        <p class="card-text">Manufacturer: {{ $product->brand->name ?? 'N/A' }}</p>
                        <p class="card-text">Status: <span class="badge bg-light text-dark">{{ ucfirst($product->status) }}</span></p>
                        <div class="mt-auto">
                            <span class="badge bg-light text-dark">Updated: {{ $product->updated_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('admin.product.edit', ['locale' => app()->getLocale(), 'id' => $product->id]) }}" class="action-btn" title="Edit">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="#" class="action-btn delete-btn" title="Delete" data-form-id="delete-form-{{ $product->id }}">
                            <i class="fas fa-trash-alt"></i> Delete
                        </a>
                        <form id="delete-form-{{ $product->id }}" action="{{ route('admin.product.delete', ['locale' => app()->getLocale(), 'id' => $product->id]) }}" method="POST" class="d-none">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="empty-state">
                    <h4>No Solutions Found</h4>
                    <p>Get started by adding your first solution.</p>
                    <a href="{{ route('admin.product.add', ['locale' => app()->getLocale()]) }}" class="btn primary-action-btn">Add Solution</a>
                </div>
            </div>
            @endforelse
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $products->links('pagination::bootstrap-5') }}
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
                    text: "Once deleted, you will not be able to recover this solution and all its data!",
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
