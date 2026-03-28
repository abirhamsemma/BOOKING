<!DOCTYPE html>
<html lang="en">


<!-- index.html  21 Nov 2019 03:44:50 GMT -->

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Booking - Service</title>
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/prism/prism.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/select2/dist/css/select2.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/jquery-selectric/selectric.css">
    <?php define('__ROOT__', dirname(dirname(__FILE__))); ?>
    <?php require_once __ROOT__ . '/include/asset_link.php';?>
    <!-- <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/css/style.css"> -->
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/datatables/datatables.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
    
</head>

<body>
    <div class="loader"></div>
    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            <div class="navbar-bg"></div>

            <!-- page header -->
            <?php require_once(__ROOT__.'/include/header.php'); ?>

            <?php require_once(__ROOT__.'/include/left_menu.php'); ?>

            <!-- Main Content -->
            <div class="main-content">
                <section class="section">
                    <div class="row">
                        <div class="col-12">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard') ?>">Home</a></li>
                                    <li class="breadcrumb-item"><a href="<?php echo base_url('setting') ?>">Settings</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Service</li>
                                </ol>
                            </nav>
                            <div class="card-body">
                                <?php if($this->session->flashdata('success')){ ?>
                                <div class="alert alert-success alert-dismissible show fade">
                                    <div class="alert-body">
                                        <button class="close" data-dismiss="alert">
                                            <span>×</span>
                                        </button>
                                        <b>Success</b>, <?php echo $this->session->flashdata('success'); ?>
                                    </div>
                                </div>
                                <?php } else if($this->session->userdata('fail')){ ?>
                                <div class="alert alert-danger alert-dismissible show fade">
                                    <div class="alert-body">
                                        <button class="close" data-dismiss="alert">
                                            <span>×</span>
                                        </button>
                                        <b>Failed</b>, <?php echo $this->session->flashdata('fail'); ?>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <h4>Service</h4>
                                    <div class="card-header-action">
                                        <button type="button" class="btn btn-primary" data-toggle="modal"
                                            data-target="#newServiceLevel">New Service</button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="table-1">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">
                                                        #
                                                    </th>
                                                    <th>Service Name</th>
                                                    <th>Service Type</th>
                                                    <th>Low Service</th>
                                                    <th>Medium Service</th>
                                                    <th>High Service</th>
                                                    <th>Service Materials</th>
                                                    <th>Created Date</th> 
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                if (!empty($services)) {
                                                    $count = 0;
                                                    foreach ($services as $service) { ?>
                                                <tr>
                                                    <td><?php echo ++$count; ?></td>
                                                    <td><?php echo ucwords($service->setting_service_name) ?></td>
                                                    <td><?php echo $service->service_type->setting_service_type_name ?></td>
                                                    <td><?php echo number_format($service->setting_service_low_estimation_price, 2).' ETB <br> '.$service->setting_service_low_estimation_time.' Minutes' ?></td>
                                                    <td><?php echo number_format($service->setting_service_medium_estimation_price, 2).' ETB <br> '.$service->setting_service_medium_estimation_time.' Minutes' ?></td>
                                                    <td><?php echo number_format($service->setting_service_high_estimation_price, 2).' ETB <br> '.$service->setting_service_high_estimation_time.' Minutes' ?></td>
                                                    <td><?php echo $service->setting_service_using_material ?></td>
                                                    <td><?php echo date('d-m-Y', strtotime($service->setting_service_created_date)) ?></td>
                                                    <td>
                                                        <?php if ($service->setting_service_status == 'active') { ?>
                                                        <div class="badge badge-success badge-shadow">Active</div>
                                                        <?php } else { ?>
                                                        <div class="badge badge-warning badge-shadow">Suspended</div>
                                                        <?php } ?>
                                                    </td> 
                                                    <td>
                                                        <?php if ($service->setting_service_status == 'active') { ?>
                                                          <button class="btn btn-icon btn-info editModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Edit" role="button" type="button"
                                                            style="color: white"
                                                            data-eid="<?php echo $service->setting_service_id; ?>"
                                                            data-etitle="<?php echo $service->setting_service_name; ?>"
                                                            data-etype="<?php echo $service->setting_service_service_type_id; ?>"
                                                            data-etime="<?php echo $service->setting_service_name; ?>"
                                                            data-etotalmaterials="<?php echo $service->setting_service_using_material; ?>"
                                                            >
                                                            <i class="fas fa-edit"></i></button>
                                                        <button class="btn btn-icon btn-warning suspendModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Suspend" role="button" type="button"
                                                            style="color: white"
                                                            data-sid="<?php echo $service->setting_service_id; ?>"
                                                            data-sname="<?php echo $service->setting_service_name; ?>">
                                                            <i class="fas fa-pause-circle"></i></button>
                                                        <?php } else { ?>
                                                          <button class="btn disabled btn-info"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Unable to Edit, Reactivate First" role="button" type="button"
                                                            style="color: white">
                                                          <i class="fas fa-edit"></i></button>
                                                        <button class="btn btn-icon btn-warning reactivateModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Reactivate" role="button" type="button"
                                                            style="color: white"
                                                            data-rid="<?php echo $service->setting_service_id; ?>"
                                                            data-rname="<?php echo ucwords($service->setting_service_name); ?>">
                                                            <i class="fas fa-redo"></i></button>
                                                        <?php } ?>
                                                        <button class="btn btn-icon btn-danger deleteModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Suspend" role="button" type="button"
                                                            style="color: white"
                                                            data-did="<?php echo $service->setting_service_id; ?>"
                                                            data-dname="<?php echo $service->setting_service_name; ?>">
                                                            <i class="fas fa-trash"></i></button>
                                                    </td>
                                                </tr>
                                                <?php }
                          } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </section>
                <div class="modal fade" id="suspendModal" tabindex="-1" role="dialog"
                    aria-labelledby="servicepleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?php echo base_url('service') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="servicepleModalLabel"><b class="text-warning">Suspend Service</b> - <b
                                            id="sServiceName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                      <input type="hidden" id="sServiceId" name="setting_service_id">
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="suspend_service">Inactive
                                        Service</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="reactivateModal" tabindex="-1" role="dialog"
                    aria-labelledby="servicepleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?php echo base_url('service') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="servicepleModalLabel"><b class="text-success">Reactivate Service</b> - <b
                                            id="rServiceName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="rServiceId" name="setting_service_id">
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="reactivate_service">Reactivate
                                        Service</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog"
                    aria-labelledby="servicepleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?php echo base_url('service') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="servicepleModalLabel"><b class="text-danger">Delete Service</b> - <b
                                            id="dServiceName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="dServiceId" name="setting_service_id">
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="delete_service">Delete
                                        Service</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="newServiceLevel" tabindex="-1" role="dialog"
                    aria-labelledby="servicepleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <form action="<?php echo base_url('service') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="servicepleModalLabel">New Service</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label><b>Service Name</b></label>
                                            <input class="form-control" type="text" placeholder="Service Name" name="setting_service_name" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label><b>Service Type</b></label>
                                            <select class="form-control" name="setting_service_service_type_id" required>
                                                <option value="">Select service type</option>    
                                                <option value="1">Electrical service</option>  
                                                <option value="2">Mechanical service</option>  
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Services Materials</label>
                                            <!-- <select class="form-control select2 select2-hidden-accessible" name="material_languages[]" multiple="" style="width:100%, text-color:#646A70" id="editLanguage" required="" tabindex="-1" aria-hidden="true"><option value="2" selected="">አማርኛ</option><option value="6">Afar</option><option value="5">Somali</option><option value="4">ትግሪኛ</option><option value="3">Afaan Oroomo</option><option value="2">አማርኛ</option><option value="1">English</option></select> -->
                                            <select class="form-control select2 select2-hidden-accessible" name="setting_service_using_material[]" multiple="" style="width:100%, text-color:#646A70"  multiple="" aria-hidden="true">
                                                <option value="1">Option 1</option>
                                                <option value="2">Option 2</option>
                                                <option value="3">Option 3</option>
                                                <option value="4">Option 4</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label><b>Low Service Price (ETB)</b></label>
                                            <input class="form-control" type="number" step="0.001" placeholder="Low service estimation price" name="setting_service_low_estimation_price" required>
                                            <label><b>Low Service Time (Minutes)</b></label>
                                            <input class="form-control" type="number" placeholder="Low service estimation time" name="setting_service_low_estimation_time" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label><b>Medium Service Price (ETB)</b></label>
                                            <input class="form-control" type="number" step="0.001" placeholder="Medium service estimation price" name="setting_service_medium_estimation_price" required>
                                            <label><b>Medium Service Time (Minutes)</b></label>
                                            <input class="form-control" type="number" placeholder="Medium service estimation time" name="setting_service_medium_estimation_time" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label><b>High Service Price (ETB)</b></label>
                                            <input class="form-control" type="number" step="0.001" placeholder="High service estimation price" name="setting_service_high_estimation_price" required>
                                            <label><b>High Service Time (Minutes)</b></label>
                                            <input class="form-control" type="number" placeholder="High service estimation time" name="setting_service_high_estimation_time" required>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label><b>Service Description</b></label>
                                            <textarea class="form-control" type="text" placeholder="Service Description" name="setting_service_description" required></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="new_service" value="">Register
                                        Service</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="editModal" tabindex="-1" role="dialog"
                    aria-labelledby="servicepleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                        <form action="<?php echo base_url('service') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="servicepleModalLabel">Edit Service</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label><b>Service Name</b></label>
                                            <input class="form-control" type="text" placeholder="Service Name" name="setting_service_name" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label><b>Service Type</b></label>
                                            <select class="form-control" name="setting_service_service_type_id" required>
                                                <option value="">Select service type</option>    
                                                <option value="1">Electrical service</option>  
                                                <option value="2">Mechanical service</option>  
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Services Materials</label>
                                            <!-- <select class="form-control select2 select2-hidden-accessible" name="material_languages[]" multiple="" style="width:100%, text-color:#646A70" id="editLanguage" required="" tabindex="-1" aria-hidden="true"><option value="2" selected="">አማርኛ</option><option value="6">Afar</option><option value="5">Somali</option><option value="4">ትግሪኛ</option><option value="3">Afaan Oroomo</option><option value="2">አማርኛ</option><option value="1">English</option></select> -->
                                            <select class="form-control select2 select2-hidden-accessible" name="setting_service_using_material[]" multiple="" style="width:100%, text-color:#646A70"  multiple="" aria-hidden="true">
                                                <option value="1">Option 1</option>
                                                <option value="2">Option 2</option>
                                                <option value="3">Option 3</option>
                                                <option value="4">Option 4</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label><b>Low Service Price (ETB)</b></label>
                                            <input class="form-control" type="number" step="0.001" placeholder="Low service estimation price" name="setting_service_low_estimation_price" required>
                                            <label><b>Low Service Time (Minutes)</b></label>
                                            <input class="form-control" type="number" placeholder="Low service estimation time" name="setting_service_low_estimation_time" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label><b>Medium Service Price (ETB)</b></label>
                                            <input class="form-control" type="number" step="0.001" placeholder="Medium service estimation price" name="setting_service_medium_estimation_price" required>
                                            <label><b>Medium Service Time (Minutes)</b></label>
                                            <input class="form-control" type="number" placeholder="Medium service estimation time" name="setting_service_medium_estimation_time" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label><b>High Service Price (ETB)</b></label>
                                            <input class="form-control" type="number" step="0.001" placeholder="High service estimation price" name="setting_service_high_estimation_price" required>
                                            <label><b>High Service Time (Minutes)</b></label>
                                            <input class="form-control" type="number" placeholder="High service estimation time" name="setting_service_high_estimation_time" required>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label><b>Service Description</b></label>
                                            <textarea class="form-control" type="text" placeholder="Service Description" name="setting_service_description" required></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="edit_service" value="">Register
                                        Service</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php require_once(__ROOT__.'/include/app_setting.php'); ?>
            </div>
            <!-- footer links -->
            <?php require_once(__ROOT__.'/include/footer.php'); ?>

        </div>
    </div>

    <!-- scripts customized as one -->
    <?php require_once(__ROOT__.'/include/asset_js.php'); ?>
    <script src="<?php echo base_url() ?>assets/admin/bundles/jquery-ui/jquery-ui.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/js/settings/service.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/select2/dist/js/select2.full.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/page/forms-advanced-forms.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/datatables/datatables.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/page/datatables.js"></script> 
    <!-- Template JS File -->
    <!-- <script src="<?php echo base_url() ?>assets/admin/bundles/js/scripts.js"></script> -->
    <!-- Custom JS File -->
    <!-- <script src="<?php echo base_url() ?>assets/admin/bundles/js/custom.js"></script> -->

</body>


<!-- index.html  21 Nov 2019 03:47:04 GMT -->

</html>