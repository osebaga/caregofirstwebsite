<!DOCTYPE html>
<html lang="en" dir="ltr" data-startbar="dark" data-bs-theme="light">

<head>
    <meta charset="utf-8" />
    <title>CAREGOFIRST | ERP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="<?php echo e(asset('images/caregofirst-official-logo.webp')); ?>">
    <!-- App css -->
    <link href="<?php echo e(asset('assets/css/bootstrap.min.css')); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo e(asset('assets/css/icons.min.css')); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo e(asset('assets/css/app.min.css')); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo e(asset('assets/libs/mobius1-selectr/selectr.min.css')); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo e(asset('assets/libs/simple-datatables/style.css')); ?>" rel="stylesheet" type="text/css" />
         <!-- App css -->

        <link href="<?php echo e(asset('assets/libs/huebee/huebee.min.css')); ?>" rel="stylesheet" type="text/css" />
        <link href="<?php echo e(asset('assets/libs/vanillajs-datepicker/css/datepicker.min.css')); ?>" rel="stylesheet" type="text/css" />
         <!-- App css -->

</head>

<body>
    <!-- Top Bar Start -->
    <?php echo $__env->make('layouts.erp.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <!-- Top Bar End -->
    <!-- leftbar-tab-menu -->
    <div class="startbar d-print-none">
        <!--start brand-->
        <div class="brand">
            <a href="#" class="logo">
                <span>
                    <img src="<?php echo e(asset('images/caregofirst-official-logo.webp')); ?>" alt="logo-large" class="logo-lg" style="width: 42px; height:42px; object-fit:contain"> CAREGOFIRST
                    
                </span>
                
            </a>
        </div>
        <!--end brand-->
        <!--start startbar-menu-->
        <?php echo $__env->make('layouts.erp.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <!--end startbar-menu-->
    </div><!--end startbar-->
    <div class="startbar-overlay d-print-none"></div>
    <!-- end leftbar-tab-menu-->

    <div class="page-wrapper">

        <!-- Page Content-->
        <div class="page-content">
            <?php echo $__env->yieldContent('content'); ?>
            <!-- container -->

            <!--Start Rightbar-->
            <!--Start Rightbar/offcanvas-->
            <div class="offcanvas offcanvas-end" tabindex="-1" id="Appearance" aria-labelledby="AppearanceLabel">
                <div class="offcanvas-header border-bottom justify-content-between">
                    <h5 class="m-0 font-14" id="AppearanceLabel">Appearance</h5>
                    <button type="button" class="btn-close text-reset p-0 m-0 align-self-center"
                        data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <h6>Account Settings</h6>
                    <div class="p-2 text-start mt-3">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="settings-switch1">
                            <label class="form-check-label" for="settings-switch1">Auto updates</label>
                        </div><!--end form-switch-->
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="settings-switch2" checked>
                            <label class="form-check-label" for="settings-switch2">Location Permission</label>
                        </div><!--end form-switch-->
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="settings-switch3">
                            <label class="form-check-label" for="settings-switch3">Show offline Contacts</label>
                        </div><!--end form-switch-->
                    </div><!--end /div-->
                    <h6>General Settings</h6>
                    <div class="p-2 text-start mt-3">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="settings-switch4">
                            <label class="form-check-label" for="settings-switch4">Show me Online</label>
                        </div><!--end form-switch-->
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="settings-switch5" checked>
                            <label class="form-check-label" for="settings-switch5">Status visible to all</label>
                        </div><!--end form-switch-->
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="settings-switch6">
                            <label class="form-check-label" for="settings-switch6">Notifications Popup</label>
                        </div><!--end form-switch-->
                    </div><!--end /div-->
                </div><!--end offcanvas-body-->
            </div>
            <!--end Rightbar/offcanvas-->
            <!--end Rightbar-->
            <!--Start Footer-->
            <?php echo $__env->make('layouts.erp.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <!--end footer-->
        </div>
        <!-- end page content -->
    </div>
    <!-- end page-wrapper -->

<script>
    document.getElementById('uppercase-mask').addEventListener('input', function() {
    this.value = this.value.toUpperCase();
});
</script>
    <script src="<?php echo e(asset('assets/js/chart.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/libs/simplebar/simplebar.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/pages/form-validation.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/libs/simple-datatables/umd/simple-datatables.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/pages/datatable.init.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/libs/mobius1-selectr/selectr.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/pages/forms-advanced.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/libs/apexcharts/apexcharts.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/stock-prices.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/pages/index.init.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/DynamicSelect.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/app.js')); ?>"></script>


        <script src="<?php echo e(asset('assets/libs/huebee/huebee.pkgd.min.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/libs/vanillajs-datepicker/js/datepicker-full.min.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/js/moment.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/libs/imask/imask.min.js')); ?>"></script>

</body>
<!--end body-->

</html>
<?php /**PATH /home/jodam/Documents/projects/caregofirstwebsite/resources/views/layouts/erp/master.blade.php ENDPATH**/ ?>