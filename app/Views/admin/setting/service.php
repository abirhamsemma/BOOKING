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
                        <li class="breadcrumb-item active" aria-current="page">Service</li>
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
                        <h4>Service Management</h4>
                        <div class="card-header-action">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#newServiceLevel">
                                New Service
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="table-1">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Service Name</th>
                                        <th>Service Type</th>
                                        <th>Product Type</th>
                                        <th>Inventory Items</th>
                                        <th>Service Price</th>
                                        <th>Service Time</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($services)): ?>
                                        <?php $count = 0; ?>
                                        <?php foreach ($services as $service): ?>
                                            <tr>
                                                <td><?= ++$count ?></td>
                                                <td><?= ucwords($service->setting_service_payment_name) ?></td>
                                                <td>
                                                    <?= ($service->setting_service_payment_service_type == 1) ? 'Electrical service' : 'Mechanical service' ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                    $productType = $service->setting_service_payment_product_type;
                                                    echo ($productType == 1) ? 'Service' : (($productType == 2) ? 'Repair' : 'Installation');
                                                    ?>
                                                </td>
                                                <td><?= str_replace(['{', '}', ','], ['', '', ', '], $service->product_payment_names ?? '') ?></td>
                                                <td><?= number_format($service->setting_service_payment_price, 2) ?> ETB</td>
                                                <td><?= $service->setting_service_payment_time ?> minutes</td>
                                                <td>
                                                    <?php if ($service->setting_service_payment_status == 'active'): ?>
                                                        <div class="badge badge-success badge-shadow">Active</div>
                                                    <?php else: ?>
                                                        <div class="badge badge-warning badge-shadow">Suspended</div>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($service->setting_service_payment_status == 'active'): ?>
                                                        <button class="btn btn-icon btn-info editModal" 
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Edit"
                                                            data-eid="<?= $service->setting_service_payment_id ?>"
                                                            data-ename="<?= $service->setting_service_payment_name ?>"
                                                            data-eproducttype="<?= $service->setting_service_payment_product_type ?>"
                                                            data-einventoryproduct="<?= str_replace(['{', '}', ',', '"'], ['', '', ',', ''], $service->setting_service_payment_inventory_products ?? '') ?>"
                                                            data-eservicetype="<?= $service->setting_service_payment_service_type ?>"
                                                            data-epaymentdescription="<?= $service->setting_service_payment_description ?>"
                                                            data-epaymenttime="<?= $service->setting_service_payment_time ?>"
                                                            data-epaymentprice="<?= $service->setting_service_payment_price ?>">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button class="btn btn-icon btn-warning suspendModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Suspend"
                                                            data-sid="<?= $service->setting_service_payment_id ?>"
                                                            data-sname="<?= $service->setting_service_payment_name ?>">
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
                                                            data-rid="<?= $service->setting_service_payment_id ?>"
                                                            data-rname="<?= ucwords($service->setting_service_payment_name) ?>">
                                                            <i class="fas fa-redo"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                    <button class="btn btn-icon btn-danger deleteModal"
                                                        data-toggle="tooltip" data-placement="bottom"
                                                        data-original-title="Delete"
                                                        data-did="<?= $service->setting_service_payment_id ?>"
                                                        data-dname="<?= $service->setting_service_payment_name ?>">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="9" class="text-center">No services found</td>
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

    <!-- New Service Modal -->
    <div class="modal fade" id="newServiceLevel" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form action="<?= base_url('service') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="modal-header">
                        <h5 class="modal-title">New Service</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label><b>Service Name</b></label>
                                <input class="form-control" type="text" placeholder="Service Name" name="setting_service_payment_name" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label><b>Service Type</b></label>
                                <select class="form-control" name="setting_service_payment_service_type" required>
                                    <option value="">Select service type</option>
                                    <option value="1">Electrical service</option>
                                    <option value="2">Mechanical service</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label><b>Product Type</b></label>
                                <select class="form-control" name="setting_service_payment_product_type" required>
                                    <option value="">Select Product Type</option>
                                    <option value="1">Service</option>
                                    <option value="2">Repair</option>
                                    <option value="3">Installation</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label><b>Service Price (ETB)</b></label>
                                <input class="form-control" type="number" step="0.01" placeholder="Service price" name="setting_service_payment_price" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label><b>Service Time (Minutes)</b></label>
                                <input class="form-control" type="number" placeholder="Service time" name="setting_service_payment_time" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label><b>Services Materials</b></label>
                                <select class="form-control select2" name="setting_service_payment_inventory_products[]" multiple style="width:100%">
                                    <?php if (!empty($inventory_products)): ?>
                                        <?php foreach ($inventory_products as $product): ?>
                                            <option value="<?= $product->inventory_product_id ?>">
                                                <?= $product->inventory_product_name ?> (Price=<?= $product->inventory_product_price ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-12">
                                <label><b>Service Description</b></label>
                                <textarea class="form-control" placeholder="Service Description" name="setting_service_payment_description" required></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-whitesmoke br">
                        <button type="submit" class="btn btn-primary" name="new_service">Register Service</button>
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