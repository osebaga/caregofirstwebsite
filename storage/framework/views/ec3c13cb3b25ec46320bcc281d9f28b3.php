<?php $__env->startSection('content'); ?>
    <div class="container-fluid py-3">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3>Website Management</h3>
                <p class="text-muted mb-0">Manage public CAREGOFIRST website content from the ERP.</p>
            </div><a class="btn btn-outline-primary" target="_blank" href="<?php echo e(route('home')); ?>">View public website <i
                    class="iconoir-open-in-new-window"></i></a>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body"><small class="text-muted">ERP products</small>
                        <h2><?php echo e($totalProducts); ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body"><small class="text-muted">Published on website</small>
                        <h2><?php echo e($visibleProducts); ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body"><small class="text-muted">Product source</small>
                        <h5 class="mt-2">ERP Inventory</h5><span class="text-success">Single product database</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5>Company Profile</h5>
                        <p class="text-muted">Edit About Us, company introduction, mission, vision and values.</p><a
                            href="<?php echo e(route('website.about')); ?>" class="btn btn-primary">Manage About Us</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5>Contact Details</h5>
                        <p class="text-muted">Update telephone, email, address, WhatsApp and map location.</p><a
                            href="<?php echo e(route('website.contact')); ?>" class="btn btn-primary">Manage Contact Us</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5>Website Settings</h5>
                        <p class="text-muted">Manage website identity, social links, footer and logo.</p><a
                            href="<?php echo e(route('website.settings')); ?>" class="btn btn-primary">Manage Settings</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5>Product Catalogue</h5>
                        <p class="text-muted">Products displayed on the website are selected directly from ERP inventory.
                        </p><a href="<?php echo e(route('inventory.products.index')); ?>" class="btn btn-primary">Manage ERP
                            Products</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5>Product Categories</h5>
                        <p class="text-muted">Manage categories used by the ERP and public catalogue.</p><a
                            href="<?php echo e(route('categories.index')); ?>" class="btn btn-primary">Manage Categories</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.erp.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/jodam/Documents/projects/caregofirstweb/resources/views/website/index.blade.php ENDPATH**/ ?>