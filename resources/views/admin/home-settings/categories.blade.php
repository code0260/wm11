@extends('layouts.admin')

@section('title', 'Homepage Categories Settings')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/admin-unified.css') }}">
<style>
.form-section {
    background: var(--surface-secondary);
    border-radius: var(--border-radius);
    padding: var(--spacing-lg);
    border: 1px solid var(--border-color);
    margin-bottom: var(--spacing-lg);
}
.category-card {
    border: 2px solid var(--border-color);
    border-radius: var(--border-radius);
    padding: 1rem;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
    cursor: pointer;
    background: white;
}
.category-card:hover {
    border-color: var(--brand-red);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}
.category-card.selected {
    border-color: var(--brand-red);
    background: rgba(139, 0, 0, 0.05);
}
.category-card input[type="checkbox"] {
    width: 20px;
    height: 20px;
    cursor: pointer;
    accent-color: var(--brand-red);
}
.category-image {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
}
.max-selected {
    color: var(--brand-red);
    font-weight: 600;
    margin-bottom: 1rem;
}
</style>
@endpush

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="page-header d-flex justify-content-between align-items-center">
            <div>
                <h3><i class="fas fa-th-large me-2" style="color: var(--brand-red);"></i> Homepage Categories Settings</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10 mb-0">
                    <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><a href="{{ route('admin.home-settings.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Home Settings</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><div class="text-tiny">Categories</div></li>
                </ul>
            </div>
        </div>

        @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <form action="{{ route('admin.home-settings.categories.update', ['locale' => app()->getLocale()]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-section">
                <div class="section-header">
                    <h4 class="section-title"><i class="fas fa-info-circle"></i> Instructions</h4>
                </div>
                <p class="mb-0">Select the categories you want to display on the homepage in the "Markets We Serve" section. Only selected categories will be shown. You can reorder them using the display order field.</p>
            </div>

            <div class="form-section">
                <div class="section-header">
                    <h4 class="section-title"><i class="fas fa-th-large"></i> Select Categories</h4>
                </div>

                <div id="selected-count" class="mb-3" style="font-weight: 600; color: var(--brand-red);">
                    Selected: <span id="count">0</span> category/categories
                </div>

                <div class="row">
                    @foreach($categories as $category)
                    <div class="col-md-6 col-lg-4">
                        <div class="category-card" data-category-id="{{ $category->id }}">
                            <div class="d-flex align-items-center">
                                <input type="checkbox" 
                                       name="featured_categories[]" 
                                       value="{{ $category->id }}" 
                                       id="category_{{ $category->id }}"
                                       class="category-checkbox me-3"
                                       @checked($category->is_featured_home)>
                                <div class="flex-grow-1">
                                    <label for="category_{{ $category->id }}" class="mb-2 d-block" style="cursor: pointer; font-weight: 600;">
                                        {{ $category->name }}
                                    </label>
                                    @if($category->image)
                                    <img src="{{ asset('uploads/categories/' . $category->image) }}" 
                                         alt="{{ $category->name }}" 
                                         class="category-image"
                                         onerror="this.src='https://placehold.co/80x80/f0f0f0/ccc?text=Image'">
                                    @else
                                    <div class="category-image d-flex align-items-center justify-content-center" style="background: #f0f0f0; color: #999;">
                                        <i class="fas fa-image fa-2x"></i>
                                    </div>
                                    @endif
                                    <div class="mt-2">
                                        <label class="small text-muted">Display Order:</label>
                                        <input type="number" 
                                               name="display_orders[{{ $category->id }}]" 
                                               value="{{ $category->home_display_order ?? '' }}" 
                                               class="form-control form-control-sm" 
                                               min="1" 
                                               placeholder="Order"
                                               style="width: 100px; display: inline-block;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.home-settings.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i> Cancel
                </a>
                <button type="submit" class="btn" style="background: var(--brand-red); color: white;" id="submit-btn">
                    <i class="fas fa-save me-1"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.category-checkbox');
    
    function updateCount() {
        const selectedCount = document.querySelectorAll('.category-checkbox:checked').length;
        document.getElementById('count').textContent = selectedCount;
        
        // Update card styling
        checkboxes.forEach(cb => {
            const card = cb.closest('.category-card');
            if (card) {
                if (cb.checked) {
                    card.classList.add('selected');
                } else {
                    card.classList.remove('selected');
                }
            }
        });
    }
    
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateCount();
        });
        
        // Click on card to toggle checkbox
        const card = checkbox.closest('.category-card');
        if (card) {
            card.addEventListener('click', function(e) {
                if (e.target.type !== 'checkbox' && e.target.tagName !== 'INPUT') {
                    const cb = this.querySelector('.category-checkbox');
                    if (cb) {
                        cb.checked = !cb.checked;
                        updateCount();
                    }
                }
            });
        }
    });
    
    // Initial count update
    updateCount();
});
</script>
@endsection

