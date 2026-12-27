@extends('layouts.app')
@section('title','Quotation Request Received')
@section('content')
<section class="section container quote-thanks"><div class="quote-success-mark">✓</div><span class="eyebrow">REQUEST RECEIVED</span><h1>Thank you for contacting CAREGOFIRST.</h1><p>Your quotation request has been submitted successfully. Keep this reference number to check its progress.</p><div class="quote-reference">{{ $quote->reference }}</div><a class="btn" href="{{ route('quote.track.form') }}">Track this quotation</a><a class="text-link" href="{{ route('home') }}">Return to homepage</a></section>
@endsection
