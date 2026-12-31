@extends('layouts.erp.master')

@section('title', 'Quotation Management')

@section('content')

<div class="container-fluid py-3">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h3 class="fw-bold text-dark mb-1">
                <i class="fas fa-file-invoice-dollar text-primary me-2"></i>
                Quotation Management
            </h3>

            <p class="text-muted mb-0">
                Manage customer quotation requests and product enquiries.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                <i class="fas fa-clipboard-list me-1"></i>
                Sales Management
            </span>
        </div>

    </div>


    {{-- STATISTICS CARDS --}}
    <div class="row g-3 mb-4">

        {{-- TOTAL --}}
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <span class="text-muted small fw-semibold">
                                TOTAL REQUESTS
                            </span>

                            <h3 class="fw-bold text-dark mt-2 mb-0">
                                {{ number_format($statistics['total']) }}
                            </h3>

                            <small class="text-muted">All quotations received</small>
                        </div>

                        <div class="rounded-3 bg-primary bg-opacity-10 p-3">
                            <i class="fas fa-file-invoice text-primary fs-3"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>


        {{-- PENDING --}}
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <span class="text-muted small fw-semibold">
                                PENDING REQUESTS
                            </span>

                            <h3 class="fw-bold text-dark mt-2 mb-0">
                                {{ number_format($statistics['pending']) }}
                            </h3>

                            <small class="text-muted">Awaiting review</small>
                        </div>

                        <div class="rounded-3 bg-warning bg-opacity-10 p-3">
                            <i class="fas fa-clock text-warning fs-3"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>


        {{-- APPROVED --}}
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <span class="text-muted small fw-semibold">
                                APPROVED REQUESTS
                            </span>

                            <h3 class="fw-bold text-dark mt-2 mb-0">
                                {{ number_format($statistics['approved']) }}
                            </h3>

                            <small class="text-muted">Successfully approved</small>
                        </div>

                        <div class="rounded-3 bg-success bg-opacity-10 p-3">
                            <i class="fas fa-check-circle text-success fs-3"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>


        {{-- REJECTED --}}
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <span class="text-muted small fw-semibold">
                                REJECTED REQUESTS
                            </span>

                            <h3 class="fw-bold text-dark mt-2 mb-0">
                                {{ number_format($statistics['rejected']) }}
                            </h3>

                            <small class="text-muted">Declined quotations</small>
                        </div>

                        <div class="rounded-3 bg-danger bg-opacity-10 p-3">
                            <i class="fas fa-times-circle text-danger fs-3"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>


    {{-- QUOTATION MANAGEMENT TABLE --}}
    <div class="card border-0 shadow-sm">

        {{-- CARD HEADER --}}
        <div class="card-header bg-white border-0 px-4 py-3">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>
                    <h5 class="fw-bold mb-1 text-dark">
                        Quotation Requests
                    </h5>

                    <small class="text-muted">
                        Review and manage enquiries submitted by customers.
                    </small>
                </div>

                <span class="badge bg-light text-dark border px-3 py-2">
                    {{ $items->total() }} Records
                </span>

            </div>

        </div>


        {{-- SEARCH AND FILTER --}}
        <div class="card-body border-top border-bottom bg-light bg-opacity-50 px-4 py-3">

            <form method="GET" action="{{ url()->current() }}">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-7">

                        <label class="form-label small fw-bold text-secondary">
                            SEARCH QUOTATIONS
                        </label>

                        <div class="input-group">

                            <span class="input-group-text bg-white border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>

                            <input
                                type="text"
                                name="q"
                                value="{{ request('q') }}"
                                class="form-control border-start-0 ps-0"
                                placeholder="Search reference, customer name or email..."
                            >

                        </div>

                    </div>


                    <div class="col-lg-3">

                        <label class="form-label small fw-bold text-secondary">
                            QUOTATION STATUS
                        </label>

                        <select name="status" class="form-select">

                            <option value="">All statuses</option>

                            @foreach ($statuses as $status)

                                <option
                                    value="{{ $status }}"
                                    @selected(request('status') === $status)
                                >
                                    {{ ucfirst($status) }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    <div class="col-lg-2">

                        <div class="d-flex gap-2">

                            <button type="submit" class="btn btn-primary flex-grow-1">
                                <i class="fas fa-filter me-1"></i>
                                Filter
                            </button>

                            <a href="{{ url()->current() }}"
                               class="btn btn-white border bg-white"
                               title="Clear filters">

                                <i class="fas fa-redo-alt text-secondary"></i>

                            </a>

                        </div>

                    </div>

                </div>

            </form>

        </div>


        {{-- TABLE --}}
        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th class="ps-4 py-3">REFERENCE</th>

                            <th>CUSTOMER DETAILS</th>

                            <th class="text-center">PRODUCTS</th>

                            <th>STATUS</th>

                            <th>SUBMITTED DATE</th>

                            <th class="text-center">ACTION</th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse ($items as $item)

                            <tr>

                                {{-- REFERENCE --}}
                                <td class="ps-4">

                                    <span class="fw-bold text-primary">
                                        {{ $item->reference }}
                                    </span>

                                    <div class="small text-muted mt-1">
                                        Quotation enquiry
                                    </div>

                                </td>


                                {{-- CUSTOMER DETAILS --}}
                                <td>

                                    <div class="d-flex align-items-center gap-3">

                                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                             style="width:42px;height:42px;">

                                            {{ strtoupper(substr($item->customer_name, 0, 1)) }}

                                        </div>

                                        <div>

                                            <div class="fw-semibold text-dark">
                                                {{ $item->customer_name }}
                                            </div>

                                            <a href="mailto:{{ $item->email }}"
                                               class="small text-muted text-decoration-none">

                                                <i class="far fa-envelope me-1"></i>
                                                {{ $item->email }}

                                            </a>

                                        </div>

                                    </div>

                                </td>


                                {{-- PRODUCTS --}}
                                <td class="text-center">

                                    <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">

                                        <i class="fas fa-box me-1"></i>

                                        {{ $item->items_count }}

                                        {{ $item->items_count == 1 ? 'Product' : 'Products' }}

                                    </span>

                                </td>


                                {{-- STATUS --}}
                                <td>

                                    @php

                                        $statusStyles = [
                                            'pending'   => 'warning',
                                            'approved'  => 'success',
                                            'rejected'  => 'danger',
                                            'completed' => 'primary',
                                            'processing'=> 'info',
                                        ];

                                        $statusColor = $statusStyles[$item->status] ?? 'secondary';

                                    @endphp

                                    <span class="badge bg-{{ $statusColor }} bg-opacity-10 text-{{ $statusColor }} px-3 py-2">

                                        <i class="fas fa-circle me-1" style="font-size:7px;"></i>

                                        {{ ucfirst($item->status) }}

                                    </span>

                                </td>


                                {{-- SUBMITTED DATE --}}
                                <td>

                                    <div class="fw-semibold text-dark">
                                        {{ $item->created_at->format('d M Y') }}
                                    </div>

                                    <small class="text-muted">
                                        <i class="far fa-clock me-1"></i>
                                        {{ $item->created_at->format('H:i') }}
                                    </small>

                                </td>


                                {{-- ACTION --}}
                                <td class="text-center">

                                    <a href="{{ route('website.quotes.show', $item) }}"
                                       class="btn btn-sm btn-outline-primary px-3">

                                        <i class="fas fa-eye me-1"></i>
                                        Review

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="text-center py-5">

                                    <div class="mb-3">
                                        <i class="fas fa-inbox fa-3x text-muted opacity-50"></i>
                                    </div>

                                    <h5 class="fw-bold text-dark">
                                        No Quotation Requests Found
                                    </h5>

                                    <p class="text-muted mb-0">
                                        No customer quotation requests match your current filters.
                                    </p>

                                    @if(request()->hasAny(['q', 'status']))
                                        <a href="{{ url()->current() }}"
                                           class="btn btn-sm btn-outline-primary mt-3">
                                            Clear Filters
                                        </a>
                                    @endif

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- PAGINATION --}}
        @if($items->hasPages())

            <div class="card-footer bg-white border-0 px-4 py-3">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <small class="text-muted">

                        Showing
                        <strong>{{ $items->firstItem() ?? 0 }}</strong>
                        to
                        <strong>{{ $items->lastItem() ?? 0 }}</strong>
                        of
                        <strong>{{ $items->total() }}</strong>
                        quotation requests

                    </small>

                    <div>
                        {{ $items->appends(request()->query())->links() }}
                    </div>

                </div>

            </div>

        @endif

    </div>

</div>

@endsection