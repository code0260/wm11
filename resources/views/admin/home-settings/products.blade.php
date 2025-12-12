@extends('layouts.admin')

@section('title', 'Homepage Products Settings')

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

/* Products Grid Container - CSS Grid for perfect alignment */
#products-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.25rem;
    align-items: stretch;
}

@media (min-width: 768px) {
    #products-container {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (min-width: 992px) {
    #products-container {
        grid-template-columns: repeat(3, 1fr);
    }
}

/* Product Card - Equal Height with Flexbox */
.product-item {
    display: flex;
    min-height: 100%;
}

.product-card {
    width: 100%;
    border: 2px solid var(--border-color);
    border-radius: 0.75rem; /* rounded-xl */
    padding: 1.25rem;
    background: white;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06); /* shadow-sm */
    display: flex;
    flex-direction: column;
    height: 100%;
    position: relative;
    overflow: hidden;
}

.product-card:hover {
    border-color: var(--brand-red);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); /* shadow-md */
    transform: translateY(-2px);
}

.product-card.selected {
    border-color: var(--brand-red);
    border-width: 2px;
    background: linear-gradient(to bottom, rgba(139, 0, 0, 0.03), rgba(139, 0, 0, 0.01));
    box-shadow: 0 4px 6px -1px rgba(139, 0, 0, 0.1), 0 2px 4px -1px rgba(139, 0, 0, 0.06);
}

.product-card.selected::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: var(--brand-red);
}

/* Checkbox Styling */
.product-checkbox {
    width: 20px;
    height: 20px;
    cursor: pointer;
    accent-color: var(--brand-red);
    flex-shrink: 0;
    margin-top: 0.25rem;
    margin-right: 0.75rem;
}

/* Card Content - Flexbox Column */
.product-card-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    min-width: 0;
    width: 100%;
}

/* Product Title - Truncated to 2 lines */
.product-card label {
    cursor: pointer;
    font-weight: 600;
    font-size: 1rem;
    line-height: 1.5;
    margin-bottom: 0.875rem;
    color: var(--text-dark);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    word-break: break-word;
    min-height: 3em; /* 2 lines * 1.5 line-height */
    max-height: 3em;
    transition: color 0.2s ease;
}

.product-card:hover label {
    color: var(--brand-red);
}

/* Image Container - Fixed Aspect Ratio (16:9) */
.product-image-wrapper {
    width: 100%;
    aspect-ratio: 16 / 9;
    border-radius: 0.5rem;
    overflow: hidden;
    margin-bottom: 0.875rem;
    background: #f8f9fa;
    flex-shrink: 0;
}

.product-image {
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center;
    transition: transform 0.3s ease;
    background: #f8f9fa;
}

.product-card:hover .product-image {
    transform: scale(1.05);
}

.product-image-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
    color: #9ca3af;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
}

/* Product Info - Pushed to bottom with flex-grow */
.product-info {
    margin-top: auto;
    padding-top: 0.875rem;
    border-top: 1px solid var(--border-color);
    flex-shrink: 0;
}

.product-info-item {
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
    line-height: 1.5;
    color: #6b7280;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.product-info-item:last-child {
    margin-bottom: 0;
}

.product-info-item strong {
    color: var(--text-dark);
    font-weight: 600;
    min-width: 70px;
    flex-shrink: 0;
}

.product-info-item span {
    flex: 1;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.product-info-item .badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
    border-radius: 0.375rem;
}

/* Search Box */
.search-box {
    margin-bottom: 1.5rem;
}

.search-box .form-control {
    border-radius: 0.5rem;
    border: 1px solid var(--border-color);
    padding: 0.75rem 1rem;
    transition: all 0.2s ease;
}

.search-box .form-control:focus {
    border-color: var(--brand-red);
    box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.1);
}

/* Selected Count */
#selected-count {
    font-weight: 600;
    color: var(--brand-red);
    margin-bottom: 1rem;
    font-size: 1rem;
}

/* Responsive adjustments */
@media (max-width: 767px) {
    #products-container {
        grid-template-columns: 1fr;
    }
    
    .product-card {
        padding: 1rem;
    }
}
</style>
@endpush

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="page-header d-flex justify-content-between align-items-center">
            <div>
                <h3><i class="fas fa-box me-2" style="color: var(--brand-red);"></i> Homepage Products Settings</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10 mb-0">
                    <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><a href="{{ route('admin.home-settings.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Home Settings</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><div class="text-tiny">Products</div></li>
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

        <form action="{{ route('admin.home-settings.products.update', ['locale' => app()->getLocale()]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-section">
                <div class="section-header">
                    <h4 class="section-title"><i class="fas fa-info-circle"></i> Instructions</h4>
                </div>
                <p class="mb-0">Select the products (solutions) you want to display on the homepage in the "Featured Solutions" section. Only published products are shown here.</p>
            </div>

            <div class="form-section">
                <div class="section-header">
                    <h4 class="section-title"><i class="fas fa-box"></i> Select Products</h4>
                </div>

                <div class="search-box">
                    <input type="text" 
                           id="product-search" 
                           class="form-control" 
                           placeholder="Search products by name...">
                </div>

                <div id="selected-count" class="mb-3" style="font-weight: 600; color: var(--brand-red);">
                    Selected: <span id="count">0</span> product(s)
                </div>

                <div id="products-container">
                    @foreach($products as $product)
                    <div class="product-item" data-product-name="{{ strtolower($product->name) }}">
                        <div class="product-card" data-product-id="{{ $product->id }}">
                            <div class="d-flex align-items-start">
                                <input type="checkbox" 
                                       name="featured_products[]" 
                                       value="{{ $product->id }}" 
                                       id="product_{{ $product->id }}"
                                       class="product-checkbox"
                                       @checked($product->is_featured)>
                                <div class="product-card-content">
                                    <label for="product_{{ $product->id }}">
                                        {{ $product->name }}
                                    </label>
                                    <div class="product-image-wrapper">
                                        @if($product->main_image)
                                        <img src="{{ asset('uploads/products/thumbnails/' . $product->main_image) }}" 
                                             alt="{{ $product->name }}" 
                                             class="product-image"
                                             onerror="this.onerror=null; this.src='https://placehold.co/400x225/f0f0f0/ccc?text=Image'">
                                        @else
                                        <div class="product-image-placeholder">
                                            <i class="fas fa-image"></i>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="product-info">
                                        <div class="product-info-item">
                                            <strong>Category:</strong>
                                            <span title="{{ $product->category->name ?? 'N/A' }}">{{ Str::limit($product->category->name ?? 'N/A', 30) }}</span>
                                        </div>
                                        <div class="product-info-item">
                                            <strong>Brand:</strong>
                                            <span title="{{ $product->brand->name ?? 'N/A' }}">{{ Str::limit($product->brand->name ?? 'N/A', 30) }}</span>
                                        </div>
                                        <div class="product-info-item">
                                            <strong>Status:</strong>
                                            <span class="badge bg-{{ $product->status == 'published' ? 'success' : 'secondary' }}">
                                                {{ ucfirst($product->status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                @if($products->isEmpty())
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    No published products found. Please publish some products first.
                </div>
                @endif
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.home-settings.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i> Cancel
                </a>
                <button type="submit" class="btn" style="background: var(--brand-red); color: white;">
                    <i class="fas fa-save me-1"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.product-checkbox');
    const searchInput = document.getElementById('product-search');
    const productsContainer = document.getElementById('products-container');
    
    function updateCount() {
        const selectedCount = document.querySelectorAll('.product-checkbox:checked').length;
        document.getElementById('count').textContent = selectedCount;
        
        // Update card styling
        checkboxes.forEach(cb => {
            const card = cb.closest('.product-card');
            if (card) {
                if (cb.checked) {
                    card.classList.add('selected');
                } else {
                    card.classList.remove('selected');
                }
            }
        });
    }
    
    // Search functionality
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            const productItems = document.querySelectorAll('.product-item');
            
            productItems.forEach(item => {
                const productName = item.getAttribute('data-product-name');
                if (productName.includes(searchTerm)) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }
    
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateCount();
        });
        
        // Click on card to toggle checkbox
        const card = checkbox.closest('.product-card');
        if (card) {
            card.addEventListener('click', function(e) {
                if (e.target.type !== 'checkbox' && e.target.tagName !== 'INPUT' && e.target.tagName !== 'LABEL') {
                    const cb = this.querySelector('.product-checkbox');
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

