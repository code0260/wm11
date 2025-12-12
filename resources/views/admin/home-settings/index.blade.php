@extends('layouts.admin')

@section('title', 'Home Page Settings')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/admin-unified.css') }}">
@endpush

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="page-header d-flex justify-content-between align-items-center">
            <div>
                <h3>Home Page Settings</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10 mb-0">
                    <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><div class="text-tiny">Home Page Settings</div></li>
                </ul>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
            <div class="col">
                <div class="card resource-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-box me-3" style="width: 50px; height: 50px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-image fa-lg text-primary"></i>
                            </div>
                            <h5 class="card-title mb-0">Hero Section</h5>
                        </div>
                        <p class="card-text text-muted">Manage hero background image, slogan, and CTA button</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('admin.home-settings.hero', ['locale' => app()->getLocale()]) }}" class="action-btn w-100" title="Manage Hero Section">
                            <i class="fas fa-cog me-1"></i> Manage
                        </a>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card resource-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-box me-3" style="width: 50px; height: 50px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-star fa-lg text-warning"></i>
                            </div>
                            <h5 class="card-title mb-0">Why Choose Us</h5>
                        </div>
                        <p class="card-text text-muted">Manage why choose us items and features</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('admin.home-settings.why-choose-us', ['locale' => app()->getLocale()]) }}" class="action-btn w-100" title="Manage Why Choose Us">
                            <i class="fas fa-cog me-1"></i> Manage
                        </a>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card resource-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-box me-3" style="width: 50px; height: 50px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-tools fa-lg text-info"></i>
                            </div>
                            <h5 class="card-title mb-0">Services</h5>
                        </div>
                        <p class="card-text text-muted">Manage services section items</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('admin.home-settings.services', ['locale' => app()->getLocale()]) }}" class="action-btn w-100" title="Manage Services">
                            <i class="fas fa-cog me-1"></i> Manage
                        </a>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card resource-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-box me-3" style="width: 50px; height: 50px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-quote-left fa-lg text-success"></i>
                            </div>
                            <h5 class="card-title mb-0">Testimonials</h5>
                        </div>
                        <p class="card-text text-muted">Manage customer testimonials</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('admin.home-settings.testimonials', ['locale' => app()->getLocale()]) }}" class="action-btn w-100" title="Manage Testimonials">
                            <i class="fas fa-cog me-1"></i> Manage
                        </a>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card resource-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-box me-3" style="width: 50px; height: 50px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-newspaper fa-lg text-danger"></i>
                            </div>
                            <h5 class="card-title mb-0">News</h5>
                        </div>
                        <p class="card-text text-muted">Manage news and blog items</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('admin.home-settings.news', ['locale' => app()->getLocale()]) }}" class="action-btn w-100" title="Manage News">
                            <i class="fas fa-cog me-1"></i> Manage
                        </a>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card resource-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-box me-3" style="width: 50px; height: 50px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-map-marker-alt fa-lg text-primary"></i>
                            </div>
                            <h5 class="card-title mb-0">Location</h5>
                        </div>
                        <p class="card-text text-muted">Manage location and contact information</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('admin.home-settings.location', ['locale' => app()->getLocale()]) }}" class="action-btn w-100" title="Manage Location">
                            <i class="fas fa-cog me-1"></i> Manage
                        </a>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card resource-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-box me-3" style="width: 50px; height: 50px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-chart-bar fa-lg text-info"></i>
                            </div>
                            <h5 class="card-title mb-0">Statistics</h5>
                        </div>
                        <p class="card-text text-muted">Manage statistics and numbers</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('admin.home-settings.stats', ['locale' => app()->getLocale()]) }}" class="action-btn w-100" title="Manage Statistics">
                            <i class="fas fa-cog me-1"></i> Manage
                        </a>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card resource-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-box me-3" style="width: 50px; height: 50px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-bullhorn fa-lg text-warning"></i>
                            </div>
                            <h5 class="card-title mb-0">Call to Action</h5>
                        </div>
                        <p class="card-text text-muted">Manage CTA section content</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('admin.home-settings.cta', ['locale' => app()->getLocale()]) }}" class="action-btn w-100" title="Manage CTA">
                            <i class="fas fa-cog me-1"></i> Manage
                        </a>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card resource-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-box me-3" style="width: 50px; height: 50px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-th-large fa-lg" style="color: var(--brand-red);"></i>
                            </div>
                            <h5 class="card-title mb-0">Categories (Markets)</h5>
                        </div>
                        <p class="card-text text-muted">Select 3 categories to display on homepage</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('admin.home-settings.categories', ['locale' => app()->getLocale()]) }}" class="action-btn w-100" title="Manage Categories">
                            <i class="fas fa-cog me-1"></i> Manage
                        </a>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card resource-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-box me-3" style="width: 50px; height: 50px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-tags fa-lg" style="color: var(--brand-red);"></i>
                            </div>
                            <h5 class="card-title mb-0">Brands</h5>
                        </div>
                        <p class="card-text text-muted">Select brands to display on homepage</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('admin.home-settings.brands', ['locale' => app()->getLocale()]) }}" class="action-btn w-100" title="Manage Brands">
                            <i class="fas fa-cog me-1"></i> Manage
                        </a>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card resource-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-box me-3" style="width: 50px; height: 50px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-box fa-lg" style="color: var(--brand-red);"></i>
                            </div>
                            <h5 class="card-title mb-0">Products (Solutions)</h5>
                        </div>
                        <p class="card-text text-muted">Select products to display on homepage</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('admin.home-settings.products', ['locale' => app()->getLocale()]) }}" class="action-btn w-100" title="Manage Products">
                            <i class="fas fa-cog me-1"></i> Manage
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

