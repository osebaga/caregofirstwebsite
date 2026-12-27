<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-sm-12">
            <div class="page-title-box d-md-flex justify-content-md-between align-items-center">
                <h4 class="page-title fw-bold">Usimamizi wa Matumizi (Expenses)</h4>
            </div>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="row g-4">
        <div class="col-xl-4 col-md-5">
            <div class="card border-0 shadow-sm rounded-3 bg-white sticky-md-top" style="top: 20px; z-index: 10;">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h5 class="card-title fw-bold text-dark mb-0">➕ Rekodi Matumizi Mapya</h5>
                </div>
                <div class="card-body">
                    <form action="<?php echo e(route('expenses.store')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Kichwa cha Matumizi <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Kiasi (Amount in TZS) <span class="text-danger">*</span></label>
                            <input type="text" onkeypress="return /[0-9]/i.test(event.key)" step="0.01" name="amount" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Tarehe ya Matumizi <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control form-control-sm" value="<?php echo e(date('Y-m-d')); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">🏢 Ghala Husika (Warehouse)</label>
                            <select name="warehouse_id" class="form-select form-select-sm">
                                <option value="">-- Ofisi Kuu / Maghala Yote --</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $warehouses ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($w->id); ?>"><?php echo e($w->name); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Maelezo ya Ziada (Note)</label>
                            <textarea name="note" class="form-control form-control-sm" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary w-100 fw-semibold">Submit (Hifadhi)</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-md-7">
            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-header bg-white border-0 pt-3">
                    <h5 class="card-title fw-bold text-dark mb-0">Kumbukumbu za Matumizi</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-dark small">
                                <tr>
                                    <th class="ps-3">Reference No.</th>
                                    <th>Maelezo / Title</th>
                                    <th>Warehouse</th>
                                    <th>Date</th>
                                    <th class="text-end">Amount(Kiasi (TZS))</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="fs-13">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <tr>
                                        <td class="ps-3"><code class="fw-bold text-primary"><?php echo e($expense->expense_no); ?></code></td>
                                        <td>
                                            <span class="fw-semibold text-dark d-block"><?php echo e($expense->title); ?></span>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($expense->note): ?>
                                                <small class="text-dark text-truncate d-inline-block" style="max-width: 180px;"><?php echo e($expense->note); ?></small>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </td>
                                        <td><span class="badge bg-secondary text-dark border rounded-pill"><?php echo e($expense->warehouse->name ?? 'Ghala Kuu'); ?></span></td>
                                        <td class="text-dark"><?php echo e(date('d M, Y', strtotime($expense->date))); ?></td>
                                        <td class="text-end fw-bold text-danger"><?php echo e(number_format($expense->amount, 2)); ?></td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <button type="button" class="btn btn-sm btn btn-sm btn-warning edit-expense-btn"
                                                        data-id="<?php echo e($expense->id); ?>"
                                                        data-title="<?php echo e($expense->title); ?>"
                                                        data-amount="<?php echo e($expense->amount); ?>"
                                                        data-date="<?php echo e($expense->date); ?>"
                                                        data-warehouse="<?php echo e($expense->warehouse_id); ?>"
                                                        data-note="<?php echo e($expense->note); ?>">
                                                    Edit
                                                </button>

                                                <form action="<?php echo e(route('expenses.destroy', $expense->id)); ?>" method="POST" onsubmit="return confirm('Je, una uhakika?')">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-dark py-5">No Records Found. (Hakuna rekodi.)</td>
                                    </tr>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($expenses->hasPages()): ?>
                    <div class="card-footer bg-white border-0 py-3"><?php echo e($expenses->links()); ?></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editExpenseModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="editExpenseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark">
                <h5 class="modal-title fw-bold" id="editExpenseModalLabel">Edit Expenses</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editExpenseForm" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">Kichwa cha Matumizi <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="edit_title" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">Kiasi (Amount in TZS) <span class="text-danger">*</span></label>
                        <input type="text" onkeypress="return /[0-9]/i.test(event.key)" step="0.01" name="amount" id="edit_amount" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">Tarehe ya Matumizi <span class="text-danger">*</span></label>
                        <input type="date" name="date" id="edit_date" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">🏢 Ghala Husika (Warehouse)</label>
                        <select name="warehouse_id" id="edit_warehouse_id" class="form-select form-select-sm">
                            <option value="">-- Ofisi Kuu / Maghala Yote --</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $warehouses ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($w->id); ?>"><?php echo e($w->name); ?></option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark">Maelezo ya Ziada (Note)</label>
                        <textarea name="note" id="edit_note" class="form-control form-control-sm" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-white border-top-0">
                    <button type="button" class="btn btn-sm btn-light fw-semibold" data-bs-dismiss="modal">Cancel(Ghairi)</button>
                    <button type="submit" class="btn btn-sm btn-primary fw-semibold px-3">Submit (Hifadhi)</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const editButtons = document.querySelectorAll(".edit-expense-btn");
    const editForm = document.querySelector("#editExpenseForm");
    const editModal = new bootstrap.Modal(document.getElementById('editExpenseModal'));

    editButtons.forEach(button => {
        button.addEventListener("click", function() {
            // Soma data kutoka kwenye kitufe kilichobonyezwa
            const id = this.getAttribute("data-id");
            const title = this.getAttribute("data-title");
            const amount = this.getAttribute("data-amount");
            const date = this.getAttribute("data-date");
            const warehouseId = this.getAttribute("data-warehouse");
            const note = this.getAttribute("data-note");

            // Weka Action ya Form iende kwenye route sahihi ya update ya ID hiyo
            editForm.setAttribute("action", `/expenses/${id}`);

            // Jaza fomu ya kwenye Modal
            document.querySelector("#edit_title").value = title;
            document.querySelector("#edit_amount").value = amount;
            document.querySelector("#edit_date").value = date;
            document.querySelector("#edit_warehouse_id").value = warehouseId ? warehouseId : "";
            document.querySelector("#edit_note").value = note ? note : "";

            // Fungua Modal
            editModal.show();
        });
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.erp.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/jodam/Documents/projects/caregofirstweb/resources/views/expenses/index.blade.php ENDPATH**/ ?>