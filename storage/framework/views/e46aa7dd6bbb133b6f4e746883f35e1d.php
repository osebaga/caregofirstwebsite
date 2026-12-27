<?php $__env->startSection('content'); ?>
    <div class="container-fluid py-3">
        <h3>Website: About Us</h3>
        <p class="text-muted">Changes here appear on the public About Us page.</p>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
            <div class="alert alert-danger">Please check the form fields.</div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <form method="POST" action="<?php echo e(route('erp.website.about.update')); ?>" enctype="multipart/form-data" class="card">
            <div class="card-body"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="mb-3"><label class="form-label">Page title</label><input class="form-control" name="title"
                        required value="<?php echo e(old('title', $about->title)); ?>"></div>
                <div class="mb-3"><label class="form-label">Subtitle</label><input class="form-control" name="subtitle"
                        value="<?php echo e(old('subtitle', $about->subtitle)); ?>"></div>
                <div class="mb-3"><label class="form-label">Company introduction</label>
                    <textarea class="form-control" rows="6" name="description"><?php echo e(old('description', $about->description)); ?></textarea>
                </div>
                <div class="mb-3"><label class="form-label">Mission</label>
                    <textarea class="form-control" rows="3" name="mission"><?php echo e(old('mission', $about->mission)); ?></textarea>
                </div>
                <div class="mb-3"><label class="form-label">Vision</label>
                    <textarea class="form-control" rows="3" name="vision"><?php echo e(old('vision', $about->vision)); ?></textarea>
                </div>
                <div class="mb-3"><label class="form-label">Core values (text or JSON)</label>
                    <textarea class="form-control" rows="3" name="core_values"><?php echo e(old('core_values', is_array($about->core_values) ? json_encode($about->core_values) : $about->core_values)); ?></textarea>
                </div>
                <div class="mb-3"><label class="form-label">Official slogan</label><input class="form-control"
                        name="slogan" required value="<?php echo e(old('slogan', $about->slogan)); ?>"></div>
                <div class="mb-3"><label class="form-label">Company profile image</label><input type="file"
                        class="form-control" name="image" accept="image/*"></div>
                <div class="form-check mb-3"><input type="checkbox" class="form-check-input" name="is_active" value="1"
                        <?php if(old('is_active', $about->is_active)): echo 'checked'; endif; ?>><label class="form-check-label">Publish on website</label></div>
                <button class="btn btn-primary">Save About Us</button> <a href="<?php echo e(route('erp.website.index')); ?>"
                    class="btn btn-light">Back</a>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.erp.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/jodam/Documents/projects/caregofirstweb/resources/views/erp/website/about.blade.php ENDPATH**/ ?>