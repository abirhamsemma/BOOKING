<!DOCTYPE html>
<html lang="en">


<!-- index.html  21 Nov 2019 03:44:50 GMT -->

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Booking - TAX</title>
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
                                    <li class="breadcrumb-item active" aria-current="page">Tax Type</li>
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
                                    <h4>Government TAX</h4>
                                    <div class="card-header-action">
                                        <button type="button" class="btn btn-primary" data-toggle="modal"
                                            data-target="#newTaxTypeLevel">New Tax Type</button>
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
                                                    <th>Tax Type</th>
                                                    <th>Tax Percent</th>
                                                    <th>Created Date</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                if (!empty($tax_info)) {
                                                    $count = 0;
                                                    foreach ($tax_info as $tax) { ?>
                                                <tr>
                                                    <td><?php echo ++$count; ?></td>
                                                    <td><?php echo $tax->setting_tax_name ?></td>
                                                    <td><?php echo $tax->setting_tax_percent ?> %</td>
                                                    <td><?php echo date('d-m-Y', strtotime($tax->setting_tax_created_date)) ?></td>
                                                    <td>
                                                        <?php if ($tax->setting_tax_status == 'active') { ?>
                                                        <div class="badge badge-success badge-shadow">Active</div>
                                                        <?php } else { ?>
                                                        <div class="badge badge-warning badge-shadow">Suspended</div>
                                                        <?php } ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($tax->setting_tax_status == 'active') { ?>
                                                          <button class="btn btn-icon btn-info editModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Edit" role="button" type="button"
                                                            style="color: white"
                                                            data-eid="<?php echo $tax->setting_tax_id; ?>"
                                                            data-epercent="<?php echo $tax->setting_tax_percent; ?>"
                                                            data-ename="<?php echo $tax->setting_tax_name; ?>">
                                                            <i class="fas fa-edit"></i></button>
                                                        <button class="btn btn-icon btn-warning suspendModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Suspend" role="button" type="button"
                                                            style="color: white"
                                                            data-sid="<?php echo $tax->setting_tax_id; ?>"
                                                            data-spercent="<?php echo $tax->setting_tax_percent; ?>"
                                                            data-sname="<?php echo $tax->setting_tax_name; ?>">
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
                                                            data-rid="<?php echo $tax->setting_tax_id; ?>"
                                                            data-rpercent="<?php echo $tax->setting_tax_percent; ?>"
                                                            data-rname="<?php echo ucwords($tax->setting_tax_name); ?>">
                                                            <i class="fas fa-redo"></i></button>
                                                        <?php } ?>
                                                        <button class="btn btn-icon btn-danger deleteModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Suspend" role="button" type="button"
                                                            style="color: white"
                                                            data-did="<?php echo $tax->setting_tax_id; ?>"
                                                            data-dpercent="<?php echo $tax->setting_tax_percent; ?>"
                                                            data-dname="<?php echo $tax->setting_tax_name; ?>">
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
                            <form action="<?php echo base_url('tax') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel"><b class="text-warning">Suspend Tax Type</b> - <b
                                            id="sTaxName"></b> (<b id="sTaxPercent"></b> %)</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                      <input type="hidden" id="sTaxId" name="setting_tax_id">
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="suspend_tax">Inactive
                                        Tax Type</button>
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
                            <form action="<?php echo base_url('tax') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel"><b class="text-success">Reactivate Tax Type</b> - <b
                                        id="rTaxName"></b> (<b id="rTaxPercent"></b> %)</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="rTaxId" name="setting_tax_id">
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="reactivate_tax">Reactivate
                                        Tax Type</button>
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
                            <form action="<?php echo base_url('tax') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel"><b class="text-danger">Delete Tax Type</b> - <b
                                        id="dTaxName"></b> (<b id="dTaxPercent"></b> %)</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="dTaxId" name="setting_tax_id">
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="delete_tax">Delete
                                        Tax Type</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="newTaxTypeLevel" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?php echo base_url('tax') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel">New Tax Type</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label>Tax Type Name</label>
                                        <input class="form-control" type="text" placeholder="Tax Type Name" name="setting_tax_name" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Tax Percent</label>
                                        <input class="form-control" type="number" placeholder="Tax Type Percent" name="setting_tax_percent" required>
                                    </div>
                                </div>

                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="new_tax">Register
                                        Tax Type</button>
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
                            <form action="<?php echo base_url('tax') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel">Edit Tax Type</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label>Tax Type Name</label>
                                        <input type="hidden" id="eTaxId" name="setting_tax_id">
                                        <input class="form-control" type="text" id="eTaxNameVal" placeholder="Tax Type Name" name="setting_tax_name" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Tax Percent</label>
                                        <input class="form-control" type="number" id="ePercent" placeholder="Tax Percent" name="setting_tax_percent" required>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="edit_tax">Edit
                                        Tax Type</button>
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
    <script src="<?php echo base_url() ?>assets/admin/js/settings/tax.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/datatables/datatables.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/jquery-ui/jquery-ui.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/page/datatables.js"></script>

</body>


<!-- index.html  21 Nov 2019 03:47:04 GMT -->

</html>