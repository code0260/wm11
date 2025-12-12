@extends('layouts.admin')

@section('title', 'Manage Applications / Use Cases')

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
                <h3>Applications / Use Cases</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10 mb-0">
                    <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><div class="text-tiny">Applications</div></li>
                </ul>
            </div>
            <a class="btn primary-action-btn" href="{{ route('admin.category.add', ['locale' => app()->getLocale()]) }}">
                <i class="icon-plus me-1"></i> Add New Application
            </a>
        </div>

        @if(Session::has('status'))
            <div class="alert alert-success mb-4">{{ Session::get('status') }}</div>
        @endif

        {{-- Cards Grid --}}
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
            @forelse ($categories as $category)
            <div class="col">
                <div class="application-card resource-card">
                    <img src="{{ asset('uploads/categories/' . $category->image) }}"
                         onerror="this.src='https://placehold.co/600x400/f8f9fa/ccc?text=Image'"
                         class="card-img-top" alt="{{ $category->name }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $category->name }}</h5>
                        <p class="card-text">Slug: {{ $category->slug }}</p>
                        <div class="mt-auto">
                            <span class="badge bg-light text-dark">{{ $category->products_count ?? 0 }} Solutions</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('admin.category.edit', ['locale' => app()->getLocale(), 'id' => $category->id]) }}" class="action-btn" title="Edit">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="#" class="action-btn delete-btn" title="Delete" data-form-id="delete-form-{{ $category->id }}">
                            <i class="fas fa-trash-alt"></i> Delete
                        </a>
                        <form id="delete-form-{{ $category->id }}" action="{{ route('admin.category.delete', ['locale' => app()->getLocale(), 'id' => $category->id]) }}" method="POST" class="d-none">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="empty-state">
                    <h4>No Applications Found</h4>
                    <p>Get started by adding your first application.</p>
                    <a href="{{ route('admin.category.add', ['locale' => app()->getLocale()]) }}" class="btn primary-action-btn">Add Application</a>
                </div>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-5 d-flex justify-content-center">
            {{ $categories->links('pagination::bootstrap-5') }}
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
                    text: "Deleting this application will not delete the solutions within it, but they will become uncategorized.",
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
