@extends('layouts.app')
@section('title', 'Quotation Status')
@section('content')
    <section class="section container quote-track-result">
        <span class="eyebrow">QUOTATION STATUS</span>
        <h1>{{ $quote->reference }}</h1>
        <p>Submitted {{ $quote->created_at->format('d M Y, H:i') }}</p>
        <div class="quote-status-pill status-{{ $quote->status }}">{{ ucfirst($quote->status) }}</div>
        <h2>Requested products</h2>
        @foreach ($quote->items as $item)
            <div class="quote-summary-item"><span>{{ $item->product_name }}</span><strong>× {{ $item->quantity }}</strong>
            </div>
            @endforeach @if ($quote->status === 'quoted' && $quote->quoted_amount)
                <p>Quotation amount: <strong>{{ $quote->currency }}
                        {{ number_format((float) $quote->quoted_amount, 2) }}</strong></p>
            @endif
            <p>For assistance, contact CAREGOFIRST LIMITED and quote your reference number.</p>
    </section>
@endsection
