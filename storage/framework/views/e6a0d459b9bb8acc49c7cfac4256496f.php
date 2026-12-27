<?php $__env->startSection('content'); ?>
    <div class="container-fluid py-3">
        <h3>Website: Contact Us</h3>
        <p class="text-muted">These details are shown on the public Contact Us page.</p>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
            <div class="alert alert-danger">Please check the form fields.</div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <form method="POST" action="<?php echo e(route('erp.website.contact.update')); ?>" class="card">
            <div class="card-body"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="mb-3"><label class="form-label">Page title</label><input class="form-control" name="title"
                        value="<?php echo e(old('title', $contact->title)); ?>" required></div>
                <div class="mb-3"><label class="form-label">Introduction</label>
                    <textarea class="form-control" rows="3" name="description"><?php echo e(old('description', $contact->description)); ?></textarea>
                </div>
                <div class="mb-3"><label class="form-label">Email address</label><input class="form-control"
                        type="email" name="email" value="<?php echo e(old('email', $contact->email)); ?>"></div>
                <div class="mb-3"><label class="form-label">Telephone</label><input class="form-control" name="phone"
                        value="<?php echo e(old('phone', $contact->phone)); ?>"></div>
                <div class="mb-3"><label class="form-label">WhatsApp number</label><input class="form-control"
                        name="whatsapp" value="<?php echo e(old('whatsapp', $contact->whatsapp)); ?>"></div>
                <div class="mb-3"><label class="form-label">Physical address</label>
                    <textarea class="form-control" rows="2" name="address"><?php echo e(old('address', $contact->address)); ?></textarea>
                </div>
                <div class="mb-3"><label class="form-label">Google Maps URL</label>
                    <textarea class="form-control" rows="2" name="map_url"><?php echo e(old('map_url', $contact->map_url)); ?></textarea>
                </div>
                <div class="form-check mb-3"><input type="checkbox" class="form-check-input" name="is_active" value="1"
                        <?php if(old('is_active', $contact->is_active)): echo 'checked'; endif; ?>><label class="form-check-label">Publish contact details</label></div>
                <button class="btn btn-primary">Save Contact Details</button> <a href="<?php echo e(route('erp.website.index')); ?>"
                    class="btn btn-light">Back</a>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.erp.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/jodam/Documents/projects/caregofirstweb/resources/views/erp/website/contact.blade.php ENDPATH**/ ?>