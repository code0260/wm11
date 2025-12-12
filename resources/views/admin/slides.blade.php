@extends('layouts.admin')

@section('title', 'Manage Homepage Slider')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/admin-unified.css') }}">
@endpush

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="page-header d-flex justify-content-between align-items-center">
            <div>
                <h3>Homepage Slider</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10 mb-0">
                    <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><div class="text-tiny">Slider</div></li>
                </ul>
            </div>
            <a class="btn primary-action-btn" href="{{ route('admin.slide.add', ['locale' => app()->getLocale()]) }}">
                <i class="icon-plus me-1"></i> Add New Slide
            </a>
        </div>

        @if(Session::has('status'))
            <div class="alert alert-success mb-4">{{ Session::get('status') }}</div>
        @endif

        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
            @forelse ($slides as $slide)
            <div class="col">
                <div class="slide-card resource-card">
                    <img src="{{ asset('uploads/slides/' . $slide->image) }}"
                         onerror="this.src='https://placehold.co/1200x600/f8f9fa/ccc?text=Image'"
                         class="card-img-top" alt="{{ $slide->title }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $slide->title }}</h5>
                        <p class="card-text">{{ $slide->tagline }}</p>
                    </div>
                    <div class="card-footer">
                        <div>
                            @if($slide->status)
                                <span class="status-badge status-active">Active</span>
                            @else
                                <span class="status-badge status-inactive">Inactive</span>
                            @endif
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.slide.edit', ['locale' => app()->getLocale(), 'id' => $slide->id]) }}" class="action-btn" title="Edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="#" class="action-btn delete-btn" title="Delete" data-form-id="delete-form-{{ $slide->id }}">
                                <i class="fas fa-trash-alt"></i> Delete
                            </a>
                            <form id="delete-form-{{ $slide->id }}" action="{{ route('admin.slide.delete', ['locale' => app()->getLocale(), 'id' => $slide->id]) }}" method="POST" class="d-none">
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
                    <h4>No Slides Found</h4>
                    <p>Get started by adding your first slide for the homepage.</p>
                    <a href="{{ route('admin.slide.add', ['locale' => app()->getLocale()]) }}" class="btn primary-action-btn">Add Slide</a>
                </div>
            </div>
            @endforelse
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $slides->links('pagination::bootstrap-5') }}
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
                    text: "This slide will be permanently deleted.",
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
