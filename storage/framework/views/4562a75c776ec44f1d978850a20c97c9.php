        <!--start startbar-menu-->
        
        <div class="startbar-menu">
            <div class="startbar-collapse" id="startbarCollapse" data-simplebar>
                <div class="d-flex align-items-start flex-column w-100">
                    <!-- Navigation -->
                    <ul class="navbar-nav mb-auto w-100">
                        <!--end nav-item-->
                        <li class="menu-label mt-2">
                            <span>Main</span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('dashboard')); ?>">
                                <i class="iconoir-report-columns menu-icon"></i>
                                <span>Dashboard</span>
                                
                            </a>
                        </li>

                                <li class="nav-item">
                                <a class="nav-link" href="#sidebarwebsite" data-bs-toggle="collapse" role="button"
                                    aria-expanded="false" aria-controls="sidebarwebsite">
                                    <i class="iconoir-task-list menu-icon"></i>
                                    <span>Website Management</span>
                                </a>
                                <div class="collapse " id="sidebarwebsite">
                                    <ul class="nav flex-column">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->check() && auth()->user()->role === 'admin'): ?>
                 
<li class="nav-item">
    <a class="nav-link <?php echo e(request()->routeIs('website.index') ? 'active' : ''); ?>"
       href="<?php echo e(route('website.index')); ?>">
        <i class="iconoir-globe menu-icon"></i>
        <span>Website Overview</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link <?php echo e(request()->routeIs('website.about*') ? 'active' : ''); ?>"
       href="<?php echo e(route('website.about')); ?>">
        <i class="iconoir-info-circle menu-icon"></i>
        <span>About Us Content</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link <?php echo e(request()->routeIs('website.contact*') ? 'active' : ''); ?>"
       href="<?php echo e(route('website.contact')); ?>">
        <i class="iconoir-community menu-icon"></i>
        <span>Contact Details</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link <?php echo e(request()->routeIs('website.settings*') ? 'active' : ''); ?>"
       href="<?php echo e(route('website.settings')); ?>">
        <i class="iconoir-settings menu-icon"></i>
        <span>Website Settings</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link <?php echo e(request()->routeIs('website.sliders*') ? 'active' : ''); ?>"
       href="<?php echo e(route('website.sliders.index')); ?>">
        <i class="iconoir-view-grid menu-icon"></i>
        <span>Homepage Sliders</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link <?php echo e(request()->routeIs('website.news*') ? 'active' : ''); ?>"
       href="<?php echo e(route('website.news.index')); ?>">
        <i class="iconoir-journal menu-icon"></i>
        <span>News & Updates</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link <?php echo e(request()->routeIs('website.quotes*') ? 'active' : ''); ?>"
       href="<?php echo e(route('website.quotes.index')); ?>">
        <i class="iconoir-page menu-icon"></i>
        <span>Quotations</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link <?php echo e(request()->routeIs('website.messages*') ? 'active' : ''); ?>"
       href="<?php echo e(route('website.messages.index')); ?>">
        <i class="iconoir-mail menu-icon"></i>
        <span>Messages</span>
    </a>
</li>


                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </ul>
                                </div>
                            </li>


                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->check() && !auth()->user()->role === 'admin'): ?>
                        <!-- Kichwa cha Kundi la Moduli (Kama unatumia makundi) -->
                        <li class="menu-title mt-2 opacity-75 small fw-bold text-uppercase text-muted"
                            style="letter-spacing: 0.5px;">
                            Huduma na Fedha
                        </li>

                        <!-- KIUNGO CHA MENU YA UWAKALA -->
                        <li class="nav-item">
                            <a class="nav-link d-flex align-items-center justify-content-between py-2.5 px-3 rounded-3 mb-1 <?php echo e(request()->routeIs('wakala.*') ? 'active bg-primary text-white shadow-sm fw-semibold' : 'text-secondary hover-bg-light'); ?>"
                                href="<?php echo e(route('wakala.index')); ?>" style="transition: all 0.3s ease;">
                                <div class="d-flex align-items-center gap-2">
                                    <!-- Icon ya Simu/Uwakala (Kama unatumia Iconoir au FontAwesome) -->
                                    <i
                                        class="iconoir-phone fs-18 <?php echo e(request()->routeIs('wakala.*') ? 'text-white' : 'text-primary'); ?>"></i>
                                    <span>Huduma za Wakala</span>
                                </div>

                                <!-- Kibandiko kidogo cha kuvutia mteja (Hiari) -->
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!request()->routeIs('wakala.*')): ?>
                                    <span
                                        class="badge bg-success-subtle text-success border border-success-subtle rounded-pill fs-10 px-2 py-0.5">Live</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </a>
                        </li>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_brands')): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo e(route('brands.index')); ?>">
                                    <i class="iconoir-credit-cards menu-icon"></i>
                                    <span>Brands(Chapa)</span>
                                    
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_units')): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/units">
                                    <i class="iconoir-credit-cards menu-icon"></i>
                                    <span>Units(Vipimo)</span>
                                    
                                </a>
                            </li><!--end nav-item-->
                        <?php endif; ?>

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_categories')): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/categories">
                                    <i class="iconoir-credit-cards menu-icon"></i>
                                    <span>Categories</span>
                                    
                                </a>
                            </li><!--end nav-item-->
                        <?php endif; ?>

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_products')): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo e(route('inventory.products.index')); ?>">
                                    <i class="iconoir-hand-cash menu-icon"></i>
                                    <span>Products</span>
                                </a>
                            </li><!--end nav-item-->
                        <?php endif; ?>

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('suppliers')): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/suppliers">
                                    <i class="iconoir-community menu-icon"></i>
                                    <span>Suppliers</span>
                                </a>
                            </li><!--end nav-item-->
                        <?php endif; ?>

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_customers')): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/customers">
                                    <i class="iconoir-credit-cards menu-icon"></i>
                                    <span>Customers</span>
                                    
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_expenses')): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/expenses">
                                    <i class="iconoir-credit-cards menu-icon"></i>
                                    <span>Expenses</span>
                                    
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_warehouses')): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/warehouses">
                                    <i class="iconoir-credit-cards menu-icon"></i>
                                    <span>Warehouses/Stores</span>
                                    
                                </a>
                            </li><!--end nav-item-->
                        <?php endif; ?>

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_stock_management')): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo e(route('stock.index')); ?>">
                                    <i class="iconoir-plug-type-l menu-icon"></i>
                                    <span>Stock Management</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_purchases')): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo e(route('purchases.index')); ?>">
                                    <i class="iconoir-group menu-icon"></i>
                                    <span>Purchases</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_sales')): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo e(route('sales.index')); ?>">
                                    <i class="iconoir-chat-bubble menu-icon"></i>
                                    <span>Sales</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_pos_transactions')): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="#sidebarTransactions" data-bs-toggle="collapse" role="button"
                                    aria-expanded="false" aria-controls="sidebarTransactions">
                                    <i class="iconoir-task-list menu-icon"></i>
                                    <span>POS Transactions</span>
                                </a>
                                <div class="collapse " id="sidebarTransactions">
                                    <ul class="nav flex-column">
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('pos_overview_dashboard')): ?>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo e(route('pos.overview')); ?>">Overview</a>
                                            </li>
                                        <?php endif; ?>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_pos')): ?>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo e(route('pos.index')); ?>">POS</a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </li>
                        <?php endif; ?>


                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_invoices')): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo e(route('invoices.index')); ?>">
                                    <i class="iconoir-paste-clipboard menu-icon"></i>
                                    <span>Invoices</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_reports')): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="#stockreports" data-bs-toggle="collapse" role="button"
                                aria-expanded="false" aria-controls="stockreports">
                                <i class="iconoir-task-list menu-icon"></i>
                                <span>Reports</span>
                            </a>
                            <div class="collapse " id="stockreports">
                                <ul class="nav flex-column">
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_stock_report')): ?>
                                    <li class="nav-item">
                                        <a class="nav-link" href="<?php echo e(route('reports.stock')); ?>">Stock Report</a>
                                    </li>
                                    <?php endif; ?>
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_sales_report')): ?>
                                    <li class="nav-item">
                                        <a class="nav-link" href="<?php echo e(route('reports.sales')); ?>">Sales Report</a>
                                    </li>
                                    <?php endif; ?>

                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_purchase_report')): ?>
                                    <li class="nav-item">
                                        <a class="nav-link" href="<?php echo e(route('reports.purchases')); ?>">Purchase
                                            Report</a>
                                    </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </li>
                        <?php endif; ?>

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_settings')): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="#usersettings" data-bs-toggle="collapse" role="button"
                                aria-expanded="false" aria-controls="usersettings">
                                <i class="iconoir-task-list menu-icon"></i>
                                <span>Users and Settings</span>
                            </a>
                            <div class="collapse " id="usersettings">
                                <ul class="nav flex-column">
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_users')): ?>
                                    <li class="nav-item">
                                        <a class="nav-link" href="/users">users</a>
                                    </li>
                                    <?php endif; ?>
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_roles')): ?>
                                    <li class="nav-item">
                                        <a class="nav-link" href="<?php echo e(route('roles.index')); ?>">Roles</a>
                                    </li>
                                    <?php endif; ?>

                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_permissions')): ?>
                                    <li class="nav-item">
                                        <a class="nav-link" href="<?php echo e(route('permissions.index')); ?>">Permissions</a>
                                    </li>
                                    <?php endif; ?>

                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_settings')): ?>
                                    <li class="nav-item">
                                        <a class="nav-link" href="<?php echo e(route('settings.index')); ?>">Settings</a>
                                    </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </li>
                        <?php endif; ?>

                    </ul>
                    <div>
                    </div>
                </div>
            </div>
        </div>
        </div>
<?php /**PATH /home/jodam/Documents/projects/caregofirstwebsite/resources/views/layouts/erp/sidebar.blade.php ENDPATH**/ ?>