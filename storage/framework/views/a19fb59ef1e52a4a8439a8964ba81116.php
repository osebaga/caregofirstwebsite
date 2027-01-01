<?php $__env->startSection('title', 'Home'); ?>
<?php $__env->startSection('meta_description',
    'CAREGOFIRST LIMITED supplies medical equipment, laboratory products, diagnostic reagents
    and healthcare supplies. Quality Medical Supplies For Better Healthcare.'); ?>
<?php $__env->startSection('content'); ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($sliders) && $sliders->count()): ?>
        <section class="hero hero-slider" data-home-slider>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sliders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="hero-slide" data-home-slide style="<?php echo e($loop->first ? '' : 'display:none'); ?>">
                    <div class="hero-copy">
                        <span class="eyebrow">Quality Medical Supplies For Better Healthcare</span>
                        <h1><?php echo e($slide->title); ?></h1>
                        <p><?php echo e($slide->subtitle); ?></p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($slide->button_url): ?>
                            <div class="hero-actions"><a href="<?php echo e($slide->button_url); ?>"
                                    class="btn"><?php echo e($slide->button_text ?: 'Discover more'); ?></a></div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="hero-visual"><img src="<?php echo e(asset('storage/' . $slide->image)); ?>" alt="<?php echo e($slide->title); ?>">
                        <div class="visual-tag"><span class="tag-icon">✚</span>
                            <div><strong>Quality Medical Supplies For Better Healthcare.</strong><small>Dependable
                                    healthcare solutions</small></div>
                        </div>
                    </div>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </section>
    <?php else: ?>
        <section class="hero">
            <div class="hero-copy">
                <span class="eyebrow">
                    <span class="eyebrow-dot"></span> Quality Medical Supplies For Better Healthcare</span>
                <h1>CAREGOFIRST LIMITED
                    
                </h1>
                <p> Supplies Medical Equipment, Laboratory Consumables, Diagnostic Reagents, Dialysis Consumables, Dental
                    and Healthcare Products to Hospitals, Laboratories, Clinics and Healthcare Institution, across Tanzania
                </p>
                <div class="hero-actions">
                    <a href="<?php echo e(route('products')); ?>" class="btn">Explore products
                        <span>↗</span></a>
                    <a href="<?php echo e(route('quote.cart')); ?>" class="btn">Request a Quotation</a>
                    <a href="<?php echo e(route('contact')); ?>" class="btn">Contact Us</a>

                </div>
                
            </div>
            <div class="hero-visual">
                <img src="<?php echo e(asset('images/medical-hero.webp')); ?>"
                    alt="Modern hospital diagnostic imaging equipment in a clean clinical environment">
                <div class="visual-tag"><span class="tag-icon">✚</span>
                    <div><strong>Quality Medical Supplies For Better Healthcare.</strong><small>Supporting better healthcare
                            every day</small></div>
                </div>
                <div class="hero-image-caption">MEDICAL EQUIPMENT · LABORATORY · DIAGNOSTICS</div>
            </div>
        </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
            </div><a class="text-link" href="<?php echo e(route('products')); ?>">Explore all products <span>↗</span></a>
        </div>
        <div class="solutions-grid">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a class="solution-card" href="<?php echo e(route('products', ['category' => $category->slug])); ?>"><span
                        class="solution-icon">✚</span>
                    <h3><?php echo e($category->name); ?></h3>
                    <p><?php echo e($category->description ?: 'Explore products and supplies in this category.'); ?></p><span
                        class="solution-link">Explore category ↗</span>
                </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </section>
    <section class="section container">
        <div class="section-heading">
            <div><span class="eyebrow">OUR PRODUCT RANGE</span>
                <h2>Healthcare supplies for every need</h2>
                <p>Explore medical equipment, laboratory products and essential healthcare supplies for hospitals,
                    laboratories, clinics and healthcare institutions.</p>
            </div><a class="text-link" href="<?php echo e(route('products')); ?>">View all products <span>↗</span></a>
        </div>
        <div class="product-grid">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a class="product-card" href="<?php echo e(route('products.show', $product->slug)); ?>">
                    <div class="product-art">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->image): ?>
                        <img src="<?php echo e($product->website_image_url); ?>" alt="<?php echo e($product->name); ?>"><?php else: ?><span>✚</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="product-info"><small><?php echo e($product->website_category_label); ?></small>
                        <h3><?php echo e($product->name); ?></h3>
                        <p><?php echo e($product->summary); ?></p><span class="btn btn-success">View Product Details →</span>
                    </div>
                </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <div class="empty-state">Our product range will be featured here soon. Contact our team for assistance.
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </section>
    <section class="brand-promise">
        <div class="container promise-inner">
            <div><span class="eyebrow">OUR COMMITMENT </span>
                <h2>Supporting Healthcare Through Reliable Medical Supplies.</h2>
                <p>We believe dependable products, thoughtful service and strong partnerships help healthcare professionals
                    focus on what matters most: caring for people.</p>
            </div><a href="<?php echo e(route('about')); ?>" class="btn btn-white" style="color: white">Discover CAREGOFIRST LIMITED
                <span>↗</span></a>
        </div>
    </section>
    <section class="section container">
        <div class="section-heading">
            <div><span class="eyebrow">LATEST UPDATES</span>
                <h2>News & insights</h2>
                <p>Company updates, product news and insights from the healthcare sector.</p>
            </div><a class="text-link" href="<?php echo e(route('news')); ?>">All news <span>↗</span></a>
        </div>
        <div class="news-grid">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a class="news-card" href="<?php echo e(route('news.show', $article->slug)); ?>">
                    <div class="news-art">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($article->image): ?>
                            <img src="<?php echo e(asset('storage/' . $article->image)); ?>" alt="<?php echo e($article->title); ?>">
                        <?php else: ?>
                            CAREGOFIRST <span>NEWS</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="news-info"><small><?php echo e(optional($article->published_at)->format('d M Y')); ?></small>
                        <h3><?php echo e($article->title); ?></h3>
                        <p><?php echo e($article->excerpt); ?></p>
                    </div>
            </a><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?><div class="empty-state">News and updates will appear here.</div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </section>
    <section class="contact-cta">
        <div class="container contact-cta-inner">
            <div><span class="eyebrow">LET'S WORK TOGETHER</span>
                <h2> Your Trusted Partner in Healthcare Supplies. .</h2>
                <p>Looking for reliable medical equipment, laboratory products and healthcare supplies? Our team is ready to help you find the right solutions for your facility</p>
            </div><a href="<?php echo e(route('quote.cart')); ?>" class="btn">Request a Quotation <span>↗</span></a>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/jodam/Documents/projects/caregofirstwebsite/resources/views/website/pages/home.blade.php ENDPATH**/ ?>