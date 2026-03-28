<!DOCTYPE html>
<html lang="en">


<!-- index.html  21 Nov 2019 03:44:50 GMT -->

<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Booking - Invoice</title>
  <?php define('__ROOT__', dirname(dirname(__FILE__))); ?>
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/chocolat/dist/css/chocolat.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/dropzonejs/dropzone.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/css/components.css">


    <?php require_once __ROOT__ . '/include/asset_link.php';?>
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/prism/prism.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/datatables/datatables.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet"
        href="<?php echo base_url() ?>assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.css">
    <link rel="stylesheet"
        href="<?php echo base_url() ?>assets/admin/bundles/bootstrap-timepicker/css/bootstrap-timepicker.min.css">
        
    </head>

<body class="light light-sidebar theme-white">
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
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url() ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo base_url('finance') ?>">Finance</a></li>
                <li class="breadcrumb-item active" aria-current="page">Invoice</li>
                </ol>
            </nav>
            <div class="text-md-right">
              <a onclick="printDiv('printablediv')" class="btn btn-warning btn-icon icon-left" onclick="printDiv('invoice')"><i class="fas fa-print"></i> Print</a>
              <br>
              <br>
            </div>
            <div class="invoice" id="printablediv">
              <div class="invoice-print">
                <div class="row">
                  <div class="col-lg-12">
                    <div class="invoice-title">
                      <h2>Invoice</h2>
                      <div class="invoice-number">Order #<?php echo $all_orders->order_id ?><br>
                      <?php if($all_orders->order_status == 'completed') { ?>
                        <a href="#" style="cursor:hand" class="btn btn-sm btn-success"><?php echo ucwords('PAID') ?></a>
                      <?php } else { ?>
                        <a href="#" style="cursor:hand" class="btn btn-sm btn-danger"><?php echo ucwords('UNPAID') ?></a>
                      <?php } ?>
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-md-6">
                          <address>
                            <strong>Billed To:</strong><br>
                            <?php echo ucwords($all_orders->customer_first_name.' '.$all_orders->customer_middle_name) ?><br>
                            <?php echo ($all_orders->customer_phone) ? ucwords($all_orders->customer_phone).'<br>' : ''; ?>
                            <?php echo $all_orders->setting_vehicle_brand_name.' - '.$all_orders->vehicle_plate_no ?><br>
                            <?php echo $all_orders->vehicle_vin ?><br>
                            Addis Ababa, Ethiopia
                          </address>
                        
                      </div>
                      <div class="col-md-6 text-md-right">
                        <address>
                          <!-- <strong>Billed To:</strong><br> -->
                          <div class="card-body">
                            <figure class="avatar mr-2 avatar-xl">
                            <img src="<?php echo base_url() ?>assets/admin/bundles/img/logo.png" style="background-color: white;" alt="Logo">
                            </figure>
                        </div>
                          Booking<br>
                          +251939509490<br>
                          info@berhanualadem.com<br>
                          www.berhanualadem.com<br>
                          Addis Ababa, Ethiopia
                        </address>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <address>
                          <strong>Payment Method:</strong><br>
                          <?php echo ucwords($all_orders->order_payment_type) ?><br>
                        </address>
                      </div>
                      <div class="col-md-6 text-md-right">
                        <address>
                          <strong>Order Date:</strong><br>
                          <?php echo date('d-m-Y H:i', strtotime($all_orders->order_repair_date)) ?><br><br>
                        </address>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row mt-4">
                  <div class="col-md-12">
                    <div class="section-title">Order Summary</div>
                    <p class="section-lead">All Services</p>
                    <div class="table-responsive">
                      <table class="table table-striped table-hover table-md">
                        <tr>
                          <th data-width="40">#</th>
                          <th>Service</th>
                          <th class="text-center">Price</th>
                        </tr>
                        <tr>
                          <td>1</td>
                          <td><?php echo ucwords(str_replace(array('{','}','"'), array('','',''), $all_orders->all_service_names)) ?></td>
                          <td class="text-center"><b><?php echo number_format($all_orders->order_amount,2).' ETB' ?></b></td>
                        </tr>
                      </table>
                    </div>
                    <div class="row mt-4">
                      <div class="col-lg-8">
                        <!-- <div class="section-title">Payment Method</div>
                        <p class="section-lead"><?php echo ucwords($all_orders->order_payment_type) ?></p> -->
                        <?php if(($all_orders->order_payment_type == 'transfer') && (!empty($all_orders->order_payment_type)) && ($all_orders->order_status == 'completed')) { ?>
                            <div class="images">
                                <div class="gallery">
                                    <div class="gallery-item" style="width:300px; height:250px" data-image="<?php echo $all_orders->order_payment_sleep ?>" data-title="Reciept  Date: <?php echo date('d-m-Y H:i', strtotime($all_order->order_repair_date)) ?>, Accepted By: <?php echo ucwords($all_order->finance_name) ?> "></div>
                                </div>
                            </div>
                        <?php } ?>
                      </div>
                      <!-- <div class="col-lg-4 text-right">
                        <hr class="mt-2 mb-2">
                        <div class="invoice-detail-item">
                          <div class="invoice-detail-name">Total</div>
                          <div class="invoice-detail-value invoice-detail-value-lg"><?php echo number_format($all_orders->order_amount,2).' ETB' ?></div>
                        </div>
                      </div> -->
                    </div>
                  </div>
                </div>
              </div>
              <hr>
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
  <script src="<?php echo base_url() ?>assets/admin/js/finance/finance.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/datatables/datatables.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/jquery-ui/jquery-ui.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/page/datatables.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/prism/prism.js"></script>
    <!-- <script src="<?php echo base_url() ?>assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.js"></script> -->
    <!-- <script src="<?php echo base_url() ?>assets/admin/bundles/js/bootstrap-timepicker/bootstrap-timepicker.min.js"></script> -->
    <script src="<?php echo base_url() ?>assets/admin/bundles/chocolat/dist/js/jquery.chocolat.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/page/gallery1.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/scripts.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/cleave-js/dist/addons/cleave-phone.us.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/sweetalert/sweetalert.min.js"></script>
    <!-- Page Specific JS File -->
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/page/sweetalert.js"></script>
      <!-- JS Libraies -->
    <script src="<?php echo base_url() ?>assets/admin/bundles/dropzonejs/min/dropzone.min.js"></script>
    <!-- Page Specific JS File -->
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/page/multiple-upload.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/js/buttons.print.min.js"></script>
    <script language="javascript" type="text/javascript">
      function printDiv(printablediv) {
          //Get the HTML of div
          var divElements = document.getElementById(printablediv).innerHTML;
          //Get the HTML of whole page
          var oldPage = document.body.innerHTML;
          //Reset the page's HTML with div's HTML only
          document.body.innerHTML =
              "<html><body>" +
          divElements + "</body>";
          //Print Page
          window.print();
          //Restore orignal HTML
          document.body.innerHTML = oldPage;
      }
</script>
</body>


<!-- index.html  21 Nov 2019 03:47:04 GMT -->

</html>