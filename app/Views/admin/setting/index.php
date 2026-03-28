<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title><?= $title ?? 'Booking - Finance' ?></title>
    
    <!-- General CSS Files -->
    <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/css/app.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/bundles/bootstrap-social/bootstrap-social.css">
    <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/chocolat/dist/css/chocolat.css">
    <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/dropzonejs/dropzone.css">
    <!-- Template CSS -->
    <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/css/style.css">
    <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/css/components.css">
    <!-- Custom style CSS -->
    <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/css/custom.css">
    <link rel='shortcut icon' type='image/x-icon' href='<?= base_url() ?>public/assets/admin/bundles/img/favicon.ico' />
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
    
    <!-- Asset Links -->
    <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/prism/prism.css">
    <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.css">
    <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/bootstrap-timepicker/css/bootstrap-timepicker.min.css">
    
    <style type="text/css">
        .image-upload > input[type=file] {
            display: none;
            cursor: pointer;
        }
        #more {display: none;}
    </style>
</head>

<body>
    <div class="loader"></div>
    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            <div class="navbar-bg"></div>

            <!-- Header -->
        <?= $this->include('admin/include/header') ?>
         
            <!-- Left Menu -->
        <?= $this->include('admin/include/left_menu') ?>

            <!-- Main Content -->
  <div class="main-content">
    <section class="section">
        <div class="row">
            <div class="col-12 col-md-6 col-lg-4">
                <a href="<?= base_url('general_setting') ?>" style="text-decoration: none;">
                    <div class="card card-success">
                        <div class="card-header">
                            <h4>General Settings</h4>
                        </div>
                        <div class="card-body">
                            <p>Major and general settings</p>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-12 col-md-6 col-lg-4">
                <a href="<?= base_url('service') ?>" style="text-decoration: none;">
                    <div class="card card-danger">
                        <div class="card-header">
                            <h4>Service & Payment</h4>
                        </div>
                        <div class="card-body">
                            <p>Service & Payment Management</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <a href="<?= base_url('vehicle_brand') ?>" style="text-decoration: none;">
                    <div class="card card-success">
                        <div class="card-header">
                            <h4>Vehicle Brand</h4>
                        </div>
                        <div class="card-body">
                            <p>Manage Vehicle Brand</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <a href="<?= base_url('branch') ?>" style="text-decoration: none;">
                    <div class="card card-success">
                        <div class="card-header">
                            <h4>Company Branch</h4>
                        </div>
                        <div class="card-body">
                            <p>Manage Company Branch</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <a href="<?= base_url('second_r') ?>" style="text-decoration: none;">
                    <div class="card card-warning">
                        <div class="card-header">
                            <h4>Second R Alignment</h4>
                        </div>
                        <div class="card-body">
                            <p>Settings for Second R Alignment</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <a href="<?= base_url('fourth_r') ?>" style="text-decoration: none;">
                    <div class="card card-warning">
                        <div class="card-header">
                            <h4>Fourth R Alignment</h4>
                        </div>
                        <div class="card-body">
                            <p>Settings for Fourth R Alignment</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <a href="<?= base_url('inventory_type') ?>" style="text-decoration: none;">
                    <div class="card card-warning">
                        <div class="card-header">
                            <h4>Inventory Measurement Type</h4>
                        </div>
                        <div class="card-body">
                            <p>Manage Inventory Measurement Type</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <a href="<?= base_url('service_role_association') ?>" style="text-decoration: none;">
                    <div class="card card-warning">
                        <div class="card-header">
                            <h4>Service Type & Role Association</h4>
                        </div>
                        <div class="card-body">
                            <p>Service Type & User Role Association</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <a href="<?= base_url('service_role_association') ?>" style="text-decoration: none;">
                    <div class="card card-warning">
                        <div class="card-header">
                            <h4>Salary Group</h4>
                        </div>
                        <div class="card-body">
                            <p>Manage Salary Group</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <a href="<?= base_url('tax') ?>" style="text-decoration: none;">
                    <div class="card card-warning">
                        <div class="card-header">
                            <h4>TAX</h4>
                        </div>
                        <div class="card-body">
                            <p>Manage TAX</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <a href="<?= base_url('website/manage') ?>" style="text-decoration: none;">
                    <div class="card card-danger">
                        <div class="card-header">
                            <h4>Website</h4>
                        </div>
                        <div class="card-body">
                            <p>Manage website</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </section>
</div>
            <!-- Footer -->
            <?php echo view('admin/include/footer'); ?>
        </div>
    </div>

    <!-- General JS Scripts -->
    <script src="<?= base_url() ?>public/assets/admin/bundles/js/app.min.js"></script>
    <!-- Template JS File -->
    <script src="<?= base_url() ?>public/assets/admin/bundles/js/scripts.js"></script>
    <!-- Custom JS File -->
    <script src="<?= base_url() ?>public/assets/admin/bundles/js/custom.js"></script>
    
    <!-- DataTables JS -->
    <script src="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.js"></script>
    <script src="<?= base_url() ?>public/assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?= base_url() ?>public/assets/admin/bundles/js/page/datatables.js"></script>
    
    <!-- Gallery JS -->
    <script src="<?= base_url() ?>public/assets/admin/bundles/chocolat/dist/js/jquery.chocolat.min.js"></script>
    <script src="<?= base_url() ?>public/assets/admin/bundles/js/page/gallery1.js"></script>

    <script src="<?= base_url() ?>public/assets/admin/bundles/prism/prism.js"></script>
    <script src="<?= base_url() ?>public/assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.js"></script>
    <script src="<?= base_url() ?>public/assets/admin/bundles/bootstrap-timepicker/js/bootstrap-timepicker.min.js"></script>
    <script src="<?= base_url() ?>public/assets/admin/bundles/cleave-js/dist/addons/cleave-phone.us.js"></script>
    <script src="<?= base_url() ?>public/assets/admin/bundles/sweetalert/sweetalert.min.js"></script>
    <script src="<?= base_url() ?>public/assets/admin/bundles/js/page/sweetalert.js"></script>
    <script src="<?= base_url() ?>public/assets/admin/js/finance/finance.js"></script>


    
    <!-- Custom Finance JS -->
   
</body>
</html>