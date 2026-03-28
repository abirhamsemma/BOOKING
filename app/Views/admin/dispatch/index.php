<!DOCTYPE html>
<html lang="en">


<!-- index.html  21 Nov 2019 03:44:50 GMT -->

<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Booking - Dispatch</title>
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
  <style>
        @font-face {
        font-family: 'DIGITAL';
        /* src: url('https://cssdeck.com/uploads/resources/fonts/digii/DS-DIGII.TTF'); */
        }

        html {
        height: 100%;
        background: radial-gradient(#000, #555);
        }

        .digital-clock {
        /* margin: auto; */
        /* position: absolute; */
        /* top: 0;
        left: 0;
        bottom: 0;
        right: 0; */
        width: 200px
        height: 60px;
        color: #ffffff;
        border: 2px solid #999;
        border-radius: 4px;
        text-align: center;
        font: 50px/60px 'DIGITAL', Helvetica;
        background: linear-gradient(90deg, #000, #555);
        }
    </style>
</head>

<body class="light light-sidebar theme-white sidebar-mini">
  <div class="loader"></div>
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <div class="navbar-bg"></div>

      <!-- page header -->
      <?php require_once(__ROOT__ . '/include/header_dispatch.php'); ?>

      <?php require_once(__ROOT__ . '/include/left_menu_dispatch.php'); ?>
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row mt-sm-2">
            <div class="col-12 col-md-12 col-lg-7">
            <?php if ($this->session->flashdata('success')) {?>
              <div class="alert alert-success alert-dismissible show fade">
                  <div class="alert-body">
                      <button class="close" data-dismiss="alert">
                          <span>×</span>
                      </button>
                      <b>Success</b>, <?php echo $this->session->flashdata('success'); ?>
                  </div>
              </div>
              <?php } else if ($this->session->flashdata('fail')) {?>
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
                    <h4>Dispatch</h4>
                  </div>
                  <div class="card-body">
                  <!-- <div class="col-12 col-md-12 col-lg-12"></div> -->
                  <div class="row">
                  <?php foreach($all_orders as $dispatching_order) { 
                    if($dispatching_order->order_status == 'dispatching') { ?>
                    <article class="col-md-4 col-sm-4 portfolio-item web-design apps psd">
                      <h4>New Order <i class="fa fa-bell"></i></h4>
                      <ul>
                        <!-- <li>
                          <h6><input type="text" value="New Order" id="text-to-speech" class="mechanicName"> </b></h6>
                        </li> -->
                        <li>
                          <h6><b><?php echo ucwords($dispatching_order->setting_vehicle_brand_name) ?> </b></h6>
                        </li>
                        <li>
                          <h6><b><?php echo ucwords($dispatching_order->vehicle_plate_no) ?> </b></h6>
                        </li>
                        <li>
                          <h6><b><?php echo ucwords(str_replace(array('{','}','"'), array('','',''), $dispatching_order->all_service_names)); ?></b></h6>
                        </li>
                        <li>
                          <h6><b><?php echo 'Order ID: #'.$dispatching_order->order_id ?> </b></h6>
                        </li>
                      </ul>
                    </article>
                    <article class="col-md-4 col-sm-4 portfolio-item web-design apps psd">
                      <h4>Store Tools <i class="fa fa-box"></i></h4>
                      <?php if(!empty($dispatching_order->all_inventory_product_names)) { ?>
                        <ul>
                          <li>
                            <h6><b class="text-info"><?php echo ucwords(str_replace(array('{','}','"'), array('','',''), $dispatching_order->all_inventory_product_names)); ?> <i class="fa fa-question-circle"></i></b></h6>
                          </li>
                          <li>
                            <h6><b class="text-success"><?php echo ucwords(str_replace(array('{','}','"'), array('','',''), $dispatching_order->available_inventory_product_names)); ?> <i class="fa fa-check-square"></i></b></h6>
                          </li>
                          <?php if(!empty($dispatching_order->unavailable_inventory_product_names)) { ?>
                          <li>
                            <h6><b class="text-danger"><?php echo ucwords(str_replace(array('{','}','"'), array('','',''), $dispatching_order->unavailable_inventory_product_names)); ?> <i class="fa fa-window-close"></i></b></h6>
                          </li>
                          <?php } ?>
                        </ul>
                      <?php }  else { ?>
                        <ul>
                          <li>
                            <h6><b>No Tools Needed</b></h6>
                          </li>
                        </ul>
                      <?php } ?>
                    </article>
                    <article class="col-md-4 col-sm-4 portfolio-item web-design apps psd">
                      <h4>Mechanic <i class="fa fa-user"></i></h4>
                      <ul>
                        <li><h6><?php echo $dispatching_order->technician_company_id_no; ?></h6></li>
                        <li>
                          <h6><b><?php echo str_replace('.',' Hours ',$dispatching_order->formatted_order_duration). ' Minutes'; ?></b></h6>
                          <button class="btn btn-icon btn-success acceptModal"
                            data-toggle="tooltip" data-placement="bottom"
                            data-original-title="Accept Job" role="button" type="button"
                            style="color: white"
                            data-eorderid="<?php echo $dispatching_order->order_id; ?>"
                            data-eorderduration="<?php echo $dispatching_order->order_duration; ?>"
                            data-evehiclekm="<?php echo number_format($dispatching_order->order_vehicle_kilometer).' KM'; ?>"
                            data-evehicleforthshift="<?php echo $dispatching_order->order_vehicle_fourth_r_shift_alignment; ?>"
                            data-evehiclesecondshift="<?php echo $dispatching_order->order_vehicle_second_r_shift_alignment; ?>"
                            data-evehiclestatusname="<?php echo ucwords($dispatching_order->order_vehicle_status_name); ?>"
                            data-evehiclevehiclenote="<?php echo ucwords($dispatching_order->order_vehicle_note); ?>"
                            data-eallinventoryproduct="<?php echo ucwords(str_replace(array('{','}','"'), array('','',''), $dispatching_order->all_inventory_product_names)); ?>"
                            data-eavailableinventoryproduct="<?php echo ucwords(str_replace(array('{','}','"'), array('','',''), $dispatching_order->available_inventory_product_names)); ?>"
                            data-eunavailableinventoryproduct="<?php echo ucwords(str_replace(array('{','}','"'), array('','',''), $dispatching_order->unavailable_inventory_product_names)); ?>"
                            data-etechnicianid="<?php echo $dispatching_order->order_technician_id; ?>"
                            data-etechniciancompanyid="<?php echo $dispatching_order->technician_company_id_no; ?>"
                            data-etechnicianname="<?php echo ucwords($dispatching_order->technician_name); ?>"
                            data-eservicename="<?php echo ucwords(str_replace(array('{','}','"'), array('','',''), $dispatching_order->all_service_names)); ?>"
                            data-evehicleplate="<?php echo $dispatching_order->vehicle_plate_no; ?>"
                            data-eduration="<?php echo str_replace('.',' Hours ',$dispatching_order->formatted_order_duration). ' Minutes'; ?>"
                            data-evehiclebrand="<?php echo ucwords($dispatching_order->setting_vehicle_name); ?>"
                            data-ecustomername="<?php echo ucwords($dispatching_order->customer_first_name.' '.$dispatching_order->customer_middle_name); ?>"
                            >
                            <b><i class="fas fa-check"> ACCEPT</i> </b></button>
                        </li>
                        </ul>
                    </article>
                    <article class="col-md-12 col-sm-12 portfolio-item web-design apps psd">
                      <hr />
                    </article>
                    <?php } } ?>
                    </div>
                </div>
                </div>
                <div class="card">
                  <div class="card-header">
                    <h4>Todays Orders</h4>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-striped">
                        <tr>
                          <!-- <th>
                            <div class="custom-checkbox custom-control">
                              <input type="checkbox" data-checkboxes="mygroup" data-checkbox-role="dad"
                                class="custom-control-input" id="checkbox-all">
                              <label for="checkbox-all" class="custom-control-label">&nbsp;</label>
                            </div>
                          </th> -->
                          <th>Order Id</th>
                          <th>Vehicle</th>
                          <th>Progress</th>
                          <th>Due Date</th>
                          <th>Mechanic</th>
                          <th>Service</th>
                          <th>Action</th>
                        </tr>
                        <?php foreach($all_orders as $order) { 
                        if($order->order_status != 'dispatching') { ?>
                        <tr>
                            <td><?php echo $order->order_id; ?>
                          </td>
                          <td><?php echo ucwords($order->setting_vehicle_brand_name).'<br>'.$order->vehicle_plate_no?>
                          </td>
                          <td class="align-middle">
                          <?php 
                              if($order->order_status == 'pending') {
                                $butten_name = 'btn-warning';
                                $class_name = 'bg-warning';
                                $progress_name = 'Not Assigned';
                              } else if ($order->order_status == 'dispatching') {
                                $butten_name = 'btn-warning';
                                $class_name = 'bg-warning';
                                $progress_name = 'Dispatching';
                              } else if ($order->order_status == 'active') {
                                $butten_name = 'btn-success';
                                $class_name = 'bg-success';
                                $progress_name = 'On Progress';
                              } else if($order->order_status == 'completed') {
                                $butten_name = 'btn-info';
                                $class_name = 'bg-info';
                                $progress_name = 'Completed';
                              } else if($order->order_status == 'on_payment') {
                                $butten_name = 'btn-info';
                                $class_name = 'bg-info';
                                $progress_name = 'On Payment';
                              } else if($order->order_status == 'delayed') {
                                $butten_name = 'btn-danger';
                                $class_name = 'bg-danger';
                                $progress_name = 'Delayed';
                              }
                            ?>
                            <div class="progress" data-height="15" style="height: 15px;">
                              <div class="progress-bar <?php echo $class_name; ?>" data-width="100%" value="Warning" style="width: 50%;">
                              <b><?php echo ucwords($progress_name) ?></b></div>
                            </div>
                          </td>
                          <td><?php echo (!empty($order->order_end_time)) ? date('d-m-Y h:i:s', strtotime($order->order_end_time)) : ''; ?></td>
                          <td><?php echo ucwords($order->technician_name); ?></td>
                          <td><?php echo ucwords(str_replace(array('{','}','"'), array('','',''), $order->all_service_names)); ?></td>
                          <?php if($order->order_status == 'active') { ?> 
                          <td>
                          <button class="btn btn-icon btn-success finishModal"
                            data-toggle="tooltip" data-placement="bottom"
                            data-original-title="Finish Job" role="button" type="button"
                            style="color: white"
                            data-forderid="<?php echo $order->order_id; ?>"
                            data-fvehiclekm="<?php echo number_format($order->order_vehicle_kilometer).' KM'; ?>"
                            data-fvehicleforthshift="<?php echo $order->order_vehicle_fourth_r_shift_alignment; ?>"
                            data-fvehiclesecondshift="<?php echo $order->order_vehicle_second_r_shift_alignment; ?>"
                            data-fvehiclestatusname="<?php echo ucwords($order->order_vehicle_status_name); ?>"
                            data-fvehiclevehiclenote="<?php echo ucwords($order->order_vehicle_note); ?>"
                            data-fallinventoryproduct="<?php echo ucwords(str_replace(array('{','}','"'), array('','',''), $order->all_inventory_product_names)); ?>"
                            data-favailableinventoryproduct="<?php echo ucwords(str_replace(array('{','}','"'), array('','',''), $order->available_inventory_product_names)); ?>"
                            data-funavailableinventoryproduct="<?php echo ucwords(str_replace(array('{','}','"'), array('','',''), $order->unavailable_inventory_product_names)); ?>"
                            data-ftechnicianid="<?php echo $order->order_technician_id; ?>"
                            data-ftechniciancompanyid="<?php echo $order->technician_company_id_no; ?>"
                            data-ftechnicianname="<?php echo ucwords($order->technician_name); ?>"
                            data-fservicename="<?php echo ucwords(str_replace(array('{','}','"'), array('','',''), $order->all_service_names)); ?>"
                            data-fvehicleplate="<?php echo $order->vehicle_plate_no; ?>"
                            data-fduration="<?php echo str_replace('.',' Hours ',$order->formatted_order_duration). ' Minutes'; ?>"
                            data-fvehiclebrand="<?php echo ucwords($order->setting_vehicle_name); ?>"
                            data-fcustomername="<?php echo ucwords($order->customer_first_name.' '.$order->customer_middle_name); ?>"
                            >
                            <b>FINISH</i> </b></button>
                          </td>
                          <?php } else { ?>
                            <td>
                          <button class="btn btn-icon <?php echo $butten_name ?>"
                            data-toggle="tooltip" data-placement="bottom"
                            data-original-title="<?php echo ucwords($order->order_status) ?>" role="button" type="button"
                            style="color: white">
                            <b><?php echo ucwords(str_replace('_','&nbsp;',$order->order_status)) ?></i> </b></button>
                          </td>
                          <?php } ?>
                        </tr>
                        <?php } } ?>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            <div class="col-12 col-md-12 col-lg-5">
              <div class="card">
                  <div class="card-header">
                    <h4>Booking - Our Advers</h4>
                  </div>
                  <div class="card-body">
                    <div id="carouselExampleIndicators3" class="carousel slide" data-ride="carousel">
                      <ol class="carousel-indicators">
                        <li data-target="#carouselExampleIndicators3" data-slide-to="0" class="active"></li>
                        <li data-target="#carouselExampleIndicators3" data-slide-to="1"></li>
                        <li data-target="#carouselExampleIndicators3" data-slide-to="2"></li>
                      </ol>
                      <div class="carousel-inner">
                        <div class="carousel-item active">
                          <img class="d-block w-100" height="350px" src="<?php echo base_url() ?>public/assets/website/images/logo.png" alt="First slide">
                        </div>
                        <div class="carousel-item">
                          <img class="d-block w-100" height="350px" src="<?php echo base_url() ?>public/assets/website/images/logo.png" alt="Second slide">
                        </div>
                        <div class="carousel-item">
                          <img class="d-block w-100" height="350px" src="<?php echo base_url() ?>public/assets/website/images/logo.png" alt="Third slide">
                        </div>
                      </div>
                      <a class="carousel-control-prev" href="#carouselExampleIndicators3" role="button"
                        data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                      </a>
                      <a class="carousel-control-next" href="#carouselExampleIndicators3" role="button"
                        data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                      </a>
                    </div>
                  </div>
                </div>         
                
              </div>
            
              
              <!-- <div class="col-12 col-md-12 col-lg-6">
              
                </div> -->
              
            </div>
          </div>
        </section>
        <div class="modal fade" id="acceptModal" tabindex="-1" role="dialog"
          aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog  modal-lg" role="document">
              <div class="modal-content">
                  <form action="<?php echo base_url('dispatch/accept_job') ?>" method="POST">
                      <div class="modal-header">
                          <h5 class="modal-title danger" id="exampleModalLabel">Accept Job <b id="TechnicianCustomerId"></b></h5>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                          </button>
                      </div>
                      <div class="modal-body">
                          <div class="form-row">
                            <div class="form-group col-md-4">
                              <label for="inputEmail4">Order ID : #<b id="Orderid"></b></label>
                            </div>
                            <div class="form-group col-md-4">
                              <label for="inputPassword4">Order Traveled KM : <b id="Vehiclekm"></b></label>
                            </div>
                            <div class="form-group col-md-4">
                              <label for="inputPassword4">Order Vehicle Status : <b id="Vehiclestatusname"></b></label>
                            </div>
                          </div>
                          <div class="form-row">
                            <div class="form-group col-md-4">
                              <label for="inputEmail4">Services Name : <b id="Servicename"></b></label>
                            </div>
                            <div class="form-group col-md-4">
                              <label for="inputPassword4">Order Second R Shift Alignment : <b id="Vehiclesecondshift"></b></label>
                            </div>
                            <div class="form-group col-md-4">
                              <label for="inputPassword4">Order Forth R Shift Alignment : <b id="Vehicleforthshift"></b></label>
                            </div>
                          </div>
                          <div class="form-row">
                            <div class="form-group col-md-4">
                              <label for="inputEmail4">All Inventory Product : <b id="Allinventoryproduct"></b></label>
                            </div>
                            <div class="form-group col-md-4">
                              <label for="inputPassword4">Available Inventory Product : <b id="Availableinventoryproduct"></b></label>
                            </div>
                            <div class="form-group col-md-4">
                              <label for="inputPassword4">Unavailable Inventory Product : <b id="Unavailableinventoryproduct"></b></label>
                            </div>
                          </div>
                          <div class="form-row">
                            <div class="form-group col-md-4">
                              <label for="inputEmail4">Order Duration : <b id="Duration"></b></label>
                            </div>
                            <div class="form-group col-md-4">
                              <label for="inputPassword4">Vehicle Name : <b id="Vehiclebrand"></b></label>
                            </div>
                            <div class="form-group col-md-4">
                              <label for="inputPassword4">Customer Name : <b id="Customername"></b></label>
                            </div>
                          </div>
                          <div class="form-row">
                            <div class="form-group col-md-6">
                              <label for="inputEmail4">Technician name</label>
                              <input type="text" class="form-control" id="Technicianname" placeholder="First Name" readonly required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Mechanic Password</label>
                                <input type="hidden" id="eUserTechnicianId" name="order_technician_id">
                                <input type="hidden" id="eOrderJobId" name="order_job_id">
                                <input type="hidden" id="eOrderDuration" name="order_duration">
                                <input class="form-control" autocomplete="false" type="password" id="eUserNameVal" placeholder="Mechanic Password" name="password" required>
                            </div>
                          </div>
                      </div>
                      <div class="modal-footer bg-whitesmoke br">
                          <button type="submit" class="btn btn-primary" name="accept_job">Accept Job</button>
                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                      </div>
                  </form>
              </div>
          </div>
      </div>
      <div class="modal fade" id="finishModal" tabindex="-1" role="dialog"
          aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog  modal-lg" role="document">
              <div class="modal-content">
                  <form action="<?php echo base_url('dispatch/accept_job') ?>" method="POST">
                      <div class="modal-header">
                          <h5 class="modal-title danger" id="exampleModalLabel">Finish Job</h5>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                          </button>
                      </div>
                      <div class="modal-body">
                          <div class="form-row">
                            <div class="form-group col-md-4">
                              <label for="inputEmail4">Order ID : #<b id="fOrderid"></b></label>
                            </div>
                            <div class="form-group col-md-4">
                              <label for="inputPassword4">Order Traveled KM : <b id="fVehiclekm"></b></label>
                            </div>
                            <div class="form-group col-md-4">
                              <label for="inputPassword4">Order Vehicle Status : <b id="fVehiclestatusname"></b></label>
                            </div>
                          </div>
                          <div class="form-row">
                            <div class="form-group col-md-4">
                              <label for="inputEmail4">Services Name : <b id="fServicename"></b></label>
                            </div>
                            <div class="form-group col-md-4">
                              <label for="inputPassword4">Order Second R Shift Alignment : <b id="fVehiclesecondshift"></b></label>
                            </div>
                            <div class="form-group col-md-4">
                              <label for="inputPassword4">Order Forth R Shift Alignment : <b id="fVehicleforthshift"></b></label>
                            </div>
                          </div>
                          <div class="form-row">
                            <div class="form-group col-md-4">
                              <label for="inputEmail4">All Inventory Product : <b id="fAllinventoryproduct"></b></label>
                            </div>
                            <div class="form-group col-md-4">
                              <label for="inputPassword4">Available Inventory Product : <b id="fAvailableinventoryproduct"></b></label>
                            </div>
                            <div class="form-group col-md-4">
                              <label for="inputPassword4">Unavailable Inventory Product : <b id="fUnavailableinventoryproduct"></b></label>
                            </div>
                          </div>
                          <div class="form-row">
                            <div class="form-group col-md-4">
                              <label for="inputEmail4">Order Duration : <b id="fDuration"></b></label>
                            </div>
                            <div class="form-group col-md-4">
                              <label for="inputPassword4">Vehicle Name : <b id="fVehiclebrand"></b></label>
                            </div>
                            <div class="form-group col-md-4">
                              <label for="inputPassword4">Customer Name : <b id="fCustomername"></b></label>
                            </div>
                          </div>
                          <div class="form-row">
                            <div class="form-group col-md-6">
                              <label for="inputEmail4">Technician name</label>
                              <input type="text" class="form-control" id="fTechnicianname" placeholder="First Name" readonly required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Mechanic Password</label>
                                <input type="hidden" id="fUserTechnicianId" name="order_technician_id">
                                <input type="hidden" id="fOrderJobId" name="order_job_id">
                                <input class="form-control" autocomplete="false" type="password" id="eUserNameVal" placeholder="Mechanic Password" name="password" required>
                            </div>
                          </div>
                      </div>
                      <div class="modal-footer bg-whitesmoke br">
                          <button type="submit" class="btn btn-primary" name="finish_job">Finish Job</button>
                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                      </div>
                  </form>
              </div>
          </div>
      </div>
      </div>
      <!-- footer links -->
      <?php require_once(__ROOT__ . '/include/footer.php'); ?>

    </div>
  </div>

  <!-- scripts customized as one -->
  <?php require_once(__ROOT__ . '/include/asset_js.php'); ?>
  <script>
    $('.acceptModal').click(function() {
      var eOrderid = $(this).data('eorderid');
      var eVehiclekm = $(this).data('evehiclekm');
      var eVehicleforthshift = $(this).data('evehicleforthshift');
      var eVehiclesecondshift = $(this).data('evehiclesecondshift');
      var eVehiclestatusname = $(this).data('evehiclestatusname');
      var eVehiclevehiclenote = $(this).data('evehiclevehiclenote');
      var eAllinventoryproduct = $(this).data('eallinventoryproduct');
      var eAvailableinventoryproduct = $(this).data('eavailableinventoryproduct');
      var eUnavailableinventoryproduct = $(this).data('eunavailableinventoryproduct');
      var eTechnicianid = $(this).data('etechnicianid');
      var eTechnicianname = $(this).data('etechnicianname');
      var eServicename = $(this).data('eservicename');
      var eVehicleplate = $(this).data('evehicleplate');
      var eDuration = $(this).data('eduration');
      var eVehiclebrand = $(this).data('evehiclebrand');
      var eCustomername = $(this).data('ecustomername');
      var eOrderduration = $(this).data('eorderduration');
      var eTechnicianCustomerId = $(this).data('etechniciancompanyid');
      $('#Orderid').text(eOrderid);
      $('#Vehiclekm').text(eVehiclekm);
      $('#Vehicleforthshift').text(eVehicleforthshift);
      $('#Vehiclesecondshift').text(eVehiclesecondshift);
      $('#Vehiclestatusname').text(eVehiclestatusname);
      $('#Vehiclevehiclenote').text(eVehiclevehiclenote);
      $('#Allinventoryproduct').text(eAllinventoryproduct);
      $('#Availableinventoryproduct').text(eAvailableinventoryproduct);
      $('#Unavailableinventoryproduct').text(eUnavailableinventoryproduct);
      $('#Technicianid').text(eTechnicianid);
      $('#Servicename').text(eServicename);
      $('#Vehicleplate').text(eVehicleplate);
      $('#Duration').text(eDuration);
      $('#Vehiclebrand').text(eVehiclebrand);
      $('#Customername').text(eCustomername);
      $('#TechnicianCustomerId').text(' - '+eTechnicianCustomerId);
      $('#Technicianname').val(eTechnicianname);
      $('#eUserTechnicianId').val(eTechnicianid);
      $('#eOrderJobId').val(eOrderid);
      $('#eOrderDuration').val(eOrderduration);
      $('#acceptModal').modal('show');
    });

    $('.finishModal').click(function() {
      var fOrderid = $(this).data('forderid');
      var fVehiclekm = $(this).data('fvehiclekm');
      var fVehicleforthshift = $(this).data('fvehicleforthshift');
      var fVehiclesecondshift = $(this).data('fvehiclesecondshift');
      var fVehiclestatusname = $(this).data('fvehiclestatusname');
      var fVehiclevehiclenote = $(this).data('fvehiclevehiclenote');
      var fAllinventoryproduct = $(this).data('fallinventoryproduct');
      var fAvailableinventoryproduct = $(this).data('favailableinventoryproduct');
      var fUnavailableinventoryproduct = $(this).data('funavailableinventoryproduct');
      var fTechnicianid = $(this).data('ftechnicianid');
      var fTechnicianname = $(this).data('ftechnicianname');
      var fServicename = $(this).data('fservicename');
      var fVehicleplate = $(this).data('fvehicleplate');
      var fDuration = $(this).data('fduration');
      var fVehiclebrand = $(this).data('fvehiclebrand');
      var fCustomername = $(this).data('fcustomername');
      var fTechnicianCustomerId = $(this).data('ftechniciancompanyid');
      $('#fOrderid').text(fOrderid);
      $('#fVehiclekm').text(fVehiclekm);
      $('#fVehicleforthshift').text(fVehicleforthshift);
      $('#fVehiclesecondshift').text(fVehiclesecondshift);
      $('#fVehiclestatusname').text(fVehiclestatusname);
      $('#fVehiclevehiclenote').text(fVehiclevehiclenote);
      $('#fAllinventoryproduct').text(fAllinventoryproduct);
      $('#fAvailableinventoryproduct').text(fAvailableinventoryproduct);
      $('#fUnavailableinventoryproduct').text(fUnavailableinventoryproduct);
      $('#fTechnicianid').text(fTechnicianid);
      $('#fServicename').text(fServicename);
      $('#fVehicleplate').text(fVehicleplate);
      $('#fDuration').text(fDuration);
      $('#fVehiclebrand').text(fVehiclebrand);
      $('#fCustomername').text(fCustomername);
      $('#fTechnicianCustomerId').text(' - '+fTechnicianCustomerId);
      $('#fTechnicianname').val(fTechnicianname);
      $('#fUserTechnicianId').val(fTechnicianid);
      $('#fOrderJobId').val(fOrderid);
      $('#finishModal').modal('show');
    });

    function loop() {
      $.ajax({
        url: "<?php echo base_url('dispatch/cron') ?>",
        dataType: 'json',
        success: function(response) {
          cosole.log('cron run')
        },
        complete: function(data) {
          setTimeout(() => {
            cosole.log('cron run')
            loop();
          }, 1000);
        }
      });
    }

function cronAssignJob() {
        $.ajax({
          url:     '<?php echo base_url('dispatch/cron') ?>',
          cache:   false,
          data:    'json',
          success: function(data,status) {
            var myResponse = JSON.parse(data);
            if(myResponse.customer_name != '') {
              let msg = 'New Order to '+myResponse.customer_name;
             
              // console.log(msg)
              // let msg = document.getElementById("text-to-speech").value;
              let speech = new SpeechSynthesisUtterance();
  
              speech.lang = "en-US";
              
              speech.text = msg;
              speech.volume = 1;
              speech.rate = 1;
              speech.pitch = 1;
              
              window.speechSynthesis.speak(speech);

              setTimeout(function() {
                  location.reload();
              }, 10000);
            }
            // charset="utf-8";
          }
        });
    }

    var myInterval = setInterval(cronAssignJob, 4000);

    setTimeout(function() {
        location.reload();
    }, 600000);
    // setTimeout(function() {
    //   $('body').fadeOut('slow', function() {
    //     window.location.href = "<?php echo base_url('dispatch/cron') ?>";
    //     console.log('here')
    //   });
    // }, 1000);
    // function cronAssignJob() {
    //     $.ajax({
    //       url:     '<?php echo base_url('dispatch/cron') ?>',
    //       cache:   false,
    //       data:    'json',
    //       success: function(data,status) {
    //         var myResponse = JSON.parse(data);
    //         if(myResponse.status == 1) {
    //           let msg = 'New Order to '+myResponse.customer_name;
             
    //           // console.log(msg)
    //           // let msg = document.getElementById("text-to-speech").value;
    //           let speech = new SpeechSynthesisUtterance();
  
    //           speech.lang = "en-US";
              
    //           speech.text = msg;
    //           speech.volume = 1;
    //           speech.rate = 1;
    //           speech.pitch = 1;
              
    //           window.speechSynthesis.speak(speech);
    //         }
    //         // charset="utf-8";
    //       }
    //     });
    // }

    // var myInterval = setInterval(cronAssignJob, 4000);

    // setTimeout(function() {
    //   $('body').fadeOut('slow', function() {
    //     window.location.href = "<?php echo base_url('dispatch/cron') ?>";
    //     console.log('here')
    //   });
    // }, 1000);
  </script>
  <script>
    function textToAudio() {
      charset="utf-8";
      let msg = 'New Order';
      // let msg = document.getElementById("text-to-speech").value;
      let speech = new SpeechSynthesisUtterance();

      speech.lang = "en-US";
      
      speech.text = msg;
      speech.volume = 1;
      speech.rate = 1;
      speech.pitch = 1;
      console.log(speech.text)
      
      window.speechSynthesis.speak(speech);

    }
  </script>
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
  <!-- custom JS File -->
  <script>
    window.agentURLInJSON = '<?php echo base_url('orders/json'); ?>';
  </script>
  <script src="<?php echo base_url() ?>assets/admin/bundles/js/custom.js"></script>
  
  <script>
        $(document).ready(function() {
        clockUpdate();
        setInterval(clockUpdate, 1000);
        })

        function clockUpdate() {
        var date = new Date();
        $('.digital-clock').css({'color': '#fff', 'text-shadow': '0 0 6px #ff0'});
        function addZero(x) {
            if (x < 10) {
            return x = '0' + x;
            } else {
            return x;
            }
        }

        function twelveHour(x) {
            if (x > 12) {
            return x = x - 12;
            } else if (x == 0) {
            return x = 12;
            } else {
            return x;
            }
        }

        var h = addZero(twelveHour(date.getHours()));
        var m = addZero(date.getMinutes());
        var s = addZero(date.getSeconds());

        $('.digital-clock').text(h + ':' + m + ':' + s)
        }
    </script>
</body>


<!-- index.html  21 Nov 2019 03:47:04 GMT -->

</html>