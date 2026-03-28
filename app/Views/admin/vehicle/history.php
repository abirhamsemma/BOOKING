<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - vehicle_history<?= $this->endSection() ?>

<?= $this->section('page_title') ?>vehicle_history <?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
              <section class="section">
                    <div class="row">
                        <div class="col-12 col-sm-12 col-lg-12">
                            <?php 
                            $session = \Config\Services::session();
                            if ($session->getFlashdata('success')) { ?>
                                <div class="alert alert-success alert-dismissible show fade">
                                    <div class="alert-body">
                                        <button class="close" data-dismiss="alert">
                                            <span>×</span>
                                        </button>
                                        <b>Success</b>, <?php echo $session->getFlashdata('success'); ?>
                                    </div>
                                </div>
                            <?php } else if ($session->getFlashdata('fail')) { ?>
                                <div class="alert alert-danger alert-dismissible show fade">
                                    <div class="alert-body">
                                        <button class="close" data-dismiss="alert">
                                            <span>×</span>
                                        </button>
                                        <b>Failed</b>, <?php echo $session->getFlashdata('fail'); ?>
                                    </div>
                                </div>
                            <?php } ?>
                            
                            <div class="row">
                                <div class="col-xl-6 col-lg-6">
                                    <div class="card">
                                        <div class="card-body card-type-3">
                                            <div class="row">
                                                <div class="col">
                                                    <h5 class="text-muted mb-0">Services</h5>
                                                    <span class="font-weight-bold mb-0"><?= number_format($count_customers_active) ?></span>
                                                </div>
                                                <div class="col-auto">
                                                    <div class="card-circle l-bg-green text-white">
                                                        <i class="fas fa-wrench"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6">
                                    <div class="card">
                                        <div class="card-body card-type-3">
                                            <div class="row">
                                                <div class="col">
                                                    <h5 class="text-muted mb-0">Amount</h5>
                                                    <span class="font-weight-bold mb-0"><?= number_format($count_customers_inactive) ?></span>
                                                </div>
                                                <div class="col-auto">
                                                    <div class="card-circle l-bg-green text-white">
                                                        <i class="fas fa-money-bill-wave"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card-header">
                                            <div class="col-md-2">
                                                <b><u>Name</u></b>
                                                <h6><?= ucwords($vehicle_info->customer_first_name.' '.$vehicle_info->customer_middle_name) ?></h6>   
                                            </div>
                                            <div class="col-md-2">
                                                <b><u>Phone</u></b>
                                                <h6><?= $vehicle_info->customer_phone ?></h6>   
                                            </div>
                                            <div class="col-md-2">
                                                <b><u>VIN</u></b>
                                                <h6><?= $vehicle_info->vehicle_vin ?></h6>   
                                            </div>
                                            <div class="col-md-2">
                                                <b><u>Brand</u></b>
                                                <h6><?= $vehicle_info->brand ?></h6>   
                                            </div>
                                            <div class="col-md-2">
                                                <b><u>Plate No</u></b>
                                                <h6><?= $vehicle_info->vehicle_plate_no ?></h6>   
                                            </div>
                                            <div class="col-md-2">
                                                <b><u>Manufacture Year</u></b>
                                                <h6><?= $vehicle_info->vehicle_manufactured_year ?></h6>   
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card-header">
                                    <h4>Vehicle Repair History</h4>
                                </div>
                                
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="table-3">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">#</th>
                                                    <th>Service Date</th> 
                                                    <th>Order ID</th>
                                                    <th>Service</th>
                                                    <th>Service Info</th> 
                                                    <th>Vehicle Info</th>
                                                    <th>Technician</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (!empty($all_orders)) {
                                                    $count = 0;
                                                    foreach ($all_orders as $order) { ?>
                                                        <tr>
                                                            <td><?= ++$count ?></td>
                                                            <td><?= date('d-m-Y H:i', strtotime($order->order_repair_date)) ?></td>
                                                            <td><?= $order->order_id ?></td>
                                                            <td><?= ucwords(str_replace(array('{','}','"',','), array('','','',', '), $order->all_service_names)) ?> </td>
                                                            <td>
                                                                <b>Amount</b>:&nbsp;<?= number_format($order->order_amount) ?>&nbsp;ETB, <br>
                                                                <b>Time</b>: <?= str_replace('.',' Hours ',$order->formatted_order_duration). ' Minutes'; ?>, <br>
                                                                <b>Order Status</b>: 
                                                                <?php if($order->order_status == 'Pending') { ?>
                                                                    <span class="btn btn-sm btn-warning"><?= $order->order_status ?></span>
                                                                <?php } else if($order->order_status == 'Cancelled') { ?>
                                                                    <span class="btn btn-sm btn-danger"><?= $order->order_status ?></span>
                                                                <?php } else if($order->order_status == 'Active') { ?>
                                                                    <span class="btn btn-sm btn-success"><?= $order->order_status ?></span>
                                                                <?php } else { ?>
                                                                    <span class="btn btn-sm btn-info"><?= $order->order_status ?></span>
                                                                <?php } ?>
                                                            </td>
                                                            <td>
                                                                <b>Distance</b>: <?= number_format($order->order_vehicle_kilometer) ?> KM<br>
                                                                <b>Vehicle Status</b>: 
                                                                <?php if($order->setting_vehicle_name == 'Green') { ?>
                                                                    <span class="btn btn-sm btn-success"><?= $order->setting_vehicle_name ?></span>
                                                                <?php } else if($order->setting_vehicle_name == 'Yellow') { ?>
                                                                    <span class="btn btn-sm btn-warning"><?= $order->setting_vehicle_name ?></span>
                                                                <?php } else if($order->setting_vehicle_name == 'Red') { ?>
                                                                    <span class="btn btn-sm btn-danger"><?= $order->setting_vehicle_name ?></span>
                                                                <?php } else if($order->setting_vehicle_name == '') { ?>
                                                                    <?= $order->setting_vehicle_name ?>
                                                                <?php } ?>
                                                            </td>
                                                            <td><?= $order->technician_name ?></td>  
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
                
           <?= $this->endSection() ?>

<?= $this->section('scripts') ?>

    <script>
        $(document).ready(function() {
            $('#table-3').dataTable();
        });
    </script>

<?= $this->endSection() ?>



