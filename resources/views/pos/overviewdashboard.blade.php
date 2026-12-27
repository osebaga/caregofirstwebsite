@extends('layouts.erp.master')

@section('content')
<style>
    /* Mapambo ya ziada kupitia CSS */
    .hover-gradient-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hover-gradient-primary:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(59, 130, 246, 0.25) !important;
    }
    .stat-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border-radius: 12px;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.08) !important;
    }
    .icon-shape {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
    }
    .table-responsive {
        border-radius: 8px;
    }
</style>

<div class="container-fluid px-3">
    {{-- SEHEMU YA JUU (HEADER) --}}
    <div class="row my-3">
        <div class="col-sm-12">
            <div class="page-title-box d-md-flex justify-content-md-between align-items-center p-3 bg-white rounded-3 shadow-sm border-0">
                <div>
                    <h4 class="page-title mb-1 fw-bold text-dark">POS Overview Dashboard</h4>
                    <p class="text-dark mb-0 fs-12">Tathmini halisi ya mwenendo wa mauzo na miamala ya POS.</p>
                </div>
                <div class="mt-2 mt-md-0">
                    <ol class="breadcrumb mb-0 bg-transparent p-0">
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-dark">CAREGOFIRST</a></li>
                        <li class="breadcrumb-item active fw-semibold text-primary">POS Transactions</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    {{-- KADI ZA TAKWIMU (STATISTICS CARDS) --}}
    <div class="row g-3 mb-4">
        {{-- KADI KUU: LIFETIME POS BALANCE (GRADIENT) --}}
        <div class="col-md-12 col-lg-4">
            <div class="card hover-gradient-primary text-white border-0 shadow-sm h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fs-12 fw-bold text-uppercase tracking-wider text-white-100">Lifetime POS Balance</span>
                        </div>
                        <h3 class="my-2 fw-extrabold text-white tracking-tight">
                            {{ number_format($totalBalance, 2) }} <small class="fs-14 text-white-100">TZS</small>
                        </h3>
                        <p class="mb-4 text-white-100 fs-12 lh-sm">
                            <i class="fas fa-arrow-trend-up me-1 text-warning"></i> Jumla kuu ya makusanyo yote yaliyopita kwenye mfumo wa POS.
                        </p>
                    </div>

                </div>
            </div>
        </div>

        {{-- MICHANGANUO YA DAILY, WEEKLY, MONTHLY --}}
        <div class="col-md-12 col-lg-8">
            <div class="row g-3 h-100">
                {{-- LEO (DAILY) --}}
                <div class="col-md-4">
                    <div class="card stat-card bg-white border-0 shadow-sm h-100 border-start border-primary border-4">
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div>
                                    <p class="text-dark text-uppercase mb-0 fw-bold fs-11">Leo (Daily)</p>
                                    <h4 class="mt-1 mb-0 fw-bold text-dark tracking-tight">{{ number_format($dailySales, 0) }} <span class="fs-11 text-dark fw-normal">TZS</span></h4>
                                </div>
                                <div class="icon-shape bg-primary-subtle text-primary shadow-sm">
                                    <i class="fas fa-calendar-day fs-5"></i>
                                </div>
                            </div>
                            <div class="fs-11 text-dark pt-2 border-top border-light">
                                <span class="text-success fw-bold"><i class="fas fa-clock me-1"></i>Masaa 24 ya leo</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- WIKI HII (WEEKLY) --}}
                <div class="col-md-4">
                    <div class="card stat-card bg-white border-0 shadow-sm h-100 border-start border-warning border-4">
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div>
                                    <p class="text-dark text-uppercase mb-0 fw-bold fs-11">Wiki Hii (Weekly)</p>
                                    <h4 class="mt-1 mb-0 fw-bold text-dark tracking-tight">{{ number_format($weeklySales, 0) }} <span class="fs-11 text-dark fw-normal">TZS</span></h4>
                                </div>
                                <div class="icon-shape bg-warning-subtle text-warning shadow-sm">
                                    <i class="fas fa-calendar-week fs-5"></i>
                                </div>
                            </div>
                            <div class="fs-11 text-dark pt-2 border-top border-light">
                                <span class="text-warning fw-bold"><i class="fas fa-chart-line me-1"></i>Siku 7 zilizopita</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- MWEZI HUU (MONTHLY) --}}
                <div class="col-md-4">
                    <div class="card stat-card bg-white border-0 shadow-sm h-100 border-start border-success border-4">
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div>
                                    <p class="text-dark text-uppercase mb-0 fw-bold fs-11">Mwezi Huu (Monthly)</p>
                                    <h4 class="mt-1 mb-0 fw-bold text-dark tracking-tight">{{ number_format($monthlySales, 0) }} <span class="fs-11 text-dark fw-normal">TZS</span></h4>
                                </div>
                                <div class="icon-shape bg-success-subtle text-success shadow-sm">
                                    <i class="fas fa-chart-pie fs-5"></i>
                                </div>
                            </div>
                            <div class="fs-11 text-dark pt-2 border-top border-light">
                                <span class="text-success fw-bold"><i class="fas fa-calendar-alt me-1"></i>Mwezi mzima wa sasa</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- NOTIFICATION BANNER YA MUAMALA WA MWISHO --}}
                <div class="col-12 mt-2">
                    @if($lastSale)
                        <div class="alert alert-success border-0 shadow-sm bg-success-subtle rounded-3 mb-0 d-flex align-items-center p-2.5 fs-13 text-dark animate__animated animate__fadeIn">
                            <div class="icon-shape bg-success text-white me-2 rounded-circle shadow-sm" style="width: 30px; height: 30px;">
                                <i class="fas fa-bell fs-12"></i>
                            </div>
                            <div>
                                Muamala wa mwisho kukamilika: <span class="fw-bold text-primary">#{{ $lastSale->sale_no }}</span> wenye thamani ya
                                <span class="fw-bold text-success">{{ number_format($lastSale->grand_total, 2) }} TZS</span> ulifanikiwa kikamilifu!
                            </div>
                        </div>
                    @else
                        <div class="alert alert-light border-0 shadow-sm rounded-3 mb-0 p-2.5 fs-13 text-center text-dark">
                            Hakuna muamala wowote wa POS uliosajiliwa kwenye mfumo kwa sasa.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- JEDWALI LA MIAMALA YOTE (TRANSACTIONS TABLE) --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                        <i class="fas fa-history text-primary me-2"></i> Miamala ya Hivi Karibuni (POS Logs)
                    </h5>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle table-bordered">
                            <thead class="table-light fs-11 text-uppercase fw-bold text-dark">
                                <tr>
                                    <th class="ps-3 py-3" style="width: 18%;">Transaction Date(Tarehe na Muda)</th>
                                    <th style="width: 18%;">Reference Number (Namba ya Ankara)</th>
                                    <th style="width: 24%;">Customer name (Jina la Mteja)</th>
                                    <th class="text-end" style="width: 18%;">Grand Total (Jumla Kuu)</th>
                                    <th class="text-center" style="width: 12%;">Status(Hali)</th>
                                    <th class="text-center" style="width: 10%;">Action (Vitendo)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $tx)
                                    <tr style="transition: background-color 0.15s ease;">
                                        <td class="ps-3 py-3 fs-13 text-dark">
                                            <span class="fw-semibold">{{ date('d M Y', strtotime($tx->sale_date)) }}</span>
                                            <span class="text-dark fs-11 d-block mt-0.5"><i class="far fa-clock me-1"></i>{{ $tx->created_at->format('h:i A') }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary-subtle text-dark border fw-bold px-2 py-1 fs-12">
                                                {{ $tx->sale_no }}
                                            </span>
                                        </td>
                                        <td class="text-dark fs-13 fw-medium">
                                            <i class="far fa-user me-1 text-dark fs-12"></i> {{ $tx->customer->name ?? 'Mteja wa Kawaida' }}
                                        </td>
                                        <td class="text-end fw-bold text-primary fs-13 pe-3">
                                            {{ number_format($tx->grand_total, 2) }} <span class="fs-10 text-dark fw-normal">TZS</span>
                                        </td>
                                        <td class="text-center">
                                            @if($tx->status == 'COMPLETED')
                                                <span class="badge bg-success text-success bg-opacity-10 fs-11 fw-bold px-3 py-1.5 rounded-pill border border-success border-opacity-20">
                                                    <i class="fas fa-check me-1"></i>Kamilifu
                                                </span>
                                            @else
                                                <span class="badge bg-warning text-warning bg-opacity-10 fs-11 fw-bold px-3 py-1.5 rounded-pill border border-warning border-opacity-20">
                                                    {{ $tx->status }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href="{{ route('invoices.show', $tx->id) }}" class="btn btn-sm btn-light border text-primary px-2" title="Preview Invoice">
                                                    <i class="las la-eye fs-16">Preview</i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-light border text-success px-2" title="download Invoice" onclick="window.location='{{ route('invoices.downloadInvoice', $tx->id) }}'">
                                                     <i class="las la-download fs-16">Download</i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-dark bg-light-subtle">
                                            <img src="https://cdn-icons-png.flaticon.com/512/11559/11559194.png" alt="No data" style="width: 50px; opacity: 0.4;" class="mb-2 d-block mx-auto">
                                            <span class="fs-13 fw-semibold">Hakuna miamala yoyote ya POS iliyopatikana kwenye mfumo kwa sasa.</span>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- SEHEMU YA CHINI NA PAGINATION --}}
                    <div class="d-md-flex justify-content-md-between align-items-center p-3 bg-light-subtle border-top">
                        <div class="mb-3 mb-md-0">
                            <a href="{{ route('pos.index') }}" class="btn btn-primary btn-sm fw-bold px-4 py-2 shadow-sm rounded-3">
                                <i class="fas fa-plus me-1"></i> Ongeza Mauzo Mapya (POS)
                            </a>
                        </div>
                        <div class="fs-13">
                            {{ $transactions->links('pagination::bootstrap-5') }}

                        </div>
                    </div>

                </div><!--end card-body-->
            </div><!--end card-->
        </div>
    </div>
</div>
@endsection
