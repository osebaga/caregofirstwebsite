@extends('layouts.app')
@section('title', 'Request a Quotation')
@section('content')
    <section class="page-hero">
        <span class="eyebrow">CAREGOFIRST PRODUCT ENQUIRY</span>
        <h1>Your quotation list</h1>
        <p>Add the products your facility needs, confirm quantities and send one request to our team. No payment is
            required.</p>
    </section>
    <section class="section container quote-page">
        @if (session('success'))
            <div class="quote-alert">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="quote-alert error">{{ $errors->first() }}</div>
        @endif
        @if ($products->isEmpty())
            <div class="quote-empty"><span>▤</span>
                <h2>Your list is empty</h2>
                <p>Browse the product catalogue and add one or more products to request a quotation.</p><a class="btn"
                    href="{{ route('products') }}">Browse products</a>
            </div>
        @else
            <form method="POST" action="{{ route('quote.update') }}">@csrf @method('PUT')
                <div class="quote-table-wrap">
                    <table class="quote-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td>
                                        <div class="quote-product">
                                            <div class="quote-thumb">
                                                @if ($product->image)
                                                    <img src="{{ $product->website_image_url }}" alt="">
                                                @else
                                                    ✚
                                                @endif
                                            </div>
                                            <div>
                                                <strong>{{ $product->name }}</strong><small>{{ optional($product->productCategory)->name ?? ($product->website_category_label ?? 'Healthcare product') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input class="quote-qty" type="number" name="quantities[{{ $product->id }}]"
                                            value="{{ $cart[(string) $product->id] ?? 1 }}" min="1" max="100000"
                                            required></td>
                                    <td><button class="quote-remove" type="submit"
                                            form="remove-{{ $product->id }}">Remove</button></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="quote-actions">
                    <a class="btn" style="background-color:rgb(38, 140, 187)" href="{{ route('products') }}">← Continue
                        browsing</a>
                        <button class="btn" style="background-color:rgb(35, 195, 115)" type="submit">Update quantities</button><a
                        class="btn" href="{{ route('quote.checkout') }}">Continue to enquiry <span>→</span></a></div>
            </form>
            @foreach ($products as $product)
                <form id="remove-{{ $product->id }}" method="POST" action="{{ route('quote.remove', $product) }}" hidden>
                    @csrf @method('DELETE')</form>
            @endforeach
        @endif
    </section>
@endsection
