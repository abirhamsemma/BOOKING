<!DOCTYPE html>
<html lang="en">


<!-- index.html  21 Nov 2019 03:44:50 GMT -->

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Booking - Vehicle</title>
    <?php define('__ROOT__', dirname(dirname(__FILE__)));?>
    <?php require_once __ROOT__ . '/include/asset_link.php';?>
    <link rel="stylesheet"
        href="<?php echo base_url() ?>assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.css">
    <link rel="stylesheet"
        href="<?php echo base_url() ?>assets/admin/assets/bundles/bootstrap-timepicker/css/bootstrap-timepicker.min.css">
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
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url() ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo base_url('finance') ?>">Finance</a></li>
                <li class="breadcrumb-item active" aria-current="page">Order Info</li>
                </ol>
            </nav>
              <div class="row">
                  <div class="col-12">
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
                      
                  </div>
              </div>
          </section>
        <section class="section">
          <div class="section-body">
            <div class="row mt-sm-4">
              <div class="col-12 col-md-12 col-lg-4">
                <div class="card">
                  <div class="card-header">
                    <h4>Maintenance Details</h4>
                  </div>
                  <div class="card-body">
                    <div class="py-4">
                        <p class="clearfix">
                        <span class="float-left">
                          Order Number
                        </span>
                        <span class="float-right text-muted">
                        <?php echo $all_orders->order_id ?>
                        </span>
                      </p>
                      <p class="clearfix">
                        <span class="float-left">
                          Payment Status
                        </span>
                        <span class="float-right text-muted">
                        <?php if($all_orders->order_status == 'completed') { ?>
                            <a href="#" style="cursor:hand" class="btn btn-sm btn-success"><?php echo ucwords('PAID') ?></a>
                        <?php } else { ?>
                            <a href="#" style="cursor:hand" class="btn btn-sm btn-danger"><?php echo ucwords('UNPAID') ?></a>
                        <?php } ?>
                        </span>
                      </p>
                    <p class="clearfix">
                        <span class="float-left">
                          Recieption Name
                        </span>
                        <span class="float-right text-muted">
                        <?php echo ucwords($all_orders->reception_name) ?>
                        </span>
                      </p>
                      <p class="clearfix">
                        <span class="float-left">
                        Mechanic Name
                        </span>
                        <span class="float-right text-muted">
                        <?php echo ucwords($all_orders->mechanic_name) ?>
                        </span>
                      </p>
                      <p class="clearfix">
                        <span class="float-left">
                        Technician Name
                        </span>
                        <span class="float-right text-muted">
                        <?php echo ucwords($all_orders->technician_name) ?>
                        </span>
                      </p>
                      <p class="clearfix">
                        <span class="float-left">
                          Finance Name
                        </span>
                        <span class="float-right text-muted">
                        <?php echo ucwords($all_orders->finance_name) ?>
                        </span>
                      </p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12 col-md-12 col-lg-8">
                <div class="card">
                  <div class="padding-20">
                    <div class="tab-content tab-bordered" id="myTab3Content">
                      <div class="tab-pane fade show active" id="about" role="tabpanel" aria-labelledby="home-tab2">
                        <div class="row">
                          <div class="col-md-4 col-6 b-r">
                            <strong>Full Name</strong>
                            <br>
                            <p class="text-muted"><?php echo $all_orders->customer_first_name.' '.$all_orders->customer_middle_name ?></p>
                          </div>
                          <div class="col-md-4 col-6 b-r">
                            <strong>Mobile</strong>
                            <br>
                            <p class="text-muted"><?php echo $all_orders->customer_phone ?></p>
                          </div>
                          <div class="col-md-4 col-6 b-r">
                            <strong>VIN</strong>
                            <br>
                            <p class="text-muted"><?php echo $all_orders->vehicle_vin ?></p>
                          </div>
                          <div class="col-md-4 col-6 b-r">
                            <strong>Vehcile Brand</strong>
                            <br>
                            <p class="text-muted"><?php echo $all_orders->setting_vehicle_brand_name ?></p>
                          </div>
                          <div class="col-md-4 col-6 b-r">
                            <strong>Vehcile Plate</strong>
                            <br>
                            <p class="text-muted"><?php echo $all_orders->vehicle_plate_no ?></p>
                          </div>
                          <div class="col-md-4 col-6 b-r">
                            <strong>Order Status</strong>
                            <br>
                            <p class="text-muted">
                              <?php echo ucwords($all_orders->order_status) ?>
                            </p>
                          </div>
                          <div class="col-md-12">
                          <h4>Finance</h4>
                          </div>
                          <div class="col-md-6">
                            <strong>Service</strong>
                            <ul>
                              <li><?php echo ucwords(str_replace(array('{','}','"'), array('','',''), $all_orders->all_service_names)) ?></li>
                            </ul>
                          </div>
                          <div class="col-md-6">
                            <strong>Amount</strong>
                            <ul>
                                <li><?php echo number_format($all_orders->order_amount,2).' ETB' ?></li>
                            </ul>
                          </div>
                        </div>
                       
                        <?php if($student_info->student_suspended_info) { ?>
                        <h4>Suspend</h4>
                        <ul>
                          <li>Suspended info : 
                            <ul>
                              <li>Reason: <?php echo $student_info->student_suspended_info ?></li>
                              <li>Date: <?php echo date('d-m-Y H:i', strtotime($student_info->student_suspended_date)) ?></li>
                            </ul>
                          </li>
                        </ul>
                        <?php } ?>
                      </div>
                      <div class="tab-pane fade" id="settings" role="tabpanel" aria-labelledby="profile-tab2">
                        <form method="post" class="needs-validation">
                          <div class="card-header">
                            <h4>Edit Profile</h4>
                          </div>
                          <div class="card-body">
                            <div class="row">
                              <div class="form-group col-md-6 col-12">
                                <label>First Name</label>
                                <input type="text" class="form-control" value="John">
                                <div class="invalid-feedback">
                                  Please fill in the first name
                                </div>
                              </div>
                              <div class="form-group col-md-6 col-12">
                                <label>Last Name</label>
                                <input type="text" class="form-control" value="Deo">
                                <div class="invalid-feedback">
                                  Please fill in the last name
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="form-group col-md-7 col-12">
                                <label>Email</label>
                                <input type="email" class="form-control" value="test@example.com">
                                <div class="invalid-feedback">
                                  Please fill in the email
                                </div>
                              </div>
                              <div class="form-group col-md-5 col-12">
                                <label>Phone</label>
                                <input type="tel" class="form-control" value="">
                              </div>
                            </div>
                            <div class="row">
                              <div class="form-group col-12">
                                <label>Bio</label>
                                <textarea
                                  class="form-control summernote-simple">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Pariatur voluptatum alias molestias minus quod dignissimos.</textarea>
                              </div>
                            </div>
                            <div class="row">
                              <div class="form-group mb-0 col-12">
                                <div class="custom-control custom-checkbox">
                                  <input type="checkbox" name="remember" class="custom-control-input" id="newsletter">
                                  <label class="custom-control-label" for="newsletter">Subscribe to newsletter</label>
                                  <div class="text-muted form-text">
                                    You will get new information about products, offers and promotions
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="card-footer text-right">
                            <button class="btn btn-primary">Save Changes</button>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
                
              </div>
            </div>
          </div>
        </section>
        <div class="settingSidebar">
          <a href="javascript:void(0)" class="settingPanelToggle"> <i class="fa fa-spin fa-cog"></i>
          </a>
          <div class="settingSidebar-body ps-container ps-theme-default">
            <div class=" fade show active">
              <div class="setting-panel-header">Setting Panel
              </div>
              <div class="p-15 border-bottom">
                <h6 class="font-medium m-b-10">Select Layout</h6>
                <div class="selectgroup layout-color w-50">
                  <label class="selectgroup-item">
                    <input type="radio" name="value" value="1" class="selectgroup-input-radio select-layout" checked>
                    <span class="selectgroup-button">Light</span>
                  </label>
                  <label class="selectgroup-item">
                    <input type="radio" name="value" value="2" class="selectgroup-input-radio select-layout">
                    <span class="selectgroup-button">Dark</span>
                  </label>
                </div>
              </div>
              <div class="p-15 border-bottom">
                <h6 class="font-medium m-b-10">Sidebar Color</h6>
                <div class="selectgroup selectgroup-pills sidebar-color">
                  <label class="selectgroup-item">
                    <input type="radio" name="icon-input" value="1" class="selectgroup-input select-sidebar">
                    <span class="selectgroup-button selectgroup-button-icon" data-toggle="tooltip"
                      data-original-title="Light Sidebar"><i class="fas fa-sun"></i></span>
                  </label>
                  <label class="selectgroup-item">
                    <input type="radio" name="icon-input" value="2" class="selectgroup-input select-sidebar" checked>
                    <span class="selectgroup-button selectgroup-button-icon" data-toggle="tooltip"
                      data-original-title="Dark Sidebar"><i class="fas fa-moon"></i></span>
                  </label>
                </div>
              </div>
              <div class="p-15 border-bottom">
                <h6 class="font-medium m-b-10">Color Theme</h6>
                <div class="theme-setting-options">
                  <ul class="choose-theme list-unstyled mb-0">
                    <li title="white" class="active">
                      <div class="white"></div>
                    </li>
                    <li title="cyan">
                      <div class="cyan"></div>
                    </li>
                    <li title="black">
                      <div class="black"></div>
                    </li>
                    <li title="purple">
                      <div class="purple"></div>
                    </li>
                    <li title="orange">
                      <div class="orange"></div>
                    </li>
                    <li title="green">
                      <div class="green"></div>
                    </li>
                    <li title="red">
                      <div class="red"></div>
                    </li>
                  </ul>
                </div>
              </div>
              <div class="p-15 border-bottom">
                <div class="theme-setting-options">
                  <label class="m-b-0">
                    <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input"
                      id="mini_sidebar_setting">
                    <span class="custom-switch-indicator"></span>
                    <span class="control-label p-l-10">Mini Sidebar</span>
                  </label>
                </div>
              </div>
              <div class="p-15 border-bottom">
                <div class="theme-setting-options">
                  <label class="m-b-0">
                    <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input"
                      id="sticky_header_setting">
                    <span class="custom-switch-indicator"></span>
                    <span class="control-label p-l-10">Sticky Header</span>
                  </label>
                </div>
              </div>
              <div class="mt-4 mb-4 p-3 align-center rt-sidebar-last-ele">
                <a href="#" class="btn btn-icon icon-left btn-primary btn-restore-theme">
                  <i class="fas fa-undo"></i> Restore Default
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
                <?php require_once(__ROOT__.'/include/app_setting.php'); ?>
            </div>
            <!-- footer links -->
            <?php require_once __ROOT__ . '/include/footer.php';?>

        </div>
    </div>

    <!-- scripts customized as one -->
    <?php require_once __ROOT__ . '/include/asset_js.php';?>

    <script src="<?php echo base_url() ?>assets/admin/js/users/users.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/bootstrap-timepicker/js/bootstrap-timepicker.min.js"></script>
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
    <script src="<?php echo base_url() ?>assets/admin/bundles/jquery-validation/dist/jquery.validate.min.js"></script>
    <!-- JS Libraies -->
    <script src="<?php echo base_url() ?>assets/admin/bundles/jquery-steps/jquery.steps.min.js"></script>
    <!-- Page Specific JS File -->
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/page/form-wizard.js"></script>
    <!-- Template JS File -->
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/scripts.js"></script>
    <!-- Custom JS File -->
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/custom.js"></script>
    <!-- custome page script for modals -->
</body>


<!-- index.html  21 Nov 2019 03:47:04 GMT -->

</html>