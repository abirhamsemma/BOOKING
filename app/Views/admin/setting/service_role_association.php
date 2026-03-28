<!DOCTYPE html>
<html lang="en">


<!-- index.html  21 Nov 2019 03:44:50 GMT -->

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Booking - Brand</title>
    <?php define('__ROOT__', dirname(dirname(__FILE__))); ?>
    <?php require_once __ROOT__ . '/include/asset_link.php';?>
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/prism/prism.css">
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
                                    <li class="breadcrumb-item active" aria-current="page">Brand</li>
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
                                    <h4>Vehicle Brand</h4>
                                    <div class="card-header-action">
                                        <button type="button" class="btn btn-primary" data-toggle="modal"
                                            data-target="#newBrandLevel">New Brand</button>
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
                                                    <th>Brand name</th>
                                                    <th>Created Date</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                if (!empty($brands)) {
                                                    $count = 0;
                                                    foreach ($brands as $brand ) { ?>
                                                <tr>
                                                    <td><?php echo ++$count; ?></td>
                                                    <td><?php echo $brand ->setting_vehicle_brand_name ?></td>
                                                    <td><?php echo date('d-m-Y', strtotime($brand ->settings_vehicle_brand_created_date)) ?></td>
                                                    <td>
                                                        <?php if ($brand ->settings_vehicle_brand_status == 'active') { ?>
                                                        <div class="badge badge-success badge-shadow">Active</div>
                                                        <?php } else { ?>
                                                        <div class="badge badge-warning badge-shadow">Suspended</div>
                                                        <?php } ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($brand ->settings_vehicle_brand_status == 'active') { ?>
                                                          <button class="btn btn-icon btn-info editModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Edit" role="button" type="button"
                                                            style="color: white"
                                                            data-eid="<?php echo $brand->setting_vehicle_brand_id; ?>"
                                                            data-ename="<?php echo $brand->setting_vehicle_brand_name; ?>">
                                                            <i class="fas fa-edit"></i></button>
                                                        <button class="btn btn-icon btn-warning suspendModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Suspend" role="button" type="button"
                                                            style="color: white"
                                                            data-sid="<?php echo $brand ->setting_vehicle_brand_id; ?>"
                                                            data-sname="<?php echo $brand ->setting_vehicle_brand_name; ?>">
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
                                                            data-rid="<?php echo $brand ->setting_vehicle_brand_id; ?>"
                                                            data-rname="<?php echo ucwords($brand ->setting_vehicle_brand_name); ?>">
                                                            <i class="fas fa-redo"></i></button>
                                                        <?php } ?>
                                                        <button class="btn btn-icon btn-danger deleteModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Suspend" role="button" type="button"
                                                            style="color: white"
                                                            data-did="<?php echo $brand ->setting_vehicle_brand_id; ?>"
                                                            data-dname="<?php echo $brand ->setting_vehicle_brand_name; ?>">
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
                </section>
                <div class="modal fade" id="suspendModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?php echo base_url('vehicle_brand') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel"><b class="text-warning">Suspend Brand</b> - <b
                                            id="sBrandName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                      <input type="hidden" id="sBrandId" name="setting_vehicle_brand_id">
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="suspend_brand">Inactive
                                        Brand</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="reactivateModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?php echo base_url('vehicle_brand') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel"><b class="text-success">Reactivate Brand</b> - <b
                                            id="rBrandName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="rBrandId" name="setting_vehicle_brand_id">
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="reactivate_brand">Reactivate
                                        Brand</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?php echo base_url('vehicle_brand') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel"><b class="text-danger">Delete Brand</b> - <b
                                            id="dBrandName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="dBrandId" name="setting_vehicle_brand_id">
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="delete_brand">Delete
                                        Brand</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="newBrandLevel" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?php echo base_url('vehicle_brand') ?>" method="POST">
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
                                    <button type="submit" class="btn btn-primary" name="new_brand">Register
                                        Brand</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="editModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?php echo base_url('vehicle_brand') ?>" method="POST">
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
                                    <button type="submit" class="btn btn-primary" name="edit_brand">Edit
                                        Brand</button>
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
    <script src="<?php echo base_url() ?>assets/admin/js/settings/brands.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/datatables/datatables.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/jquery-ui/jquery-ui.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/page/datatables.js"></script>

</body>


<!-- index.html  21 Nov 2019 03:47:04 GMT -->

</html>