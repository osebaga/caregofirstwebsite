<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'CAREGOFIRST LIMITED supplies medical equipment, laboratory products and healthcare supplies across Tanzania.')">
    <title>@yield('title', 'CAREGOFIRST LIMITED') | CAREGOFIRST LIMITED</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>

<body>
    @php($publicLogo = !empty($siteSettings['logo']) ? asset('storage/' . $siteSettings['logo']) : asset('assets/images/logo.png'))
    <div class="topbar">
        <div class="top-inner">
            <div class="top-contact">
                @if (!empty($siteSettings['email']))
                    <a href="mailto:{{ $siteSettings['email'] }}">✉ <span>{{ $siteSettings['email'] }}</span></a>
                    @endif @if (!empty($siteSettings['phone']))
                        <a href="tel:{{ preg_replace('/\\D/', '', $siteSettings['phone']) }}">☎
                            <span>{{ $siteSettings['phone'] }}</span></a>
                    @endif
            </div>
            <span class="top-promo">{{ $siteSettings['tagline'] ?? 'Quality Medical Supplies For Better Healthcare.' }}</span>
        </div>
    </div>
    <header class="header">
        <div class="nav-wrap">
            <a href="{{ route('home') }}" class="brand" aria-label="CAREGOFIRST LIMITED home">
                <img class="site-logo" src="{{ $publicLogo }}" alt="CAREGOFIRST LIMITED official logo">
                <span class="brand-name">{{ $siteSettings['site_name'] ?? 'CAREGOFIRST LIMITED' }}
                    {{-- <small>MEDICAL &
                        HEALTHCARE SUPPLIES</small> --}}
                    </span>
            </a>
            {{-- <button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button> --}}
            <button class="menu-toggle"
    type="button"
    aria-label="Toggle navigation"
    aria-controls="mainNavigation"
    aria-expanded="false">☰
    <span></span>
    <span></span>
    <span></span>
</button>
            <nav class="nav-links">
                <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                <a class="{{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About Us</a>
                <a class="{{ request()->routeIs('products*') ? 'active' : '' }}"
                    href="{{ route('products') }}">Products</a>
                <div class="nav-dropdown">
                    <button type="button" class="nav-dropdown-toggle">Our Products & Solutions
                        <span>⌄</span></button>
                    <div class="nav-dropdown-menu"><a href="{{ route('brands') }}">Brands & Partners</a><a
                            href="{{ route('industries') }}">Industries We Serve</a><a
                            href="{{ route('procurement') }}">Procurement Services</a></div>
                </div>
                <a class="{{ request()->routeIs('news*') ? 'active' : '' }}" href="{{ route('news') }}">News</a>
                <a class="{{ request()->routeIs('contact*') ? 'active' : '' }}" href="{{ route('contact') }}">Contact
                    Us</a>
            </nav>
            <div class="nav-actions">
                {{-- <span class="language">◎
                <span>EN</span></span> --}}
                <a class="btn btn-small"
                    href="{{ route('login') }}">Login</a>
                    <a class="btn btn-small"
                    href="{{ route('quote.cart') }}">Request a Quotation @if (($quoteCartCount ?? 0) > 0)
                        <span class="quote-count">{{ $quoteCartCount }}</span>
                    @endif
                </a>
            </div>
        </div>
    </header>

    <main>@yield('content')</main>

    <footer class="footer">
        <div class="container footer-grid">
            <div><a href="{{ route('home') }}" class="brand footer-brand">
                <img class="site-logo"
                        src="{{ $publicLogo }}" alt="CAREGOFIRST LIMITED official logo"><span
                        class="brand-name">{{ $siteSettings['site_name'] ?? 'CAREGOFIRST LIMITED' }}
                        {{-- <small>MEDICAL &
                            HEALTHCARE SUPPLIES</small> --}}
                        </span></a>
                <p>{{ $siteSettings['tagline'] ?? 'Quality Medical Supplies For Better Healthcare
. Dependable healthcare equipment and medical products for better care.' }}
                </p>
            </div>
            <div>
                <h4>Quick Links</h4><a href="{{ route('about') }}">About Us</a><a href="{{ route('products') }}">Our
                    Products</a><a href="{{ route('brands') }}">Brands & Partners</a><a
                    href="{{ route('industries') }}">Industries We Serve</a><a
                    href="{{ route('procurement') }}">Procurement Services</a><a
                    href="{{ route('quote.track.form') }}">Track a quotation</a><a href="{{ route('news') }}">News &
                    Updates</a>
            </div>
            <div>
                <h4>Get in touch</h4>
                @if (!empty($siteSettings['address']))
                    <p>{{ $siteSettings['address'] }}</p>
                    @endif @if (!empty($siteSettings['email']))
                        <a href="mailto:{{ $siteSettings['email'] }}">{{ $siteSettings['email'] }}</a>
                        @endif @if (!empty($siteSettings['phone']))
                            <a
                                href="tel:{{ preg_replace('/\\D/', '', $siteSettings['phone']) }}">{{ $siteSettings['phone'] }}</a>
                        @endif
                        <a href="{{ route('contact') }}">
                            Contact our team</a>
                        @foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn'] as $socialKey => $socialLabel)
                            @if (!empty($siteSettings[$socialKey]))
                                <a href="{{ $siteSettings[$socialKey] }}" target="_blank"
                                    rel="noopener">{{ $socialLabel }}</a>
                            @endif
                        @endforeach
            </div>
        </div>
        <div class="copyright">© {{ date('Y') }} {{ $siteSettings['site_name'] ?? 'CAREGOFIRST LIMITED' }} · Care
            Comes First. {{ $siteSettings['footer_text'] ?? 'All rights reserved.' }}</div>
    </footer>

    @if (!empty($siteSettings['whatsapp']))
        <a class="whatsapp-float" href="https://wa.me/{{ preg_replace('/\\D/', '', $siteSettings['whatsapp']) }}"
            target="_blank" rel="noopener" aria-label="Chat on WhatsApp">◔</a>
    @endif
    <button class="accessibility" aria-label="Accessibility options">♿</button>

    <div class="cookie-banner" id="cookieBanner" role="dialog" aria-label="Cookie preferences">
        <button class="cookie-close" aria-label="Close cookie notice">×</button>
        <div class="cookie-icon">◉</div>
        <div class="cookie-copy"><strong>We value your privacy</strong>
            <p>We use cookies to improve your browsing experience, analyze site traffic, and personalize content. <a
                    href="{{ route('contact') }}">Learn more</a></p>
            <div class="cookie-actions"><button class="btn btn-outline"
                    data-cookie="preferences">Preferences</button><button class="btn btn-outline"
                    data-cookie="reject">Reject all</button><button class="btn" data-cookie="accept">Accept
                    all</button></div>
        </div>
    </div>
    <script src="{{ asset('js/site.js') }}"></script>
</body>

</html>
