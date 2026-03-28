<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Booking - Change Password</title>
     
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
    
</head>

<body>
    <div class="loader"></div>
    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            <div class="navbar-bg"></div>

            <?= $this->include('admin/include/header') ?>
            <?= $this->include('admin/include/left_menu') ?>

            <div class="main-content">
                <section class="section">
                    <div class="section-body">
                        <div class="row mt-sm-4">
                            <div class="col-12 col-md-12 col-lg-1"></div>
                            <div class="col-12 col-md-12 col-lg-10">
                                <?php if (session()->getFlashdata('success')): ?>
                                    <div class="alert alert-success alert-dismissible show fade">
                                        <div class="alert-body">
                                            <button class="close" data-dismiss="alert">
                                                <span>×</span>
                                            </button>
                                            <b>Success</b>, <?= session()->getFlashdata('success') ?>
                                        </div>
                                    </div>
                                <?php elseif (session()->getFlashdata('fail')): ?>
                                    <div class="alert alert-danger alert-dismissible show fade">
                                        <div class="alert-body">
                                            <button class="close" data-dismiss="alert">
                                                <span>×</span>
                                            </button>
                                            <b>Failed</b>, <?= session()->getFlashdata('fail') ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="card">
                                    <div class="card-header">
                                        <h4>Change Password</h4>
                                    </div>
                                    <form action="<?= site_url('users/change_password') ?>" method="POST">
                                        <?= csrf_field() ?>
                                        <div class="card-body">
                                            <div class="form-row">
                                                <div class="form-group col-md-12">
                                                    <label>Old Password</label>
                                                    <input type="password" class="form-control" name="old_password" placeholder="Old Password" required>
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label>New Password</label>
                                                    <input type="password" class="form-control" name="new_password" placeholder="New Password" required>
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label>Confirm New Password</label>
                                                    <input type="password" class="form-control" name="confirm_password" placeholder="Confirm New Password" required>
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-group col-md-4"></div>
                                                <div class="form-group col-md-4">
                                                    <button type="submit" name="change_pass" class="btn btn-primary btn-block">Change Password</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            
            <?= $this->include('admin/include/footer') ?>
        </div>
    </div>

    <?= $this->include('admin/include/asset_js') ?>
</body>
</html>