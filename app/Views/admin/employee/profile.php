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
                <li class="breadcrumb-item"><a href="<?php echo base_url('customers') ?>">Customers</a></li>
                <li class="breadcrumb-item active" aria-current="page">Customer Information</li>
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
                    <h4>Customer Information</h4>
                    <div class="card-header-action">
                      <button class="btn btn-warning editCustomerModal" data-toggle="tooltip" data-placement="bottom"
                      data-original-title="Edit Customer" role="button" type="button">Edit&nbsp;Customers</button>
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="py-4">
                        <p class="clearfix">
                        <span class="float-left">
                          Name
                        </span>
                        <span class="float-right text-muted">
                        <?php echo ucwords($customer_info->customer_first_name.' '.$customer_info->customer_middle_name) ?>
                        </span>
                      </p>
                      <p class="clearfix">
                      <span class="float-left">
                          Phone
                        </span>
                        <span class="float-right text-muted">
                        <?php echo ucwords($customer_info->customer_phone) ?>
                        </span>
                      </p>
                      <p class="clearfix">
                        <span class="float-left">
                          Gender
                        </span>
                        <span class="float-right text-muted">
                        <?php echo ucwords($customer_info->customer_gender) ?>
                        </span>
                      </p>
                      <p class="clearfix">
                        <span class="float-left">
                          Vehicles
                        </span>
                        <span class="float-right text-muted">
                        <?php echo ucwords($total_vehicles) ?>
                        </span>
                      </p>
                      <p class="clearfix">
                        <span class="float-left">
                          Status
                        </span>
                        <span class="float-right text-muted">
                        <?php if($customer_info->customer_status == 'active') { ?>
                            <a href="#" style="cursor:hand" class="btn btn-sm btn-success"><?php echo ucwords('Active') ?></a>
                        <?php } else { ?>
                            <a href="#" style="cursor:hand" class="btn btn-sm btn-danger"><?php echo ucwords('Suspended') ?></a>
                        <?php } ?>
                        </span>
                      </p>
                      <?php if(($customer_info->customer_status == 'suspend') && ($customer_info->customer_suspended_info)) { ?>
                        <p class="clearfix">
                        <span class="float-left">
                        Suspend Info
                        </span>
                        <span class="float-right text-muted">
                        <?php echo $customer_info->customer_suspended_info; ?>
                        </span>
                      </p>
                      <?php } ?>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12 col-md-12 col-lg-8">
                <?php foreach($vehicle_info  as $vehicle) {?>
                  
                <div class="card">
                  <div class="padding-20">
                    <div class="tab-content tab-bordered" id="myTab3Content">
                      <div class="tab-pane fade show active" id="about" role="tabpanel" aria-labelledby="home-tab2">
                        <!-- <h4>Vehicle Info</h4> -->
                        <div class="card-header">
                          <h4><?php echo $vehicle->brand ?> - <?php echo $vehicle->vehicle_plate_no ?></h4>
                          <div class="card-header-action">
                            <button class="btn btn-icon btn-warning editVehicleModal"
                              data-toggle="tooltip" data-placement="bottom"
                              data-original-title="Edit Vehicle" role="button" type="button"
                              style="color: white"
                              data-eid="<?php echo $vehicle->vehicle_id; ?>"
                              data-evin="<?php echo $vehicle->vehicle_vin; ?>"
                              data-ebrand="<?php echo $vehicle->vehicle_brand_id; ?>"
                              data-eplate="<?php echo $vehicle->vehicle_plate_no; ?>"
                              data-eengine="<?php echo $vehicle->vehicle_engine_no; ?>"
                              data-ethird="<?php echo date('Y-m-d', strtotime($vehicle->vehicle_third_party_expred_date)); ?>"
                              data-einsurance="<?php echo date('Y-m-d', strtotime($vehicle->vehicle_insurance_expred_date)); ?>"
                              data-ebolo="<?php echo date('Y-m-d', strtotime($vehicle->vehicle_bolo_expired_date)); ?>"
                              data-emanufacture="<?php echo $vehicle->vehicle_manufactured_year; ?>"
                              >
                              Edit Vehicle</button>
                            <a href="<?php echo base_url('vehicle_history/').$vehicle->vehicle_id ?>" class="btn btn-primary">
                            Vehicle History
                            </a>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-md-4 col-6 b-r">
                            <strong>Vehcile Brand</strong>
                            <br>
                            <p class="text-muted"><?php echo $vehicle->brand ?></p>
                          </div>
                          <div class="col-md-4 col-6 b-r">
                            <strong>Vehicle Plate Number</strong>
                            <br>
                            <p class="text-muted">
                              <?php echo $vehicle->vehicle_plate_no ?>
                            </p>
                          </div>
                          <div class="col-md-4 col-6 b-r">
                            <strong>VIN</strong>
                            <br>
                            <p class="text-muted"><?php echo $vehicle->vehicle_vin ?></p>
                          </div>
                          <div class="col-md-4 col-6 b-r">
                            <strong>Manufactured Year</strong>
                            <br>
                            <p class="text-muted"><?php echo $vehicle->vehicle_manufactured_year ?></p>
                          </div>
                          <div class="col-md-4 col-6 b-r">
                            <strong>Vehcile Engine Number</strong>
                            <br>
                            <p class="text-muted"><?php echo $vehicle->vehicle_engine_no ?></p>
                          </div>
                          <div class="col-md-4 col-6 b-r">
                            <strong>Vehicle Registered Date</strong>
                            <br>
                            <p class="text-muted">
                              <?php echo date('d-m-Y H:i', strtotime($vehicle->vehicle_registered_date)); ?>
                            </p>
                          </div>
                        </div>
                       
                        
                      </div>
                     
                    </div>
                  </div>
                </div>
                <?php } ?>
                
              </div>
              
            </div>
          </div>
        </section>
        <div class="modal fade" id="editCustomerModal" tabindex="-1" role="dialog"
              aria-labelledby="exampleModalLabel" aria-hidden="true">
              <div class="modal-dialog  modal-lg" role="document">
                  <div class="modal-content">
                      <form action="<?php echo base_url('view_vehicle/'.$customer_info->customer_id) ?>" method="POST">

                          <div class="modal-header">
                              <h5 class="modal-title danger" id="exampleModalLabel">Edit Customer</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                              </button>
                          </div>
                          <div class="modal-body">
                            <div class="form-row">
                            <div class="form-group col-md-4">
                                  <label class="form-label">First name(<b style="color:red">*</b>)</label>
                                  <input type="text" class="form-control" name="customer_first_name" value="<?php echo set_value('customer_first_name', $customer_info->customer_first_name) ?>" required>
                                  <input type="hidden" class="form-control" name="customer_id" value="<?php echo $customer_info->customer_id ?>" required>
                              </div>
                              <div class="form-group col-md-4">
                              <label class="form-label">Middle_name(<b style="color:red">*</b>)</label>
                                  <input type="text" class="form-control" name="customer_middle_name" value="<?php echo set_value('customer_middle_name', $customer_info->customer_middle_name) ?>" required>
                              </div>
                              <div class="form-group col-md-4">
                                  <label class="form-label">Last_name(<b style="color:red">*</b>)</label>
                                  <input type="text" class="form-control" name="customer_last_name" value="<?php echo set_value('customer_last_name', $customer_info->customer_last_name) ?>" required>
                              </div>
                              <div class="form-group col-md-4">
                                  <label class="form-label">Gender(<b style="color:red">*</b>)</label>
                                  
                                  <select class="form-control answer" name="customer_gender" required>
                                      <?php if(strtolower($customer_info->customer_gender) == 'male') { ?>   
                                      <option value="Male">Male</option>
                                      <option value="Female">Female</option>
                                      <?php } else if(strtolower($customer_info->customer_gender) == 'male') { ?>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                      <?php } else { ?>
                                        <option value="">Select Gender</option>   
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                      <?php } ?>
                                  </select>
                              </div>
                              <div class="form-group col-md-4">
                                  <label class="form-label">Phone number(<b style="color:red">*</b>)</label>
                                  <input type="text" class="form-control" name="customer_phone" value="<?php echo set_value('customer_phone', $customer_info->customer_phone) ?>" required>
                              </div>
                              <div class="form-group col-md-4">
                                  <label class="form-label">Driving License Expired Date(<b style="color:red">*</b>)</label>
                                  <input type="date" class="form-control" name="customer_driving_expired_date" value="<?php echo set_value('customer_driving_expired_date', date('Y-m-d', strtotime($customer_info->customer_driving_expired_date))) ?>" required>
                              </div>


                          </div>
                          <div class="modal-footer bg-whitesmoke br">
                              <button type="submit" class="btn btn-primary" name="edit_customer">Edit
                                  Customer</button>
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                      </form>
                  </div>
              </div>
          </div>
          </div>
          <div class="modal fade" id="editVehicleModal" tabindex="-1" role="dialog"
              aria-labelledby="exampleModalLabel" aria-hidden="true">
              <div class="modal-dialog  modal-lg" role="document">
                  <div class="modal-content">
                      <?php $form_url = base_url("view_vehicle/")."<span id='urlId'></span>"; ?> 
                      <form action="<?php $form_url ?>" method="POST">
                          <div class="modal-header">
                              <h5 class="modal-title danger" id="exampleModalLabel">Edit Vehicle</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                              </button>
                          </div>
                          <div class="modal-body">
                            <div class="form-row">
                            <div class="form-group col-md-4">
                                  <label class="form-label">VIN (Vehicle Identification Number)(<b style="color:red">*</b>)</label>
                                  <input type="text" class="form-control" id="vehicleVin" name="vehicle_vin" value="" required>
                                  <input type="hidden" class="form-control" id="vehicleId" name="vehicle_id" value="" required>
                              </div>
                              <div class="form-group col-md-4">
                                  <label class="form-label">Manufactured year(<b style="color:red">*</b>)</label>
                                  <input type="number" class="form-control" id="vehicleManufactureYear" min="2000" max="2100" step="1" value="<?php echo date('Y') ?>"  name="vehicle_manufactured_year" value="" required/>
                                  <!-- <input type="date" class="form-control" name="vehicle_manufactured_year" value="<?php //echo set_value('vehicle_manufactured_year') ?>" required> -->
                              </div>
                              <div class="form-group col-md-4">
                              <label class="form-label">Vehicle brand(<b style="color:red">*</b>)</label>
                                  <select class="form-control answer" name="vehicle_brand_id" id="vehicleBrand" required>
                                      <!-- <option value="">Select Vehicle brand</option>    -->
                                      <?php 
                                          if(!empty($brands)) { 
                                              foreach ($brands as $brand) { ?>
                                              <option value="<?php echo $brand->setting_vehicle_brand_id ?>"><?php echo $brand->setting_vehicle_brand_name ?></option>   
                                          <?php } } ?>
                                  </select>
                              </div>
                              <div class="form-group col-md-4">
                                  <label class="form-label">Vehicle Engine No(<b style="color:red">*</b>)</label>
                                  <input type="text" class="form-control" id="vehicleEngine" name="vehicle_engine_no" value="<?php echo set_value('vehicle_engine_no') ?>" required>
                              </div>
                              <div class="form-group col-md-4">
                                  <label class="form-label">Vehicle Plate No(<b style="color:red">*</b>)</label>
                                  <input type="text" class="form-control" id="vehiclePlate" name="vehicle_plate_no" value="<?php echo set_value('vehicle_plate_no') ?>" required>
                              </div>
                              <div class="form-group col-md-4">
                                  <label class="form-label">Third party Expired Date(<b style="color:red">*</b>)</label>
                                  <input type="date" class="form-control" id="vehicleThird" name="vehicle_third_party_expred_date" value="<?php echo set_value('vehicle_third_party_expred_date') ?>" required>
                              </div>
                              <div class="form-group col-md-4">
                                  <label class="form-label">Insurance Expired Date(<b style="color:red">*</b>)</label>
                                  <input type="date" class="form-control" id="vehicleInsurance" name="vehicle_insurance_expred_date" value="<?php echo set_value('vehicle_insurance_expred_date') ?>" required>
                              </div>
                              <div class="form-group col-md-4">
                                  <label class="form-label">BOLO (Technical Inspection Date)(<b style="color:red">*</b>)</label>
                                  <input type="date" class="form-control" id="vehicleBolo" name="vehicle_bolo_expired_date" value="<?php echo set_value('vehicle_bolo_date') ?>" required>
                              </div>
                          </div>
                          <div class="modal-footer bg-whitesmoke br">
                              <button type="submit" class="btn btn-primary" name="edit_vehicle">Edit
                                  Vehicle</button>
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                      </form>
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

    <script src="<?php echo base_url() ?>assets/admin/js/customers/customers.js"></script>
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