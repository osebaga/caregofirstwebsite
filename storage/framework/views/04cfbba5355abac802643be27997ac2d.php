<?php $__env->startSection('title', 'Review Quotation'); ?>
<?php $__env->startSection('content'); ?>
    <div class="admin-heading">
        <div>
            <h1><?php echo e($quote->reference); ?></h1>
            <p>Submitted <?php echo e($quote->created_at->format('d M Y, H:i')); ?></p>
        </div><a class="admin-link" href="<?php echo e(route('erp.website.quotes.index')); ?>">← All quotations</a>
    </div>
    <div class="quote-admin-grid">
        <section class="panel">
            <h2>Customer details</h2>
            <dl class="quote-admin-details">
                <dt>Name</dt>
                <dd><?php echo e($quote->customer_name); ?></dd>
                <dt>Company / Institution</dt>
                <dd><?php echo e($quote->company_name ?: '—'); ?></dd>
                <dt>Email</dt>
                <dd><a href="mailto:<?php echo e($quote->email); ?>"><?php echo e($quote->email); ?></a></dd>
                <dt>Phone</dt>
                <dd><?php echo e($quote->phone); ?></dd>
                <dt>Location</dt>
                <dd><?php echo e(collect([$quote->city, $quote->country])->filter()->join(', ')); ?></dd>
                <dt>Message</dt>
                <dd><?php echo e($quote->message ?: '—'); ?></dd>
            </dl>
            <h2>Requested products</h2>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Specifications</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $quote->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr>
                            <td><?php echo e($item->product_name); ?></td>
                            <td><?php echo e($item->quantity); ?></td>
                            <td><?php echo e($item->requirements ?: '—'); ?></td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </tbody>
            </table>
        </section>
        <section class="panel">
            <h2>Process request</h2>
            <form method="POST" action="<?php echo e(route('erp.website.quotes.update', $quote)); ?>" class="admin-quote-form"><?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?><label>Status<select name="status" required>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['pending', 'reviewing', 'quoted', 'approved', 'rejected', 'closed']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <option value="<?php echo e($status); ?>" <?php if($quote->status === $status): echo 'selected'; endif; ?>><?php echo e(ucfirst($status)); ?>

                            </option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select></label><label>Quotation amount (optional)<input type="number" step="0.01" min="0"
                        name="quoted_amount"
                        value="<?php echo e(old('quoted_amount', $quote->quoted_amount)); ?>"></label><label>Currency<select
                        name="currency">
                        <option value="TZS" <?php if($quote->currency === 'TZS'): echo 'selected'; endif; ?>>TZS</option>
                        <option value="USD" <?php if($quote->currency === 'USD'): echo 'selected'; endif; ?>>USD</option>
                        <option value="EUR" <?php if($quote->currency === 'EUR'): echo 'selected'; endif; ?>>EUR</option>
                    </select></label><label>Internal notes / response
                    <textarea name="admin_notes" rows="7"><?php echo e(old('admin_notes', $quote->admin_notes)); ?></textarea>
                </label><button class="admin-btn" type="submit">Save quotation update</button></form>
            <p class="admin-hint">Status and amount changes are visible to the customer through the quotation tracking page.
                Internal notes are not displayed publicly.</p>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.erp.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/jodam/Documents/projects/caregofirstweb/resources/views/erp/website/quotes/show.blade.php ENDPATH**/ ?>