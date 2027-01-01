@extends('layouts.app')
@section('title', $product->name)
@section('content')
    <section class="page-hero">
        <span
            class="eyebrow">{{ optional($product->productCategory)->name ?? ($product->website_category_label ?? 'Healthcare product') }}</span>
        <h1>{{ $product->name }}</h1>
        <p>{{ $product->summary }}</p>
    </section>

<section class="section container split-section">

    {{-- Product Image --}}
    <div class="product-detail-art">

        @if ($product->image)

            <img
                src="{{ $product->website_image_url }}"
                alt="{{ $product->name }}"
                class="product-zoom-image"
                onclick="openProductLightbox(this)"
                title="Click to enlarge image"
            >

        @else
            ✚
        @endif

    </div>

    {{-- Product Information --}}
    <div>

        <span class="eyebrow">PRODUCT OVERVIEW</span>

        <h2>{{ $product->name }}</h2>

        <p>
            {{ $product->description ?: $product->summary }}
        </p>

        <form method="POST"
              action="{{ route('quote.add', $product) }}"
              class="quote-add-form">

            @csrf

            <label>
                Quantity

                <input
                    type="number"
                    name="quantity"
                    value="1"
                    min="1"
                    max="100000"
                    required
                >
            </label>

            <button type="submit" class="btn">
                Add to quotation list
            </button>

        </form>

        <p class="quote-help">
            No payment is required. Our team will review your request
            and prepare a quotation.
        </p>

    </div>

</section>


{{-- =====================================
     PRODUCT IMAGE LIGHTBOX
===================================== --}}

<div id="productLightbox"
     class="product-lightbox"
     onclick="closeProductLightbox(event)">

    <button type="button"
            class="product-lightbox-close"
            onclick="closeProductLightbox(event)"
            aria-label="Close enlarged image">

        &times;

    </button>

    <img id="productLightboxImage"
         src=""
         alt="Enlarged product image">

</div>

@endsection
