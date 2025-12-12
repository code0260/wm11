<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'White Meteors') }}</title>

    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <meta name="author" content="surfside media" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/animate.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/animation.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/bootstrap-select.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('font/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('icon/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('images/favicon.ico') }}">
    <link rel="apple-touch-icon-precomposed" href="{{ asset('images/favicon.ico') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/sweetalert.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/custom.css') }}">
      @stack("styles")
</head>
<body class="body">
    <div id="wrapper">
        <div id="page" class="">
            <div class="layout-wrap">

                <!-- <div id="preload" class="preload-container">
    <div class="preloading">
        <span></span>
    </div>
</div> -->

              {{-- Corrected Admin Sidebar with Professional Icons --}}
<div class="section-menu-left">
    <div class="box-logo">
        <a href="{{route('admin.index', ['locale' => app()->getLocale()])}}" id="site-logo-inner">
<img class="" id="logo_header_1" alt="Company Logo" src="{{ asset('images/logo/WM_logo_transparent_cleaned.png') }}" width="120" height="50">        </a>
        <div class="button-show-hide">
            <i class="icon-menu-left"></i>
        </div>
    </div>
    <div class="center">
        <div class="center-item">
            <div class="center-heading">Main Home</div>
            <ul class="menu-list">
                <li class="menu-item">
                    <a href="{{route('admin.index', ['locale' => app()->getLocale()])}}" class="{{ request()->routeIs('admin.index') ? 'active' : '' }}">
                        {{-- Icon for Dashboard --}}
                        <div class="icon"><i class="fas fa-tachometer-alt"></i></div>
                        <div class="text">Dashboard</div>
                    </a>
                </li>
            </ul>
        </div>
        <div class="center-item">
            <div class="center-heading">Content Management</div>
            <ul class="menu-list">
                <li class="menu-item has-children">
                    <a href="javascript:void(0);" class="menu-item-button">
                        {{-- Icon for Products/Elevators --}}
                        <div class="icon"><i class="fas fa-archway"></i></div>
                        <div class="text">Products</div>
                    </a>
                    <ul class="sub-menu">
                        <li class="sub-menu-item">
                            <a href="{{route('admin.product.add', ['locale' => app()->getLocale()])}}"><div class="text">Add Product</div></a>
                        </li>
                        <li class="sub-menu-item">
                            <a href="{{route('admin.products', ['locale' => app()->getLocale()])}}"><div class="text">All Products</div></a>
                        </li>
                    </ul>
                </li>
                <li class="menu-item has-children">
                    <a href="javascript:void(0);" class="menu-item-button">
                        {{-- Icon for Brands --}}
                        <div class="icon"><i class="fas fa-copyright"></i></div>
                        <div class="text">Make </div>
                    </a>
                    <ul class="sub-menu">
                        <li class="sub-menu-item">
                            <a href="{{route('admin.brand.add', ['locale' => app()->getLocale()])}}"><div class="text">New Make </div></a>
                        </li>
                        <li class="sub-menu-item">
                            <a href="{{route('admin.brands', ['locale' => app()->getLocale()])}}"><div class="text">All Make </div></a>
                        </li>
                    </ul>
                </li>
                <li class="menu-item has-children">
                    <a href="javascript:void(0);" class="menu-item-button">
                        {{-- Icon for Categories --}}
                        <div class="icon"><i class="fas fa-sitemap"></i></div>
                        <div class="text">Category</div>
                    </a>
                    <ul class="sub-menu">
                        <li class="sub-menu-item">
                            <a href="{{route('admin.category.add', ['locale' => app()->getLocale()])}}"><div class="text">New Category</div></a>
                        </li>
                        <li class="sub-menu-item">
                            <a href="{{route('admin.categories', ['locale' => app()->getLocale()])}}"><div class="text">All Categories</div></a>
                        </li>
                    </ul>
                </li>
               <li class="menu-item has-children"> {{-- <-- CHANGED --}}
    <a href="javascript:void(0);" class="menu-item-button {{ request()->routeIs('admin.slide.*') || request()->routeIs('admin.slides') ? 'active' : '' }}"> {{-- <-- CHANGED --}}
        <div class="icon"><i class="fas fa-images"></i></div>
        <div class="text">Slider</div>
    </a>
    <ul class="sub-menu"> {{-- <-- ADDED --}}
        <li class="sub-menu-item">
            <a href="{{route('admin.slide.add', ['locale' => app()->getLocale()])}}"><div class="text">New Slide</div></a>
                        </li>
                        <li class="sub-menu-item">
            <a href="{{route('admin.slides', ['locale' => app()->getLocale()])}}"><div class="text">All Slides</div></a>
        </li>
    </ul>
</li>
                <li class="menu-item has-children">
                    <a href="javascript:void(0);" class="menu-item-button {{ request()->routeIs('admin.home-settings.*') ? 'active' : '' }}">
                        <div class="icon"><i class="fas fa-home"></i></div>
                        <div class="text">Home Page</div>
                    </a>
                    <ul class="sub-menu">
                        <li class="sub-menu-item">
                            <a href="{{route('admin.home-settings.index', ['locale' => app()->getLocale()])}}"><div class="text">Settings</div></a>
                        </li>
                    </ul>
                </li>
                <li class="menu-item">
                    <a href="{{route('admin.login-settings.index', ['locale' => app()->getLocale()])}}" class="{{ request()->routeIs('admin.login-settings.*') ? 'active' : '' }}">
                        <div class="icon"><i class="fas fa-sign-in-alt"></i></div>
                        <div class="text">Login Page</div>
                    </a>
                </li>
            </ul>
        </div>
         <div class="center-item">
            <div class="center-heading">User Management</div>
            <ul class="menu-list">
                <li class="menu-item">
                    <a href="{{ route('admin.users.index', ['locale' => app()->getLocale()]) }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        {{-- Icon for Customers/Users --}}
                        <div class="icon"><i class="fas fa-users"></i></div>
                        <div class="text">Customers</div>
                    </a>
                </li>
                {{-- In resources/views/layouts/admin.blade.php --}}
<li class="menu-item">
    <a href="{{ route('admin.contacts', ['locale' => app()->getLocale()]) }}" class="{{ request()->routeIs('admin.contacts') ? 'active' : '' }}">
        <div class="icon"><i class="fas fa-envelope"></i></div>
        <div class="text">Contact Messages</div>
    </a>
</li>
            </ul>
        </div>
         {{-- ========================================================== --}}
        {{-- == ADD THIS NEW SECTION FOR CONTRACT MANAGEMENT         == --}}
        {{-- ========================================================== --}}
        <div class="center-item">
            <div class="center-heading">Contract Management</div>
            <ul class="menu-list">
                <li class="menu-item">
                    <a href="{{ route('admin.contracts.index', ['locale' => app()->getLocale()]) }}" class="{{ request()->routeIs('admin.contracts.*') ? 'active' : '' }}">
                        {{-- Icon for Contracts --}}
                        <div class="icon"><i class="fas fa-file-signature"></i></div>
                        <div class="text">All Contracts</div>
                    </a>
                </li>
      {{-- START: CORRECTED Reports Link --}}
<li class="menu-item">
    <a href="{{ route('admin.reports.index', ['locale' => app()->getLocale()]) }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
        <div class="icon"><i class="fas fa-clipboard-list"></i></div>
        <div class="text">Reports</div>
    </a>
</li>
{{-- END: CORRECTED Reports Link --}}
            </ul>
        </div>
        {{-- ========================================================== --}}
        {{-- == END OF NEW SECTION                                   == --}}
        {{-- ========================================================== --}}
 {{-- ========================================================== --}}
        {{-- == ADD THIS NEW SECTION FOR MAINTENANCE               == --}}
        {{-- ========================================================== --}}
        <div class="center-item">
            <div class="center-heading">Maintenance</div>
            <ul class="menu-list">
                <li class="menu-item">
                    <a href="{{ route('admin.maintenance-appointments.index', ['locale' => app()->getLocale()]) }}" class="{{ request()->routeIs('admin.maintenance-appointments.*') ? 'active' : '' }}">
                        <div class="icon"><i class="fas fa-calendar-check"></i></div>
                        <div class="text">All Maintenance</div>
                    </a>
                </li>
            </ul>
        </div>
        {{-- ========================================================== --}}
        {{-- == END OF NEW SECTION                                   == --}}
        {{-- ========================================================== --}}

        <div class="center-item">
            <div class="center-heading">System</div>
             <ul class="menu-list">
                <li class="menu-item">
            {{-- CHANGE THIS HREF --}}
            <a href="{{ route('admin.settings.account', ['locale' => app()->getLocale()]) }}">
                <div class="icon"><i class="fas fa-cog"></i></div>
                <div class="text">Settings</div>
            </a>
        </li>
                <li class="menu-item">
                    <form method="POST" action="{{route('logout', ['locale' => app()->getLocale()])}}" id="logout-form">
                        @csrf
                        <a href="{{route('logout', ['locale' => app()->getLocale()])}}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            {{-- Icon for Logout --}}
                            <div class="icon"><i class="fas fa-sign-out-alt"></i></div>
                            <div class="text">Logout</div>
                        </a>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>

{{-- IMPORTANT: Ensure Font Awesome is loaded in your <head> --}}
{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> --}}

                <div class="section-content-right">

                    <div class="header-dashboard">
                        <div class="wrap">
                            <div class="header-left">
                                <a href="index-2.html">
                                    <img class="" id="logo_header_mobile" alt="" src="images/logo/WM_logo_transparent_cleaned.png"
                                        data-light="images/logo/WM_logo_transparent_cleaned.png" data-dark="images/logo/WM_logo_transparent_cleaned.png"
                                        data-width="154px" data-height="52px" data-retina="images/logo/WM_logo_transparent_cleaned.png">
                                </a>
                                <div class="button-show-hide">
                                    <i class="icon-menu-left"></i>
                                </div>


                                <form class="form-search flex-grow">
                                    <fieldset class="name">
                                        <input type="text" placeholder="Search here..." class="show-search" name="name"
                                            tabindex="2" value="" aria-required="true" required="">
                                    </fieldset>
                                    <div class="button-submit">
                                        <button class="" type="submit"><i class="icon-search"></i></button>
                                    </div>
                                    <div class="box-content-search" id="box-content-search">
                                        <ul class="mb-24">
                                            <li class="mb-14">
                                                <div class="body-title">Top selling product</div>
                                            </li>
                                            <li class="mb-14">
                                                <div class="divider"></div>
                                            </li>
                                            <li>
                                                <ul>
                                                    <li class="product-item gap14 mb-10">
                                                        <div class="image no-bg">
                                                            <img src="images/products/17.png" alt="">
                                                        </div>
                                                        <div class="flex items-center justify-between gap20 flex-grow">
                                                            <div class="name">
                                                                <a href="product-list.html" class="body-text">Dog Food
                                                                    Rachael Ray Nutrish®</a>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="mb-10">
                                                        <div class="divider"></div>
                                                    </li>
                                                    <li class="product-item gap14 mb-10">
                                                        <div class="image no-bg">
                                                            <img src="images/products/18.png" alt="">
                                                        </div>
                                                        <div class="flex items-center justify-between gap20 flex-grow">
                                                            <div class="name">
                                                                <a href="product-list.html" class="body-text">Natural
                                                                    Dog Food Healthy Dog Food</a>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="mb-10">
                                                        <div class="divider"></div>
                                                    </li>
                                                    <li class="product-item gap14">
                                                        <div class="image no-bg">
                                                            <img src="images/products/19.png" alt="">
                                                        </div>
                                                        <div class="flex items-center justify-between gap20 flex-grow">
                                                            <div class="name">
                                                                <a href="product-list.html" class="body-text">Freshpet
                                                                    Healthy Dog Food and Cat</a>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </li>
                                        </ul>
                                        <ul class="">
                                            <li class="mb-14">
                                                <div class="body-title"> tessst </div>
                                            </li>
                                            <li class="mb-14">
                                                <div class="divider"></div>
                                            </li>
                                            <li>
                                                <ul>
                                                    <li class="product-item gap14 mb-10">
                                                        <div class="image no-bg">
                                                            <img src="images/products/20.png" alt="">
                                                        </div>
                                                        <div class="flex items-center justify-between gap20 flex-grow">
                                                            <div class="name">
                                                                <a href="product-list.html" class="body-text">Sojos
                                                                    Crunchy Natural Grain Free...</a>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="mb-10">
                                                        <div class="divider"></div>
                                                    </li>
                                                    <li class="product-item gap14 mb-10">
                                                        <div class="image no-bg">
                                                            <img src="images/products/21.png" alt="">
                                                        </div>
                                                        <div class="flex items-center justify-between gap20 flex-grow">
                                                            <div class="name">
                                                                <a href="product-list.html" class="body-text">Saeed
                                                                    Rasoul</a>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="mb-10">
                                                        <div class="divider"></div>
                                                    </li>
                                                    <li class="product-item gap14 mb-10">
                                                        <div class="image no-bg">
                                                            <img src="images/products/22.png" alt="">
                                                        </div>
                                                        <div class="flex items-center justify-between gap20 flex-grow">
                                                            <div class="name">
                                                                <a href="product-list.html" class="body-text">Mega
                                                                    Pumpkin Bone</a>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="mb-10">
                                                        <div class="divider"></div>
                                                    </li>
                                                    <li class="product-item gap14">
                                                        <div class="image no-bg">
                                                            <img src="images/products/23.png" alt="">
                                                        </div>
                                                        <div class="flex items-center justify-between gap20 flex-grow">
                                                            <div class="name">
                                                                <a href="product-list.html" class="body-text">Mega
                                                                    Pumpkin Bone</a>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </div>
                                </form>

                            </div>
                            <div class="header-grid">

                             <div class="popup-wrap message type-header">
    <div class="dropdown">
        <button class="btn btn-secondary dropdown-toggle" type="button"
            id="dropdownMenuButton2" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="header-item">
                {{-- Display total unread notifications count --}}
                @if ($totalUnreadNotifications > 0)
                    <span class="text-tiny notification-badge">{{ $totalUnreadNotifications }}</span>
                @endif
                <i class="icon-bell"></i>
            </span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end has-content" aria-labelledby="dropdownMenuButton2">
            <li>
                <h6>Notifications</h6>
            </li>

            {{-- New Quote Requests --}}
            @if ($newQuoteRequestsCount > 0)
                <li>
                    <div class="message-item item-1">
                        <div class="image">
                            <i class="fas fa-comment-dots"></i> {{-- Icon for messages --}}
                        </div>
                        <div>
                            <div class="body-title-2">New Contact Messages ({{ $newQuoteRequestsCount }})</div>
                            <div class="text-tiny">There are {{ $newQuoteRequestsCount }} new inquiries.</div>
                        </div>
                    </div>
                </li>
            @endif

            {{-- Pending Maintenance Requests --}}
            @if ($pendingMaintenanceCount > 0)
                <li>
                    <div class="message-item item-2">
                        <div class="image">
                            <i class="fas fa-tools"></i> {{-- Icon for tools/maintenance --}}
                        </div>
                        <div>
                            <div class="body-title-2">Pending Maintenance ({{ $pendingMaintenanceCount }})</div>
                            <div class="text-tiny">New requests awaiting your review.</div>
                        </div>
                    </div>
                </li>
            @endif

            {{-- Expiring Warranties --}}
            @if ($expiringWarrantiesCount > 0)
                <li>
                    <div class="message-item item-3"> {{-- Changed item-2 to item-3 for unique class --}}
                        <div class="image">
                            <i class="fas fa-exclamation-triangle"></i> {{-- Icon for warning --}}
                        </div>
                        <div>
                            <div class="body-title-2">Expiring Warranties ({{ $expiringWarrantiesCount }})</div>
                            <div class="text-tiny">Contracts expiring in the next 60 days.</div>
                        </div>
                    </div>
                </li>
            @endif

            {{-- Recent Pending Maintenance Requests (Detailed List) --}}
            @forelse ($recentPendingMaintenanceRequests as $request)
                <li>
                    <div class="message-item item-recent-maintenance">
                        <div class="image">
                            <i class="fas fa-wrench"></i> {{-- Specific icon for a maintenance request --}}
                        </div>
                        <div>
                            <div class="body-title-2">Maint. Request from {{ $request->contract->user->name }}</div>
                            <div class="text-tiny">Contract: {{ $request->contract->contract_number }} - Date: {{ \Carbon\Carbon::parse($request->appointment_date)->format('M d, Y') }}</div>
                        </div>
                    </div>
                </li>
            @empty
                @if ($totalUnreadNotifications === 0)
                    <li>
                        <div class="message-item">
                            <div class="image">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div>
                                <div class="body-title-2">No New Notifications</div>
                                <div class="text-tiny">Everything looks good!</div>
                            </div>
                        </div>
                    </li>
                @endif
            @endforelse

            <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}" class="tf-button w-full">View Dashboard</a></li>
        </ul>
    </div>
</div>




                                <div class="popup-wrap user type-header">
                                    <div class="dropdown">
                                          <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="header-user wg-user">
                <span class="image">
                    {{-- THIS IS THE ONLY CHANGE NEEDED IN THIS FILE --}}
<img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="{{ Auth::user()->name }}">  

</span>
                <span class="flex flex-column">
                    <span class="body-title mb-2">{{ Auth::user()->name }}</span>
                    <span class="text-tiny">Admin</span>
                </span>
            </span>
        </button>
                                       <ul class="dropdown-menu dropdown-menu-end has-content" aria-labelledby="dropdownMenuButton3">
    <li>
        {{-- ✅ FIX: Pointing "Account" to the correct settings route --}}
        <a href="{{ route('admin.settings.account', ['locale' => app()->getLocale()]) }}" class="user-item">
            <div class="icon">
                <i class="icon-user"></i>
            </div>
            <div class="body-title-2">Account</div>
        </a>
    </li>
    <li>
        {{-- ✅ FIX: Pointing "Inbox" to the contact messages route --}}
        <a href="{{ route('admin.contacts', ['locale' => app()->getLocale()]) }}" class="user-item">
            <div class="icon">
                <i class="icon-mail"></i>
            </div>
            <div class="body-title-2">Inbox</div>
            {{-- Display unread messages count if available 
            @if(isset($newQuoteRequestsCount) && $newQuoteRequestsCount > 0)
                <div class="number">{{ $newQuoteRequestsCount }}</div>
            @endif--}}
        </a>
    </li>
    
    <li>
        <div class="divider"></div>
    </li>

    <li>
        {{-- ✅ FIX: Implementing the correct logout functionality --}}
        <a href="{{ route('logout', ['locale' => app()->getLocale()]) }}" class="user-item"
           onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();">
            <div class="icon">
                <i class="icon-log-out"></i>
            </div>
            <div class="body-title-2">Log out</div>
        </a>
        {{-- This form is required for the logout link to work --}}
        <form id="logout-form-header" action="{{ route('logout', ['locale' => app()->getLocale()]) }}" method="POST" style="display: none;">
            @csrf
        </form>
    </li>
</ul>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="main-content">
                        @yield('content')

                       

   <div class="footer-bottom">
        <div class="container d-md-flex align-items-center justify-content-between py-3">
            <span>© {{ date('Y') }} White Alshahab Elevators Co. All rights reserved.</span>
            <div class="footer-settings">
                <a href="#">Privacy Policy</a>  | 
                <a href="#">Terms & Conditions</a>
            </div>
        </div>
    </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap-select.min.js') }}"></script>   
    <script src="{{ asset('js/sweetalert.min.js') }}"></script>    
    <script src="{{ asset('js/apexcharts/apexcharts.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    <script>
        (function ($) {

            var tfLineChart = (function () {

                var chartBar = function () {

                    var options = {
                        series: [{
                            name: 'Total',
                            data: [0.00, 0.00, 0.00, 0.00, 0.00, 273.22, 208.12, 0.00, 0.00, 0.00, 0.00, 0.00]
                        }, {
                            name: 'Pending',
                            data: [0.00, 0.00, 0.00, 0.00, 0.00, 273.22, 208.12, 0.00, 0.00, 0.00, 0.00, 0.00]
                        },
                        {
                            name: 'Delivered',
                            data: [0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00]
                        }, {
                            name: 'Canceled',
                            data: [0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00]
                        }],
                        chart: {
                            type: 'bar',
                            height: 325,
                            toolbar: {
                                show: false,
                            },
                        },
                        plotOptions: {
                            bar: {
                                horizontal: false,
                                columnWidth: '10px',
                                endingShape: 'rounded'
                            },
                        },
                        dataLabels: {
                            enabled: false
                        },
                        legend: {
                            show: false,
                        },
                        colors: ['#2377FC', '#FFA500', '#078407', '#FF0000'],
                        stroke: {
                            show: false,
                        },
                        xaxis: {
                            labels: {
                                style: {
                                    colors: '#212529',
                                },
                            },
                            categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                        },
                        yaxis: {
                            show: false,
                        },
                        fill: {
                            opacity: 1
                        },
                        tooltip: {
                            y: {
                                formatter: function (val) {
                                    return "$ " + val + ""
                                }
                            }
                        }
                    };

                    chart = new ApexCharts(
                        document.querySelector("#line-chart-8"),
                        options
                    );
                    if ($("#line-chart-8").length > 0) {
                        chart.render();
                    }
                };

                /* Function ============ */
                return {
                    init: function () { },

                    load: function () {
                        chartBar();
                    },
                    resize: function () { },
                };
            })();

            jQuery(document).ready(function () { });

            jQuery(window).on("load", function () {
                tfLineChart.load();
            });

            jQuery(window).on("resize", function () { });
        })(jQuery);

        
    </script>

      @stack("scripts")
  <style>
        #logo_header_1 {
            height: 50px;
            width: auto;
        }

 .notification-badge {
    position: absolute;
    top: -5px; /* Adjust as needed */
    right: -5px; /* Adjust as needed */
    background-color: #A52A2A; /* Your brand red */
    color: white;
    font-size: 0.7em;
    border-radius: 50%;
    padding: 2px 6px;
    min-width: 20px; /* Ensure it's round even with one digit */
    text-align: center;
    line-height: 1;
    z-index: 1; /* Ensure it's above the bell icon */
}

/* Adjust button's padding/positioning if the badge overlaps */
.header-item {
    position: relative; /* Make sure badge positions relative to this span */
    display: inline-block;
}

/* Adjust default message item styling to give more space for text */
.message-item > div {
    flex-grow: 1; /* Allow text content to take available space */
}

.message-item .body-title-2 {
    font-weight: 600;
    margin-bottom: 2px;
}
.message-item .text-tiny {
    font-size: 0.85em;
    color: #6b7280;
}
/* =================================================================
   NEW: RESPONSIVE ADJUSTMENTS FOR MAIN ADMIN LAYOUT
================================================================= */
@media (max-width: 767px) {
    .header-dashboard .header-left {
        width: 100%;
    }
    .header-dashboard .form-search {
        display: none; /* إخفاء شريط البحث الكامل على الموبايل */
    }
    .header-dashboard .header-grid {
        position: absolute; /* وضع أيقونات الإشعارات والمستخدم في الهيدر */
        right: 50px;
        top: 15px;
    }
    .main-content-wrap, .main-content-inner {
        padding: 15px !important; /* تقليل الهوامش الداخلية للمحتوى */
    }
    .page-header {
        flex-direction: column; /* جعل الهيدر عمودياً */
        align-items: flex-start !important;
        gap: 1rem;
    }
     #logo_header_mobile {
        max-width: 120px !important;  
    }
}
    </style>
<script>
// Function to update notifications
function updateNotifications() {
    $.ajax({
        url: "{{ route('admin.notifications.count', ['locale' => app()->getLocale()]) }}", // Use Laravel's route helper
        method: "GET",
        success: function(data) {
            // Update the total notification badge
            const notificationBadge = $('.notification-badge');
            if (data.totalUnreadNotifications > 0) {
                notificationBadge.text(data.totalUnreadNotifications).show();
            } else {
                notificationBadge.hide();
            }

            // Optionally, update the dropdown content (more complex)
            const dropdownList = $('#dropdownMenuButton2').next('ul.dropdown-menu'); // Get the UL after the button
            let newContent = '<li><h6>Notifications</h6></li>';

            if (data.newQuoteRequestsCount > 0) {
                newContent += `
                    <li>
                        <div class="message-item item-1">
                            <div class="image"><i class="fas fa-comment-dots"></i></div>
                            <div>
                                <div class="body-title-2">New Contact Messages (${data.newQuoteRequestsCount})</div>
                                <div class="text-tiny">There are ${data.newQuoteRequestsCount} new inquiries.</div>
                            </div>
                        </div>
                    </li>
                `;
            }
            if (data.pendingMaintenanceCount > 0) {
                newContent += `
                    <li>
                        <div class="message-item item-2">
                            <div class="image"><i class="fas fa-tools"></i></div>
                            <div>
                                <div class="body-title-2">Pending Maintenance (${data.pendingMaintenanceCount})</div>
                                <div class="text-tiny">New requests awaiting your review.</div>
                            </div>
                        </div>
                    </li>
                `;
            }
            if (data.expiringWarrantiesCount > 0) {
                newContent += `
                    <li>
                        <div class="message-item item-3">
                            <div class="image"><i class="fas fa-exclamation-triangle"></i></div>
                            <div>
                                <div class="body-title-2">Expiring Warranties (${data.expiringWarrantiesCount})</div>
                                <div class="text-tiny">Contracts expiring in the next 60 days.</div>
                            </div>
                        </div>
                    </li>
                `;
            }

            if (data.recentPendingMaintenanceRequests.length > 0) {
                 data.recentPendingMaintenanceRequests.forEach(function(item) {
                    newContent += `
                        <li>
                            <div class="message-item item-recent-maintenance">
                                <div class="image"><i class="fas fa-wrench"></i></div>
                                <div>
                                    <div class="body-title-2">${item.title}</div>
                                    <div class="text-tiny">${item.text}</div>
                                </div>
                            </div>
                        </li>
                    `; // Corrected: closing backtick here
                });
            } else if (data.totalUnreadNotifications === 0) {
                newContent += `
                    <li>
                        <div class="message-item">
                            <div class="image"><i class="fas fa-check-circle"></i></div>
                            <div>
                                <div class="body-title-2">No New Notifications</div>
                                <div class="text-tiny">Everything looks good!</div>
                            </div>
                        </div>
                    </li>
                `;
            }

            newContent += `<li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}" class="tf-button w-full">View Dashboard</a></li>`;

            dropdownList.html(newContent); // Update the dropdown with new content

        },
        error: function(xhr, status, error) {
            console.error("Error fetching notifications:", error);
        }
    });
}

// Call the function initially on page load
$(document).ready(function() {
    // You can remove the initial call if the ViewComposer already populates it
    // updateNotifications();

    // Set interval to update notifications every 30 seconds (adjust as needed)
    setInterval(updateNotifications, 10000); // 30000 milliseconds = 30 seconds
});
</script>
</body>
</html>
