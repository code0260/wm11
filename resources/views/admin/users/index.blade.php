@extends('layouts.admin')

@section('title', 'User Management')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<style>
    :root {
        --wm-red: #A52A2A;
        --wm-red-dark: #842222;
        --card-bg: #fff;
        --card-border: #e5e7eb;
        --gray-text: #6b7280;
        --heading-color: #111827;
        --role-admin-bg: #f0fdf4;
        --role-admin-text: #15803d;
        --role-user-bg: #eef2ff;
        --role-user-text: #3730a3;

        /* New status badge styles */
        --status-active-bg: #dcfce7; /* Light green */
        --status-active-text: #166534; /* Dark green */
        --status-inactive-bg: #fee2e2; /* Light red */
        --status-inactive-text: #991b1b; /* Dark red */
    }

    /* Header */
    .page-header {
        padding-bottom: 1.5rem;
        margin-bottom: 2rem;
        border-bottom: 2px solid var(--card-border);
    }

    .btn-primary-custom {
        background-color: var(--wm-red);
        border: none;
        padding: 12px 26px;
        font-weight: 600;
        color: #fff;
        font-size: 1.1rem;
        border-radius: 10px;
        transition: background-color 0.3s ease;
    }

    .btn-primary-custom:hover {
        background-color: var(--wm-red-dark);
        color: #fff;
    }

    /* Table container */
    .user-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 1.1rem; /* حجم موحّد ومقروء */
    }

    .user-table th,
    .user-table td {
        padding: 1.25rem 1.5rem;
        text-align: left;
        vertical-align: middle;
    }

    .user-table thead th {
        font-size: 1.2rem;
        color: var(--gray-text);
        text-transform: uppercase;
        border-bottom: 2px solid var(--card-border);
        letter-spacing: 0.03em;
    }

    .user-table tbody tr {
        border-bottom: 1px solid var(--card-border);
        transition: background-color 0.2s;
    }

    .user-table tbody tr:hover {
        background-color: #f9fafb;
    }

    /* User avatar & info */
    .user-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: var(--wm-red);
        color: #fff;
        font-size: 1.2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 1.2rem;
    }

    .user-name {
        font-weight: 700;
        font-size: 1.1rem;
        color: var(--heading-color);
    }

    .user-email {
        font-size: 1rem;
        color: var(--gray-text);
    }

    /* Roles & Status */
    .badge {
        font-size: 1rem;
        padding: 0.4em 0.9em;
        border-radius: 50rem;
        font-weight: 600;
        display: inline-block;
    }

    .badge-admin {
        background-color: var(--role-admin-bg);
        color: var(--role-admin-text);
    }

    .badge-user {
        background-color: var(--role-user-bg);
        color: var(--role-user-text);
    }

    .badge-status-active {
        background-color: var(--status-active-bg);
        color: var(--status-active-text);
    }

    .badge-status-inactive {
        background-color: var(--status-inactive-bg);
        color: var(--status-inactive-text);
    }

    /* Action icons */
    .action-icons a {
        font-size: 1.5rem;
        padding: 8px;
        border-radius: 10px;
        color: var(--gray-text);
        transition: all 0.2s ease-in-out;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .action-icons a:hover {
        color: var(--wm-red);
        background-color: #f1f1f1;
    }

    /* New toggle button styles */
    .toggle-status-btn {
        font-size: 1rem;
        padding: 0.6em 1em;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .toggle-status-btn.active-status {
        background-color: var(--status-inactive-text); /* Red for 'Deactivate' action */
        color: #fff;
    }
    .toggle-status-btn.active-status:hover {
        background-color: #7a1414; /* Darker red */
    }

    .toggle-status-btn.inactive-status {
        background-color: var(--status-active-text); /* Green for 'Activate' action */
        color: #fff;
    }
    .toggle-status-btn.inactive-status:hover {
        background-color: #0f5132; /* Darker green */
    }


    /* Alignment helpers */
    .text-center { text-align: center; }
    .text-end { text-align: right; }

    /* Responsive tweak (اختياري حسب الحاجة) */
    @media (max-width: 768px) {
        .user-table th, .user-table td {
            padding: 0.9rem 1rem;
            font-size: 1rem;
        }

        .btn-primary-custom {
            font-size: 1rem;
            padding: 10px 20px;
        }
    }
</style>

@endpush

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        {{-- Header --}}
        <div class="page-header d-flex justify-content-between align-items-center">
            <div>
                <h3 class="mb-1">User Management</h3>
                <nav class="breadcrumb text-muted">
                    <a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}" class="text-decoration-none text-muted">Dashboard</a> /
                    <span class="text-muted">Users</span>
                </nav>
            </div>
            <a class="btn btn-primary-custom" href="{{ route('admin.users.create', ['locale' => app()->getLocale()]) }}">
                <i class="fa fa-plus me-2"></i> Add User
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{-- User Table --}}
        <div class="card shadow-sm rounded-3 overflow-hidden">
            <div class="table-responsive">
                <table class="user-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Role</th>
                            <th>Status</th> {{-- New Status Column --}}
                            <th class="text-center">Contracts</th>
                            <th>Joined</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="user-info">
                                    {{-- Display actual profile photo if available, otherwise fallback to initial --}}
                                    @if ($user->profile_photo_path)
                                        <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="{{ $user->name }}" class="user-avatar">
                                    @else
                                        <div class="user-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                                    @endif
                                    <div>
                                        <div class="user-name">{{ $user->name }}</div>
                                        <div class="user-email">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $user->utype === 'ADM' ? 'badge-admin' : 'badge-user' }}">
                                    {{ $user->utype === 'ADM' ? 'Admin' : 'Customer' }}
                                </span>
                            </td>
                            <td>
                                {{-- Display status badge --}}
                                <span class="badge badge-status-{{ $user->status }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>
                            <td class="text-center fw-bold">{{ $user->contracts_count }}</td>
                            <td>{{ optional($user->created_at)->format('d M Y') ?? '-' }}</td>
                            <td class="text-end">
                                <div class="action-icons d-inline-flex align-items-center gap-2">
                                    <a href="{{ route('admin.users.show', ['locale' => app()->getLocale(), 'user' => $user->id]) }}" title="View"><i class="fa fa-eye"></i></a>
                                    <a href="{{ route('admin.users.edit', ['locale' => app()->getLocale(), 'user' => $user->id]) }}" title="Edit"><i class="fa fa-edit"></i></a>

                                    {{-- Status Toggle Button --}}
                                    @if (Auth::id() !== $user->id) {{-- Prevent admin from deactivating their own account --}}
                                        <button type="button"
                                                class="btn toggle-status-btn {{ $user->status === 'active' ? 'active-status' : 'inactive-status' }}"
                                                data-user-id="{{ $user->id }}"
                                                data-current-status="{{ $user->status }}"
                                                title="{{ $user->status === 'active' ? 'Deactivate Account' : 'Activate Account' }}">
                                            @if ($user->status === 'active')
                                                <i class="fa fa-ban"></i> Deactivate
                                            @else
                                                <i class="fa fa-check-circle"></i> Activate
                                            @endif
                                        </button>
                                    @endif

                                    <a href="#" title="Delete" class="text-danger delete-btn" data-form-id="delete-form-{{ $user->id }}">
                                        <i class="fa fa-trash-alt"></i>
                                    </a>
                                </div>
                                <form id="delete-form-{{ $user->id }}" method="POST" action="{{ route('admin.users.destroy', ['locale' => app()->getLocale(), 'user' => $user->id]) }}" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                {{-- Form for status toggle (will be submitted via JS) --}}
                                <form id="status-toggle-form-{{ $user->id }}" method="POST" action="{{ route('admin.users.toggle-status', ['locale' => app()->getLocale(), 'user' => $user->id]) }}" class="d-none">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="{{ $user->status === 'active' ? 'inactive' : 'active' }}">
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted"> {{-- Changed colspan to 6 --}}
                                <h5>No users found</h5>
                                <p>Click "Add User" to start managing accounts.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-4 d-flex justify-content-center">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Delete User Confirmation
        document.querySelectorAll('.delete-btn').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const formId = btn.dataset.formId;
                swal({
                    title: "Delete this user?",
                    text: "This will remove the user and all their data. This action cannot be undone.",
                    icon: "warning",
                    buttons: ["Cancel", "Yes, Delete"],
                    dangerMode: true,
                }).then((willDelete) => {
                    if (willDelete) {
                        document.getElementById(formId).submit();
                    }
                });
            });
        });

        // Toggle User Status Confirmation
        document.querySelectorAll('.toggle-status-btn').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const userId = btn.dataset.userId;
                const currentStatus = btn.dataset.currentStatus;
                const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
                const confirmationText = newStatus === 'active'
                    ? "Are you sure you want to activate this account? The user will be able to log in."
                    : "Are you sure you want to deactivate this account? The user will not be able to log in.";

                swal({
                    title: `Confirm ${newStatus === 'active' ? 'Activation' : 'Deactivation'}`,
                    text: confirmationText,
                    icon: "info",
                    buttons: ["Cancel", "Yes, Proceed"],
                    dangerMode: newStatus === 'inactive', // Make it red if deactivating
                }).then((willProceed) => {
                    if (willProceed) {
                        const form = document.getElementById(`status-toggle-form-${userId}`);
                        form.querySelector('input[name="status"]').value = newStatus; // Update hidden input value
                        form.submit();
                    }
                });
            });
        });
    });
</script>
@endpush