@push('styles')
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/account-nav.css') }}">
@endpush

<div class="account-nav-card">
    <ul class="space-y-2">
        <li>
            <a href="{{ route('user.index') }}" class="nav-link {{ request()->routeIs('user.index') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high"></i>{{ __('main.user_nav_dashboard') }}
            </a>
        </li>
        <li>
            <a href="{{ route('user.contracts') }}" class="nav-link {{ request()->routeIs('user.contracts') ? 'active' : '' }}">
                <i class="fa-solid fa-file-signature"></i>{{ __('main.user_nav_contracts') }}
            </a>
        </li>
        {{-- === NEW: REPORTS LINK === --}}
        <li>
            <a href="{{ route('user.reports', ['locale' => app()->getLocale()]) }}" class="nav-link {{ request()->routeIs('user.reports') ? 'active' : '' }}">
                <i class="fa-solid fa-folder-open"></i>{{ __('main.user_nav_reports') }}
            </a>
        </li>
        {{-- === END: NEW LINK === --}}
        <li>
            <a href="{{ route('user.account.details') }}" class="nav-link {{ request()->routeIs('user.account.details') ? 'active' : '' }}">
                <i class="fa-solid fa-user-gear"></i>{{ __('main.user_nav_details') }}
            </a>
        </li>
        <li>
            <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form-nav').submit();">
                <i class="fa-solid fa-right-from-bracket"></i>{{ __('main.user_nav_logout') }}
            </a>
            <form id="logout-form-nav" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </li>
    </ul>
</div>