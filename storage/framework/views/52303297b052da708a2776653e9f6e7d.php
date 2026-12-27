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
            <strong>Safi!</strong> <?php echo e(session('success')); ?>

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
                            <th>#</th>
                            
                            <th>Namba ya Invoice</th>
                            <th>Mteja</th>
                            <th>Tarehe</th>
                            <th class="text-end">Total (Jumla)</th>
                            <th class="text-end">Discount (Punguzo)</th>
                            <th class="text-end">Grand Total (Jumla Kuu)</th>
                            <th class="text-center">Status(Hali)</th>
                            <th class="text-center" style="width: 15%;">Action (Vitendo)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr>
                                <td><?php echo e($loop->iteration); ?></td>
                                
                                <td><span class="fw-bold text-primary"><?php echo e($sale->sale_no); ?></span></td>
                                <td><?php echo e($sale->customer->name ?? 'Mteja wa Kawaida'); ?></td>
                                <td><?php echo e(date('d-M-Y', strtotime($sale->sale_date))); ?></td>
                                <td class="text-end"><?php echo e(number_format($sale->total_amount, 2)); ?></td>
                                <td class="text-end text-success">-<?php echo e(number_format($sale->discount, 2)); ?></td>
                                <td class="text-end fw-bold text-dark"><?php echo e(number_format($sale->grand_total, 2)); ?> TZS</td>
                                <td class="text-center">
                                    <span class="badge <?php echo e($sale->status === 'COMPLETED' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning'); ?> px-2 py-1 fs-11">
                                        <?php echo e($sale->status); ?>

                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="<?php echo e(route('invoices.show', $sale->id)); ?>" class="btn btn-sm btn-info fw-semibold px-3 me-2">
                                        <i class="fas fa-eye"></i>Preview
                                    </a>
                                    <a href="<?php echo e(route('invoices.downloadInvoice', $sale->id)); ?>" class="btn btn-sm btn-success fw-semibold px-3">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-dark">Hakuna taarifa za mauzo zilizopatikana.</td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3 p-3">
        <?php echo e($sales->links('pagination::bootstrap-5')); ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.erp.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/jodam/Documents/projects/caregofirstweb/resources/views/invoices/index.blade.php ENDPATH**/ ?>