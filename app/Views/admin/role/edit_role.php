<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Booking - Roles</title>
    <?php define('__ROOT__', dirname(dirname(__FILE__))); ?>
    <?php require_once(__ROOT__.'/include/asset_link.php'); ?> 
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/datatables/datatables.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/switchery/switchery.css" rel="stylesheet">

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
                    <h4>Edit Roles</h4>
                  </div>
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
                    <div class="card-body">
                    <form action="<?php echo base_url("roles/edit_role/$role->role_id")?>" method="post">
                    <div class="row">
                      <div class="col-sm-5">
                        <div class="form-group">
                          <input type="text" class="form-control" name="role_name" placeholder="Role Name" value="<?php echo set_value('role_name', $role->role_name)?>">
                        </div>
                      </div>
                      <div class="col-sm-5">
                        <div class="form-group">
                          <input type="text" class="form-control" name="role_description" placeholder="Role Description" value="<?php echo set_value('role_name', $role->role_description)?>">
                        </div>
                      </div>
                      <div class="col-sm-2">
                        <div class="form-group">
                          <input type="submit" name="edit_role" value="Update Role" class="btn btn-success form-control" >

                        </div>
                      </div>
                    </div>
                    <div id="accordion">
                      <input type="hidden" name="role_id" id="role_id" value="<?php echo $role->role_id ?>">

                      <?php 
                      $role_permissions = explode(',' ,str_replace(array('{','}'), '', $role->role_permissions)); 
                      foreach($actions as $key => $action) { ?>
                      <div class="accordion">
                        <div class="accordion-header" role="button" data-toggle="collapse" data-target="<?php echo "#panelbody$key" ?>"
                          >
                          <h4><?php echo $action->action_name ?></h4>
                        </div>
                        <div class="accordion-body collapse" id="<?php echo "panelbody$key" ?>" data-parent="#accordion">
                          <div class="row">
                            <div class="col-sm-1">

                            </div>
                            
                            <div class="col-sm-10 text-center">
                                  <?php foreach($action->headers as $header) {
                                        if($header->header_name) {
                                    ?>
                                     <h4 class="mt-4">
                                     <?php echo $header->header_name ?>
                                    </h4><hr>
                                    <?php  } 
                                      if (!empty($header->permissions)) {
                                      foreach ($header->permissions as $permission) {
                                              ?>
                                        <div class="form-row">
                                          <div class="form-group col-md-8">
                                          <label><?php echo $permission->permission_name ?></label>

                                          </div>
                                          <div class="form-group col-md-4">
                                            <div class="form-check">
                                            <div class="custom-checkbox">
                                              <input type="checkbox" class="js-switch" id="<?php echo $permission->permission_id?>" data-toggle="<?php echo $permission->permission_child_id ?>" data-parent="<?php echo $permission->permission_parent_id ?>"   <?php echo set_checkbox('permissions[]', $permission->permission_id , in_array($permission->permission_id, $role_permissions) ? TRUE : FALSE ); ?> name="permissions[<?php echo $permission->permission_id ?>]" value="<?php echo $permission->permission_id ?>">
                                            </div>
                                          </div>
                                          </div>
                                        </div>
                                      <?php
                                          }
                                      } } ?>
                            </div>
                            <div class="col-sm-1"></div>
                          </div>
                        </div>
                      </div>
                      <?php } ?>
                    </div>
                  </form>
                  </div>
                </div>
              </div>
            </div>
        </section>
      </div>
      <!-- footer links -->
      <?php require_once(__ROOT__.'/include/footer.php'); ?> 
      
    </div>
</div>

<!-- scripts customized as one -->
<?php require_once(__ROOT__.'/include/asset_js.php'); ?> 
<script src="<?php echo base_url() ?>assets/admin/bundles/datatables/datatables.min.js"></script>
<script src="<?php echo base_url() ?>assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo base_url() ?>assets/admin/bundles/jquery-ui/jquery-ui.min.js"></script>
<script src="<?php echo base_url() ?>assets/admin/bundles/js/page/datatables.js"></script>
<script src="<?php echo base_url() ?>assets/admin/bundles/switchery/switchery.js"></script>
<script src="<?php echo base_url() ?>assets/admin/js/roles/roles.js"></script>


</body>


<!-- index.html  21 Nov 2019 03:47:04 GMT -->
</html>