@extends('layouts.erp.master')

@section('content')
<style>
    /* Print-specific layout styling */
    .dn-container {
        background-color: #fff;
        padding: 40px;
        border-radius: 8px;
        font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
    }
    .company-logo {
        max-height: 70px;
        font-size: 28px;
        font-weight: 800;
        color: #4f46e5;
    }
    .table-dn th {
        background-color: #f8fafc !important;
        color: #334155 !important;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.5px;
        padding: 12px;
    }
    .table-dn td {
        padding: 12px;
        border-bottom: 1px solid #e2e8f0;
    }
    .signature-box {
        border-top: 2px dashed #cbd5e1;
        margin-top: 60px;
        padding-top: 15px;
        text-align: center;
    }

    /* Auto-trigger print view optimization rules */
    @media print {
        body * {
            visibility: hidden;
        }
        .dn-container, .dn-container * {
            visibility: visible;
        }
        .dn-container {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            padding: 0;
            box-shadow: none !important;
        }
        .d-print-none {
            display: none !important;
        }
    }
</style>

<div class="container-fluid px-4">

    <div class="row my-3 d-print-none">
        <div class="col-12 text-end">
            <a href="{{ url()->previous() }}" class="btn btn-sm btn-light border fw-bold px-3 me-2">
                <i class="las la-arrow-left me-1"></i> Back
            </a>
            <button onclick="window.print();" class="btn btn-sm btn-primary fw-bold px-4 shadow-sm">
                <i class="las la-print me-1 fs-15"></i> Print Delivery Note
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm dn-container mb-5">

        <div class="row align-items-center pb-4 mb-4 border-bottom">
            <div class="col-sm-6">
                <div class="company-logo">
                    <i class="fas fa-layer-group me-2"></i>{{ config('app.name', 'CAREGOFIRST LIMITED') }}
                </div>
                <p class="text-dark fs-12 mb-0 mt-1">
                    Adress: Ilala Dar es Salaam-Tanzania<br>

                    Tin: 205-609-946
                    Phone: 0759817527/ 0759836953
                    Email: sales@caregofirst.co.tz
                </p>
            </div>
            <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                <h2 class="fw-bold text-uppercase tracking-wide text-dark mb-1">Delivery Note</h2>
                <span class="badge bg-secondary-subtle text-dark border px-3 py-1.5 fw-bold fs-13">
                    No: {{ $deliveryNo }}
                </span>
                <p class="text-dark fs-12 mt-2 mb-0">
                    <strong>Date:</strong> {{ date('d M Y', strtotime($sale->sale_date ?? now())) }}<br>
                    <strong>Reference Invoice:</strong> #{{ $sale->sale_no }}
                </p>
            </div>
        </div>

        <div class="row mb-5 bg-light p-3 rounded-3 mx-0">
            <div class="col-sm-6 border-sm-end pe-sm-4">
                <h6 class="text-uppercase fw-bold text-dark fs-11 mb-2">Customer / Ship To:</h6>
                <h5 class="fw-bold text-dark mb-1">{{ $sale->customer->name ?? 'Walk-in Customer' }}</h5>
                <p class="text-dark fs-13 mb-0">
                    <i class="fas fa-phone-alt me-1 text-dark fs-11"></i> Phone: {{ $sale->customer->phone ?? 'N/A' }}<br>
                    <i class="fas fa-map-marker-alt me-1 text-dark fs-11"></i> Delivery Address: {{ $sale->customer->address ?? 'N/A' }}
                </p>
            </div>
            <div class="col-sm-6 ps-sm-4 mt-3 mt-sm-0">
                <h6 class="text-uppercase fw-bold text-dark fs-11 mb-2">Order Info & Shipment details:</h6>
                <p class="text-dark fs-13 mb-0">
                    <strong>Fulfillment Warehouse:</strong> {{ $sale->warehouse->name ?? 'Main Store / Default Warehouse' }}<br>
                    <strong>Payment Terms:</strong> {{ $sale->payment_status ?? 'N/A' }}<br>
                    <strong>Dispatched via:</strong> _______________________
                </p>
            </div>
        </div>

        <div class="table-responsive mb-5">
            <table class="table table-dn align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3" style="width: 8%;">#</th>
                        <th style="width: 20%;">SKU / Code</th>
                        <th style="width: 47%;">Product Name / Description</th>
                        <th class="text-center" style="width: 25%;">Quantity Dispatched</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sale->products as $index => $product)
                        <tr>
                            <td class="ps-3 fw-semibold text-dark">{{ $index + 1 }}</td>
                            <td class="fw-mono text-dark fs-12">{{ $product->sku ?? 'N/A' }}</td>
                            <td>
                                <span class="fw-bold text-dark d-block">{{ $product->name }}</span>
                                @if($product->category)
                                    <small class="text-dark fs-11">Category: {{ $product->category->name }}</small>
                                @endif
                            </td>
                            <td class="text-center fw-extrabold text-primary fs-15">
                                {{ number_format($product->pivot->quantity ?? $product->quantity ?? 1) }} <span class="fs-11 fw-normal text-dark">Pcs</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-dark">No line items dispatched for this shipment reference.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="row mb-5">
            <div class="col-12">
                <p class="fs-12 text-dark bg-light p-2 rounded">
                    <strong>Instructions:</strong> Please inspect all goods comprehensively upon dispatch hand-off. Any anomalies, shortages, or damaged merchandise must be declared explicitly on this delivery confirmation slip prior to vehicle departure.
                </p>
            </div>
        </div>

        <div class="row mt-5 pt-3 g-4">
            <div class="col-4">
                <div class="signature-box">
                    <p class="fw-bold text-dark mb-1">_______________________</p>
                    <p class="text-dark fs-12 mb-0">Prepared By (Stores/Logistics)</p>
                </div>
            </div>
            <div class="col-4">
                <div class="signature-box">
                    <p class="fw-bold text-dark mb-1">_______________________</p>
                    <p class="text-dark fs-12 mb-0">Dispatched By (Driver/Courier)</p>
                </div>
            </div>
            <div class="col-4">
                <div class="signature-box">
                    <p class="fw-bold text-dark mb-1">_______________________</p>
                    <p class="text-dark fs-12 mb-0">Received By (Customer Stamp & Sign)</p>
                    <small class="text-dark fs-10 d-block mt-1">Date: ____/____/2026</small>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
