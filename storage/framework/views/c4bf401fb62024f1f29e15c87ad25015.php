<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12">
                <h4 class="page-title fw-bold text-dark">Roles Management</h4>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
            <div class="alert alert-success border-0 shadow-sm mb-3"><?php echo e(session('success')); ?></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="row g-4">
            <div class="col-xl-4 col-md-5">
                <div class="card border-0 border-top border-3 border-primary shadow-sm rounded-3 bg-white">
                    <div class="card-header bg-white border-0 pt-3">
                        <h5 class="card-title fw-bold text-dark mb-0">Add New Role</h5>
                    </div>
                    <div class="card-body">
                        <form action="<?php echo e(route('roles.store')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-dark">Role Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="name"
                                    class="form-control form-control-sm border-light-subtle" placeholder="e.g., supervisor"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-dark d-block mb-2">Assign Permissions to Role
                                    </label>
                                <div class="border rounded p-2 bg-light-subtle shadow-inner"
                                    style="max-height: 280px; overflow-y: auto;">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <div class="form-check mb-1.5">
                                            <input class="form-check-input border-dark-subtle" type="checkbox"
                                                name="permissions[]" value="<?php echo e($perm->name); ?>"
                                                id="perm_<?php echo e($perm->id); ?>">
                                            <label class="form-check-label small text-dark fw-medium"
                                                for="perm_<?php echo e($perm->id); ?>">
                                                <code><?php echo e($perm->name); ?></code>
                                            </label>
                                        </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-sm btn-primary w-100 fw-semibold py-2 shadow-sm">Save New Role</button>

                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-8 col-md-7">
                <div class="card border-0 shadow-sm rounded-3 bg-white">
                    <div class="card-header bg-white border-0 pt-3">
                        <h5 class="card-title fw-bold text-dark mb-0">Role and Permission List</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="datatable_2">
                                <thead class="table-light text-dark small">
                                    <tr>
                                        <th class="ps-3" style="width: 20%;">Role Name</th>
                                        <th>Permissions</th>
                                        <th class="text-end pe-3" style="width: 15%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="fs-13">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <tr>
                                            <td class="ps-3 fw-bold text-dark">
                                                <span
                                                    class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1 rounded-pill text-uppercase">
                                                    <?php echo e($role->name); ?>

                                                </span>
                                            </td>
                                            <td class="py-2">
                                                <div class="d-flex flex-wrap gap-1">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $role->permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                        <span
                                                            class="badge bg-dark-subtle text-dark border border-light-subtle fs-11 fw-normal px-2 py-0.5 rounded">
                                                            <?php echo e($p->name); ?>

                                                        </span>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                        <span class="text-dark italic small">No Permissions</span>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </div>
                                            </td>

                                            <td class="text-end pe-3">
                                                <div class="d-inline-flex gap-1">
                                                    <button type="button"
                                                        class="btn btn-xs btn-outline-primary fw-medium px-2 py-0.5 edit-role-btn"
                                                        data-id="<?php echo e($role->id); ?>" data-name="<?php echo e($role->name); ?>"
                                                        data-permissions="<?php echo e(json_encode($role->permissions->pluck('name'))); ?>"
                                                        data-bs-toggle="modal" data-bs-target="#editRoleModal">
                                                        Edit
                                                    </button>

                                                    <form action="<?php echo e(route('roles.destroy', $role->id)); ?>" method="POST"
                                                        onsubmit="return confirm('Are you sure you want to delete this role?');">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('DELETE'); ?>
                                                        <button type="submit"
                                                            class="btn btn-xs btn-outline-danger fw-medium px-2 py-0.5">
                                                            Delete
                                                        </button>
                                                    </form>

                                                </div>
                                            </td>
                                        </tr>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editRoleModal" tabindex="-1" aria-labelledby="editRoleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light py-2.5">
                    <h6 class="modal-title fw-bold text-dark" id="editRoleModalLabel">Edit Role and Permissions</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        style="font-size: 10px;"></button>
                </div>
                <form id="editRoleForm" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="modal-body py-3">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-dark">Role Name</label>
                            <input type="text" name="name" id="edit_role_name" class="form-control form-control-sm"
                                required>
                        </div>
                        <div class="mb-1">
                            <label class="form-label small fw-semibold text-dark d-block mb-1.5">Marekebisho ya Haki
                                (Permissions)</label>
                            <div class="border rounded p-2 bg-light-subtle" style="max-height: 220px; overflow-y: auto;">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <div class="form-check mb-1.5">
                                        <input class="form-check-input edit-perm-checkbox" type="checkbox"
                                            name="permissions[]" value="<?php echo e($perm->name); ?>"
                                            id="edit_perm_<?php echo e($perm->id); ?>">
                                        <label class="form-check-label small text-dark fw-medium"
                                            for="edit_perm_<?php echo e($perm->id); ?>">
                                            <code><?php echo e($perm->name); ?></code>
                                        </label>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light py-2 d-flex justify-content-between">
                        <button type="button" class="btn btn-sm btn-dark fw-medium"
                            data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-sm btn-primary fw-medium px-3">Save Role</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const editButtons = document.querySelectorAll('.edit-role-btn');
            const editForm = document.getElementById('editRoleForm');
            const editNameInput = document.getElementById('edit_role_name');
            const checkboxes = document.querySelectorAll('.edit-perm-checkbox');

            editButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const roleId = this.getAttribute('data-id');
                    const roleName = this.getAttribute('data-name');
                    const rolePermissions = JSON.parse(this.getAttribute('data-permissions'));

                    // Weka Action URL ya Fomu dynamically
                    editForm.action = `/roles/update/${roleId}`;
                    editNameInput.value = roleName;

                    // Weka alama ya tiki (check) kwa permissions zilizopo tu
                    checkboxes.forEach(cb => {
                        cb.checked = rolePermissions.includes(cb.value);
                    });
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.erp.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/jodam/Documents/projects/caregofirstweb/resources/views/role_permissions/roles.blade.php ENDPATH**/ ?>