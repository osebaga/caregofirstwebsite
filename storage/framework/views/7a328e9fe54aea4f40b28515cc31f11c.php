<?php $__env->startSection('title', $product->name); ?>
<?php $__env->startSection('content'); ?>
    <section class="page-hero">
        <span
            class="eyebrow"><?php echo e(optional($product->productCategory)->name ?? ($product->website_category_label ?? 'Healthcare product')); ?></span>
        <h1><?php echo e($product->name); ?></h1>
        <p><?php echo e($product->summary); ?></p>
    </section>
    <section class="section container split-section">
        <div class="product-detail-art">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->image): ?>
                <img src="<?php echo e($product->website_image_url); ?>" alt="<?php echo e($product->name); ?>">
            <?php else: ?>
                ✚
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div><span class="eyebrow">PRODUCT OVERVIEW</span>
            <h2><?php echo e($product->name); ?></h2>
            <p><?php echo e($product->description ?: $product->summary); ?></p>
            <form method="POST" action="<?php echo e(route('quote.add', $product)); ?>" class="quote-add-form"><?php echo csrf_field(); ?><label>Quantity <input
                        type="number" name="quantity" value="1" min="1" max="100000" required></label><button
                    type="submit" class="btn">Add to quotation list</button></form>
            <p class="quote-help">No payment is required. Our team will review your request and prepare a quotation.</p>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/jodam/Documents/projects/caregofirstwebsite/resources/views/website/pages/product.blade.php ENDPATH**/ ?>