@extends('layouts.erp.master')

@section('content')
<div class="container-fluid">
    {{-- SEHEMU YA VITENDO (ACTION BUTTONS) - ITAFICHAWA WAKATI WA KUPRINT --}}
    <div class="row mb-4 d-print-none">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold text-dark mb-1">📄 Ankara Na: {{ $sale->sale_no }}</h4>
                <p class="text-dark fs-13 mb-0">Hakiki maelezo ya mauzo na uchapishe ankara kwa ajili ya mteja.</p>
            </div>
            <div>
    <a href="{{ route('invoices.index') }}" class="btn btn-secondary btn-sm fw-semibold px-3 me-2">
        ↩️ Rudi Kwenye Orodha
    </a>
    {{-- KITUFE KIPYA CHA KUDOWNLOAD PDF --}}
    <a href="{{ route('invoices.downloadInvoice', $sale->id) }}" class="btn btn-success btn-sm fw-semibold px-3 me-2">
        📥 Pakua PDF (Download)
    </a>
    <button onclick="window.print();" class="btn btn-primary btn-sm fw-semibold px-3">
        🖨️ Chapisha Ankara (Print)
    </button>
</div>
        </div>
    </div>

    {{-- MUUNDO WA ANKARA (INVOICE TEMPLATE) --}}
    <div class="card border-0 shadow-sm rounded-3 p-5 bg-white invoice-print-area">
        {{-- SEHEMU YA JUU (HEADER): LOGO NA JINA LA KAMPUNI --}}
        <div class="row border-bottom pb-4 mb-4">
            <div class="col-sm-6">
                <h3 class="fw-bold text-primary mb-1">JINA LA KAMPUNI YAKO</h3>
                <p class="text-dark fs-13 mb-0">
                    S.L.P 1234, Dar es Salaam, Tanzania<br>
                    Simu: +255 712 345 678<br>
                    Barua Pepe: info@kampuni.co.tz<br>
                    Namba ya TIN: 123-456-789
                </p>
            </div>
            <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                <h2 class="fw-bold text-uppercase text-dark tracking-wide">ANKARA (INVOICE)</h2>
                <div class="fs-14">
                    <span class="text-dark">Namba:</span> <strong class="text-dark">{{ $sale->sale_no }}</strong><br>
                    <span class="text-dark">Tarehe:</span> <strong class="text-dark">{{ date('d-M-Y', strtotime($sale->sale_date)) }}</strong><br>
                    <span class="text-dark">Hali:</span>
                    <span class="badge {{ $sale->status === 'COMPLETED' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }} px-2 py-0.5 fs-11 fw-bold">
                        {{ $sale->status }}
                    </span>
                </div>
            </div>
        </div>

        {{-- SEHEMU YA PILI: TAARIFA ZA MTEJA (BILLED TO) --}}
        <div class="row mb-5">
            <div class="col-12">
                <p class="text-dark fw-bold text-uppercase fs-12 mb-1">Imetolewa Kwa (Billed To):</p>
                <h5 class="fw-bold text-dark mb-1">{{ $sale->customer->name ?? 'Mteja wa Kawaida' }}</h5>
                <p class="text-dark fs-13 mb-0">
                    {{ $sale->customer->phone ?? 'Namba ya Simu: Haipo' }}<br>
                    {{ $sale->customer->email ?? 'Barua Pepe: Haipo' }}<br>
                    {{ $sale->customer->address ?? 'Arusha, Tanzania' }}
                </p>
            </div>
        </div>

        {{-- JEDWALI LA BIDHAA ZILIZOUZWA --}}
        <div class="table-responsive mb-4">
            <table class="table table-striped align-middle border">
                <thead class="table-light text-uppercase fs-12">
                    <tr>
                        <th style="width: 5%;" class="text-center">#</th>
                        <th style="width: 45%;">Maelezo ya Bidhaa (Item & Description)</th>
                        <th style="width: 15%;" class="text-center">Kutoka (Warehouse)</th>
                        <th style="width: 10%;" class="text-center">Idadi (Qty)</th>
                        <th style="width: 12%;" class="text-end">Bei (Unit Price)</th>
                        <th style="width: 13%;" class="text-end">Jumla (Subtotal)</th>
                    </tr>
                </thead>
                <tbody class="fs-13">
                    @foreach($sale->items as $index => $item)
                        <tr>
                            <td class="text-center text-dark">{{ $index + 1 }}</td>
                            <td>
                                <span class="fw-bold text-dark">{{ $item->product->name ?? 'Bidhaa Isiyojulikana' }}</span>
                            </td>
                            <td class="text-center text-dark">{{ $item->warehouse->name ?? '-' }}</td>
                            <td class="text-center fw-semibold">{{ $item->quantity }}</td>
                            <td class="text-end">{{ number_format($item->selling_price, 2) }}</td>
                            <td class="text-end fw-semibold text-dark">{{ number_format($item->subtotal, 2) }} TZS</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- SEHEMU YA MAELEZO NA HESABU ZA CHINI --}}
        <div class="row g-4">
            <div class="col-md-7 order-2 order-md-1">
                @if($sale->notes)
                    <div class="p-3 bg-light rounded-3 border-start border-3 border-primary">
                        <h6 class="fw-bold text-dark fs-13 mb-1">📝 Maelezo ya Ziada (Notes):</h6>
                        <p class="text-dark fs-13 mb-0" style="white-space: pre-line;">{{ $sale->notes }}</p>
                    </div>
                @endif
                <div class="mt-4 pt-5 border-top d-none d-print-block text-center text-dark fs-12">
                    <p>Asante kwa kufanya biashara nasi! Mzigo ukishatoka ghalani haurudishwi.</p>
                </div>
            </div>

            <div class="col-md-5 order-1 order-md-2 ms-auto">
                <div class="p-3 bg-light rounded-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-dark fs-13">Jumla Ndogo (Subtotal):</span>
                        <span class="fw-semibold text-dark">{{ number_format($sale->total_amount, 2) }} TZS</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-dark fs-13">Kodi (VAT):</span>
                        <span class="fw-semibold text-danger">+ {{ number_format($sale->tax, 2) }} TZS</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                        <span class="text-dark fs-13">Punguzo (Discount):</span>
                        <span class="fw-semibold text-success">- {{ number_format($sale->discount, 2) }} TZS</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark fs-14">Jumla Kuu (Grand Total):</span>
                        <span class="fw-bold text-primary fs-5">{{ number_format($sale->grand_total, 2) }} TZS</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MITINDO YA KUSHUGHULIKIA KUPRINT (PRINT-FRIENDLY CSS) --}}
<style>
    @media print {
        /* Ficha sidebar, navbar na vitufe vya mfumo */
        body * {
            visibility: hidden;
        }
        /* Onyesha tu eneo la kadi ya ankara */
        .invoice-print-area, .invoice-print-area * {
            visibility: visible;
        }
        .invoice-print-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
        }
        /* Rekebisha rangi zionekane vizuri kwenye karatasi */
        .table-light {
            background-color: #f8f9fa !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .bg-light {
            background-color: #f8f9fa !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .text-primary {
            color: #0d6efd !important;
        }
    }
</style>
@endsection
