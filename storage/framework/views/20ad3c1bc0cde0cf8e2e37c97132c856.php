<?php $__env->startSection('title','Quotation Request Received'); ?>
<?php $__env->startSection('content'); ?>
<section class="section container quote-thanks"><div class="quote-success-mark">✓</div><span class="eyebrow">REQUEST RECEIVED</span><h1>Thank you for contacting CAREGOFIRST.</h1><p>Your quotation request has been submitted successfully. Keep this reference number to check its progress.</p><div class="quote-reference"><?php echo e($quote->reference); ?></div><a class="btn" href="<?php echo e(route('quote.track.form')); ?>">Track this quotation</a><a class="text-link" href="<?php echo e(route('home')); ?>">Return to homepage</a></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/jodam/Documents/projects/caregofirstweb/resources/views/pages/quotes/thanks.blade.php ENDPATH**/ ?>