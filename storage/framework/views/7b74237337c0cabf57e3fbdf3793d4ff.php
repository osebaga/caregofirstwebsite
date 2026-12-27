<?php $__env->startSection('content'); ?>
<div class="container-fluid px-3">

    <div class="row my-3">
        <div class="col-sm-12">
            <div class="page-title-box p-3 bg-white rounded-3 shadow-sm border-0">
                <h4 class="page-title mb-1 fw-bold text-dark">⚖️ Usimamizi wa Vipimo (Units)</h4>
                <p class="text-dark mb-0 fs-12">Sanifisha vipimo vya msingi vya stoo kama Kilogram, Lita, au Katoni.</p>
            </div>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-3 py-2 fs-13"><?php echo e(session('success')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-3 py-2 fs-13"><?php echo e(session('error')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-header bg-light border-0 py-3">
                    <h6 class="card-title mb-0 fw-bold text-dark">Vipimo Vilizosajiliwa</h6>
                </div>
                <div class="card-body p-3">
                    <div class="table-responsive border rounded-3">
                        <table class="table table-hover align-middle mb-0 text-nowrap">
                            <thead class="table-light fs-11 text-uppercase text-dark fw-bold border-bottom">
                                <tr>
                                    <th class="ps-3 py-2.5">#</th>
                                    <th>Jina la Kipimo</th>
                                    <th>Kifupi chake</th>
                                    <th class="text-center">Idadi ya Bidhaa</th>
                                    <th class="text-end pe-3">Kitendo</th>
                                </tr>
                            </thead>
                            <tbody class="fs-12">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $units; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $unit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <tr>
                                        <td class="ps-3 fw-bold text-dark"><?php echo e($index + 1); ?></td>
                                        <td class="fw-bold text-dark"><?php echo e($unit->name); ?></td>
                                        <td><code class="text-danger fw-bold px-2 py-0.5 bg-danger-subtle rounded fs-11"><?php echo e($unit->short_name); ?></code></td>
                                        <td class="text-center">
                                            <span class="badge bg-success-subtle text-success fw-bold px-2 rounded-pill fs-11">
                                                <?php echo e($unit->products_count); ?> Bidhaa
                                            </span>
                                        </td>
                                        <td class="text-end pe-3">
                                            <form action="<?php echo e(route('units.destroy', $unit->id)); ?>" method="POST" onsubmit="return confirm('Je, una uhakika unataka kufuta kipimo hiki?');">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-sm btn-light border text-danger px-2 py-1 shadow-xs">
                                                    <i class="las la-trash-alt fs-14"></i> Futa
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-dark">Hakuna kipimo chochote kilichosajiliwa kwa sasa.</td>
                                    </tr>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 bg-white sticky-top" style="top: 20px;">
                <div class="card-header bg-light border-0 py-3">
                    <h6 class="card-title mb-0 fw-bold text-dark">➕ Sajili Kipimo Kipya</h6>
                </div>
                <form action="<?php echo e(route('units.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="card-body p-3 fs-13">
                        <div class="mb-2.5">
                            <label class="form-label fw-semibold text-dark mb-1">Jina Kamili la Kipimo</label>
                            <input type="text" name="name" class="form-control form-control-sm <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Mfano: Kilogram, Pieces, Litre" value="<?php echo e(old('name')); ?>" required>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback fs-11"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-semibold text-dark mb-1">Jina la Kifupi (Short Name)</label>
                            <input type="text" name="short_name" class="form-control form-control-sm <?php $__errorArgs = ['short_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Mfano: KG, PCS, L, BOX" value="<?php echo e(old('short_name')); ?>" required>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['short_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback fs-11"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                    <div class="card-footer bg-light p-2 text-end">
                        <button type="submit" class="btn btn-sm btn-primary fw-bold px-3 shadow-sm">
                            <i class="las la-save me-1 fs-14"></i> Hifadhi Kipimo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.erp.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/jodam/Documents/projects/caregofirstweb/resources/views/units/index.blade.php ENDPATH**/ ?>