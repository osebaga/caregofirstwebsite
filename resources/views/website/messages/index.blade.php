@extends('layouts.erp.master')

@section('title', 'Contact Messages')

@section('content')

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="fas fa-envelope-open-text text-primary me-2"></i>
                Contact Messages
            </h2>
            <p class="text-muted mb-0">
                Manage enquiries submitted through the public website.
            </p>
        </div>
    </div>

    {{-- Statistics --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                        <i class="fas fa-envelope text-primary fs-4"></i>
                    </div>
                    <div>
                        <small class="text-muted">Total Messages</small>
                        <h3 class="fw-bold mb-0">{{ $items->total() }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-warning bg-opacity-10 p-3 me-3">
                        <i class="fas fa-envelope text-warning fs-4"></i>
                    </div>
                    <div>
                        <small class="text-muted">Unread Messages</small>
                        <h3 class="fw-bold mb-0">
                            {{ \App\Models\ContactMessage::whereNull('read_at')->count() }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3">
                        <i class="fas fa-envelope-open text-success fs-4"></i>
                    </div>
                    <div>
                        <small class="text-muted">Read Messages</small>
                        <h3 class="fw-bold mb-0">
                            {{ \App\Models\ContactMessage::whereNotNull('read_at')->count() }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Messages Table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-semibold">
                <i class="fas fa-list me-2 text-primary"></i>
                Received Enquiries
            </h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Status</th>
                            <th>Sender</th>
                            <th>Email Address</th>
                            <th>Subject</th>
                            <th>Received Date</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($items as $item)

                            <tr>

                                {{-- Status --}}
                                <td class="ps-4">
                                    @if($item->read_at)
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                            <i class="fas fa-check-circle me-1"></i>
                                            Read
                                        </span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2">
                                            <i class="fas fa-circle me-1"></i>
                                            Unread
                                        </span>
                                    @endif
                                </td>

                                {{-- Sender --}}
                                <td>
                                    <div class="fw-semibold text-dark">
                                        {{ $item->name }}
                                    </div>
                                </td>

                                {{-- Email --}}
                                <td>
                                    <a href="mailto:{{ $item->email }}"
                                       class="text-decoration-none text-muted">
                                        {{ $item->email }}
                                    </a>
                                </td>

                                {{-- Subject --}}
                                <td>
                                    <span class="text-dark">
                                        {{ $item->subject ?: 'No subject' }}
                                    </span>
                                </td>

                                {{-- Date --}}
                                <td>
                                    <div class="text-muted small">
                                        <i class="far fa-clock me-1"></i>
                                        {{ $item->created_at->format('d M Y') }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $item->created_at->format('H:i') }}
                                    </small>
                                </td>

                                {{-- Action --}}
                                <td class="text-center">
                                    <a href="{{ route('admin.messages.show', $item) }}"
                                       class="btn btn-sm btn-outline-primary px-3">
                                        <i class="fas fa-eye me-1"></i>
                                        View
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-5">

                                    <div class="mb-3">
                                        <i class="fas fa-inbox fa-3x text-muted opacity-50"></i>
                                    </div>

                                    <h5 class="text-muted">No Messages Found</h5>

                                    <p class="text-muted mb-0">
                                        Messages submitted through your website will appear here.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- Pagination --}}
        @if($items->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <small class="text-muted">
                        Showing {{ $items->firstItem() ?? 0 }}
                        to {{ $items->lastItem() ?? 0 }}
                        of {{ $items->total() }} messages
                    </small>

                    {{ $items->links() }}
                </div>
            </div>
        @endif

    </div>

</div>
@endsection