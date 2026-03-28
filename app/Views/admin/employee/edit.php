<!DOCTYPE html>
<html lang="en">


<!-- index.html  21 Nov 2019 03:44:50 GMT -->

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Booking - Edit Vehicle</title>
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
                            <div class="card">
                                <div class="card-header">
                                    <h4>Edit Customer or Vehicle Information</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row clearfix">
                                        <div class="card-body">
                                        <form id="wizard_with_validation" action="<?php echo base_url('vehicle/edit/'.$vehicle_info->vehicle_id) ?>" method="post" enctype="multipart/form-data">
                                        <h3>Customer Information</h3>
                                        <fieldset>
                                        <div class="form-row">
                                            <div class="form-group col-md-4">
                                                <label class="form-label">First name(<b style="color:red">*</b>)</label>
                                                <input type="text" class="form-control" name="customer_first_name" value="<?php echo set_value('customer_first_name', $vehicle_info->customer_first_name) ?>" required>
                                                <input type="hidden" class="form-control" name="customer_id" value="<?php echo set_value('customer_id', $vehicle_info->customer_id) ?>" required>
                                                <input type="hidden" class="form-control" name="vehicle_id" value="<?php echo set_value('vehicle_id', $vehicle_info->vehicle_id) ?>" required>
                                            </div>
                                            <div class="form-group col-md-4">
                                            <label class="form-label">Middle_name(<b style="color:red">*</b>)</label>
                                                <input type="text" class="form-control" name="customer_middle_name" value="<?php echo set_value('customer_middle_name', $vehicle_info->customer_middle_name) ?>" required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Last_name(<b style="color:red">*</b>)</label>
                                                <input type="text" class="form-control" name="customer_last_name" value="<?php echo set_value('customer_last_name', $vehicle_info->customer_last_name) ?>" required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Gender(<b style="color:red">*</b>)</label>
                                                <select class="form-control answer" name="customer_gender" required>
                                                    <?php if($vehicle_info->customer_gender == 'Male') { ?>
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
                                                    <?php } else { ?>
                                                        <option value="Female">Female</option>
                                                        <option value="Male">Male</option>
                                                    <?php }  ?>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Phone number(<b style="color:red">*</b>)</label>
                                                <input type="text" class="form-control" name="customer_phone" value="<?php echo set_value('customer_phone', $vehicle_info->customer_phone) ?>" required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Driving License Expired Date(<b style="color:red">*</b>)</label>
                                                <input type="date" class="form-control" name="customer_driving_expired_date" value="<?php echo set_value('customer_driving_expired_date', date('Y-m-d', strtotime($vehicle_info->customer_driving_expired_date))) ?>" required>
                                            </div>
                                        </div>

                                        </fieldset>
                                        <h3>Vehicle Information</h3>
                                        <fieldset>
                                            <div class="form-row">
                                                <div class="form-group col-md-4">
                                                    <label class="form-label">VIN (Vehicle Identification Number)(<b style="color:red">*</b>)</label>
                                                    <input type="text" class="form-control" name="vehicle_vin" value="<?php echo set_value('vehicle_vin', $vehicle_info->vehicle_vin) ?>" required>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label class="form-label">Manufactured year(<b style="color:red">*</b>)</label>
                                                    <input type="number" class="form-control" min="2000" max="2100" step="1" value="<?php echo date('Y') ?>"  name="vehicle_manufactured_year" value="<?php echo set_value('vehicle_manufactured_year', $vehicle_info->vehicle_manufactured_year) ?>" required/>
                                                    <!-- <input type="date" class="form-control" min="1980" max="<?php// echo date('Y') ?>" name="vehicle_manufactured_year" value="<?php //echo set_value('vehicle_manufactured_year', $vehicle_info->vehicle_manufactured_year) ?>" required> -->
                                                </div>
                                                <div class="form-group col-md-4">
                                                <label class="form-label">Vehicle brand(<b style="color:red">*</b>)</label>
                                                    <select class="form-control answer" name="vehicle_brand_id" required>
                                                        <?php 
                                                            if(!empty($brands)) { 
                                                                foreach ($brands as $brand) { ?>
                                                                <option value="<?php echo $brand->setting_vehicle_brand_id ?>"
                                                                    <?php echo $brand->setting_vehicle_brand_id == $vehicle_info->vehicle_brand_id  ? 'selected' : ''?>>
                                                                    <?php echo $brand->setting_vehicle_brand_name ?>
                                                                </option>
                                                                
                                                                <!-- <option value="<?php //echo $vehicle_info->vehicle_brand_id == $brand->setting_vehicle_brand_id ? 'selected' : ''?>"><?php echo $brand->setting_vehicle_brand_name ?></option>    -->
                                                            <?php } } ?>
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label class="form-label">Vehicle Engine No(<b style="color:red">*</b>)</label>
                                                    <input type="text" class="form-control" name="vehicle_engine_no" value="<?php echo set_value('vehicle_engine_no', $vehicle_info->vehicle_engine_no) ?>" required>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label class="form-label">Vehicle Plate No(<b style="color:red">*</b>)</label>
                                                    <input type="text" class="form-control" name="vehicle_plate_no" value="<?php echo set_value('vehicle_plate_no', $vehicle_info->vehicle_plate_no) ?>" required>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label class="form-label">Third party Expired Date(<b style="color:red">*</b>)</label>
                                                    <input type="date" class="form-control" name="vehicle_third_party_expred_date" value="<?php echo set_value('vehicle_third_party_expred_date', date('Y-m-d', strtotime($vehicle_info->vehicle_third_party_expred_date))) ?>" required>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label class="form-label">Insurance Expired Date(<b style="color:red">*</b>)</label>
                                                    <input type="date" class="form-control" name="vehicle_insurance_expred_date" value="<?php echo set_value('vehicle_insurance_expred_date', date('Y-m-d', strtotime($vehicle_info->vehicle_insurance_expred_date))) ?>" required>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label class="form-label">BOLO (Technical Inspection Expired Date)(<b style="color:red">*</b>)</label>
                                                    <input type="date" class="form-control" name="vehicle_bolo_expired_date" value="<?php echo set_value('vehicle_bolo_expired_date', date('Y-m-d', strtotime($vehicle_info->vehicle_bolo_expired_date))) ?>" required>
                                                </div>
                                            </div>
                                        </fieldset>
                                        </form>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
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