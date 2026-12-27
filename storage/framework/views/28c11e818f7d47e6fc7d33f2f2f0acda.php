<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', 'CAREGOFIRST LIMITED supplies medical equipment, laboratory products and healthcare supplies across Tanzania.'); ?>">
    <title><?php echo $__env->yieldContent('title', 'CAREGOFIRST LIMITED'); ?> | CAREGOFIRST LIMITED</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/site.css')); ?>">
</head>

<body>
    <?php ($publicLogo = !empty($siteSettings['logo']) ? asset('storage/' . $siteSettings['logo']) : asset('assets/images/logo.png')); ?>
    <div class="topbar">
        <div class="top-inner">
            <div class="top-contact">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($siteSettings['email'])): ?>
                    <a href="mailto:<?php echo e($siteSettings['email']); ?>">✉ <span><?php echo e($siteSettings['email']); ?></span></a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($siteSettings['phone'])): ?>
                        <a href="tel:<?php echo e(preg_replace('/\\D/', '', $siteSettings['phone'])); ?>">☎
                            <span><?php echo e($siteSettings['phone']); ?></span></a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <span class="top-promo"><?php echo e($siteSettings['tagline'] ?? 'Care Comes First.'); ?></span>
        </div>
    </div>
    <header class="header">
        <div class="nav-wrap">
            <a href="<?php echo e(route('home')); ?>" class="brand" aria-label="CAREGOFIRST LIMITED home">
                <img class="site-logo" src="<?php echo e($publicLogo); ?>" alt="CAREGOFIRST LIMITED official logo">
                <span class="brand-name"><?php echo e($siteSettings['site_name'] ?? 'CAREGOFIRST LIMITED'); ?><small>MEDICAL &
                        HEALTHCARE SUPPLIES</small></span>
            </a>
            <button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
            <nav class="nav-links">
                <a class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>" href="<?php echo e(route('home')); ?>">Home</a>
                <a class="<?php echo e(request()->routeIs('about') ? 'active' : ''); ?>" href="<?php echo e(route('about')); ?>">About Us</a>
                <a class="<?php echo e(request()->routeIs('products*') ? 'active' : ''); ?>"
                    href="<?php echo e(route('products')); ?>">Products</a>
                <div class="nav-dropdown">
                    <button type="button" class="nav-dropdown-toggle">Solutions
                        <span>⌄</span></button>
                    <div class="nav-dropdown-menu"><a href="<?php echo e(route('brands')); ?>">Brands & Partners</a><a
                            href="<?php echo e(route('industries')); ?>">Industries We Serve</a><a
                            href="<?php echo e(route('procurement')); ?>">Procurement Services</a></div>
                </div>
                <a class="<?php echo e(request()->routeIs('news*') ? 'active' : ''); ?>" href="<?php echo e(route('news')); ?>">News</a>
                <a class="<?php echo e(request()->routeIs('contact*') ? 'active' : ''); ?>" href="<?php echo e(route('contact')); ?>">Contact
                    Us</a>
            </nav>
            <div class="nav-actions">
                
                <a class="btn btn-small"
                    href="<?php echo e(route('login')); ?>">Login</a>
                    <a class="btn btn-small"
                    href="<?php echo e(route('quote.cart')); ?>">Request a Quote <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($quoteCartCount ?? 0) > 0): ?>
                        <span class="quote-count"><?php echo e($quoteCartCount); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </a>
            </div>
        </div>
    </header>

    <main><?php echo $__env->yieldContent('content'); ?></main>

    <footer class="footer">
        <div class="container footer-grid">
            <div><a href="<?php echo e(route('home')); ?>" class="brand footer-brand">
                <img class="site-logo"
                        src="<?php echo e($publicLogo); ?>" alt="CAREGOFIRST LIMITED official logo"><span
                        class="brand-name"><?php echo e($siteSettings['site_name'] ?? 'CAREGOFIRST LIMITED'); ?><small>MEDICAL &
                            HEALTHCARE SUPPLIES</small></span></a>
                <p><?php echo e($siteSettings['tagline'] ?? 'Care Comes First. Dependable healthcare equipment and medical products for better care.'); ?>

                </p>
            </div>
            <div>
                <h4>Quick Links</h4><a href="<?php echo e(route('about')); ?>">About Us</a><a href="<?php echo e(route('products')); ?>">Our
                    Products</a><a href="<?php echo e(route('brands')); ?>">Brands & Partners</a><a
                    href="<?php echo e(route('industries')); ?>">Industries We Serve</a><a
                    href="<?php echo e(route('procurement')); ?>">Procurement Services</a><a
                    href="<?php echo e(route('quote.track.form')); ?>">Track a quotation</a><a href="<?php echo e(route('news')); ?>">News &
                    Updates</a>
            </div>
            <div>
                <h4>Get in touch</h4>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($siteSettings['address'])): ?>
                    <p><?php echo e($siteSettings['address']); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($siteSettings['email'])): ?>
                        <a href="mailto:<?php echo e($siteSettings['email']); ?>"><?php echo e($siteSettings['email']); ?></a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($siteSettings['phone'])): ?>
                            <a
                                href="tel:<?php echo e(preg_replace('/\\D/', '', $siteSettings['phone'])); ?>"><?php echo e($siteSettings['phone']); ?></a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <a href="<?php echo e(route('contact')); ?>">
                            Contact our team</a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $socialKey => $socialLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($siteSettings[$socialKey])): ?>
                                <a href="<?php echo e($siteSettings[$socialKey]); ?>" target="_blank"
                                    rel="noopener"><?php echo e($socialLabel); ?></a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
        <div class="copyright">© <?php echo e(date('Y')); ?> <?php echo e($siteSettings['site_name'] ?? 'CAREGOFIRST LIMITED'); ?> · Care
            Comes First. <?php echo e($siteSettings['footer_text'] ?? 'All rights reserved.'); ?></div>
    </footer>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($siteSettings['whatsapp'])): ?>
        <a class="whatsapp-float" href="https://wa.me/<?php echo e(preg_replace('/\\D/', '', $siteSettings['whatsapp'])); ?>"
            target="_blank" rel="noopener" aria-label="Chat on WhatsApp">◔</a>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <button class="accessibility" aria-label="Accessibility options">♿</button>

    <div class="cookie-banner" id="cookieBanner" role="dialog" aria-label="Cookie preferences">
        <button class="cookie-close" aria-label="Close cookie notice">×</button>
        <div class="cookie-icon">◉</div>
        <div class="cookie-copy"><strong>We value your privacy</strong>
            <p>We use cookies to improve your browsing experience, analyze site traffic, and personalize content. <a
                    href="<?php echo e(route('contact')); ?>">Learn more</a></p>
            <div class="cookie-actions"><button class="btn btn-outline"
                    data-cookie="preferences">Preferences</button><button class="btn btn-outline"
                    data-cookie="reject">Reject all</button><button class="btn" data-cookie="accept">Accept
                    all</button></div>
        </div>
    </div>
    <script src="<?php echo e(asset('js/site.js')); ?>"></script>
</body>

</html>
<?php /**PATH /home/jodam/Documents/projects/caregofirstwebsite/resources/views/layouts/app.blade.php ENDPATH**/ ?>