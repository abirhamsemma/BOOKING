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
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('setting') ?>">Settings</a></li>
                        <li class="breadcrumb-item active" aria-current="page">General Settings</li>
                    </ol>
                </nav>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible show fade">
                        <div class="alert-body">
                            <button class="close" data-dismiss="alert">
                                <span>×</span>
                            </button>
                            <b>Success</b>, <?= session()->getFlashdata('success') ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h4>General Settings</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="section-title">Payment Discount Percent</div>
                                <form action="<?= base_url('setting/discount') ?>" method="POST">
                                    <?= csrf_field() ?>
                                    <div class="form-group">
                                        <label>Amount they paid</label>
                                        <div class="input-group">
                                            <input type="number" name="amount" class="form-control" placeholder="Amount they paid" step="0.001" value="<?= $settings->setting_general_amount ?? 0 ?>" required>
                                            <div class="input-group-append">
                                                <div class="input-group-text">ETB</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Discount percentage %</label>
                                        <div class="input-group">
                                            <input type="number" name="percent" class="form-control" placeholder="Discount percentage %" step="0.001" min="1" max="100" value="<?= $settings->setting_general_percent ?? 0 ?>" required>
                                            <div class="input-group-append">
                                                <div class="input-group-text">%</div>
                                            </div>
                                        </div>
                                    </div>
                                    <button class="btn btn-primary" name="submit_discount" type="submit">Submit</button>
                                    <p class="mt-2">
                                        For orders above <b><?= number_format($settings->setting_general_amount ?? 0, 2) ?> ETB</b> has <b><?= $settings->setting_general_percent ?? 0 ?>%</b> Discount at our company.
                                    </p>
                                </form>
                            </div>

                            <div class="col-md-6">
                                <div class="section-title">Customer Reminder</div>
                                <form action="<?= base_url('setting/customer_reminder') ?>" method="POST">
                                    <?= csrf_field() ?>
                                    <div class="form-group">
                                        <label>Date of Reminder</label>
                                        <div class="input-group">
                                            <input type="number" name="customer_reminder" class="form-control" placeholder="Customer Reminder in Days" value="<?= $settings->setting_general_reminder ?? 0 ?>" required>
                                            <div class="input-group-append">
                                                <div class="input-group-text">Days</div>
                                            </div>
                                        </div>
                                    </div>
                                    <button class="btn btn-primary" name="submit_customer_reminder" type="submit">Submit</button>
                                    <p class="mt-2">
                                        Reminder a client with <b><?= $settings->setting_general_reminder ?? 0 ?> days</b> delay and not come to service.
                                    </p>
                                </form>
                            </div>

                            <div class="col-md-6 mt-4">
                                <div class="section-title">Oil Change Reminder</div>
                                <form action="<?= base_url('setting/oil_reminder') ?>" method="POST">
                                    <?= csrf_field() ?>
                                    <div class="form-group">
                                        <label>Month of Reminder</label>
                                        <div class="input-group">
                                            <input type="number" name="oil_reminder" class="form-control" placeholder="Oil Reminder in Months" value="<?= $settings->setting_general_oil_reminder ?? 0 ?>" required>
                                            <div class="input-group-append">
                                                <div class="input-group-text">Month</div>
                                            </div>
                                        </div>
                                    </div>
                                    <button class="btn btn-primary" name="submit_oil_reminder" type="submit">Submit</button>
                                    <p class="mt-2">
                                        Reminder a client with <b><?= $settings->setting_general_oil_reminder ?? 0 ?> Months</b> delay and not come to change oil and service.
                                    </p>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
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