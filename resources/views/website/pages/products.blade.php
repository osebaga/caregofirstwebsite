@extends('layouts.app')
@section('title','Products')
@section('meta_description','Explore CAREGOFIRST LIMITED medical equipment and healthcare products. Find dependable solutions for clinical care and healthcare facilities.')
@section('content')
<section class="catalogue-hero">
    <div class="container catalogue-hero-inner">
        <div class="catalogue-hero-copy">
            <span class="eyebrow"><span class="eyebrow-dot"></span> CAREGOFIRST PRODUCT CATALOGUE</span>
            <h1>Products that help <span>care move forward.</span></h1>
            <p>Explore our range of medical equipment and essential healthcare products, selected to support healthcare professionals and facilities.</p>
            <div class="catalogue-hero-actions"><a href="#product-catalogue" class="btn">Browse catalogue <span>↓</span></a><a href="{{ route('quote.cart') }}" class="btn">View quotation list</a></div>
        </div>
        <div class="catalogue-hero-visual">
            <img src="{{ asset('images/medical-hero.webp') }}" alt="Professional medical imaging equipment in a modern clinical room">
            <div class="catalogue-visual-caption"><span>✚</span><div><strong>Quality Medical Supplies For Better Healthcare.</strong><small>Dependable healthcare solutions</small></div></div>
        </div>
    </div>
    <div class="container catalogue-highlights">
        <div><span class="catalogue-highlight-icon">✚</span><div><strong>Healthcare-focused</strong><small>Products for care environments</small></div></div>
        <div><span class="catalogue-highlight-icon">◎</span><div><strong>Helpful product guidance</strong><small>Support when you need it</small></div></div>
        <div><span class="catalogue-highlight-icon">♡</span><div><strong>People first</strong><small>Quality Medical Supplies For Better Healthcare.</small></div></div>
    </div>
</section>

<section class="section container catalogue-section" id="product-catalogue">
    <div class="catalogue-heading">
        <div><span class="eyebrow">EXPLORE OUR RANGE</span><h2>Our medical products</h2><p>Browse available products or narrow the list by category.</p></div>
        <span class="catalogue-count">{{ $products->total() }} {{ \Illuminate\Support\Str::plural('product', $products->total()) }}</span>
    </div>

    <form class="catalogue-filters" method="GET" action="{{ route('products') }}">
        <label class="catalogue-search"><span>⌕</span><input type="search" name="q" value="{{ request('q') }}" placeholder="Search products by name or keyword" aria-label="Search products"></label>
        <label class="catalogue-category"><span class="sr-only">Category</span><select name="category" aria-label="Filter by category"><option value="">All categories</option>@foreach($categories as $category)<option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>@endforeach</select></label>
        <button class="btn" type="submit">Apply filters</button>
        @if(request()->filled('q') || request()->filled('category'))<a class="clear-filters" href="{{ route('products') }}">Clear</a>@endif
    </form>

    <div class="product-grid catalogue-grid">
        @forelse($products as $product)
        <a class="product-card catalogue-card" href="{{ route('products.show',$product->slug) }}">
            <div class="product-art catalogue-product-art">
                @if($product->image)<img src="{{ $product->website_image_url }}" alt="{{ $product->name }}">@else<span>✚</span>@endif
                {{-- <span class="product-art-badge">CAREGOFIRST</span> --}}
            </div>
            <div class="product-info">
                <small>{{ optional($product->productCategory)->name ?? $product->website_category_label ?? 'Healthcare product' }}</small>
                <h3>{{ $product->name }}</h3>
                <p>{{ $product->summary }}</p>
                <span class="btn btn-success">View product details <span>↗</span></span>
            </div>
        </a>
        @empty
        <div class="catalogue-empty"><span>⌕</span><h3>No matching products found</h3><p>Try another search term or choose a different category. You can also add products to a quotation request or contact our team for help.</p><a class="btn" href="{{ route('products') }}">View all products</a></div>
        @endforelse
    </div>
    {{-- <div class="catalogue-pagination">{{ $products->withQueryString()->links() }}</div> --}}
</section>

<section class="catalogue-cta">
    <div class="container catalogue-cta-inner"><div><span class="eyebrow light">NEED HELP CHOOSING?</span><h2>Let's find the right solution for your team.</h2><p>Contact CAREGOFIRST LIMITED for product information and assistance with your requirements.</p></div><a href="{{ route('contact') }}" class="btn">Talk to our team <span>↗</span></a></div>
</section>
@endsection
