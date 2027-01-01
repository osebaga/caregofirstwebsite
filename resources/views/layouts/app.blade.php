<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description"
        content="@yield('meta_description', 'CAREGOFIRST LIMITED supplies medical equipment, laboratory products and healthcare supplies across Tanzania.')">

    <title>@yield('title', 'CAREGOFIRST LIMITED') | CAREGOFIRST LIMITED</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/site.css') }}">

    {{-- Navigation-specific responsive styles --}}
    <style>
        /* Move logo closer to the left edge */
.nav-wrap {
    padding-left: 0;
}

.brand {
    margin-left: 0px;
    display: flex;
    align-items: center;
    gap: 12px;
}
/* Align logo and company name */


.site-logo {
    margin-left: 0;
    width: 85px;
    height: 85px;
    object-fit: contain;
    border-radius: 50%;
    padding: 4px;
    background: #ffffff;
    border: 3px solid #078b83;
    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.12);
    flex-shrink: 0;
    
}
        .header {
            position: relative;
            z-index: 1000;
        }

        /* .nav-wrap {
            position: relative; */
        /* } */

        .nav-links {
            display: flex;
            align-items: center;
        }

        .nav-dropdown {
            position: relative;
        }

        .nav-dropdown-toggle {
            cursor: pointer;
            font: inherit;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            border: 0;
            background: transparent;
            color: inherit;
        }

        .nav-dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 230px;
            z-index: 2000;
            background: #fff;
            
            box-shadow: 0 12px 30px rgba(0, 0, 0, .13);
            border-radius: 8px;
            padding: 8px 0;
        }

        .nav-dropdown.is-open > .nav-dropdown-menu {
            display: block;
        }

        .nav-dropdown-menu a {
            display: block;
            padding: 11px 18px;
            color: #1d2b40;
            text-decoration: none;
            white-space: normal;
        }

        .nav-dropdown-menu a:hover {
            background: #f1f7f8;
            color: #078b83;
        }

        .menu-toggle {
            display: none;
            cursor: pointer;
            border: 0;
            background: transparent;
            font-size: 26px;
            line-height: 1;
            padding: 8px 12px;
            color: inherit;
        }

        .menu-toggle span {
            display: none;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Footer logo */
.footer .site-logo {
    width: 70px;
    height: 70px;
}

        @media (max-width: 991px) {
            .nav-wrap {
                flex-wrap: wrap;
            }

                .site-logo {
        width: 70px;
        height: 70px;
    }

            .menu-toggle {
                display: block;
                margin-left: auto;
            }

            .nav-links {
                display: none !important;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                width: 100%;
                max-height: 75vh;
                overflow-y: auto;
                flex-direction: column;
                align-items: stretch;
                gap: 0;
                padding: 12px 18px;
                /* background: #fff; */
                    background: linear-gradient(100deg, #202e62, #202e62);

                box-shadow: 0 12px 25px rgba(0, 0, 0, .12);
                z-index: 2000;
            }

            .nav-links.is-open {
                display: flex !important;
            }

            .nav-links > a {
                display: block;
                width: 100%;
                padding: 13px 10px;
                border-bottom: 1px solid #edf0f2;
            }

            .nav-dropdown {
                display: block;
                width: 100%;
                border-bottom: 1px solid #edf0f2;
            }

            .nav-dropdown-toggle {
                display: flex;
                width: 100%;
                padding: 13px 10px;
                text-align: left;
            }

            .nav-dropdown-menu {
                display: none;
                position: static;
                width: 100%;
                min-width: 0;
                box-shadow: none;
                border-radius: 0;
                padding: 0 0 8px 12px;
                background: #f7fafb;
            }

            .nav-dropdown.is-open > .nav-dropdown-menu {
                display: block !important;
            }

            .nav-dropdown-menu a {
                padding: 12px 15px;
                border-bottom: 1px solid #e8eeee;
            }

            .nav-actions {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
                padding: 10px 0;
            }
        }

        @media (max-width: 480px) {
            .nav-actions .btn {
                flex: 1 1 auto;
                text-align: center;
            }

        .site-logo {
        width: 60px;
        height: 60px;
    }

            .brand-name {
                font-size: 15px;
            }

            .site-logo {
                max-width: 48px;
                height: auto;
            }
        }



        
    </style>

    @stack('styles')
</head>

<body>

    @php
        $publicLogo = !empty($siteSettings['logo'])
            ? asset('storage/' . $siteSettings['logo'])
            : asset('assets/images/logo.png');
    @endphp

    {{-- Top information bar --}}
    {{-- <div class="topbar">
        <div class="top-inner">

            <div class="top-contact" style="margin-left:-17%; display: flex; gap: 12px; font-size: 20px; align-items: left;">
                @if (!empty($siteSettings['email']))
                    <a href="mailto:{{ $siteSettings['email'] }}">
                        ✉ <span>{{ $siteSettings['email'] }}</span>
                    </a>
                @endif

                @if (!empty($siteSettings['phone']))
                    <a href="tel:{{ preg_replace('/\D/', '', $siteSettings['phone']) }}">
                        ☎ <span>{{ $siteSettings['phone'] }}</span>
                    </a>
                @endif
            </div>

            <span class="top-promo" style="margin-left: 10%; font-size: 20px; text-align: center;">
                {{ $siteSettings['tagline'] ?? 'Quality Medical Supplies For Better Healthcare.' }}
            </span>

        </div>
    </div> --}}
<div class="topbar">
    <div class="top-inner" style="display: flex; justify-content: space-between; align-items: center; padding: 0 20px; font-size: 14px;">

        <div class="top-contact">

            @if (!empty($siteSettings['email']))
                <a href="mailto:{{ $siteSettings['email'] }}">
                    <span>✉</span>
                    {{ $siteSettings['email'] }}
                </a>
            @endif

            @if (!empty($siteSettings['phone']))
                <a href="tel:{{ preg_replace('/\D/', '', $siteSettings['phone']) }}">
                    <span>☎</span>
                    {{ $siteSettings['phone'] }}
                </a>
            @endif

        </div>

        {{-- <span class="top-promo">
            {{ $siteSettings['tagline'] ?? 'Quality Medical Supplies For Better Healthcare.' }}
        </span> --}}
<span class="top-promo">
    {{ !empty($siteSettings['tagline'])
        ? $siteSettings['tagline']
        : 'Quality Medical Supplies For Better Healthcare.' }}
</span>
    </div>
</div>
    {{-- Main header --}}
    <header class="header">

        <div class="nav-wrap">

            {{-- Brand --}}
            <a href="{{ route('home') }}" class="brand" aria-label="CAREGOFIRST LIMITED home">

                <img class="site-logo"
                    src="{{ $publicLogo }}"
                    alt="CAREGOFIRST LIMITED official logo">

                <span class="brand-name">
                    {{ $siteSettings['site_name'] ?? 'CAREGOFIRST LIMITED' }}
                </span>

            </a>

            {{-- Mobile menu button --}}
            <button
                class="menu-toggle"
                id="menuToggle"
                type="button"
                aria-label="Open navigation menu"
                aria-controls="mainNavigation"
                aria-expanded="false">
                ☰
            </button>

            {{-- Main navigation --}}
            <nav class="nav-links" id="mainNavigation" aria-label="Main navigation">

                <a class="{{ request()->routeIs('home') ? 'active' : '' }}"
                    href="{{ route('home') }}">
                    Home
                </a>

                <a class="{{ request()->routeIs('about') ? 'active' : '' }}"
                    href="{{ route('about') }}">
                    About Us
                </a>

                <a class="{{ request()->routeIs('products*') ? 'active' : '' }}"
                    href="{{ route('products') }}">
                    Products
                </a>

                {{-- Dropdown --}}
                <div class="nav-dropdown" id="productsDropdown">

                    <button
                        type="button"
                        class="nav-dropdown-toggle"
                        id="productsDropdownToggle"
                        aria-expanded="false"
                        aria-controls="productsDropdownMenu">

                        <span>Our Products &amp; Solutions</span>
                        <span class="dropdown-arrow" aria-hidden="true">⌄</span>

                    </button>

                    <div
                        class="nav-dropdown-menu"
                        id="productsDropdownMenu"
                        aria-hidden="true">

                        <a href="{{ route('brands') }}">
                            Brands &amp; Manufacturers
                        </a>

                        <a href="{{ route('industries') }}">
                            Industries We Serve
                        </a>

                        <a href="{{ route('procurement') }}">
                            Procurement &amp; Tender Support
                        </a>

                    </div>

                </div>

                <a class="{{ request()->routeIs('news*') ? 'active' : '' }}"
                    href="{{ route('news') }}">
                    News  &amp; Updates
                </a>

                <a class="{{ request()->routeIs('contact*') ? 'active' : '' }}"
                    href="{{ route('contact') }}">
                    Contact Us
                </a>

            </nav>

            {{-- Login and quotation links --}}
            <div class="nav-actions">

                <a class="btn btn-small" href="{{ route('login') }}">
                    Login
                </a>

                <a class="btn btn-small" href="{{ route('quote.cart') }}">
                    Request a Quotation

                    @if (($quoteCartCount ?? 0) > 0)
                        <span class="quote-count">
                            {{ $quoteCartCount }}
                        </span>
                    @endif

                </a>

            </div>

        </div>

    </header>

    {{-- Page content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="footer">

        <div class="container footer-grid">

            {{-- Company information --}}
            <div>

                <a href="{{ route('home') }}" class="brand footer-brand">

                    <img class="site-logo"
                        src="{{ $publicLogo }}"
                        alt="CAREGOFIRST LIMITED official logo">

                    <span class="brand-name">
                        {{ $siteSettings['site_name'] ?? 'CAREGOFIRST LIMITED' }}
                    </span>

                </a>

                <p>
                    {{ $siteSettings['tagline'] ?? 'Quality Medical Supplies For Better Healthcare. Dependable healthcare equipment and medical products for better care.' }}
                </p>

            </div>

            {{-- Quick links --}}
            <div>

                <h4>Quick Links</h4>

                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('about') }}">About Us</a>
                <a href="{{ route('products') }}">Our Products</a>
                <a href="{{ route('brands') }}">Brands &amp; Manufacturers</a>
                <a href="{{ route('industries') }}">Industries We Serve</a>
                <a href="{{ route('procurement') }}">Procurement &amp; Tender Support</a>
                <a href="{{ route('quote.track.form') }}">Track a Quotation</a>
                <a href="{{ route('news') }}">News &amp; Updates</a>

            </div>

            {{-- Contact information --}}
            <div>

                <h4>Contact Us</h4>

                @if (!empty($siteSettings['address']))
                    <p>{{ $siteSettings['address'] }}</p>
                @endif

                @if (!empty($siteSettings['email']))
                    <a href="mailto:{{ $siteSettings['email'] }}">
                        {{ $siteSettings['email'] }}
                    </a>
                @endif

                @if (!empty($siteSettings['phone']))
                    <a href="tel:{{ preg_replace('/\D/', '', $siteSettings['phone']) }}">
                        {{ $siteSettings['phone'] }}
                    </a>
                @endif

                <a href="{{ route('contact') }}">
                    Contact our team
                </a>

                @foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn'] as $socialKey => $socialLabel)

                    @if (!empty($siteSettings[$socialKey]))
                        <a href="{{ $siteSettings[$socialKey] }}"
                            target="_blank"
                            rel="noopener noreferrer">
                            {{ $socialLabel }}
                        </a>
                    @endif

                @endforeach

            </div>

        </div>

        <div class="copyright">
            © {{ date('Y') }}
            {{ $siteSettings['site_name'] ?? 'CAREGOFIRST LIMITED' }}
            Quality Medical Supplies For Better Healthcare.
            {{ $siteSettings['footer_text'] ?? 'All rights reserved.' }}
        </div>

    </footer>

    {{-- WhatsApp floating button --}}
    @if (!empty($siteSettings['whatsapp']))

        <a class="whatsapp-float"
            href="https://wa.me/{{ preg_replace('/\D/', '', $siteSettings['whatsapp']) }}"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="Chat on WhatsApp">

            ◔

        </a>

    @endif

    {{-- Accessibility button --}}
    <button class="accessibility" type="button" aria-label="Accessibility options">
        ♿
    </button>

    {{-- Cookie notice --}}
    <div class="cookie-banner"
        id="cookieBanner"
        role="dialog"
        aria-label="Cookie preferences">

        <button class="cookie-close" type="button" aria-label="Close cookie notice">
            ×
        </button>

        <div class="cookie-icon">◉</div>

        <div class="cookie-copy">

            <strong>We value your privacy</strong>

            <p>
                We use cookies to improve your browsing experience, analyze site traffic,
                and personalize content.
                <a href="{{ route('contact') }}">Learn more</a>
            </p>

            <div class="cookie-actions">

                <button class="btn btn-outline" type="button" data-cookie="preferences">
                    Preferences
                </button>

                <button class="btn btn-outline" type="button" data-cookie="reject">
                    Reject all
                </button>

                <button class="btn" type="button" data-cookie="accept">
                    Accept all
                </button>

            </div>

        </div>

    </div>

    {{-- Existing website scripts --}}
    <script src="{{ asset('js/site.js') }}"></script>

 

    @stack('scripts')

</body>
</html>