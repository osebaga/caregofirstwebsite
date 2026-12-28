@extends('layouts.app')
@section('title','Track a Quotation')
@section('content')
<section class="page-hero"><span class="eyebrow">CUSTOMER SERVICE</span><h1>Track your quotation</h1><p>Enter the reference number from your confirmation and the email address used when submitting the request.</p></section>
<section class="section container quote-track-wrap"><form method="POST" action="{{ route('quote.track') }}" class="quote-track-form">@csrf @if($errors->any())<div class="quote-alert error">{{ $errors->first() }}</div>@endif<label>Quotation reference<input name="reference" value="{{ old('reference') }}" placeholder="CGF-YYMMDD-XXXXXX" required></label><label>Email address<input type="email" name="email" value="{{ old('email') }}" required></label><button class="btn" type="submit">Check status</button></form></section>
@endsection
