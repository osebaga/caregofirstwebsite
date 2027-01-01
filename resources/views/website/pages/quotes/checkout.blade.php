@extends('layouts.app')
@section('title', 'Submit Quotation Request')
@section('content')
    <section class="page-hero">
        <span class="eyebrow">REQUEST A QUOTATION</span>
        <h1>Tell us about your requirement</h1>
        <p>Share your contact details and any specifications. Our team will review your request and contact you.</p>
    </section>
    <section class="section container quote-checkout-grid">
        <div class="quote-form-panel">
            @if ($errors->any())
                <div class="quote-alert error">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('quote.submit') }}" class="quote-form">@csrf
                <h2>Contact information</h2>
                <div class="form-row"><label>Full name *<input name="customer_name" value="{{ old('customer_name') }}"
                            required maxlength="150" autocomplete="name"></label><label>Company / Institution<input
                            name="company_name" value="{{ old('company_name') }}" maxlength="180"
                            autocomplete="organization"></label></div>
                <div class="form-row"><label>Email address *<input type="email" name="email" value="{{ old('email') }}"
                            required maxlength="190" autocomplete="email"></label><label>Phone number *<input name="phone"
                            value="{{ old('phone') }}" required maxlength="60" autocomplete="tel"></label></div>
                <div class="form-row"><label>Country *<input name="country" value="{{ old('country', 'Tanzania') }}" required
                            maxlength="100"></label><label>City / Region<input name="city" value="{{ old('city') }}"
                            maxlength="120"></label></div>
                <h2>Product requirements</h2>
                @foreach ($products as $product)
                    <div class="quote-requirement">
                        <div><strong>{{ $product->name }}</strong><small>Quantity: {{ $cart[(string) $product->id] }}</small>
                        </div><label>Specifications / preferred brand (optional)
                            <textarea name="requirements[{{ $product->id }}]" rows="2" maxlength="1000"
                                placeholder="Add model, brand, technical specifications or delivery notes"></textarea>
                        </label>
                    </div>
                @endforeach
                <label>Additional message
                    <textarea name="message" rows="4" maxlength="5000"
                        placeholder="Tell us about your facility, delivery requirements or any other details">{{ old('message') }}</textarea>
                </label>
                <div class="quote-form-foot">
                    <p>By submitting, you agree that CAREGOFIRST LIMITED may contact you about this enquiry.</p><button
                        class="btn" type="submit">Submit quotation request <span>↗</span></button>
                </div>
            </form>
        </div>
        <aside class="quote-summary">
            <h2>Your requested products</h2>
            @foreach ($products as $product)
                <div class="quote-summary-item">
                    <span>{{ $product->name }}</span><strong>× {{ $cart[(string) $product->id] }}</strong>
                </div>
            @endforeach
            <div class="quote-summary-total"><span>Products</span><strong>{{ $products->count() }}</strong></div>
            <p>No online payment is taken. We will review your requirements and provide a quotation.</p>
            <a class="btn" style="color:#fff" href="{{ route('quote.cart') }}">Edit quotation list</a>
        </aside>
    </section>
@endsection
