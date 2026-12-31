<?php $__env->startSection('title', 'About Us | CAREGOFIRST LIMITED'); ?>
<?php $__env->startSection('meta_description', 'Discover CAREGOFIRST LIMITED, our vision, mission, values and healthcare supply
    capabilities serving public and private healthcare institutions across Tanzania. Quality Medical Supplies For Better Healthcare.'); ?>
<?php $__env->startSection('content'); ?>
    <?php
        $values =
            $about && $about->core_values
                ? (json_decode($about->core_values, true) ?:
                preg_split('/\r?\n/', $about->core_values))
                : [
                    'Integrity and trust',
                    'Quality and reliability',
                    'Customer focus',
                    'Professionalism',
                    'Accountability',
                    'Continuous improvement',
                ];
        $companyDescription =
            $about->description ??
            'CAREGOFIRST LIMITED is a healthcare supply company based in Kitunda, Ilala, Dar es Salaam, Tanzania. We support healthcare delivery by sourcing and supplying medical equipment, laboratory products, diagnostic reagents, dialysis products, pharmaceuticals and veterinary healthcare supplies.';
        $mission =
            $about->mission ??
            'To connect healthcare providers with appropriate healthcare products through dependable sourcing, responsive service and professional customer support.';
        $vision =
            $about->vision ??
            'To be a trusted healthcare supply partner, recognised for reliability, service and contribution to stronger healthcare systems in Tanzania and the wider East African region.';
    ?>
    <section class="inner-hero">
        <div class="inner-hero-content">
            <span class="eyebrow"><span class="eyebrow-dot"></span> ABOUT CAREGOFIRST</span>
            <h1><?php echo e($about->title ?? 'Supporting the people who care for people.'); ?></h1>
            <p><?php echo e($companyDescription); ?></p>
            <div class="inner-hero-actions">
                <a href="<?php echo e(route('products')); ?>" class="btn">Explore Products <span>↗</span></a>
                <a href="<?php echo e(route('contact')); ?>" class="btn">Contact Us</a>
            </div>
        </div>
        <div class="inner-hero-image">
            <img src="<?php echo e($about && $about->image ? asset('storage/' . $about->image) : asset('images/medical-hero.webp')); ?>"
                alt="CAREGOFIRST LIMITED healthcare supply services">
            <div class="inner-image-note"><span>✚</span>
                <div><strong>Quality Medical Supplies For Better Healthcare.</strong><small>Our promise in every partnership</small></div>
            </div>
        </div>
    </section>

    
    <section class="about-intro section container">
        <div class="about-intro-label"><span class="eyebrow">WHO WE ARE</span>
            <div class="about-big-mark">CG<span>+</span></div>
        </div>
        <div class="about-intro-copy">
            <h2><?php echo e($about->subtitle ?? 'A dependable partner for healthcare supply.'); ?></h2>
            <p><?php echo e($companyDescription); ?></p>
            <p>Our product portfolio is designed to address the varied requirements of hospitals, clinics, laboratories,
                pharmacies, research institutions and veterinary service providers. We focus on understanding each
                customer's needs and helping them identify suitable products for their work.</p>
            <p><strong><?php echo e($about->slogan ?? 'Quality Medical Supplies For Better Healthcare.'); ?></strong> guides the way we approach our customers,
                suppliers and business relationships.</p>
            <a href="<?php echo e(route('contact')); ?>" class="text-link">Get in touch with our team <span>↗</span></a>
        </div>
    </section>

    
    <section class="about-purpose-section">
        <div class="container">
            <div class="about-purpose-heading"><span class="eyebrow">OUR DIRECTION</span>
                <h2>Vision and mission</h2>
                <p>A clear purpose guides how we serve healthcare institutions and build long-term business relationships.
                </p>
            </div>
            <div class="about-purpose-grid">
                <article class="about-purpose-card"><span class="purpose-icon">◎</span><span class="purpose-label">OUR
                        VISION</span>
                    <h3>A trusted healthcare supply partner</h3>
                    <p><?php echo e($vision); ?></p>
                </article>
                <article class="about-purpose-card purpose-card-accent"><span class="purpose-icon">✚</span><span
                        class="purpose-label">OUR MISSION</span>
                    <h3>Helping care teams access what they need</h3>
                    <p><?php echo e($mission); ?></p>
                </article>
            </div>
        </div>
    </section>

    
    <section class="about-values">
        <div class="container">
            <div class="about-section-heading">
                <span class="eyebrow light">WHAT GUIDES US</span>
                <h2>Our company values</h2>
                <p>These principles shape our decisions, our service and the relationships we build.</p>
            </div>
            <div class="about-value-grid">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $values; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(trim((string) $value) !== ''): ?>
                        <article class="about-value-card"><span
                                class="value-number"><?php echo e(str_pad($index + 1, 2, '0', STR_PAD_LEFT)); ?></span><span
                                class="value-symbol">✚</span>
                            <h3><?php echo e(trim($value)); ?></h3>
                            <p><?php echo e(['We aim to communicate honestly and honour our commitments.', 'We pay attention to product suitability, dependable sourcing and clear information.', 'We listen to customer requirements and respond professionally.', 'We approach our work with care, respect and responsibility.', 'We take ownership of service requests and follow them through.', 'We seek better ways to support customers and healthcare partners.'][$index % 6]); ?>

                            </p>
                        </article>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </section>

    
    <section class="about-operations section container">
        <div class="about-purpose-heading"><span class="eyebrow">HOW WE WORK</span>
            <h2>Our business operations</h2>
            <p>We coordinate the supply process around customer requirements, product specifications and agreed delivery
                arrangements.</p>
        </div>
        <div class="about-operation-grid">
            <article><span>01</span>
                <h3>Understand requirements</h3>
                <p>We engage with customers to understand the products, quantities, specifications and timelines they
                    require.</p>
            </article>
            <article><span>02</span>
                <h3>Source suitable products</h3>
                <p>We work to identify appropriate products and supply options based on the requested specifications and
                    availability.</p>
            </article>
            <article><span>03</span>
                <h3>Coordinate supply</h3>
                <p>We coordinate order communication, fulfilment and delivery arrangements with customers.</p>
            </article>
            <article><span>04</span>
                <h3>Provide customer support</h3>
                <p>We remain available to respond to enquiries and follow up on customer requests and orders.</p>
            </article>
        </div>
    </section>

    
    <section class="about-capabilities">
        <div class="container about-capabilities-inner">
            <div class="about-capabilities-copy"><span class="eyebrow light">OUR SUPPLY PORTFOLIO</span>
                <h2>Healthcare supply capabilities</h2>
                <p>CAREGOFIRST LIMITED focuses on a broad range of healthcare product categories to support clinical,
                    diagnostic, laboratory and animal-health activities.</p><a href="<?php echo e(route('products')); ?>"
                    class="btn">Browse product catalogue <span>↗</span></a>
            </div>
            <div class="about-capability-list">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Medical equipment', 'Laboratory products', 'Diagnostic reagents', 'Dialysis products', 'Pharmaceuticals', 'Veterinary healthcare supplies']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $capability): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div><span>✚</span><strong><?php echo e($capability); ?></strong></div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </section>

    
    <section class="about-markets section container">
        <div class="about-purpose-heading"><span class="eyebrow">WHO WE SERVE</span>
            <h2>Government and private sector markets</h2>
            <p>We aim to support a diverse range of organisations involved in healthcare delivery, diagnostics, research and
                animal health.</p>
        </div>
        <div class="about-market-grid">
            <article><span class="market-icon">▦</span>
                <h3>Government and public institutions</h3>
                <p>Public hospitals, government healthcare facilities, laboratories and institutions seeking healthcare
                    products through their applicable procurement processes.</p>
            </article>
            <article><span class="market-icon">＋</span>
                <h3>Private sector and organisations</h3>
                <p>Private hospitals, clinics, diagnostic centres, pharmacies, research institutions, NGOs and veterinary
                    facilities.</p>
            </article>
        </div>
        <p class="about-market-note">Product specifications, availability, procurement documentation and fulfilment
            arrangements are confirmed according to each enquiry or tender requirement.</p>
    </section>

    
    <section class="about-service">
        <div class="container about-service-inner">
            <div><span class="eyebrow light">OUR SERVICE COMMITMENT</span>
                <h2>Responsive support. Clear communication. Customer care.</h2>
                <p>We are committed to treating every enquiry with attention and professionalism. Our team works to provide
                    clear product information, respond to requests, communicate order progress and follow up on customer
                    needs. We understand that dependable supply and timely communication matter to healthcare providers.</p>
            </div><a href="<?php echo e(route('contact')); ?>" class="btn">Speak to our team <span>↗</span></a>
        </div>
    </section>

    
    <section class="about-nationwide section container">
        <div class="about-nationwide-mark">TZ</div>
        <div><span class="eyebrow">SUPPORTING CUSTOMERS ACROSS TANZANIA</span>
            <h2>Nationwide supply capability</h2>
            <p>Based in Kitunda, Ilala, Dar es Salaam, CAREGOFIRST LIMITED aims to serve healthcare customers in different
                parts of Tanzania. We coordinate supply and delivery arrangements according to the destination, product
                requirements, availability and order size. Customers outside Dar es Salaam are welcome to contact us to
                confirm delivery options and expected timelines for their orders.</p><a href="<?php echo e(route('contact')); ?>"
                class="text-link">Discuss your location and supply needs <span>↗</span></a>
        </div>
    </section>

    <section class="about-promise">
        <div class="container about-promise-inner">
            <div><span class="eyebrow">OUR OFFICIAL SLOGAN</span>
                <h2><?php echo e($about->slogan ?? 'Quality Medical Supplies For Better Healthcare.'); ?></h2>
                <p>It is the principle that shapes how we support customers, approach service and build partnerships across
                    the healthcare sector.</p>
            </div>
            <a href="<?php echo e(route('contact')); ?>" class="btn">Start a conversation <span>↗</span></a>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/jodam/Documents/projects/caregofirstwebsite/resources/views/website/pages/about.blade.php ENDPATH**/ ?>