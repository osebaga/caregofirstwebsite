@extends('layouts.erp.master')

@section('content')
<div class="container-fluid px-3">

    <div class="row my-3">
        <div class="col-sm-12">
            <div class="page-title-box d-md-flex justify-content-md-between align-items-center p-3 bg-white rounded-3 shadow-sm border-0">
                <div>
                    <h4 class="page-title mb-1 fw-bold text-dark">📉 Stock Purchase & Procurement Report</h4>
                    <p class="text-dark mb-0 fs-12">Monitor expenses, procurement orders, and active payables balances owed to suppliers.</p>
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
            <div class="card border-0 shadow-sm rounded-3 bg-white border-start border-danger border-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-dark text-uppercase mb-0 fw-bold fs-11">Total Spend Amount</p>
                        <h4 class="mt-1 mb-0 fw-bold text-dark">{{ number_format($totalProcurementCost, 2) }} <span class="fs-11 text-dark fw-normal">TZS</span></h4>
                    </div>
                    <div class="p-2.5 bg-danger-subtle text-danger rounded-3"><i class="fas fa-wallet fs-4"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white border-start border-success border-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-dark text-uppercase mb-0 fw-bold fs-11">Total Settled (Paid)</p>
                        <h4 class="mt-1 mb-0 fw-bold text-success">{{ number_format($totalPaidOut, 2) }} <span class="fs-11 text-dark fw-normal">TZS</span></h4>
                    </div>
                    <div class="p-2.5 bg-success-subtle text-success rounded-3"><i class="fas fa-hand-holding-usd fs-4"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white border-start border-warning border-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-dark text-uppercase mb-0 fw-bold fs-11">Supplier Payables (Debt)</p>
                        <h4 class="mt-1 mb-0 fw-bold text-warning">{{ number_format($totalSupplierDebt, 2) }} <span class="fs-11 text-dark fw-normal">TZS</span></h4>
                    </div>
                    <div class="p-2.5 bg-warning-subtle text-warning rounded-3"><i class="fas fa-exclamation-circle fs-4"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white border-start border-info border-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-dark text-uppercase mb-0 fw-bold fs-11">Procurement Batches</p>
                        <h4 class="mt-1 mb-0 fw-bold text-info">{{ number_format($totalOrders) }} <span class="fs-11 text-dark fw-normal">Orders</span></h4>
                    </div>
                    <div class="p-2.5 bg-info-subtle text-info rounded-3"><i class="fas fa-truck-loading fs-4"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 mb-3 bg-white d-print-none">
        <div class="card-body p-3">
            <form action="{{ route('reports.purchases') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fs-12 fw-bold text-dark mb-1">📅 From Date</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <label class="form-label fs-12 fw-bold text-dark mb-1">📅 To Date</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-4">
                    <label class="form-label fs-12 fw-bold text-dark mb-1">🔍 Search PO / Supplier Vendor</label>
                    <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="PO code, Vendor identity name...">
                </div>
                <div class="col-md-2 d-flex">
                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold me-1"><i class="fas fa-filter me-1"></i> Search</button>
                    <a href="{{ route('reports.purchases') }}" class="btn btn-light border btn-sm w-100 fw-bold text-dark">Reset</a>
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
                            <th class="ps-3 py-3">Date Ordered</th>
                            <th>Purchase Voucher ID</th>
                            <th>Supplier / Supplier</th>
                            <th class="text-end">Grand Total Cost</th>
                            <th class="text-center">Settlement Status</th>
                        </tr>
                    </thead>
                    <tbody class="fs-13">
                        @forelse($purchases as $purchase)
                            <tr>
                                <td class="ps-3 py-3">{{ date('d M Y', strtotime($purchase->purchase_date)) }}</td>
                                <td><span class="badge bg-secondary-subtle text-dark border fw-bold px-2 py-1 fs-12">#{{ $purchase->purchase_no }}</span></td>
                                <td class="fw-bold text-dark">{{ $purchase->supplier->name ?? 'Primary Vendor/Supplier' }}</td>
                                <td class="text-end fw-bold text-danger pe-3">{{ number_format($purchase->grand_total, 2) }} TZS</td>
                                <td class="text-center">
                                    @if($purchase->payment_status == 'PAID')
                                        <span class="badge bg-success text-success bg-opacity-10 border border-success border-opacity-20 px-3 py-1.5 rounded-pill fw-bold fs-11">Settled</span>
                                    @else
                                        <span class="badge bg-danger text-danger bg-opacity-10 border border-danger border-opacity-20 px-3 py-1.5 rounded-pill fw-bold fs-11">Due Balance</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-dark">No external stock procurement orders discovered matching the current filter parameters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-md-flex justify-content-md-between align-items-center p-3 border-top bg-light-subtle d-print-none">
                <div class="text-dark fs-12 mb-2 mb-md-0">Showing rows {{ $purchases->firstItem() }} to {{ $purchases->lastItem() }} of {{ $purchases->total() }}</div>
                <div>{{ $purchases->links('pagination::bootstrap-5') }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
