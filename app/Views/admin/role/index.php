<!DOCTYPE html>
<html lang="en">


<!-- index.html  21 Nov 2019 03:44:50 GMT -->

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Booking - Roles</title>
    <?php define('__ROOT__', dirname(dirname(__FILE__))); ?>
    <?php require_once(__ROOT__.'/include/asset_link.php'); ?>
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
                            <div class="card">
                                <div class="card-header">
                                    <h4>All Roles</h4>
                                    <div class="card-header-action">
                                        <a href="<?php echo base_url('roles/new_role') ?>"
                                            class="btn btn-primary btn-icon icon-right">Add New Role</a>
                                    </div>
                                </div>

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
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="table-1">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">
                                                        #
                                                    </th>
                                                    <th>Name</th>
                                                    <th>Description</th>
                                                    <th>Created <br>By</th>
                                                    <th>Created <br>Date</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                      if (!empty($roles)) {
                                                          $count = 0;
                                                          foreach ($roles as $role) {?>
                                                <tr>
                                                    <td><?php echo ++$count ?></td>
                                                    <td><?php echo ucwords($role->role_name) ?>
                                                    </td>
                                                    <td><?php echo $role->role_description ?></td>
                                                    <td><?php echo ucwords($role->user->user_first_name.' '.$role->user->user_middle_name) ?></td>
                                                    <!-- <td><?php //echo $roles->role->role_name ?></td> -->
                                                    <td><?php echo date('d-m-Y, H:i', strtotime($role->role_created_date)) ?>
                                                    </td>

                                                    <td>
                                                        <?php if ($role->role_status == 'active') {?>
                                                        <div class="badge badge-success badge-shadow">Active</div>
                                                        <?php } else {?>
                                                        <div class="badge badge-danger badge-shadow">Suspended</div>
                                                        <?php }?>
                                                    </td>
                                                    <td>
                                                        <a href="<?php echo base_url('roles/edit_role/'.$role->role_id) ?>" class="btn btn-icon btn-info editModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Edit" role="button" type="button"
                                                            style="color: white"">
                                                            <i class="fas fa-edit"></i></a>
                                                        <?php if ($role->role_status == 'active') { ?>
                                                        <button class="btn btn-icon btn-danger suspendModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Suspend" role="button" type="button"
                                                            style="color: white"
                                                            data-id="<?php echo $role->role_id; ?>"
                                                            data-name="<?php echo ucwords($role->role_name); ?>">
                                                            <i class="fas fa-pause-circle"></i></button>
                                                        <?php } else { ?>
                                                        <button class="btn btn-icon btn-warning reactivateModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Suspend" role="button" type="button"
                                                            style="color: white"
                                                            data-idr="<?php echo $role->role_id; ?>"
                                                            data-namer="<?php echo ucwords($role->role_name); ?>"
                                                            data-reason="<?php echo $role->role_suspend_reason; ?>">
                                                            <i class="fas fa-redo"></i></button>
                                                        <?php } ?>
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
                <div class="modal fade" id="suspendModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?php echo base_url('roles') ?>" method="POST">
                            <div class="modal-header">
                                <h5 class="modal-title danger" id="exampleModalLabel"><b class="text-danger">Suspend Role</b> - <b id="roleName"></b></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                <input type="hidden" id="roleId" name="role_id">
                                <textarea cols="30" rows="3" name="reason" class="form-control no-resize" required="" placeholder="Reason to suspend"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer bg-whitesmoke br">
                                <button type="submit" class="btn btn-primary" name="inactive_role" >Inactive Role</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="reactivateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?php echo base_url('roles') ?>" method="POST">
                            <div class="modal-header">
                                <h5 class="modal-title danger" id="exampleModalLabel"><b class="text-success">Reactivate Role</b> - <b id="roleNameReactivate"></b></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                <input type="hidden" id="roleIdReactivate" name="role_id">
                                <textarea cols="30" rows="3" name="reason" class="form-control no-resize" required="" placeholder="Reason to suspend" id="roleSuspendReason" readonly></textarea>
                                </div>
                            </div>
                            <div class="modal-footer bg-whitesmoke br">
                                <button type="submit" class="btn btn-primary" name="reactivate_role" >Reactivate Role</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- footer links -->
            <?php require_once(__ROOT__.'/include/footer.php'); ?>

        </div>
    </div>

    <!-- scripts customized as one -->
    <?php require_once(__ROOT__.'/include/asset_js.php'); ?>
    <script src="<?php echo base_url() ?>assets/admin/js/roles/roles.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/datatables/datatables.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/jquery-ui/jquery-ui.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/page/datatables.js"></script>

</body>


<!-- index.html  21 Nov 2019 03:47:04 GMT -->

</html>