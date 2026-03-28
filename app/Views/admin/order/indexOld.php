<!DOCTYPE html>
<html lang="en">


<!-- index.html  21 Nov 2019 03:44:50 GMT -->

<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Booking - Brand</title>
  <?php define('__ROOT__', dirname(dirname(__FILE__))); ?>
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/select2/dist/css/select2.min.css">
  <?php require_once __ROOT__ . '/include/asset_link.php'; ?>
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/prism/prism.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/datatables/datatables.min.css">
  <link rel="stylesheet"
    href="<?php echo base_url() ?>assets/admin/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet"
    href="<?php echo base_url() ?>assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.css">
  <!-- <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/bootstrap-timepicker/css/bootstrap-timepicker.min.css"> -->
</head>


<body class="light light-sidebar theme-white sidebar-mini">
  <div class="loader"></div>
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <div class="navbar-bg"></div>

      <!-- page header -->
      <?php require_once(__ROOT__ . '/include/header.php'); ?>

      <?php require_once(__ROOT__ . '/include/left_menu.php'); ?>
      <div class="main-content">
      <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4">
                <div class="card">
                  <div class="body">
                    <div id="plist" class="people-list">
                      <div class="chat-search">
                        <input type="text" class="form-control" placeholder="Search..." />
                      </div>
                      <div class="m-b-20">
                        <div id="chat-scroll">
                          <ul class="chat-list list-unstyled m-b-0">
                          <?php foreach($all_orders as $order) { ?>
                            <?php 
                              $technician_name = (!empty($order['technician_name'])) ? $order['technician_name'] : '-';
                              if($order['order_status'] == 'pending') {
                                $class_name = 'bg-warning';
                                $progress_name = 'Not Assigned';
                              } else if ($order['order_status'] == 'active') {
                                $class_name = 'bg_success';
                                $progress_name = 'On Progress';
                              } else if($order['order_status'] == 'completed') {
                                $class_name = 'bg_info';
                                $progress_name = 'Completed';
                              } else if($order['order_status'] == 'on_payment') {
                                $class_name = 'bg_info';
                                $progress_name = 'On Payment';
                              } else if($order['order_status'] == 'delayed') {
                                $class_name = 'bg_danger';
                                $progress_name = 'Delayed';
                              }

                              
                            ?>
                            <div class="progress" data-height="15" style="height: 15px;">
                              <div class="progress-bar <?php echo $class_name; ?>" data-width="100%" value="Warning" style="width: 50%;">
                              <b><?php echo ucwords($progress_name) ?> - <?php echo ucwords($order['vehicle_vin']); ?> - <?php echo date('d-m-Y | H:i', strtotime($order['order_repair_date'])); ?></b></div>
                            </div>
                            <li class="clearfix ">
                              <div class="about">
                                <div class="name">
                                <b><i class="fa fa-sort-numeric-down" style="color:#FFA116"></i>&nbsp;<?php echo $order['order_id']; ?>
                                <i class="fa fa-car" style="color:#FFA116"></i>&nbsp;
                                <?php echo ucwords($order['setting_vehicle_brand_name']).'('.$order['vehicle_plate_no'].')'?> 
                                <i class="fa fa-user" style="color:#FFA116"></i>&nbsp;<?php echo ucwords($order['customer_name']); ?>
                                <i class="fas fa-money-bill" style="color:#FFA116"></i> <?php echo number_format($order['order_amount'],2); ?> ETB
                                <i class="far fa-clock" style="color:#FFA116"></i> <?php echo $order['order_duration']; ?>
                                <!-- <i class="fa fa-car" style="color:#FFA116"></i> <?php echo ucwords($order['vehicle_vin']); ?>  -->
                                <!-- <i class="fa fa-cogs" style="color:#FFA116"></i>&nbsp;<?php echo ucwords($order['order_services_name']); ?>  -->
                                <i class="fa fa-wrench" style="color:#FFA116"></i>&nbsp;<?php echo $technician_name; ?>
                                </div>
                                <div class="status">
                                  <!-- <i class="material-icons offline">fiber_manual_recordfiber_manual_record</i> -->
                                  <i class="fa fa-cogs" style="color:#FFA116"></i>&nbsp;<?php echo ucwords($order['order_services_name']); ?> </b></div>
                              </div>
                            </li>
                            <?php } ?>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8">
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
                <div class="card author-box">
                  <div class="card author-box">
                    <div class="card-header">
                      <h4>Todays Order</h4>
                    </div>
                    <div class="padding-0">
                      <div class="tab-content tab-bordered" id="myTab3Content">
                      <form action="<?php echo base_url('orders') ?>" method="POST" class="needs-validation">
                          <div class="card-body">
                            <div class="row">
                              <div class="form-group col-md-6 col-12">
                                <label>VIN</label>
                                <!-- <input type="text" class="form-control" value="MBHCZF63500312322"> -->
                                <select class="form-control select2" id="vehicle-parent" name="vin"
                                  onchange="getVin(this);"></select>
                                <input type="hidden" id="customerId" name="customer_id" value="" readonly>
                                <div class="invalid-feedback">
                                  Please fill in the VIN
                                </div>
                              </div>
                              <div class="form-group col-md-3 col-12">
                                <label>Customer Name</label>
                                <input type="text" class="form-control vin_info" name="customer_name" id="customerName" value=""
                                  placeholder="Customer name" readonly>
                                <div class="invalid-feedback">
                                  Please fill in the last name
                                </div>
                              </div>
                              <div class="form-group col-md-3 col-12">
                                <label>Customer Phone</label>
                                <input type="text" class="form-control vin_info" name="customer_phone" id="customerPhone" value=""
                                  placeholder="Customer phone" readonly>
                                <div class="invalid-feedback">
                                  Please fill in the last name
                                </div>
                              </div>
                              <div class="form-group col-md-3 col-12">
                                <label>Vehicle Brand</label>
                                <select class="form-control vin_info" id="vehicleBrand" name="vehicle_brand" value=""
                                  readonly>
                                  <option value="">Select Vehicle Brand</option>
                                  <?php foreach ($vehicle_brands as $vehicle_brand) { ?>
                                    <option value="<?php echo $vehicle_brand->setting_vehicle_brand_id; ?>">
                                      <?php echo ucwords($vehicle_brand->setting_vehicle_brand_name); ?>
                                    </option>
                                  <?php } ?>
                                </select>
                                <div class="invalid-feedback">
                                  Please fill in the last name
                                </div>
                              </div>
                              <div class="form-group col-md-3 col-12">
                                <label>Engined Number</label>
                                <input type="text" class="form-control vin_info" name="engine_number" id="engineNumber" value=""
                                  placeholder="Engine Number" readonly>
                                <div class="invalid-feedback">
                                  Please fill in the last name
                                </div>
                              </div>
                              <div class="form-group col-md-3 col-12">
                                <label>Plate Number</label>
                                <input type="text" class="form-control vin_info" name="plate_number" id="plateNumber" value=""
                                  placeholder="Plate No" readonly>
                                <div class="invalid-feedback">
                                  Please fill in the last name
                                </div>
                              </div>
                              <div class="form-group col-md-3 col-12">
                                <label>Manufactured Year</label>
                                <input type="date" class="form-control vin_info" id="manufacturedYears" name="manufacture_year"
                                  value="" placeholder="Manufactured Year" readonly>
                                <div class="invalid-feedback">
                                  Please fill in the last name
                                </div>
                              </div>
                              <!-- <hr> -->
                              <div class="form-group col-md-6 col-12">
                                <label>Service</label>
                                <select class="form-control select2" name="order_services[]" onchange="timePrice()" id="servicesSelected" multiple="" style="width:100%" value=""  multiple="" required>
                                <!-- <select class="form-control vin_info" id="vehicleStatus" name="order_vehicle_status" value="" required> -->
                                  <!-- <option value="">Select Service</option> -->
                                  <?php foreach ($vehicle_services as $vehicle_service) { ?>
                                      <optgroup label="<?php echo ucwords($vehicle_service->setting_service_name); ?>">
                                        <option value="<?php echo $vehicle_service->setting_service_id; ?>H" id="H<?php echo $vehicle_service->setting_service_id; ?>H">
                                          <?php echo ucwords($vehicle_service->setting_service_name).' - High Maintenance'; ?>
                                        </option>
                                        <option value="<?php echo $vehicle_service->setting_service_id; ?>M" id="<?php echo $vehicle_service->setting_service_id; ?>M">
                                          <?php echo ucwords($vehicle_service->setting_service_name).' - Medium Maintenance'; ?>
                                        </option>
                                        <option value="<?php echo $vehicle_service->setting_service_id; ?>S" id="<?php echo $vehicle_service->setting_service_id; ?>S">
                                          <?php echo ucwords($vehicle_service->setting_service_name).' - Small Maintenance';; ?>
                                        </option>
                                        <!-- <hr> -->
                                      </optgroup>
                                    <?php } ?>
                                </select>
                                <div class="invalid-feedback">
                                  Please fill in the last name
                                </div>
                              </div>
                              <div class="form-group col-md-3 col-12">
                                <label>Vehicle Status</label>
                                <select class="form-control select2 vin_info" id="vehicleStatus" name="order_vehicle_status" value="" required>
                                  <!-- <option value="">Select Vehicle Status</option> -->
                                  <option value=""></option>
                                  <?php foreach ($vehicle_status as $status) { ?>
                                    <option value="<?php echo $status->setting_vehicle_status_id; ?>">
                                      <?php echo ucwords($status->setting_vehicle_status); ?>
                                    </option>
                                  <?php } ?>
                                </select>
                                <div class="invalid-feedback">
                                  Please fill in the last name
                                </div>
                              </div>
                              <div class="form-group col-md-3 col-12">
                                <label>Vehicle KM</label>
                                <input type="number" class="form-control" value="" name="order_vehicle_kilometer" placeholder="Vehicle kilometer">
                              </div>
                              <div class="form-group col-md-3 col-12">
                                <label>2nd shift alignment</label>
                                <select class="form-control vin_info select2" id="vehicleSecond" name="order_vehicle_second_r_shift_alignment" value="" required>
                                  <!-- <option value="">Select 2nd shift alignment</option> -->
                                  <option value=""></option>
                                  <?php foreach ($vehicle_second_shifts as $vehicle_second_shift) { ?>
                                    <option value="<?php echo $vehicle_second_shift->settings_second_r_alignment_id; ?>">
                                      <?php echo ucwords($vehicle_second_shift->settings_second_r_alignment); ?>
                                    </option>
                                  <?php } ?>
                                </select>
                                <div class="invalid-feedback">
                                  Please fill in the last name
                                </div>
                              </div>
                              <div class="form-group col-md-3 col-12">
                                <label>4th shift alignment</label>
                                <select class="form-control vin_info select2" placeholder="some message"id="vehicleFourth" name="order_vehicle_fourth_r_shift_alignment" value="" required>
                                  <option value=""></option>
                                  <!-- <option value="">Select 4th shift alignment</option> -->
                                  <?php foreach ($vehicle_fourth_shifts as $vehicle_fourth_shift) { ?>
                                    <option value="<?php echo $vehicle_fourth_shift->settings_fourth_r_alignment_id; ?>">
                                      <?php echo ucwords($vehicle_fourth_shift->settings_fourth_r_alignment); ?>
                                    </option>
                                  <?php } ?>
                                </select>
                                <div class="invalid-feedback">
                                  Please fill in the last name
                                </div>
                              </div>
                              
                              <div class="form-group col-md-6 col-12">
                                <label>Note</label>
                                <input type="text" class="form-control" name="order_vehicle_note" placeholder="vehicle description or note"
                                  value="">
                              </div>

                              <div class="form-group col-md-3 col-12" hidden>
                                <label>Estimated Time</label>
                                <input type="text" class="form-control" id="estimatedTime" name="order_duration" placeholder="time" value="">
                              </div>
                              <div class="form-group col-md-3 col-12" hidden>
                                <label>Price</label>
                                <input type="text" class="form-control" id="estimatedPrice" name="order_amount" placeholder="Price"value="">
                              </div>                              
                              <div class="form-group col-md-3 col-12" hidden>
                                <label>Services</label>
                                <input type="text" class="form-control" id="orderServices" name="order_services[]" placeholder="service"value="">
                              </div>
                              <div class="form-group col-md-3 col-12" hidden>
                                <label>Store Materials</label>
                                <input type="text" class="form-control" id="orderMaterials" name="order_materials[]" placeholder="materials"value="">
                              </div>
                            </div>
                            </hr>
                            <!-- <div class="row">
                              
                            </div> -->
                            <div class="row">
                              <div class="form-group mb-0 col-8">
                                <div class="custom-control custom-checkbox">
                                  <input type="checkbox" name="remember" class="custom-control-input" id="newsletter">
                                  <!-- <label class="custom-control-label" for="newsletter">Agree the Price</label> -->
                                  <div class="text-muted form-text">
                                    <h6 id="estimationInfo">Estimating . . .</h6>
                                  </div>
                                </div>
                              </div>
                              <div class="form-group mb-0 col-4">
                                <!-- <div class="card-footer text-right">
                                  <button class="btn btn-primary">Make an order</button>
                                </div> -->
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="new_order" value="">Create order</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                              </div>
                            </div>
                          </div>

                        </form>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
        </section>
        <section class="section">
          <div class="section-body">
            <div class="row mt-sm-4">
              <div class="col-12 col-md-12 col-lg-4 content">
                <div class="card author-box">
                  <div class="card-header">
                    <h4>Todays Order</h4>
                  </div>
                  <div class="card-body">
                  <?php foreach($all_orders as $order) { ?>
                    <?php 
                      $technician_name = (!empty($order['technician_name'])) ? $order['technician_name'] : '-';
                      if($order['order_status'] == 'pending') {
                        $class_name = 'bg-warning';
                        $progress_name = 'Not Assigned';
                      } else if ($order['order_status'] == 'active') {
                        $class_name = 'bg_success';
                        $progress_name = 'On Progress';
                      } else if($order['order_status'] == 'completed') {
                        $class_name = 'bg_info';
                        $progress_name = 'Completed';
                      } else if($order['order_status'] == 'on_payment') {
                        $class_name = 'bg_info';
                        $progress_name = 'On Payment';
                      } else if($order['order_status'] == 'delayed') {
                        $class_name = 'bg_danger';
                        $progress_name = 'Delayed';
                      }

                      
                      // print_r($progress_name);
                    ?>
                    <div class="card ">
                      <div class="progress" data-height="15" style="height: 15px;">
                        <div class="progress-bar <?php echo $class_name; ?>" data-width="100%" value="Warning" style="width: 50%;">
                          <b><?php echo ucwords($progress_name) ?> - <?php echo ucwords($order['vehicle_vin']); ?> - <?php echo date('d-m-Y | H:i', strtotime($order['order_repair_date'])); ?></b></div>
                      </div>
                      <div class="card-header">
                        <h4><i class="fa fa-sort-numeric-down" style="color:#FFA116"></i>&nbsp;<?php echo $order['order_id']; ?></h4>
                        <div class="card-header-action">
                          <div class="btn-group">
                            <a href="#" class="btn btn-info">View</a>
                            <a href="#" class="btn btn-warning">Edit</a>
                            <a href="#" class="btn btn-success">Complete</a>
                            <a href="#" class="btn btn-danger">Cancel</a>
                          </div>
                        </div>
                      </div>
                      <div class="card-header">
                        <span> <b>
                          <!-- <i class="fa fa-sort-numeric-down" style="color:#FFA116"></i>&nbsp;<?php echo $order['order_id']; ?> -->
                          <i class="fa fa-car" style="color:#FFA116"></i>&nbsp;<b><?php echo ucwords($order['setting_vehicle_brand_name']).'('.$order['vehicle_plate_no'].')'?></b>
                          <i class="fa fa-user" style="color:#FFA116"></i>&nbsp;<?php echo ucwords($order['customer_name']); ?>
                          <i class="fas fa-money-bill" style="color:#FFA116"></i> <?php echo number_format($order['order_amount'],2); ?> ETB
                          <i class="far fa-clock" style="color:#FFA116"></i> <?php echo $order['order_duration']; ?>
                          <i class="fa fa-wrench" style="color:#FFA116"></i>&nbsp;<?php echo $technician_name; ?>
                          <!-- <i class="fa fa-car" style="color:#FFA116"></i> <?php echo ucwords($order['vehicle_vin']); ?> -->
                          <i class="fa fa-cogs" style="color:#FFA116"></i>&nbsp;<?php echo ucwords($order['order_services_name']); ?>
                          <!-- <i class="far fa-calendar-check" style="color:#FFA116"></i>&nbsp; -->
                        </b>
                          <a href="#" class="stretched-link"></a>
                        </span>
                        <div class="card-header-action">
                        </div>
                      </div>
                    </div>
                    <?php } ?>
                  </div>
                  
                </div>

              </div>
              <div class="col-12 col-md-12 col-lg-8 nav flex-column">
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
                <div class="card author-box">
                  <div class="card author-box">
                    <div class="card-header">
                      <h4>Todays Order</h4>
                    </div>
                    <div class="padding-0">
                      <div class="tab-content tab-bordered" id="myTab3Content">
                      <form action="<?php echo base_url('orders') ?>" method="POST" class="needs-validation">
                          <div class="card-body">
                            <div class="row">
                              <div class="form-group col-md-6 col-12">
                                <label>VIN</label>
                                <!-- <input type="text" class="form-control" value="MBHCZF63500312322"> -->
                                <select class="form-control select2" id="vehicle-parent" name="vin"
                                  onchange="getVin(this);"></select>
                                <input type="hidden" id="customerId" name="customer_id" value="" readonly>
                                <div class="invalid-feedback">
                                  Please fill in the VIN
                                </div>
                              </div>
                              <div class="form-group col-md-3 col-12">
                                <label>Customer Name</label>
                                <input type="text" class="form-control vin_info" name="customer_name" id="customerName" value=""
                                  placeholder="Customer name" readonly>
                                <div class="invalid-feedback">
                                  Please fill in the last name
                                </div>
                              </div>
                              <div class="form-group col-md-3 col-12">
                                <label>Customer Phone</label>
                                <input type="text" class="form-control vin_info" name="customer_phone" id="customerPhone" value=""
                                  placeholder="Customer phone" readonly>
                                <div class="invalid-feedback">
                                  Please fill in the last name
                                </div>
                              </div>
                              <div class="form-group col-md-3 col-12">
                                <label>Vehicle Brand</label>
                                <select class="form-control vin_info" id="vehicleBrand" name="vehicle_brand" value=""
                                  readonly>
                                  <option value="">Select Vehicle Brand</option>
                                  <?php foreach ($vehicle_brands as $vehicle_brand) { ?>
                                    <option value="<?php echo $vehicle_brand->setting_vehicle_brand_id; ?>">
                                      <?php echo ucwords($vehicle_brand->setting_vehicle_brand_name); ?>
                                    </option>
                                  <?php } ?>
                                </select>
                                <div class="invalid-feedback">
                                  Please fill in the last name
                                </div>
                              </div>
                              <div class="form-group col-md-3 col-12">
                                <label>Engined Number</label>
                                <input type="text" class="form-control vin_info" name="engine_number" id="engineNumber" value=""
                                  placeholder="Engine Number" readonly>
                                <div class="invalid-feedback">
                                  Please fill in the last name
                                </div>
                              </div>
                              <div class="form-group col-md-3 col-12">
                                <label>Plate Number</label>
                                <input type="text" class="form-control vin_info" name="plate_number" id="plateNumber" value=""
                                  placeholder="Plate No" readonly>
                                <div class="invalid-feedback">
                                  Please fill in the last name
                                </div>
                              </div>
                              <div class="form-group col-md-3 col-12">
                                <label>Manufactured Year</label>
                                <input type="date" class="form-control vin_info" id="manufacturedYears" name="manufacture_year"
                                  value="" placeholder="Manufactured Year" readonly>
                                <div class="invalid-feedback">
                                  Please fill in the last name
                                </div>
                              </div>
                              <!-- <hr> -->
                              <div class="form-group col-md-6 col-12">
                                <label>Service</label>
                                <select class="form-control select2" name="order_services[]" onchange="timePrice()" id="servicesSelected" multiple="" style="width:100%" value=""  multiple="" required>
                                <!-- <select class="form-control vin_info" id="vehicleStatus" name="order_vehicle_status" value="" required> -->
                                  <!-- <option value="">Select Service</option> -->
                                  <?php foreach ($vehicle_services as $vehicle_service) { ?>
                                      <optgroup label="<?php echo ucwords($vehicle_service->setting_service_name); ?>">
                                        <option value="<?php echo $vehicle_service->setting_service_id; ?>H" id="H<?php echo $vehicle_service->setting_service_id; ?>H">
                                          <?php echo ucwords($vehicle_service->setting_service_name).' - High Maintenance'; ?>
                                        </option>
                                        <option value="<?php echo $vehicle_service->setting_service_id; ?>M" id="<?php echo $vehicle_service->setting_service_id; ?>M">
                                          <?php echo ucwords($vehicle_service->setting_service_name).' - Medium Maintenance'; ?>
                                        </option>
                                        <option value="<?php echo $vehicle_service->setting_service_id; ?>S" id="<?php echo $vehicle_service->setting_service_id; ?>S">
                                          <?php echo ucwords($vehicle_service->setting_service_name).' - Small Maintenance';; ?>
                                        </option>
                                        <!-- <hr> -->
                                      </optgroup>
                                    <?php } ?>
                                </select>
                                <div class="invalid-feedback">
                                  Please fill in the last name
                                </div>
                              </div>
                              <div class="form-group col-md-3 col-12">
                                <label>Vehicle Status</label>
                                <select class="form-control select2 vin_info" id="vehicleStatus" name="order_vehicle_status" value="" required>
                                  <!-- <option value="">Select Vehicle Status</option> -->
                                  <option value=""></option>
                                  <?php foreach ($vehicle_status as $status) { ?>
                                    <option value="<?php echo $status->setting_vehicle_status_id; ?>">
                                      <?php echo ucwords($status->setting_vehicle_status); ?>
                                    </option>
                                  <?php } ?>
                                </select>
                                <div class="invalid-feedback">
                                  Please fill in the last name
                                </div>
                              </div>
                              <div class="form-group col-md-3 col-12">
                                <label>Vehicle KM</label>
                                <input type="number" class="form-control" value="" name="order_vehicle_kilometer" placeholder="Vehicle kilometer">
                              </div>
                              <div class="form-group col-md-3 col-12">
                                <label>2nd shift alignment</label>
                                <select class="form-control vin_info select2" id="vehicleSecond" name="order_vehicle_second_r_shift_alignment" value="" required>
                                  <!-- <option value="">Select 2nd shift alignment</option> -->
                                  <option value=""></option>
                                  <?php foreach ($vehicle_second_shifts as $vehicle_second_shift) { ?>
                                    <option value="<?php echo $vehicle_second_shift->settings_second_r_alignment_id; ?>">
                                      <?php echo ucwords($vehicle_second_shift->settings_second_r_alignment); ?>
                                    </option>
                                  <?php } ?>
                                </select>
                                <div class="invalid-feedback">
                                  Please fill in the last name
                                </div>
                              </div>
                              <div class="form-group col-md-3 col-12">
                                <label>4th shift alignment</label>
                                <select class="form-control vin_info select2" placeholder="some message"id="vehicleFourth" name="order_vehicle_fourth_r_shift_alignment" value="" required>
                                  <option value=""></option>
                                  <!-- <option value="">Select 4th shift alignment</option> -->
                                  <?php foreach ($vehicle_fourth_shifts as $vehicle_fourth_shift) { ?>
                                    <option value="<?php echo $vehicle_fourth_shift->settings_fourth_r_alignment_id; ?>">
                                      <?php echo ucwords($vehicle_fourth_shift->settings_fourth_r_alignment); ?>
                                    </option>
                                  <?php } ?>
                                </select>
                                <div class="invalid-feedback">
                                  Please fill in the last name
                                </div>
                              </div>
                              
                              <div class="form-group col-md-6 col-12">
                                <label>Note</label>
                                <input type="text" class="form-control" name="order_vehicle_note" placeholder="vehicle description or note"
                                  value="">
                              </div>

                              <div class="form-group col-md-3 col-12" hidden>
                                <label>Estimated Time</label>
                                <input type="text" class="form-control" id="estimatedTime" name="order_duration" placeholder="time" value="">
                              </div>
                              <div class="form-group col-md-3 col-12" hidden>
                                <label>Price</label>
                                <input type="text" class="form-control" id="estimatedPrice" name="order_amount" placeholder="Price"value="">
                              </div>                              
                              <div class="form-group col-md-3 col-12" hidden>
                                <label>Services</label>
                                <input type="text" class="form-control" id="orderServices" name="order_services[]" placeholder="service"value="">
                              </div>
                              <div class="form-group col-md-3 col-12" hidden>
                                <label>Store Materials</label>
                                <input type="text" class="form-control" id="orderMaterials" name="order_materials[]" placeholder="materials"value="">
                              </div>
                            </div>
                            </hr>
                            <!-- <div class="row">
                              
                            </div> -->
                            <div class="row">
                              <div class="form-group mb-0 col-8">
                                <div class="custom-control custom-checkbox">
                                  <input type="checkbox" name="remember" class="custom-control-input" id="newsletter">
                                  <!-- <label class="custom-control-label" for="newsletter">Agree the Price</label> -->
                                  <div class="text-muted form-text">
                                    <h6 id="estimationInfo">Estimating . . .</h6>
                                  </div>
                                </div>
                              </div>
                              <div class="form-group mb-0 col-4">
                                <!-- <div class="card-footer text-right">
                                  <button class="btn btn-primary">Make an order</button>
                                </div> -->
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="new_order" value="">Create order</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                              </div>
                            </div>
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
      </div>
      <!-- footer links -->
      <?php require_once(__ROOT__ . '/include/footer.php'); ?>

    </div>
  </div>

  <!-- scripts customized as one -->
  <?php require_once(__ROOT__ . '/include/asset_js.php'); ?>
  <script src="<?php echo base_url() ?>assets/admin/js/orders/orders.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/bundles/datatables/datatables.min.js"></script>
  <script
    src="<?php echo base_url() ?>assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/bundles/jquery-ui/jquery-ui.min.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/bundles/js/page/datatables.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/bundles/prism/prism.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/bundles/bootstrap-timepicker/js/bootstrap-timepicker.min.js">
  </script>
  <script src="<?php echo base_url() ?>assets/admin/js/phone.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/bundles/sweetalert/sweetalert.min.js"></script>
  <!-- Page Specific JS File -->
  <script src="<?php echo base_url() ?>assets/admin/bundles/select2/dist/js/select2.full.min.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/bundles/js/page/sweetalert.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/bundles/js/page/chat.js"></script>

  <!-- custom JS File -->
  <script>
    window.agentURLInJSON = '<?php echo base_url('orders/json'); ?>';
  </script>
  <script src="<?php echo base_url() ?>assets/admin/bundles/js/custom.js"></script>
  <script type="text/javascript">
    function getVin(sel) {
      //set loader

      $("#customerId").val('0');

      if (sel.value > 0) {

        $.ajax({
          type: "get",
          url: '<?php echo base_url('orders/vehicle_info') ?>',
          data: { id: sel.value },
          success: function (response) {
            response = JSON.parse(response);
            $("#customerId").val(response.result.vehicle_id);
            // $("#vehicleBrand").val(response.result.brand);
            $("#vehicleBrand").val(response.result.vehicle_brand_id).change();
            // vehicle_brand selected
            $("#customerName").val(response.result.customer_name);
            $("#customerPhone").val(response.result.customer_phone);
            $("#engineNumber").val(response.result.vehicle_engine_no);
            $("#plateNumber").val(response.result.vehicle_plate_no);
            $("#manufacturedYears").val(response.result.vehicle_manufactured_year);
            console.log(response);
            console.log(response.result.sent_data);
            // $('#rec').text(response);
          },
          error: function () {
            $('.alert').html('Error occured. Please try again.');
          }
        });


      } else {
        $("#customerFound").val('0');
        $(".vin_info").attr("readonly", false);
      }
    }

    function timePrice() {
      var selectedS = $('select#servicesSelected').val();
      // console.log(selectedS);

      $.ajax({
          type: "post",
          url: '<?php echo base_url('orders/estimationAPI') ?>',
          data: { id: selectedS },
          success: function (response) {
            console.log(response);
            response = JSON.parse(response);
            $("#estimatedPrice").val(response.result.estimated_price);
            $("#estimatedTime").val(response.result.estimated_time);
            $("#orderServices").val(response.result.services);
            $("#orderMaterials").val(response.result.materials);
            var amount = response.result.estimated_price.toFixed(2).replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,");
            var convertedMinutes = ConvertMinutes(response.result.estimated_time);
            $("#estimationInfo").text('Price: ' + amount + ' ETB, Estimation Time: '+ convertedMinutes);
            console.log(response);
            // $('#rec').text(response);
          },
          error: function () {
            $('.alert').html('Error occured. Please try again.');
          }
        });
    }

    function ConvertMinutes(num){
      d = Math.floor(num/1440); // 60*24
      h = Math.floor((num-(d*1440))/60);
      m = Math.round(num%60);

      if(d>0){
        return(d + " days, " + h + " hours, "+m+" minutes");
      }else if(h>0){
        return(h + " hours, "+m+" minutes");
      }else{
        return(m+" minutes");
      }
    }
  </script>
</body>


<!-- index.html  21 Nov 2019 03:47:04 GMT -->

</html>