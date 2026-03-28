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