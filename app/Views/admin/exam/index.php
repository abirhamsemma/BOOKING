<!DOCTYPE html>
<html lang="en">


<!-- index.html  21 Nov 2019 03:44:50 GMT -->

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Booking - Students</title>
    <?php define('__ROOT__', dirname(dirname(__FILE__)));?>
    <?php require_once __ROOT__ . '/include/asset_link.php';?>
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/prism/prism.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/datatables/datatables.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet"
        href="<?php echo base_url() ?>assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.css">
    <link rel="stylesheet"
        href="<?php echo base_url() ?>assets/admin/bundles/bootstrap-timepicker/css/bootstrap-timepicker.min.css">
</head>

<body>
    <div class="loader"></div>
    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            <div class="navbar-bg"></div>

            <!-- page header -->
            <?php require_once __ROOT__ . '/include/header.php';?>

            <?php require_once __ROOT__ . '/include/left_menu.php';?>

            <!-- Main Content -->
            <div class="main-content">
                <section class="section">
                    <div class="row">
                        <div class="col-12">
                            <!-- <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="<?php //echo base_url('agents') ?>">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Agent Levels</li>
                                </ol>
                            </nav> -->
                            <div class="card-body">
                                <?php if ($this->session->flashdata('success')) {?>
                                <div class="alert alert-success alert-dismissible show fade">
                                    <div class="alert-body">
                                        <button class="close" data-dismiss="alert">
                                            <span>×</span>
                                        </button>
                                        <b>Success</b>, <?php echo $this->session->flashdata('success'); ?>
                                    </div>
                                </div>
                                <?php } else if ($this->session->userdata('fail')) {?>
                                <div class="alert alert-danger alert-dismissible show fade">
                                    <div class="alert-body">
                                        <button class="close" data-dismiss="alert">
                                            <span>×</span>
                                        </button>
                                        <b>Failed</b>, <?php echo $this->session->flashdata('fail'); ?>
                                    </div>
                                </div>
                                <?php }?>
                                <form action="<?php echo base_url('agents') ?>" method="POST">
                                    <div class="row">
                                        <div class="col-12 col-md-6 col-lg-3">
                                            <div class="form-group">
                                                <label>Agent Name</label>
                                                <input type="text" placeholder="Agent name" class="form-control"
                                                    name="name" value="<?php echo set_value('name') ?>">
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-3">
                                            <div class="form-group">
                                                <label>Agent Phone</label>
                                                <input type="text" placeholder="Agent phone" class="form-control"
                                                    name="phone" value="<?php echo set_value('phone') ?>">
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-3">
                                            <div class="form-group">
                                                <label>Lefayda Account #</label>
                                                <input type="text" placeholder="Lefayda Account" class="form-control"
                                                    name="lefayda_account"
                                                    value="<?php echo set_value('lefayda_account') ?>" maxlength="18">
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-3">
                                            <label>&nbsp;</label>
                                            <button type="submit" name="search"
                                                class="btn btn-primary btn-block">Search</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <h4>Students</h4>
                                    <div class="card-header-action">
                                        <a href="<?php echo base_url('new_agent') ?>" class="btn btn-primary">New
                                            Agent</a>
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
                                                    <th>Name</th>
                                                    <th>Phone</th>
                                                    <!-- <th>Adress</th> -->
                                                    <th>Lefayda <br>Account #</th>
                                                    <th>Agent <br>Banking #</th>
                                                    <th>Status</th>
                                                    <th>Created<br>Date</th>
                                                    <th>Action&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                    if(!empty($agents)) {
                                                      $count = 0; 
                                                      foreach ($agents as $agent) { ?>
                                                <tr>
                                                    <td><?php echo ++$count ?></td>
                                                    <td><?php echo ucwords($agent->agent_first_name.' '.$agent->agent_middle_name.' '.$agent->agent_last_name); ?>
                                                    </td>
                                                    <td><?php echo $agent->agent_mobile_phone ?></td>
                                                    <!-- <td><?php //echo $agent->address ?></td> -->
                                                    <td><?php echo $agent->agent_account_number ?></td>
                                                    <td><?php echo $agent->agent_ab_account_number ?></td>
                                                    <td>
                                                        <?php if ($agent->agent_status == 'active') { ?>
                                                        <div class="badge badge-success badge-shadow">Active</div>
                                                        <?php } else { ?>
                                                        <div class="badge badge-danger badge-shadow">Suspended</div>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo date('d-m-Y', strtotime($agent->agent_agreement_sign_date)) ?>
                                                    </td>
                                                    <td>
                                                        <a href="<?php echo base_url('view_agent/'.$agent->agent_id) ?>"
                                                            title="View" class="btn btn-icon btn-primary"><i
                                                                class="far fa-eye"></i></a>
                                                        <a href="<?php echo base_url('edit_agent/'.$agent->agent_id) ?>"
                                                            title="Edit" class="btn btn-icon btn-info"><i
                                                                class="far fa-edit"></i></a>
                                                        <?php if ($agent->agent_status == 'active') { ?>
                                                        <button class="btn btn-icon btn-danger suspendModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Suspend" role="button" type="button"
                                                            style="color: white"
                                                            data-id="<?php echo $agent->agent_id; ?>"
                                                            data-name="<?php echo ucwords($agent->agent_first_name.' '.$agent->agent_middle_name); ?>">
                                                            <i class="fas fa-pause-circle"></i></button>
                                                        <?php } else { ?>
                                                        <button class="btn btn-icon btn-warning reactivateModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Reactivate" role="button" type="button"
                                                            style="color: white"
                                                            data-ids="<?php echo $agent->agent_id; ?>"
                                                            data-names="<?php echo ucwords($agent->agent_first_name.' '.$agent->agent_middle_name); ?>"
                                                            data-reason="<?php echo ucwords($agent->agent_suspend_reason); ?>">
                                                            <i class="fas fa-redo"></i></button>
                                                        <?php } ?>
                                                        <button class="btn btn-icon btn-dark changePasswordModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Change Password" role="button"
                                                            type="button" style="color: white"
                                                            data-idr="<?php echo $agent->agent_id; ?>"
                                                            data-namer="<?php echo ucwords($agent->agent_first_name.' '.$agent->agent_middle_name); ?>">
                                                            <i class="fas fa-key"></i></button>
                                                    </td>
                                                </tr>
                                                <?php } } ?>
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
                            <form action="<?php echo base_url('agents') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel"><b class="text-danger">Suspend
                                            Agent</b> - <b id="agentName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <input type="hidden" id="agenId" name="agent_id">
                                        <textarea cols="30" rows="3" name="reason" class="form-control no-resize"
                                            required="" placeholder="Reason to suspend"></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="suspend_agent">Suspend
                                        agent</button>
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
                            <form action="<?php echo base_url('agents') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel"><b
                                            class="text-success">Reactivate Agent</b> - <b id="agentNameReactivate"></b>
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <input type="hidden" id="agenIdReactivate" name="agent_id">
                                        <textarea cols="30" rows="3" name="reason" class="form-control no-resize"
                                            required="" placeholder="Reason to suspend" id="agentSuspendReason"
                                            readonly></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="reactivate_agent">Reactivate
                                        agent</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="changePasswordModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?php echo base_url('agents') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel"><b class="text-danger">Reset
                                            password</b> - <b id="agentPassName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <input type="hidden" id="agentPassResetId" name="agent_id">
                                        <input type="text" class="form-control" id="agenId" name="agent_password"
                                            value="<?php echo $rand_pass; ?>" readonly>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="password_reset">Reset
                                        password</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
            <!-- footer links -->
            <?php require_once __ROOT__ . '/include/footer.php';?>

        </div>
    </div>

    <!-- scripts customized as one -->
    <?php require_once __ROOT__ . '/include/asset_js.php';?>
    <script src="<?php echo base_url() ?>assets/admin/js/agents/agents.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/datatables/datatables.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/jquery-ui/jquery-ui.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/page/datatables.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/prism/prism.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/bootstrap-timepicker/js/bootstrap-timepicker.min.js">
    </script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/cleave-js/dist/addons/cleave-phone.us.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/sweetalert/sweetalert.min.js"></script>
    <!-- Page Specific JS File -->
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/page/sweetalert.js"></script>
    <!-- custome page script for modals -->
</body>


<!-- index.html  21 Nov 2019 03:47:04 GMT -->

</html>