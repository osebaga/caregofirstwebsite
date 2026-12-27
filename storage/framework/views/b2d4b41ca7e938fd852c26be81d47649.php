<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold text-dark mb-1">Orodha ya Mauzo (Sales Invoices)</h4>
                    <p class="text-dark fs-13 mb-0">Simamia ankara za mauzo na uhuishaji wa stoki.</p>
                </div>
                <a href="<?php echo e(route('sales.create')); ?>" class="btn btn-primary fw-semibold px-3">➕ Rekodi Mauzo Mapya</a>
            </div>
        </div>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <strong>🎉 Safi!</strong> <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                <strong>⚠️ Hitilafu:</strong> <?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="card border-0 shadow-sm rounded-3 p-4 bg-white">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Namba ya Invoice</th>
                            <th>Mteja</th>
                            <th>Tarehe</th>
                            <th class="text-end">Jumla (Total)</th>
                            <th class="text-end">Punguzo</th>
                            <th class="text-end">Jumla Kuu</th>
                            <th class="text-center">Hali (Status)</th>
                            <th class="text-center" style="width: 15%;">Vitendo (Action)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr>
                                <td><span class="fw-bold text-primary"><?php echo e($sale->sale_no); ?></span></td>
                                <td><?php echo e($sale->customer->name ?? 'Mteja wa Kawaida'); ?></td>
                                <td><?php echo e(date('d-M-Y', strtotime($sale->sale_date))); ?></td>
                                <td class="text-end"><?php echo e(number_format($sale->total_amount, 2)); ?></td>
                                <td class="text-end text-success">-<?php echo e(number_format($sale->discount, 2)); ?></td>
                                <td class="text-end fw-bold text-dark"><?php echo e(number_format($sale->grand_total, 2)); ?> TZS</td>
                                <td class="text-center">
                                    <span
                                        class="badge <?php echo e($sale->status === 'COMPLETED' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning'); ?> px-2 py-1 fs-11">
                                        <?php echo e($sale->status); ?>

                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sale->status === 'DRAFT'): ?>
                                        
                                        <form action="<?php echo e(route('sales.updateStatus', $sale->id)); ?>" method="POST"
                                            onsubmit="return confirm('Je, una uhakika unataka kukamilisha mauzo haya? Stoki itakatwa ghalani mara moja!');"
                                            class="d-inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <input type="hidden" name="status" value="COMPLETED">
                                            <button type="submit"
                                                class="btn btn-sm btn-outline-success fw-semibold py-1 px-2 fs-12">
                                                ✅ Approve Sale
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        
                                        <button class="btn btn-sm btn-light text-dark fw-normal py-1 px-2 fs-12 border-0"
                                            disabled>
                                            🔒 Hakuna Tendo
                                        </button>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-dark">Hakuna taarifa za mauzo
                                    zilizopatikana.</td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3 p-3">
            <?php echo e($sales->links('pagination::bootstrap-5')); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.erp.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/jodam/Documents/projects/caregofirstweb/resources/views/sales/index.blade.php ENDPATH**/ ?>