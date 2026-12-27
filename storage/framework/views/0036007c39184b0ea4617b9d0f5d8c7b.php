<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
<div class="row">
            <div class="col-sm-12">
                <div class="page-title-box d-md-flex justify-content-md-between align-items-center mb-3">
                    <h4 class="page-title fw-bold text-dark">Mwanzo (Dashboard)</h4>
                    <div>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#" class="text-muted text-decoration-none">CAREGOFIRST</a></li>
                            <li class="breadcrumb-item active fw-medium">Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 border-top border-3 border-primary shadow-sm rounded-3 mb-4 bg-white">
            <div class="card-body p-3">
                <form action="" method="GET" id="filterForm">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-dark small">🏢 Chagua Ghala (Warehouse)</label>
                            <select name="warehouse_id" class="form-select form-select-sm border-light-subtle" onchange="this.form.submit()">
                                <option value="">-- Maghala Yote --</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $warehouses ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($w->id); ?>" <?php echo e(request('warehouse_id') == $w->id ? 'selected' : ''); ?>>
                                        <?php echo e($w->name); ?>

                                    </option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-dark small">📅 Kipindi cha Muda (Period)</label>
                            <select name="date_range" id="dateRangeSelect" class="form-select form-select-sm border-light-subtle" onchange="toggleCustomDates(this.value)">
                                <option value="all" <?php echo e(request('date_range') == 'all' ? 'selected' : ''); ?>>Muda Wote</option>
                                <option value="today" <?php echo e(request('date_range') == 'today' ? 'selected' : ''); ?>>Leo (Today)</option>
                                <option value="yesterday" <?php echo e(request('date_range') == 'yesterday' ? 'selected' : ''); ?>>Jana (Yesterday)</option>
                                <option value="this_week" <?php echo e(request('date_range') == 'this_week' ? 'selected' : ''); ?>>Wiki Hii (This Week)</option>
                                <option value="last_7_days" <?php echo e(request('date_range') == 'last_7_days' ? 'selected' : ''); ?>>Siku 7 Zilizopita (Last 7 Days)</option>
                                <option value="this_year" <?php echo e(request('date_range', 'this_year') == 'this_year' ? 'selected' : ''); ?>>Mwaka Huu (This Year)</option>
                                <option value="custom" <?php echo e(request('date_range') == 'custom' ? 'selected' : ''); ?>>Chagua Tarehe (Custom)</option>
                            </select>
                        </div>

                        <div class="col-md-4 custom-date-inputs" style="display: <?php echo e(request('date_range') == 'custom' ? 'flex' : 'none'); ?>; gap: 8px;">
                            <div class="w-50">
                                <label class="form-label fw-semibold text-dark small">Kuanzia</label>
                                <input type="date" name="start_date" value="<?php echo e(request('start_date')); ?>" class="form-control form-control-sm border-light-subtle">
                            </div>
                            <div class="w-50">
                                <label class="form-label fw-semibold text-dark small">Mpaka</label>
                                <input type="date" name="end_date" value="<?php echo e(request('end_date')); ?>" class="form-control form-control-sm border-light-subtle">
                            </div>
                        </div>

                        <div class="col-md-2 d-flex gap-2">
                            <button type="submit" class="btn btn-sm btn-primary w-100 fw-semibold px-3 shadow-sm">
                                <i class="iconoir-search fs-14 me-1"></i> Tafuta
                            </button>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request()->has('warehouse_id') || request()->has('date_range')): ?>
                                <a href="<?php echo e(url()->current()); ?>" class="btn btn-sm btn-outline-danger">✕</a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card bg-corner-img shadow-sm border-0 mb-3 bg-primary-subtle text-primary-emphasis" style="background: linear-gradient(135deg, #2143b3 0%, #2143b3 0%);">
                    <div class="card-body p-3">
                        <div class="row d-flex justify-content-center align-items-center">
                            <div class="col-9">
                                <p class="text-uppercase mb-0 fw-semibold fs-11 text-white">Total Products</p>
                                <h4 class="mt-1 mb-0 fw-bold fs-18 text-white"><?php echo e(number_format($totalProducts ?? 0)); ?> <span class="fs-11 fw-normal text-white">Items</span></h4>
                            </div>
                            <div class="col-3 text-end">
                                <div class="d-flex justify-content-center align-items-center thumb-md bg-white bg-opacity-75 text-primary rounded shadow-sm ms-auto" style="width: 38px; height: 38px;">
                                    <i class="iconoir-box fs-18"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-corner-img shadow-sm border-0 mb-3" style="background: linear-gradient(135deg, #004d40 0%, #004d40 0%); color: #ffff;">
                    <div class="card-body p-3">
                        <div class="row d-flex justify-content-center align-items-center">
                            <div class="col-9">
                                <p class="text-uppercase mb-0 fw-semibold fs-11 text-white">Warehouse Stock</p>
                                <h4 class="mt-1 mb-0 fw-bold fs-18 text-white"><?php echo e(number_format($totalStock ?? 0)); ?> <span class="fs-11 fw-normal text-white">Pcs</span></h4>
                            </div>
                            <div class="col-3 text-end">
                                <div class="d-flex justify-content-center align-items-center thumb-md bg-white bg-opacity-75 text-teal rounded shadow-sm ms-auto" style="width: 38px; height: 38px; color: #008080;">
                                    <i class="iconoir-add-home fs-18"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-corner-img shadow-sm border-0 mb-3" style="background: linear-gradient(135deg, #ca4040 0%, #ca4040 0%); color: #ffff;">
                    <div class="card-body p-3">
                        <div class="row d-flex justify-content-center align-items-center">
                            <div class="col-9">
                                <p class="text-uppercase mb-0 fw-semibold fs-11 text-white">Low Stock Items</p>
                                <h4 class="mt-1 mb-0 fw-bold fs-18 text-white"><?php echo e(number_format($lowStockCount ?? 0)); ?> <span class="fs-11 fw-normal text-white">Alerts</span></h4>
                            </div>
                            <div class="col-3 text-end">
                                <div class="d-flex justify-content-center align-items-center thumb-md bg-white bg-opacity-75 text-danger rounded shadow-sm ms-auto" style="width: 38px; height: 38px;">
                                    <i class="iconoir-warning-triangle fs-18"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card bg-corner-img shadow-sm border-0 mb-3" style="background: linear-gradient(135deg, #1892b8 0%, #1892b8 0%); color: #ffff;">
                    <div class="card-body p-3">
                        <div class="row d-flex justify-content-center align-items-center">
                            <div class="col-9">
                                <p class="text-uppercase mb-0 fw-semibold fs-11 text-white">Total Purchases (Manunuzi)</p>
                                <h5 class="mt-1 mb-0 fw-bold fs-14 text-white"><?php echo e(number_format($totalPurchases ?? 0, 2)); ?> <span class="fs-10 fw-normal text-white">TZS</span></h5>
                            </div>
                            <div class="col-3 text-end">
                                <div class="d-flex justify-content-center align-items-center thumb-md bg-white bg-opacity-75 text-dark rounded shadow-sm ms-auto" style="width: 35px; height: 35px;">
                                    <i class="iconoir-dollar-circle fs-18"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-corner-img shadow-sm border-0 mb-3" style="background: linear-gradient(135deg, #0c8d33 0%, #0c8d33 0%); color: #ffffff;">
                    <div class="card-body p-3">
                        <div class="row d-flex justify-content-center align-items-center">
                            <div class="col-9">
                                <p class="text-uppercase mb-0 fw-semibold fs-11 text-white">Total Sales (Mauzo)</p>
                                <h5 class="mt-1 mb-0 fw-bold fs-14 text-white"><?php echo e(number_format($totalSales ?? 0, 2)); ?> <span class="fs-10 fw-normal text-white">TZS</span></h5>
                            </div>
                            <div class="col-3 text-end">
                                <div class="d-flex justify-content-center align-items-center thumb-md bg-white bg-opacity-75 text-success rounded shadow-sm ms-auto" style="width: 35px; height: 35px;">
                                    <i class="iconoir-coins fs-18"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-corner-img shadow-sm border-0 mb-3" style="background: linear-gradient(135deg, #5a4906 0%, #5a4906 0%); color: #ffffff;">
                    <div class="card-body p-3">
                        <div class="row d-flex justify-content-center align-items-center">
                            <div class="col-9">
                                <p class="text-uppercase mb-0 fw-semibold fs-11 text-white">Total Expenses (Matumizi)</p>
                                <h5 class="mt-1 mb-0 fw-bold fs-14 text-white"><?php echo e(number_format($totalExpenses ?? 0, 2)); ?> <span class="fs-10 fw-normal text-white">TZS</span></h5>
                            </div>
                            <div class="col-3 text-end">
                                <div class="d-flex justify-content-center align-items-center thumb-md bg-white bg-opacity-75 text-warning rounded shadow-sm ms-auto" style="width: 35px; height: 35px;">
                                    <i class="iconoir-page-flip fs-18"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #192f5e 0%, #192f5e 0%); color: #ffffff;">
                    <div class="card-body p-3">
                        <div class="row d-flex justify-content-center align-items-center">
                            <div class="col-9">
                                <p class="text-uppercase mb-0 fw-semibold fs-11 text-success-subtle">Net Sales (Mauzo Halisi)</p>
                                <h3 class="mt-1 mb-0 fw-bold text-white" style="font-size: 20px; letter-spacing: 0.5px;"><?php echo e(number_format($netSales ?? 0, 2)); ?> <span class="fs-11 fw-normal text-muted">TZS</span></h3>
                                <small class="text-light opacity-50 fs-11">Mauzo baada ya kutoa mapunguzo/mrejesho</small>
                            </div>
                            <div class="col-3 text-end">
                                <div class="d-flex justify-content-center align-items-center thumb-md bg-white bg-opacity-10 border border-secondary rounded shadow-sm ms-auto" style="width: 45px; height: 45px;">
                                    <i class="iconoir-trending-up fs-22 text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($calculatedProfitLoss ?? 0) >= 0): ?>
                    <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #4d8d7c 0%, #4d8d7c 0%); color: #ffffff;">
                <?php else: ?>
                    <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #7f1d1d 0%, #7f1d1d 0%); color: #ffffff;">
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="card-body p-3">
                        <div class="row d-flex justify-content-center align-items-center">
                            <div class="col-9">
                                <p class="text-uppercase mb-0 fw-semibold fs-11 opacity-90">
                                    <?php echo e(($calculatedProfitLoss ?? 0) >= 0 ? 'Net Profit (Faida Halisi)' : 'Net Loss (Hasara Halisi)'); ?>

                                </p>
                                <h3 class="mt-1 mb-0 fw-bold text-white" style="font-size: 20px; letter-spacing: 0.5px;">
                                    <?php echo e(number_format(abs($calculatedProfitLoss ?? 0), 2)); ?> <span class="fs-11 fw-normal opacity-75">TZS</span>
                                </h3>
                                <small class="opacity-75 fs-11">
                                    <?php echo e(($calculatedProfitLoss ?? 0) >= 0 ? 'Mauzo yamezidi gharama zote za manunuzi na matumizi' : 'Tahadhari: Gharama na matumizi vimezidi mauzo'); ?>

                                </small>
                            </div>
                            <div class="col-3 text-end">
                                <div class="d-flex justify-content-center align-items-center thumb-md bg-white bg-opacity-20 rounded shadow-sm ms-auto" style="width: 45px; height: 45px;">
                                    <i class="<?php echo e(($calculatedProfitLoss ?? 0) >= 0 ? 'iconoir-orion-loop text-white' : 'iconoir-trending-down text-white'); ?> fs-22"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-3 bg-white p-3">
                    <h6 class="fw-bold text-dark mb-3"><i class="fas fa-chart-bar text-success me-2"></i> Mtawanyiko wa
                        Stoki Maghalani</h6>
                    <div style="height: 250px; position: relative;">
                        <canvas id="warehouseChart"></canvas>
                    </div>
                </div>
            </div>


            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-3 h-100">
                    <div class="card-header bg-white border-0 pt-3">
                        <h5 class="card-title fw-bold text-dark mb-0">Top Categories (Makundi Makuu)</h5>
                    </div>
                    <div class="card-body pt-0 d-flex flex-column justify-content-between">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($categoryProductCounts) && count($categoryProductCounts) > 0): ?>
                            <div id="categoryBalance" class="apex-charts"></div>
                        <?php else: ?>
                            <div class="text-center text-muted py-5 my-auto">
                                <i class="bi bi-folder-x fs-1 d-block mb-2"></i>
                                Hakuna data ya makundi kwa sasa
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white border-0 pt-3">
                        <h4 class="card-title fw-bold">Stock Recent Activities</h4>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive" style="max-height: 315px; overflow-y: auto;">
                            <table class="table mb-0 table-sm">
                                <tbody>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentActivities ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <tr>
                                            <td class="px-0 py-2">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm justify-content-center align-items-center d-flex me-2 rounded-circle <?php echo e($activity->type === 'IN' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'); ?>" style="width: 30px; height: 30px; font-weight: bold; font-size: 11px;">
                                                        <?php echo e($activity->type); ?>

                                                    </div>
                                                    <div class="flex-grow-1 text-truncate">
                                                        <h6 class="m-0 fs-13 text-truncate" style="max-width: 130px;"><?php echo e($activity->product->name ?? 'Bidhaa Isiyojulikana'); ?></h6>
                                                        <small class="text-muted fs-11"><?php echo e($activity->reference_no); ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-0 text-end align-middle">
                                                <span class="fw-bold <?php echo e($activity->type === 'IN' ? 'text-success' : 'text-danger'); ?>">
                                                    <?php echo e($activity->type === 'IN' ? '+' : '-'); ?><?php echo e($activity->quantity); ?>

                                                </span>
                                            </td>
                                        </tr>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        <tr>
                                            <td colspan="2" class="text-center text-muted py-3 fs-12">No recent activities.</td>
                                        </tr>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-12 col-lg-12">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white border-0 pt-3">
                        <h4 class="card-title fw-bold">Mwenendo wa Kifedha (Financial Performance)</h4>
                    </div>
                    <div class="card-body pt-0">
                        <div id="financialReport" class="apex-charts pill-bar"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row justify-content-center mt-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white border-0 pt-3">
                        <h4 class="card-title text-danger fw-bold">⚠️ Tahadhari ya Bidhaa Zinazoisha (Low Stock Alert)</h4>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table mb-0 table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product Name</th>
                                        <th>SKU</th>
                                        <th class="text-center">Current Stock</th>
                                        <th class="text-center">Reorder Level</th>
                                        <th>Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $lowStockProducts ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light d-flex justify-content-center align-items-center rounded-3 me-3" style="width: 40px; height: 40px;">
                                                        <i class="iconoir-box text-dark fs-20"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="m-0 fw-semibold text-dark"><?php echo e($product->name); ?></h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><code class="text-primary fw-bold"><?php echo e($product->sku); ?></code></td>
                                            <td class="text-center fw-bold text-danger">
                                                <?php echo e($product->total_current_stock ?? 0); ?> Pcs
                                            </td>
                                            <td class="text-center text-muted fw-semibold"><?php echo e($product->reorder_level); ?> Pcs</td>
                                            <td>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($product->total_current_stock ?? 0) == 0): ?>
                                                    <span class="badge bg-danger-subtle text-danger px-2 py-1 fs-11 rounded">Stoki Imeisha</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning-subtle text-warning px-2 py-1 fs-11 rounded">Low Stock</span>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <a href="<?php echo e(route('purchases.create')); ?>" class="btn btn-sm btn-dark px-2 fw-semibold fs-11">
                                                    ➕ Agiza Mzigo
                                                </a>
                                            </td>
                                        </tr>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-success py-4 fw-semibold">
                                                Safi sana! Hakuna bidhaa yoyote yenye stoki ya chini kwa sasa.
                                            </td>
                                        </tr>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    function toggleCustomDates(value) {
        const customInputs = document.querySelector('.custom-date-inputs');
        if (value === 'custom') {
            customInputs.style.display = 'flex';
        } else {
            customInputs.style.display = 'none';
            document.getElementById('filterForm').submit();
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        var backupMonths = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        var passedMonths = <?php echo json_encode($months ?? null); ?>;
        var chartCategories = passedMonths ? passedMonths : backupMonths;

        var salesData = <?php echo json_encode($monthlySales ?? []); ?>;
        if (!salesData || salesData.length === 0) {
            salesData = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
        }

        var purchasesData = <?php echo json_encode($monthlyPurchases ?? []); ?>;
        if (!purchasesData || purchasesData.length === 0) {
            purchasesData = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
        }

        var financialOptions = {
            series: [{
                name: 'Net Sales (Mauzo)',
                data: salesData.map(Number)
            }, {
                name: 'Purchases (Manunuzi)',
                data: purchasesData.map(Number)
            }],
            chart: {
                height: 320,
                type: 'bar',
                toolbar: { show: true }
            },
            plotOptions: {
                bar: { horizontal: false, columnWidth: '55%', borderRadius: 4 }
            },
            colors: ['#22c55e', '#64748b'],
            dataLabels: { enabled: false },
            stroke: { show: true, width: 2, colors: ['transparent'] },
            xaxis: { categories: chartCategories, axisBorder: { show: false } },
            yaxis: {
                title: { text: 'Kiasi (TZS)' },
                labels: { formatter: function (value) { return value.toLocaleString() + " TZS"; } }
            },
            grid: { strokeDashArray: 4, padding: { right: 0, left: 0 } },
            legend: { position: 'top', horizontalAlign: 'left' },
            tooltip: { y: { formatter: function (val) { return "TZS " + val.toLocaleString() } } }
        };

        var financialChartEl = document.querySelector("#financialReport");
        if (financialChartEl) {
            financialChartEl.innerHTML = "";
            var financialChart = new ApexCharts(financialChartEl, financialOptions);
            financialChart.render();
        }

        // Top Categories Chart Setup
        var catCounts = <?php echo json_encode($categoryProductCounts ?? [], 15, 512) ?>;
        var catNames = <?php echo json_encode($categoryNames ?? [], 15, 512) ?>;

        if (catCounts && catNames && catCounts.length > 0) {
            var balanceOptions = {
                series: catCounts,
                chart: { height: 290, type: 'donut' },
                labels: catNames,
                stroke: { show: true, width: 2, colors: ['#fff'] },
                legend: { position: 'bottom', horizontalAlign: 'right' },
                dataLabels: { enabled: true, style: { fontSize: '11px' } },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '60%',
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    label: 'Aina Zote',
                                    formatter: function (w) {
                                        return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                    }
                                }
                            }
                        }
                    }
                }
            };
            var balanceChartEl = document.querySelector("#categoryBalance");
            if (balanceChartEl) {
                var balanceChart = new ApexCharts(balanceChartEl, balanceOptions);
                balanceChart.render();
            }
        }

            const warehouseLabels = <?php echo json_encode($warehouseChartData->pluck('label')); ?>;
            const warehouseStocks = <?php echo json_encode(
                $warehouseChartData->pluck('total_stock')->map(function ($val) {
                    return (int) $val;
                }),
            ); ?>;
                    // 2. FIX: Kupunguza unene wa nguzo (Bar size reduction) kwa kutumia `barThickness`
            const ctxWh = document.getElementById('warehouseChart').getContext('2d');
            new Chart(ctxWh, {
                type: 'bar',
                data: {
                    labels: warehouseLabels,
                    datasets: [{
                        label: 'Idadi ya Pcs',
                        data: warehouseStocks,
                        backgroundColor: '#10b981',
                        borderRadius: 4,
                        barThickness: 25 // <<< HAPA: Inapunguza ukubwa wa nguzo kuwa nyembamba na nadhifu
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f3f4f6'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
    });
</script>

<?php echo $__env->make('layouts.erp.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/jodam/Documents/projects/caregofirstweb/resources/views/dashboard/dashboard.blade.php ENDPATH**/ ?>