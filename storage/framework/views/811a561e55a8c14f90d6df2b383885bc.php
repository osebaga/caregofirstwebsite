<?php $__env->startSection('title','Products'); ?>
<?php $__env->startSection('meta_description','Explore CAREGOFIRST LIMITED medical equipment and healthcare products. Find dependable solutions for clinical care and healthcare facilities.'); ?>
<?php $__env->startSection('content'); ?>
<section class="catalogue-hero">
    <div class="container catalogue-hero-inner">
        <div class="catalogue-hero-copy">
            <span class="eyebrow"><span class="eyebrow-dot"></span> CAREGOFIRST PRODUCT CATALOGUE</span>
            <h1>Products that help <span>care move forward.</span></h1>
            <p>Explore our range of medical equipment and essential healthcare products, selected to support healthcare professionals and facilities.</p>
            <div class="catalogue-hero-actions"><a href="#product-catalogue" class="btn">Browse catalogue <span>↓</span></a><a href="<?php echo e(route('quote.cart')); ?>" class="btn">View quotation list</a></div>
        </div>
        <div class="catalogue-hero-visual">
            <img src="<?php echo e(asset('images/medical-hero.webp')); ?>" alt="Professional medical imaging equipment in a modern clinical room">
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
        <span class="catalogue-count"><?php echo e($products->total()); ?> <?php echo e(\Illuminate\Support\Str::plural('product', $products->total())); ?></span>
    </div>

    <form class="catalogue-filters" method="GET" action="<?php echo e(route('products')); ?>">
        <label class="catalogue-search"><span>⌕</span><input type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="Search products by name or keyword" aria-label="Search products"></label>
        <label class="catalogue-category"><span class="sr-only">Category</span><select name="category" aria-label="Filter by category"><option value="">All categories</option><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?><option value="<?php echo e($category->slug); ?>" <?php if(request('category') === $category->slug): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?></select></label>
        <button class="btn" type="submit">Apply filters</button>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request()->filled('q') || request()->filled('category')): ?><a class="clear-filters" href="<?php echo e(route('products')); ?>">Clear</a><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </form>

    <div class="product-grid catalogue-grid">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <a class="product-card catalogue-card" href="<?php echo e(route('products.show',$product->slug)); ?>">
            <div class="product-art catalogue-product-art">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->image): ?><img src="<?php echo e($product->website_image_url); ?>" alt="<?php echo e($product->name); ?>"><?php else: ?><span>✚</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <span class="product-art-badge">CAREGOFIRST</span>
            </div>
            <div class="product-info">
                <small><?php echo e(optional($product->productCategory)->name ?? $product->website_category_label ?? 'Healthcare product'); ?></small>
                <h3><?php echo e($product->name); ?></h3>
                <p><?php echo e($product->summary); ?></p>
                <span class="card-link">View product details <span>↗</span></span>
            </div>
        </a>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        <div class="catalogue-empty"><span>⌕</span><h3>No matching products found</h3><p>Try another search term or choose a different category. You can also add products to a quotation request or contact our team for help.</p><a class="btn" href="<?php echo e(route('products')); ?>">View all products</a></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
    
</section>

<section class="catalogue-cta">
    <div class="container catalogue-cta-inner"><div><span class="eyebrow light">NEED HELP CHOOSING?</span><h2>Let's find the right solution for your team.</h2><p>Contact CAREGOFIRST LIMITED for product information and assistance with your requirements.</p></div><a href="<?php echo e(route('contact')); ?>" class="btn">Talk to our team <span>↗</span></a></div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/jodam/Documents/projects/caregofirstwebsite/resources/views/website/pages/products.blade.php ENDPATH**/ ?>