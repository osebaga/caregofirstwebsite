<?php $__env->startSection('title', 'Contact Us'); ?>
<?php $__env->startSection('meta_description', 'Contact CAREGOFIRST LIMITED Medical Company for product information, healthcare equipment
    enquiries and customer support. Quality Medical Supplies For Better Healthcare.'); ?>
<?php $__env->startSection('content'); ?>
    <section class="contact-hero">
        <div class="container contact-hero-inner">
            <div><span class="eyebrow"><span class="eyebrow-dot"></span> CONTACT CAREGOFIRST</span>
                <h1><?php echo e($contact->title ?? 'Your Healthcare Supply Partner .'); ?></h1>
                <p><?php echo e($contact->description ?? 'Whether you need product information or support with a requirement, our team is ready to hear from you.'); ?>

                </p>
            </div>
            <div class="contact-hero-promise"><span>✚</span><strong>Quality Medical Supplies For Better
                    Healthcare.</strong><small>We're here to help.</small></div>
        </div>
    </section>

    <section class="section container contact-page-layout">
        <aside class="contact-sidebar">
            <span class="eyebrow">GET IN TOUCH</span>
            <h2>How can we help?</h2>
            <p>Send us your question or enquiry. Share a few details and our team will get back to you.</p>
            <div class="contact-info-list">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contact && $contact->email): ?>
                    <div class="contact-info-card"><span class="contact-info-icon">✉</span>
                        <div><small>EMAIL US</small><a href="mailto:<?php echo e($contact->email); ?>"><?php echo e($contact->email); ?></a></div>
                    </div>
                <?php else: ?>
                    <div class="contact-info-card"><span class="contact-info-icon">✉</span>
                        <div><small>EMAIL US</small><span>Send us an enquiry using the form.</span></div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contact && $contact->phone): ?>
                    <div class="contact-info-card"><span class="contact-info-icon">☎</span>
                        <div><small>CALL OUR TEAM</small><a
                                href="tel:<?php echo e(preg_replace('/\D/', '', $contact->phone)); ?>"><?php echo e($contact->phone); ?></a></div>
                    </div>
                <?php else: ?>
                    <div class="contact-info-card"><span class="contact-info-icon">☎</span>
                        <div><small>CALL OUR TEAM</small><span>Contact details available on request</span></div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contact && $contact->address): ?>
                    <div class="contact-info-card"><span class="contact-info-icon">⌖</span>
                        <div><small>OUR LOCATION</small><span><?php echo e($contact->address); ?></span></div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contact && $contact->whatsapp): ?>
                <div class="contact-info-card"><span class="contact-info-icon">☏</span>
                    <div><small>WHATSAPP</small><a target="_blank" rel="noopener"
                            href="https://wa.me/<?php echo e(preg_replace('/\D/', '', $contact->whatsapp)); ?>"><?php echo e($contact->whatsapp); ?></a>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contact && $contact->map_url): ?>
                <div class="contact-info-card"><span class="contact-info-icon">⌖</span>
                    <div><small>FIND US</small><a target="_blank" rel="noopener" href="<?php echo e($contact->map_url); ?>">View
                            location on map</a></div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <div class="contact-sidebar-note"><span>♡</span>
                <p><strong>Quality Medical Supplies For Better Healthcare.</strong><br>Thank you for considering CAREGOFIRST
                    LIMITED as your healthcare products partner.</p>
            </div>
        </aside>

        <div class="contact-form-panel">
            <div class="contact-form-heading"><span class="eyebrow">SEND AN ENQUIRY</span>
                <h2>Tell us what you need.</h2>
                <p>Complete the form below and we'll be in touch.</p>
            </div>
            <form class="contact-form contact-form-modern" method="POST" action="<?php echo e(route('contact.send')); ?>"><?php echo csrf_field(); ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
                    <div class="alert-success"><strong>Message received.</strong><br><?php echo e(session('success')); ?></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                    <div class="alert-error">Please review the highlighted fields and try again.</div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="form-row">
                    <label>Your name <span>*</span><input name="name" value="<?php echo e(old('name')); ?>"
                            placeholder="Enter your full name" autocomplete="name" required>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </label>
                    <label>Email address <span>*</span><input type="email" name="email" value="<?php echo e(old('email')); ?>"
                            placeholder="you@company.com" autocomplete="email" required>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </label>
                </div>
                <div class="form-row">
                    <label>Phone number <em>(optional)</em><input name="phone" value="<?php echo e(old('phone')); ?>"
                            placeholder="Your contact number" autocomplete="tel">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </label>
                    <label>Subject <span>*</span><input name="subject" value="<?php echo e(old('subject', request('subject'))); ?>"
                            placeholder="How can we assist?" required>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </label>
                </div>
                <label>Your message <span>*</span>
                    <textarea name="message" rows="6"
                        placeholder="Tell us about the product, equipment or support you are looking for..." required><?php echo e(old('message')); ?></textarea>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <small><?php echo e($message); ?></small>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </label>
                <div class="contact-submit-row">
                    <p><span>✦</span> Your information will be used to respond to your enquiry.</p><button class="btn"
                        type="submit">Send message <span>↗</span></button>
                </div>
            </form>
        </div>
    </section>
    <section class="contact-bottom-band">
        <div class="container"><span class="eyebrow light">Quality Medical Supplies For Better Healthcare</span>
            <h2>We're looking forward to hearing from you.</h2>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/jodam/Documents/projects/caregofirstwebsite/resources/views/website/pages/contact.blade.php ENDPATH**/ ?>