<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', 'CAREGOFIRST LIMITED supplies medical equipment, laboratory products and healthcare supplies across Tanzania.'); ?>">

    <title><?php echo $__env->yieldContent('title', 'CAREGOFIRST LIMITED'); ?> | CAREGOFIRST LIMITED</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="shortcut icon" href="<?php echo e(asset('assets/images/logo.png')); ?>">

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="<?php echo e(asset('css/site.css')); ?>">

    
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
            align-items: right;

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

        .nav-dropdown.is-open>.nav-dropdown-menu {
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
            gap: 1px;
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

            .nav-links>a {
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

            .nav-dropdown.is-open>.nav-dropdown-menu {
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

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body>

    <?php
        $publicLogo = !empty($siteSettings['logo'])
            ? asset('storage/' . $siteSettings['logo'])
            : asset('assets/images/logo.png');
    ?>

    <div class="topbar">
        <div class="top-inner"
            style="display: flex; justify-content: space-between; align-items: center; padding: 0 20px; font-size: 14px;">

            <div class="top-contact">

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($siteSettings['email'])): ?>
                    <a href="mailto:<?php echo e($siteSettings['email']); ?>">
                        <span>✉</span>
                        <?php echo e($siteSettings['email']); ?>

                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($siteSettings['phone'])): ?>
                    <a href="tel:<?php echo e(preg_replace('/\D/', '', $siteSettings['phone'])); ?>">
                        <span>☎</span>
                        <?php echo e($siteSettings['phone']); ?>

                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            </div>

            
            <span class="top-promo">
                <?php echo e(!empty($siteSettings['tagline'])
                    ? $siteSettings['tagline']
                    : 'Quality Medical Supplies For Better Healthcare.'); ?>

            </span>
        </div>
    </div>
    
    <header class="header">

        <div class="nav-wrap">

            
            <a href="<?php echo e(route('home')); ?>" class="brand" aria-label="CAREGOFIRST LIMITED home">

                <img class="site-logo" src="<?php echo e($publicLogo); ?>" alt="CAREGOFIRST LIMITED official logo">

                <span class="brand-name">
                    <?php echo e($siteSettings['site_name'] ?? 'CAREGOFIRST LIMITED'); ?>

                </span>

            </a>

            
            <button class="menu-toggle" id="menuToggle" type="button" aria-label="Open navigation menu"
                aria-controls="mainNavigation" aria-expanded="false">
                ☰
            </button>

            
            <nav class="nav-links" style="margin-left: 20%" id="mainNavigation" aria-label="Main navigation">

                <a class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>" href="<?php echo e(route('home')); ?>">
                    Home
                </a>

                <a class="<?php echo e(request()->routeIs('about') ? 'active' : ''); ?>" href="<?php echo e(route('about')); ?>">
                    About Us
                </a>

                <a class="<?php echo e(request()->routeIs('products*') ? 'active' : ''); ?>" href="<?php echo e(route('products')); ?>">
                    Products
                </a>

                
                <div class="nav-dropdown" id="productsDropdown">

                    <button type="button" class="nav-dropdown-toggle" id="productsDropdownToggle" aria-expanded="false"
                        aria-controls="productsDropdownMenu">

                        <span>Our Products &amp; Solutions</span>
                        <span class="dropdown-arrow" aria-hidden="true">⌄</span>

                    </button>

                    <div class="nav-dropdown-menu" id="productsDropdownMenu" aria-hidden="true">

                        <a href="<?php echo e(route('brands')); ?>">
                            Brands &amp; Manufacturers
                        </a>

                        <a href="<?php echo e(route('industries')); ?>">
                            Industries We Serve
                        </a>

                        <a href="<?php echo e(route('procurement')); ?>">
                            Procurement &amp; Tender Support
                        </a>

                    </div>

                </div>

                <a class="<?php echo e(request()->routeIs('news*') ? 'active' : ''); ?>" href="<?php echo e(route('news')); ?>">
                    News &amp; Updates
                </a>

                <a class="<?php echo e(request()->routeIs('contact*') ? 'active' : ''); ?>" href="<?php echo e(route('contact')); ?>">
                    Contact Us
                </a>

            </nav>

            
            <div class="nav-actions" style="margin-left: -4%">

                <a class="btn btn-small" style="background-color:#078b83" href="<?php echo e(route('login')); ?>">
                    Login
                </a>

                <a class="btn btn-small" style="background-color: #267c0e; color: white;" href="<?php echo e(route('quote.cart')); ?>">
                    Request a Quotation

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($quoteCartCount ?? 0) > 0): ?>
                        <span class="quote-count">
                            <?php echo e($quoteCartCount); ?>

                        </span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </a>

            </div>

        </div>

    </header>

    
    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    
    <footer class="footer">

        <div class="container footer-grid">

            
            <div>

                <a href="<?php echo e(route('home')); ?>" class="brand footer-brand">

                    <img class="site-logo" src="<?php echo e($publicLogo); ?>" alt="CAREGOFIRST LIMITED official logo">

                    <span class="brand-name">
                        <?php echo e($siteSettings['site_name'] ?? 'CAREGOFIRST LIMITED'); ?>

                    </span>

                </a>

                <p>
                    <?php echo e($siteSettings['tagline'] ?? 'Quality Medical Supplies For Better Healthcare. Dependable healthcare equipment and medical products for better care.'); ?>

                </p>

            </div>

            
            <div>

                <h4>Quick Links</h4>

                <a href="<?php echo e(route('home')); ?>">Home</a>
                <a href="<?php echo e(route('about')); ?>">About Us</a>
                <a href="<?php echo e(route('products')); ?>">Our Products</a>
                <a href="<?php echo e(route('brands')); ?>">Brands &amp; Manufacturers</a>
                <a href="<?php echo e(route('industries')); ?>">Industries We Serve</a>
                <a href="<?php echo e(route('procurement')); ?>">Procurement &amp; Tender Support</a>
                <a href="<?php echo e(route('quote.track.form')); ?>">Track a Quotation</a>
                <a href="<?php echo e(route('news')); ?>">News &amp; Updates</a>

            </div>

            
            <div>

                <h4>Contact Us</h4>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($siteSettings['address'])): ?>
                    <p><?php echo e($siteSettings['address']); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($siteSettings['email'])): ?>
                    <a href="mailto:<?php echo e($siteSettings['email']); ?>">
                        <?php echo e($siteSettings['email']); ?>

                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($siteSettings['phone'])): ?>
                    <a href="tel:<?php echo e(preg_replace('/\D/', '', $siteSettings['phone'])); ?>">
                        <?php echo e($siteSettings['phone']); ?>

                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <a href="<?php echo e(route('contact')); ?>">
                    Contact our team
                </a>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $socialKey => $socialLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($siteSettings[$socialKey])): ?>
                        <a href="<?php echo e($siteSettings[$socialKey]); ?>" target="_blank" rel="noopener noreferrer">
                            <?php echo e($socialLabel); ?>

                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

            </div>

        </div>

        <div class="copyright">
            © <?php echo e(date('Y')); ?>

            <?php echo e($siteSettings['site_name'] ?? 'CAREGOFIRST LIMITED'); ?>

            Quality Medical Supplies For Better Healthcare.
            <?php echo e($siteSettings['footer_text'] ?? 'All rights reserved.'); ?>

        </div>

    </footer>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($siteSettings['whatsapp'])): ?>
        <a class="whatsapp-float" href="https://wa.me/<?php echo e(preg_replace('/\D/', '', $siteSettings['whatsapp'])); ?>"
            target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">

            ◔

        </a>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <button class="accessibility" type="button" aria-label="Accessibility options">
        ♿
    </button>

    
    <div class="cookie-banner" id="cookieBanner" role="dialog" aria-label="Cookie preferences">

        <button class="cookie-close" type="button" aria-label="Close cookie notice">
            ×
        </button>

        <div class="cookie-icon">◉</div>

        <div class="cookie-copy">

            <strong>We value your privacy</strong>

            <p>
                We use cookies to improve your browsing experience, analyze site traffic,
                and personalize content.
                <a href="<?php echo e(route('contact')); ?>">Learn more</a>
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

    
    <script src="<?php echo e(asset('js/site.js')); ?>"></script>



    <?php echo $__env->yieldPushContent('scripts'); ?>

</body>

</html>
<?php /**PATH /home/jodam/Documents/projects/caregofirstwebsite/resources/views/layouts/app.blade.php ENDPATH**/ ?>