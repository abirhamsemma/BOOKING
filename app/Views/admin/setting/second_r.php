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
                        <li class="breadcrumb-item active" aria-current="page">Brand</li>
                    </ol>
                </nav>
                
                <!-- Flash Messages -->
                <div class="card-body">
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

                    <?php if (session()->getFlashdata('fail')): ?>
                    <div class="alert alert-danger alert-dismissible show fade">
                        <div class="alert-body">
                            <button class="close" data-dismiss="alert">
                                <span>×</span>
                            </button>
                            <b>Failed</b>, <?= session()->getFlashdata('fail') ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4>Vehicle Brand</h4>
                        <div class="card-header-action">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#newBrandLevel">
                                New Brand
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="table-1">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Brand name</th>
                                        <th>Created Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($brands)): ?>
                                        <?php $count = 0; ?>
                                        <?php foreach ($brands as $brand): ?>
                                            <tr>
                                                <td><?= ++$count ?></td>
                                                <td><?= $brand->setting_vehicle_brand_name ?></td>
                                                <td><?= date('d-m-Y', strtotime($brand->settings_vehicle_brand_created_date)) ?></td>
                                                <td>
                                                    <?php if ($brand->settings_vehicle_brand_status == 'active'): ?>
                                                        <div class="badge badge-success badge-shadow">Active</div>
                                                    <?php else: ?>
                                                        <div class="badge badge-warning badge-shadow">Suspended</div>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($brand->settings_vehicle_brand_status == 'active'): ?>
                                                        <button class="btn btn-icon btn-info editModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Edit"
                                                            data-eid="<?= $brand->setting_vehicle_brand_id ?>"
                                                            data-ename="<?= $brand->setting_vehicle_brand_name ?>">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button class="btn btn-icon btn-warning suspendModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Suspend"
                                                            data-sid="<?= $brand->setting_vehicle_brand_id ?>"
                                                            data-sname="<?= $brand->setting_vehicle_brand_name ?>">
                                                            <i class="fas fa-pause-circle"></i>
                                                        </button>
                                                    <?php else: ?>
                                                        <button class="btn disabled btn-info"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Unable to Edit, Reactivate First">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button class="btn btn-icon btn-warning reactivateModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Reactivate"
                                                            data-rid="<?= $brand->setting_vehicle_brand_id ?>"
                                                            data-rname="<?= ucwords($brand->setting_vehicle_brand_name) ?>">
                                                            <i class="fas fa-redo"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                    <button class="btn btn-icon btn-danger deleteModal"
                                                        data-toggle="tooltip" data-placement="bottom"
                                                        data-original-title="Delete"
                                                        data-did="<?= $brand->setting_vehicle_brand_id ?>"
                                                        data-dname="<?= $brand->setting_vehicle_brand_name ?>">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center">No brands found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Suspend Modal -->
    <div class="modal fade" id="suspendModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="<?= base_url('vehicle_brand') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">
                            <b class="text-warning">Suspend Brand</b> - <b id="sBrandName"></b>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="sBrandId" name="setting_vehicle_brand_id">
                    </div>
                    <div class="modal-footer bg-whitesmoke br">
                        <button type="submit" class="btn btn-primary" name="suspend_brand">Inactive Brand</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reactivate Modal -->
    <div class="modal fade" id="reactivateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="<?= base_url('vehicle_brand') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="modal-header">
                        <h5 class="modal-title danger" id="exampleModalLabel">
                            <b class="text-success">Reactivate Brand</b> - <b id="rBrandName"></b>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="rBrandId" name="setting_vehicle_brand_id">
                    </div>
                    <div class="modal-footer bg-whitesmoke br">
                        <button type="submit" class="btn btn-primary" name="reactivate_brand">Reactivate Brand</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="<?= base_url('vehicle_brand') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="modal-header">
                        <h5 class="modal-title danger" id="exampleModalLabel">
                            <b class="text-danger">Delete Brand</b> - <b id="dBrandName"></b>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="dBrandId" name="setting_vehicle_brand_id">
                    </div>
                    <div class="modal-footer bg-whitesmoke br">
                        <button type="submit" class="btn btn-primary" name="delete_brand">Delete Brand</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- New Brand Modal -->
    <div class="modal fade" id="newBrandLevel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="<?= base_url('vehicle_brand') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="modal-header">
                        <h5 class="modal-title danger" id="exampleModalLabel">New Brand</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <input class="form-control" type="text" placeholder="Brand name" name="setting_vehicle_brand_name" required>
                        </div>
                    </div>
                    <div class="modal-footer bg-whitesmoke br">
                        <button type="submit" class="btn btn-primary" name="new_brand">Register Brand</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Brand Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="<?= base_url('vehicle_brand') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="modal-header">
                        <h5 class="modal-title danger" id="exampleModalLabel">Edit Brand</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Brand Name</label>
                            <input type="hidden" id="eBrandId" name="setting_vehicle_brand_id">
                            <input class="form-control" type="text" id="eBrandNameVal" placeholder="Brand Name" name="setting_vehicle_brand_name" required>
                        </div>
                    </div>
                    <div class="modal-footer bg-whitesmoke br">
                        <button type="submit" class="btn btn-primary" name="edit_brand">Edit Brand</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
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