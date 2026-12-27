<?php $__env->startSection('content'); ?>
    <div class="container-fluid py-3">
        <h3>Website Settings</h3>
        <p class="text-muted">Manage the public website identity and footer details.</p>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
            <div class="alert alert-danger">Please check the form fields.</div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <form method="POST" enctype="multipart/form-data" action="<?php echo e(route('erp.website.settings.update')); ?>" class="card">
            <div class="card-body">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['site_name' => 'Website name', 'tagline' => 'Slogan', 'email' => 'Email', 'phone' => 'Telephone', 'whatsapp' => 'WhatsApp', 'address' => 'Address', 'facebook' => 'Facebook URL', 'instagram' => 'Instagram URL', 'linkedin' => 'LinkedIn URL', 'footer_text' => 'Footer text']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label"><?php echo e($label); ?></label>
                        <input class="form-control" name="<?php echo e($key); ?>" value="<?php echo e(old($key, $settings[$key] ?? '')); ?>"></div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <div class="mb-3"><label class="form-label">Website logo</label><input class="form-control" type="file"
                        name="logo" accept="image/*"></div><button class="btn btn-primary">Save Website Settings</button>
                <a href="<?php echo e(route('erp.website.index')); ?>" class="btn btn-light">Back</a>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.erp.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/jodam/Documents/projects/caregofirstweb/resources/views/erp/website/settings.blade.php ENDPATH**/ ?>