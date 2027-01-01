@extends('layouts.app')
@section('title', 'Home')
@section('meta_description',
    'CAREGOFIRST LIMITED supplies medical equipment, laboratory products, diagnostic reagents
    and healthcare supplies. Quality Medical Supplies For Better Healthcare.')
@section('content')
    @if (isset($sliders) && $sliders->count())
        <section class="hero hero-slider" data-home-slider>
            @foreach ($sliders as $slide)
                <div class="hero-slide" data-home-slide style="{{ $loop->first ? '' : 'display:none' }}">
                    <div class="hero-copy">
                        <span class="eyebrow">Quality Medical Supplies For Better Healthcare</span>
                        <h1>{{ $slide->title }}</h1>
                        <p>{{ $slide->subtitle }}</p>
                        @if ($slide->button_url)
                            <div class="hero-actions"><a href="{{ $slide->button_url }}"
                                    class="btn">{{ $slide->button_text ?: 'Discover more' }}</a></div>
                        @endif
                    </div>
                    <div class="hero-visual"><img src="{{ asset('storage/' . $slide->image) }}" alt="{{ $slide->title }}">
                        <div class="visual-tag"><span class="tag-icon">✚</span>
                            <div><strong>Quality Medical Supplies For Better Healthcare.</strong><small>Dependable
                                    healthcare solutions</small></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </section>
    @else
        <section class="hero">
            <div class="hero-copy">
                <span class="eyebrow">
                    <span class="eyebrow-dot"></span> Quality Medical Supplies For Better Healthcare</span>
                <h1>CAREGOFIRST LIMITED
                    {{-- <span>better care.</span> --}}
                </h1>
                <p> Supplies Medical Equipment, Laboratory Consumables, Diagnostic Reagents, Dialysis Consumables, Dental
                    and Healthcare Products to Hospitals, Laboratories, Clinics and Healthcare Institution, across Tanzania
                </p>
                <div class="hero-actions">
                    <a href="{{ route('products') }}" class="btn">Explore products
                        <span>↗</span></a>
                    <a href="{{ route('quote.cart') }}" class="btn">Request a Quotation</a>
                    <a href="{{ route('contact') }}" class="btn">Contact Us</a>

                </div>
                {{-- <div class="hero-proof"><span>✓ Quality-focused products</span><span>✓ Responsive support</span></div> --}}
            </div>
            <div class="hero-visual">
                <img src="{{ asset('images/medical-hero.webp') }}"
                    alt="Modern hospital diagnostic imaging equipment in a clean clinical environment">
                <div class="visual-tag"><span class="tag-icon">✚</span>
                    <div><strong>Quality Medical Supplies For Better Healthcare.</strong><small>Supporting better healthcare
                            every day</small></div>
                </div>
                <div class="hero-image-caption">MEDICAL EQUIPMENT · LABORATORY · DIAGNOSTICS</div>
            </div>
        </section>
    @endif
    <section class="trust-strip">
        <div><span class="trust-icon">✚</span>
            <div><strong>Quality you can trust</strong>
            <span>Carefully selected healthcare products from certified manufacturers & suppliers.</span></div>
        </div>
        <div><span class="trust-icon">◎</span>
            <div><strong>Reliable Supply</strong><span>Dependable product sourcing and supply solutions.</span></div>
        </div>
        <div><span class="trust-icon">♡</span>
            <div><strong>Customer-Focused Support</strong><span>Responsive service and professional customer assistance.</span></div>
        </div>
    </section>
    <section class="section container solutions-section">
        <div class="section-heading">
            <div><span class="eyebrow"> OUR PRODUCTS & SOLUTIONS</span>
                <h2>Medical and laboratory supplies</h2>
                <p>Explore the key product areas we support across healthcare, diagnostics and veterinary services.</p>
            </div><a class="text-link" href="{{ route('products') }}">Explore all products <span>↗</span></a>
        </div>
        <div class="solutions-grid">
            @foreach ($categories as $category)
                <a class="solution-card" href="{{ route('products', ['category' => $category->slug]) }}"><span
                        class="solution-icon">✚</span>
                    <h3>{{ $category->name }}</h3>
                    <p>{{ $category->description ?: 'Explore products and supplies in this category.' }}</p><span
                        class="solution-link">Explore category ↗</span>
                </a>
            @endforeach
        </div>
    </section>
    <section class="section container">
        <div class="section-heading">
            <div><span class="eyebrow">OUR PRODUCT RANGE</span>
                <h2>Healthcare supplies for every need</h2>
                <p>Explore medical equipment, laboratory products and essential healthcare supplies for hospitals,
                    laboratories, clinics and healthcare institutions.</p>
            </div><a class="text-link" href="{{ route('products') }}">View all products <span>↗</span></a>
        </div>
        <div class="product-grid">
            @forelse($products as $product)
                <a class="product-card" href="{{ route('products.show', $product->slug) }}">
                    <div class="product-art">
                        @if ($product->image)
                        <img src="{{ $product->website_image_url }}" alt="{{ $product->name }}">@else<span>✚</span>
                        @endif
                    </div>
                    <div class="product-info"><small>{{ $product->website_category_label }}</small>
                        <h3>{{ $product->name }}</h3>
                        <p>{{ $product->summary }}</p><span class="btn btn-success">View Product Details →</span>
                    </div>
                </a>
            @empty
                <div class="empty-state">Our product range will be featured here soon. Contact our team for assistance.
                </div>
            @endforelse
        </div>
    </section>
    <section class="brand-promise">
        <div class="container promise-inner">
            <div><span class="eyebrow">OUR COMMITMENT </span>
                <h2>Supporting Healthcare Through Reliable Medical Supplies.</h2>
                <p>We believe dependable products, thoughtful service and strong partnerships help healthcare professionals
                    focus on what matters most: caring for people.</p>
            </div><a href="{{ route('about') }}" class="btn btn-white" style="color: white">Discover CAREGOFIRST LIMITED
                <span>↗</span></a>
        </div>
    </section>
    <section class="section container">
        <div class="section-heading">
            <div><span class="eyebrow">LATEST UPDATES</span>
                <h2>News & insights</h2>
                <p>Company updates, product news and insights from the healthcare sector.</p>
            </div><a class="text-link" href="{{ route('news') }}">All news <span>↗</span></a>
        </div>
        <div class="news-grid">
            @forelse($articles as $article)
                <a class="news-card" href="{{ route('news.show', $article->slug) }}">
                    <div class="news-art">
                        @if ($article->image)
                            <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}">
                        @else
                            CAREGOFIRST <span>NEWS</span>
                        @endif
                    </div>
                    <div class="news-info"><small>{{ optional($article->published_at)->format('d M Y') }}</small>
                        <h3>{{ $article->title }}</h3>
                        <p>{{ $article->excerpt }}</p>
                    </div>
            </a>@empty<div class="empty-state">News and updates will appear here.</div>
            @endforelse
        </div>
    </section>
    <section class="contact-cta">
        <div class="container contact-cta-inner">
            <div><span class="eyebrow">LET'S WORK TOGETHER</span>
                <h2> Your Trusted Partner in Healthcare Supplies. .</h2>
                <p>Looking for reliable medical equipment, laboratory products and healthcare supplies? Our team is ready to help you find the right solutions for your facility</p>
            </div><a href="{{ route('quote.cart') }}" class="btn">Request a Quotation <span>↗</span></a>
        </div>
    </section>
@endsection
