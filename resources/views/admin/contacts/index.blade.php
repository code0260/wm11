@extends('layouts.admin')
<style>
/* =================================================================
   NEW: RESPONSIVE TABLE STYLES
================================================================= */
@media (max-width: 767px) {
    
    /* Hide the original table header */
    .table-responsive thead {
        display: none;
    }

    /* Change table rows to look like cards */
    .table-responsive tr {
        display: block;
        margin-bottom: 1.5rem;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        box-shadow: 0 1px 3px 0 rgba(0,0,0,0.05);
        padding: 1rem;
    }

    /* Change table cells to be full-width blocks */
    .table-responsive td {
        display: block;
        text-align: right; /* Align data to the right */
        padding-left: 50%; /* Make space for the label */
        position: relative;
        border: none;
        padding-bottom: 0.75rem;
        padding-top: 0.75rem;
    }

    .table-responsive td:last-child {
        border-bottom: 0;
    }

    /* Use ::before pseudo-element to create labels */
    .table-responsive td::before {
        content: attr(data-label);
        position: absolute;
        left: 0.75rem; /* Position label to the left */
        width: 45%;
        padding-right: 10px;
        white-space: nowrap;
        text-align: left;
        font-weight: 600;
        color: #374151;
    }

    /* Add the data-label attributes to the HTML for the CSS to work */
    /* Since we cannot change the Blade file directly, we will use a more direct CSS approach */
    /* This is a fallback if you cannot add data-label attributes */

    .table-responsive tbody td:nth-of-type(1)::before { content: "ID"; }
    .table-responsive tbody td:nth-of-type(2)::before { content: "Name"; }
    .table-responsive tbody td:nth-of-type(3)::before { content: "Email"; }
    .table-responsive tbody td:nth-of-type(4)::before { content: "Phone"; }
    .table-responsive tbody td:nth-of-type(5)::before { content: "Message"; }
    .table-responsive tbody td:nth-of-type(6)::before { content: "Date"; }
    .table-responsive tbody td:nth-of-type(7)::before { content: "Actions"; }

    /* Special styling for the actions cell */
    .table-responsive td.text-center {
        text-align: left;
    }
}
</style>
@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="wg-box">
            <div class="flex items-center justify-between">
                <h5>Contact & Quote Requests</h5>
            </div>
            @if(session('success'))
                <div class="alert alert-success mt-4">
                    {{ session('success') }}
                </div>
            @endif
            <div class="wg-table table-all-user mt-24">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Message</th>
                                <th>Date</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($contacts as $contact)
                            <tr>
                                <td>{{ $contact->id }}</td>
                                <td>{{ $contact->name }}</td>
                                <td><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></td>
                                <td>{{ $contact->phone }}</td>
                                <td>{{ Str::limit($contact->comment, 50) }}</td>
                                <td>{{ $contact->created_at->format('M d, Y') }}</td>
                                <td class="text-center">
                                    <div class="list-icon-function">
                                        <form method="POST" action="{{ route('admin.contact.delete', ['locale' => app()->getLocale(), 'id' => $contact->id]) }}" onsubmit="return confirm('Are you sure you want to delete this message?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="item trash" style="background:none; border:none; cursor:pointer;">
                                                <i class="icon-trash-2"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">No contact messages found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $contacts->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection