@extends('layouts.admin')

@section('title', 'Contact & Quote Requests')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
    /* =================================================================
       Admin Inbox Design System
    ================================================================= */
    :root {
        --brand-red: #A52A2A;
        --text-dark: #1f2937;
        --text-light: #6b7280;
        --surface-bg: #ffffff;
        --section-bg: #f9fafb;
        --border-color: #e5e7eb;
        --primary-accent-light: rgba(165, 42, 42, 0.1);
    }

    .page-header {
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 1.5rem;
        margin-bottom: 2.5rem;
    }

    .message-card {
        background-color: var(--surface-bg);
        border: 1px solid var(--border-color);
        border-radius: 0.75rem;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
        transition: box-shadow 0.3s ease, border-color 0.3s ease;
    }
    .message-card:hover {
        box-shadow: 0 4px 12px 0 rgba(0,0,0,0.08);
        border-color: var(--primary-accent-light);
    }

    /* Redesigned Message Header */
    .message-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 1.5rem;
        border-bottom: 1px solid var(--border-color);
    }
    
    .sender-info {
        display: flex;
        align-items: center; /* Vertically align avatar with text block */
        gap: 1rem; /* Space between avatar and text */
    }

    .sender-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background-color: var(--brand-red);
        color: white;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    /* Sender Details (Name, Email, Phone) are now in their own div for proper alignment */
    .sender-details {
        display: flex;
        flex-direction: column;
    }

    .sender-name {
        font-weight: 600;
        color: var(--text-dark);
        font-size: 1.1rem;
        line-height: 1.3;
    }

    .sender-contact {
        display: flex;
        flex-wrap: wrap; /* Allows items to wrap on smaller screens */
        gap: 0 1rem; /* Horizontal gap between items */
        margin-top: 0.25rem;
    }

    .sender-contact a {
        font-size: 0.9rem;
        color: var(--text-light);
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .sender-contact a:hover {
        color: var(--brand-red);
    }
    .sender-contact .contact-divider {
        color: var(--border-color);
    }

    /* Right-aligned Metadata */
    .message-meta {
        text-align: right;
        flex-shrink: 0;
        padding-left: 1rem;
    }
    .message-date {
        font-size: 0.875rem;
        color: var(--text-light);
    }
    .message-actions {
        margin-top: 0.5rem;
    }
    .action-btn {
        background: none;
        border: none;
        color: var(--text-light);
        cursor: pointer;
        padding: 0.25rem;
        transition: color 0.2s ease;
    }
    .action-btn:hover {
        color: var(--brand-red);
    }
  
    /* Left-aligned Message Body for readability */
    .message-body {
        padding: 1.5rem 2rem;
        line-height: 1.7;
        color: var(--text-dark);
        white-space: pre-wrap; /* Preserves line breaks from textarea */
        direction: auto; /* Handles RTL/LTR text automatically */
        font-size: 0.95rem;
    }


    /* =================================================================
   NEW: MOBILE RESPONSIVE ADJUSTMENTS
================================================================= */
@media (max-width: 767px) {
    .message-header {
        flex-direction: column; /* جعل الهيدر عمودياً */
        align-items: flex-start; /* محاذاة للبداية */
        gap: 1rem; /* مسافة بين بيانات المرسل وتاريخ الرسالة */
    }
    .message-meta {
        width: 100%;
        text-align: left; /* محاذاة التاريخ والأزرار لليسار */
        padding-left: 0;
    }
    .sender-contact {
        flex-direction: column; /* جعل الإيميل والهاتف تحت بعض */
        align-items: flex-start;
        gap: 0.25rem;
    }
    .sender-contact .contact-divider {
        display: none; /* إخفاء الخط الفاصل */
    }
    .message-body {
        padding: 1rem 1.25rem; /* تقليل الهوامش الداخلية لنص الرسالة */
    }
}
</style>
@endpush

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        {{-- Header --}}
        <div class="page-header">
            <h3>Contact & Quote Requests</h3>
            <p class="text-muted mb-0">Review and manage all incoming inquiries from your customers.</p>
        </div>

        @if(session('status') || session('success'))
            <div class="alert alert-success mb-4">{{ session('status') ?? session('success') }}</div>
        @endif

        {{-- Messages List --}}
        <div class="messages-list-container">
            @forelse($contacts as $contact)
            <div class="message-card" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 5) * 50 }}">
                <div class="message-header">
                    <div class="sender-info">
                        <div class="sender-avatar">{{ strtoupper(substr($contact->name, 0, 1)) }}</div>
                        <div class="sender-details">
                            <div class="sender-name">{{ $contact->name }}</div>
                            <div class="sender-contact">
                                <a href="mailto:{{ $contact->email }}" title="Send Email"><i class="fas fa-envelope me-1"></i>{{ $contact->email }}</a>
                                <span class="contact-divider d-none d-sm-inline">|</span>
                                <a href="tel:{{ $contact->phone }}" title="Call Phone"><i class="fas fa-phone me-1"></i>{{ $contact->phone }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="message-meta">
                        <div class="message-date" title="{{ $contact->created_at->format('F d, Y, h:i A') }}">
                            {{ $contact->created_at->diffForHumans() }}
                        </div>
                        <div class="message-actions">
                            <form method="POST" action="{{ route('admin.contact.delete', ['locale' => app()->getLocale(), 'id' => $contact->id]) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="action-btn delete-btn" title="Delete Message">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="message-body">
                    {{ $contact->comment }}
                </div>
            </div>
            @empty
            <div class="text-center py-5 border bg-light rounded-3">
                <div class="mb-4"><i class="fas fa-envelope-open-text fa-4x" style="color: #d1d5db;"></i></div>
                <h4>Your Inbox is Empty</h4>
                <p class="text-muted">You currently have no new messages or quote requests.</p>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($contacts->hasPages())
        <div class="mt-5 d-flex justify-content-center">
            {{ $contacts->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
{{-- SweetAlert for beautiful confirmation dialogs --}}
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
{{-- Animate on Scroll --}}
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({ duration: 600, once: true, offset: 20 });

        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form');
                swal({
                    title: "Are you sure?",
                    text: "This message will be permanently deleted.",
                    icon: "warning",
                    buttons: ["Cancel", "Delete"],
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>
@endpush
