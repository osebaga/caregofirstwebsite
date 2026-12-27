@extends('layouts.erp.master')

@section('content')
<div class="container-fluid px-3">

    <div class="row my-3">
        <div class="col-sm-12">
            <div class="page-title-box d-md-flex justify-content-md-between align-items-center p-3 bg-white rounded-3 shadow-sm border-0">
                <div>
                    <h4 class="page-title mb-1 fw-bold text-dark">📈 Performance Sales Report</h4>
                    <p class="text-dark mb-0 fs-12">Comprehensive overview of revenue generated, payment status tracking, and order metrics.</p>
                </div>
                <div class="mt-2 mt-md-0">
                    <button onclick="window.print();" class="btn btn-sm btn-light border fw-bold px-3">
                        <i class="las la-print me-1 fs-15"></i> Export Report / Print
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white border-start border-primary border-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-dark text-uppercase mb-0 fw-bold fs-11">Total Revenue</p>
                        <h4 class="mt-1 mb-0 fw-bold text-dark">{{ number_format($totalSales, 2) }} <span class="fs-11 text-dark fw-normal">TZS</span></h4>
                    </div>
                    <div class="p-2.5 bg-primary-subtle text-primary rounded-3"><i class="fas fa-chart-line fs-4"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white border-start border-success border-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-dark text-uppercase mb-0 fw-bold fs-11">Total Paid Volume</p>
                        <h4 class="mt-1 mb-0 fw-bold text-success">{{ number_format($totalPaid, 2) }} <span class="fs-11 text-dark fw-normal">TZS</span></h4>
                    </div>
                    <div class="p-2.5 bg-success-subtle text-success rounded-3"><i class="fas fa-cash-register fs-4"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white border-start border-warning border-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-dark text-uppercase mb-0 fw-bold fs-11">Receivables (Unpaid)</p>
                        <h4 class="mt-1 mb-0 fw-bold text-warning">{{ number_format($totalUnpaid, 2) }} <span class="fs-11 text-dark fw-normal">TZS</span></h4>
                    </div>
                    <div class="p-2.5 bg-warning-subtle text-warning rounded-3"><i class="fas fa-clock fs-4"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white border-start border-info border-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-dark text-uppercase mb-0 fw-bold fs-11">Total Invoice Orders</p>
                        <h4 class="mt-1 mb-0 fw-bold text-info">{{ number_format($totalOrders) }} <span class="fs-11 text-dark fw-normal">Sales</span></h4>
                    </div>
                    <div class="p-2.5 bg-info-subtle text-info rounded-3"><i class="fas fa-file-invoice-dollar fs-4"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 mb-3 bg-white d-print-none">
        <div class="card-body p-3">
            <form action="{{ route('reports.sales') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fs-12 fw-bold text-dark mb-1">📅 Start Date</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <label class="form-label fs-12 fw-bold text-dark mb-1">📅 End Date</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-4">
                    <label class="form-label fs-12 fw-bold text-dark mb-1">🔍 Search Invoice Reference / Client</label>
                    <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Invoice reference, customer name...">
                </div>
                <div class="col-md-2 d-flex">
                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold me-1"><i class="fas fa-filter me-1"></i> Query</button>
                    <a href="{{ route('reports.sales') }}" class="btn btn-light border btn-sm w-100 fw-bold text-dark">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 overflow-hidden bg-white mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light fs-11 text-uppercase fw-bold text-dark">
                        <tr>
                            <th class="ps-3 py-3">Date</th>
                            <th>Invoice Reference</th>
                            <th>Client / Customer</th>
                            <th>Items Sold</th>
                            <th class="text-end">Tax Volume</th>
                            <th class="text-end">Grand Total</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="fs-13">
                        @forelse($sales as $sale)
                            <tr>
                                <td class="ps-3 py-3">{{ date('d M Y', strtotime($sale->sale_date)) }}</td>
                                <td><span class="badge bg-light text-dark border fw-bold px-2 py-1 fs-12">#{{ $sale->sale_no }}</span></td>
                                <td class="fw-semibold text-dark">{{ $sale->customer->name ?? 'Walk-In Customer' }}</td>
                                <td><span class="badge bg-secondary-subtle text-dark px-2 py-1 fs-11">{{ $sale->products->sum('pivot.quantity') }} Pcs</span></td>
                                <td class="text-end text-dark">{{ number_format($sale->tax, 2) }}</td>
                                <td class="text-end fw-bold text-primary">{{ number_format($sale->grand_total, 2) }} TZS</td>
                                <td class="text-center">
                                    @if($sale->payment_status == 'PAID' || $sale->status == 'COMPLETED')
                                        <span class="badge bg-success text-success bg-opacity-10 border border-success border-opacity-20 px-2.5 py-1 rounded-pill fw-bold fs-11">Paid</span>
                                    @else
                                        <span class="badge bg-warning text-warning bg-opacity-10 border border-warning border-opacity-20 px-2.5 py-1 rounded-pill fw-bold fs-11">Unpaid</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-dark">No sales metrics matched your current ledger filter criteria.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-md-flex justify-content-md-between align-items-center p-3 border-top bg-light-subtle d-print-none">
                <div class="text-dark fs-12 mb-2 mb-md-0">Showing records {{ $sales->firstItem() }} to {{ $sales->lastItem() }} of {{ $sales->total() }}</div>
                <div>{{ $sales->links('pagination::bootstrap-5') }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
