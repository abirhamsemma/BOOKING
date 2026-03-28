<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - Finance<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Finance Management<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('finance') ?>">Finance</a></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<!-- DataTables CSS -->
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">

<!-- Additional CSS -->
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/chocolat/dist/css/chocolat.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/dropzonejs/dropzone.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/prism/prism.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/bootstrap-timepicker/css/bootstrap-timepicker.min.css">


<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <section class="section">
        <div class="section-header">
            <h1>POS Terminal</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="<?= site_url('dashboard') ?>">Dashboard</a></div>
                <div class="breadcrumb-item">POS Terminal</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>POS System - Ready!</h4>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-success">
                                <strong>Success!</strong> POS system is now fully integrated with your database.
                            </div>
                            
                            <h5>Loaded Data Summary:</h5>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="card card-primary">
                                        <div class="card-body text-center">
                                            <h3><?= count($services) ?></h3>
                                            <p>Services</p>
                                            <?php if(count($services) > 0): ?>
                                                <small class="text-muted">e.g., <?= $services[0]['service_name'] ?? '' ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card card-success">
                                        <div class="card-body text-center">
                                            <h3><?= count($customers) ?></h3>
                                            <p>Customers</p>
                                            <?php if(count($customers) > 0): ?>
                                                <small class="text-muted">e.g., <?= $customers[0]['name'] ?? '' ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card card-info">
                                        <div class="card-body text-center">
                                            <h3><?= count($vehicles) ?></h3>
                                            <p>Vehicles</p>
                                            <?php if(count($vehicles) > 0): ?>
                                                <small class="text-muted">e.g., <?= $vehicles[0]['plate_number'] ?? '' ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card card-warning">
                                        <div class="card-body text-center">
                                            <h3><?= count($employees) ?></h3>
                                            <p>Employees</p>
                                            <?php if(count($employees) > 0): ?>
                                                <small class="text-muted">e.g., <?= $employees[0]['name'] ?? '' ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card card-secondary">
                                        <div class="card-body text-center">
                                            <h3><?= count($branches) ?></h3>
                                            <p>Branches</p>
                                            <?php if(count($branches) > 0): ?>
                                                <small class="text-muted">e.g., <?= $branches[0]['name'] ?? '' ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card card-dark">
                                        <div class="card-body text-center">
                                            <h3><?= count($vehicleBrands) ?></h3>
                                            <p>Vehicle Brands</p>
                                            <?php if(count($vehicleBrands) > 0): ?>
                                                <small class="text-muted">e.g., <?= $vehicleBrands[0]['brand_name'] ?? '' ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Tax Settings</h5>
                                        </div>
                                        <div class="card-body">
                                            <p>Current Tax Rate: <strong><?= $taxSettings['rate'] ?? 0 ?>%</strong></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Quick Actions</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="d-grid gap-2">
                                                 <a href="/pos/terminal" class="btn btn-primary btn-lg">
        <i class="fas fa-cash-register mr-2"></i> Open POS Terminal
    </a>
                                                <a href="/pos/sessions" class="btn btn-primary">POS Sessions</a>
                                                <a href="/pos/transactions" class="btn btn-info">POS Transactions</a>
                                                <a href="/pos/eims" class="btn btn-warning">EIMS Compliance</a>
                                                <a href="/dashboard" class="btn btn-secondary">Back to Dashboard</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

             
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<!-- DataTables JS -->
<script src="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/js/page/datatables.js"></script>

<!-- Gallery JS -->
<script src="<?= base_url() ?>public/assets/admin/bundles/chocolat/dist/js/jquery.chocolat.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/js/page/gallery1.js"></script>

<!-- Additional JS -->
<script src="<?= base_url() ?>public/assets/admin/bundles/prism/prism.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/bootstrap-timepicker/js/bootstrap-timepicker.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/cleave-js/dist/addons/cleave-phone.us.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/sweetalert/sweetalert.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/js/page/sweetalert.js"></script>


<?= $this->endSection() ?>













