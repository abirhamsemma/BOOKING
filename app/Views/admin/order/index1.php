<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Booking - Brand</title>
    
    <!-- CSS Assets -->
    <link rel="stylesheet" href="<?= base_url('assets/admin/bundles/select2/dist/css/select2.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/admin/bundles/prism/prism.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/admin/bundles/datatables/datatables.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/admin/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.css') ?>">
    
    <!-- Include other CSS assets -->
    <?= $this->include('admin/includes/asset_links') ?>
</head>

<body class="light light-sidebar theme-white sidebar-mini">
    <div class="loader"></div>
    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            <div class="navbar-bg"></div>

            <!-- Header and Sidebar -->
            <?= $this->include('admin/includes/header') ?>
            <?= $this->include('admin/includes/left_menu') ?>

            <div class="main-content">
                <section class="section">
                    <div class="section-body">
                        <div class="row" style="margin: -24px;">
                            <!-- Orders List Column -->
                            <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4">
                                <div class="card">
                                    <div class="body">
                                        <div id="plist" class="people-list">
                                            <div class="chat-search">
                                                <input type="text" id="myInput" class="form-control" placeholder="Search...">
                                            </div>
                                            <div class="m-b-20">
                                                <div id="chat-scroll">
                                                    <ul class="chat-list list-unstyled m-b-0">
                                                        <?php foreach ($all_orders as $order): ?>
                                                            <?php 
                                                                $technician_name = (!empty($order['technician_name'])) ? $order['technician_name'] : '-';
                                                                $class_name = 'bg-warning';
                                                                $progress_name = 'Not Assigned';
                                                                
                                                                switch($order['order_status']) {
                                                                    case 'active':
                                                                        $class_name = 'bg_success';
                                                                        $progress_name = 'On Progress';
                                                                        break;
                                                                    case 'completed':
                                                                        $class_name = 'bg_info';
                                                                        $progress_name = 'Completed';
                                                                        break;
                                                                    case 'on_payment':
                                                                        $class_name = 'bg_info';
                                                                        $progress_name = 'On Payment';
                                                                        break;
                                                                    case 'delayed':
                                                                        $class_name = 'bg_danger';
                                                                        $progress_name = 'Delayed';
                                                                        break;
                                                                }
                                                            ?>
                                                            <div class="progress" data-height="15" style="height: 15px;">
                                                                <div class="progress-bar <?= $class_name ?>" data-width="100%" style="width: 50%;">
                                                                    <b><?= ucwords($progress_name) ?> - <?= ucwords($order['vehicle_vin']) ?> - <?= date('d-m-Y | H:i', strtotime($order['order_repair_date'])) ?></b>
                                                                </div>
                                                            </div>
                                                            <li class="clearfix">
                                                                <div class="about">
                                                                    <div class="name">
                                                                        <b>
                                                                            <i class="fa fa-sort-numeric-down" style="color:#FFA116"></i>&nbsp;<?= $order['order_id'] ?>
                                                                            <i class="fa fa-car" style="color:#FFA116"></i>&nbsp;
                                                                            <?= ucwords($order['setting_vehicle_brand_name']) . '(' . $order['vehicle_plate_no'] . ')' ?> 
                                                                            <i class="fa fa-user" style="color:#FFA116"></i>&nbsp;<?= ucwords($order['customer_name']) ?>
                                                                            <i class="fas fa-money-bill" style="color:#FFA116"></i> <?= number_format($order['order_amount'], 2) ?> ETB
                                                                            <i class="far fa-clock" style="color:#FFA116"></i> <?= $order['order_duration'] ?>
                                                                            <i class="fa fa-wrench" style="color:#FFA116"></i>&nbsp;<?= $technician_name ?>
                                                                        </b>
                                                                    </div>
                                                                    <div class="status">
                                                                        <i class="fa fa-cogs" style="color:#FFA116"></i>&nbsp;<?= ucwords($order['order_services_name']) ?>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Form Column -->
                            <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8">
                                <!-- Flash Messages -->
                                <?php if (session()->getFlashdata('success')): ?>
                                    <div class="alert alert-success alert-dismissible show fade">
                                        <div class="alert-body">
                                            <button class="close" data-dismiss="alert">
                                                <span>×</span>
                                            </button>
                                            <b>Success</b>, <?= session()->getFlashdata('success') ?>
                                        </div>
                                    </div>
                                <?php elseif (session()->getFlashdata('fail')): ?>
                                    <div class="alert alert-danger alert-dismissible show fade">
                                        <div class="alert-body">
                                            <button class="close" data-dismiss="alert">
                                                <span>×</span>
                                            </button>
                                            <b>Failed</b>, <?= session()->getFlashdata('fail') ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <div class="card author-box people-list">
                                    <div class="card-header">
                                        <h4>Today's Order</h4>
                                        <div class="card-header-action">
                                            <div class="btn-group">
                                                <a href="#" class="btn btn-info">View</a>
                                                <a href="#" class="btn btn-warning">Edit</a>
                                                <a href="#" class="btn btn-success">Complete</a>
                                                <a href="#" class="btn btn-danger">Cancel</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="padding-0">
                                        <div class="tab-content tab-bordered" id="myTab3Content">
                                            <form action="<?= base_url('orders') ?>" method="POST" class="needs-validation">
                                                <?= csrf_field() ?>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="form-group col-md-6 col-12">
                                                            <label>VIN</label>
                                                            <select class="form-control select2" id="vehicle-parent" name="vin" onchange="getVin(this);"></select>
                                                            <input type="hidden" id="customerId" name="customer_id" value="" readonly>
                                                            <div class="invalid-feedback">
                                                                Please fill in the VIN
                                                            </div>
                                                        </div>
                                                        <div class="form-group col-md-3 col-12">
                                                            <label>Customer Name</label>
                                                            <input type="text" class="form-control vin_info" name="customer_name" id="customerName" value="" placeholder="Customer name" readonly>
                                                            <div class="invalid-feedback">
                                                                Please fill in the last name
                                                            </div>
                                                        </div>
                                                        <div class="form-group col-md-3 col-12">
                                                            <label>Customer Phone</label>
                                                            <input type="text" class="form-control vin_info" name="customer_phone" id="customerPhone" value="" placeholder="Customer phone" readonly>
                                                            <div class="invalid-feedback">
                                                                Please fill in the last name
                                                            </div>
                                                        </div>
                                                        <div class="form-group col-md-3 col-12">
                                                            <label>Vehicle Brand</label>
                                                            <select class="form-control vin_info" id="vehicleBrand" name="vehicle_brand" value="" readonly>
                                                                <option value="">Select Vehicle Brand</option>
                                                                <?php foreach ($vehicle_brands as $vehicle_brand): ?>
                                                                    <option value="<?= $vehicle_brand->setting_vehicle_brand_id ?>">
                                                                        <?= ucwords($vehicle_brand->setting_vehicle_brand_name) ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                            <div class="invalid-feedback">
                                                                Please fill in the last name
                                                            </div>
                                                        </div>
                                                        <div class="form-group col-md-3 col-12">
                                                            <label>Engine Number</label>
                                                            <input type="text" class="form-control vin_info" name="engine_number" id="engineNumber" value="" placeholder="Engine Number" readonly>
                                                            <div class="invalid-feedback">
                                                                Please fill in the last name
                                                            </div>
                                                        </div>
                                                        <div class="form-group col-md-3 col-12">
                                                            <label>Plate Number</label>
                                                            <input type="text" class="form-control vin_info" name="plate_number" id="plateNumber" value="" placeholder="Plate No" readonly>
                                                            <div class="invalid-feedback">
                                                                Please fill in the last name
                                                            </div>
                                                        </div>
                                                        <div class="form-group col-md-3 col-12">
                                                            <label>Manufactured Year</label>
                                                            <input type="date" class="form-control vin_info" id="manufacturedYears" name="manufacture_year" value="" placeholder="Manufactured Year" readonly>
                                                            <div class="invalid-feedback">
                                                                Please fill in the last name
                                                            </div>
                                                        </div>

                                                        <!-- Services Section -->
                                                        <div class="form-group col-md-6 col-12">
                                                            <label>Service</label>
                                                            <select class="form-control select2" name="order_services[]" onchange="timePrice()" id="servicesSelected" multiple style="width:100%" required>
                                                                <?php foreach ($vehicle_services as $vehicle_service): ?>
                                                                    <optgroup label="<?= ucwords($vehicle_service->setting_service_name) ?>">
                                                                        <option value="<?= $vehicle_service->setting_service_id ?>H" id="H<?= $vehicle_service->setting_service_id ?>H">
                                                                            <?= ucwords($vehicle_service->setting_service_name) . ' - High Maintenance' ?>
                                                                        </option>
                                                                        <option value="<?= $vehicle_service->setting_service_id ?>M" id="<?= $vehicle_service->setting_service_id ?>M">
                                                                            <?= ucwords($vehicle_service->setting_service_name) . ' - Medium Maintenance' ?>
                                                                        </option>
                                                                        <option value="<?= $vehicle_service->setting_service_id ?>S" id="<?= $vehicle_service->setting_service_id ?>S">
                                                                            <?= ucwords($vehicle_service->setting_service_name) . ' - Small Maintenance' ?>
                                                                        </option>
                                                                    </optgroup>
                                                                <?php endforeach; ?>
                                                            </select>
                                                            <div class="invalid-feedback">
                                                                Please fill in the last name
                                                            </div>
                                                        </div>

                                                        <div class="form-group col-md-3 col-12">
                                                            <label>Vehicle Status</label>
                                                            <select class="form-control select2 vin_info" id="vehicleStatus" name="order_vehicle_status" value="" required>
                                                                <option value=""></option>
                                                                <?php foreach ($vehicle_status as $status): ?>
                                                                    <option value="<?= $status->setting_vehicle_status_id ?>">
                                                                        <?= ucwords($status->setting_vehicle_status) ?>
                                                                    </option>
                                                                <?php endforeach; ?>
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
                                                                <option value=""></option>
                                                                <?php foreach ($vehicle_second_shifts as $vehicle_second_shift): ?>
                                                                    <option value="<?= $vehicle_second_shift->settings_second_r_alignment_id ?>">
                                                                        <?= ucwords($vehicle_second_shift->settings_second_r_alignment) ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                            <div class="invalid-feedback">
                                                                Please fill in the last name
                                                            </div>
                                                        </div>

                                                        <div class="form-group col-md-3 col-12">
                                                            <label>4th shift alignment</label>
                                                            <select class="form-control vin_info select2" id="vehicleFourth" name="order_vehicle_fourth_r_shift_alignment" value="" required>
                                                                <option value=""></option>
                                                                <?php foreach ($vehicle_fourth_shifts as $vehicle_fourth_shift): ?>
                                                                    <option value="<?= $vehicle_fourth_shift->settings_fourth_r_alignment_id ?>">
                                                                        <?= ucwords($vehicle_fourth_shift->settings_fourth_r_alignment) ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                            <div class="invalid-feedback">
                                                                Please fill in the last name
                                                            </div>
                                                        </div>

                                                        <div class="form-group col-md-6 col-12">
                                                            <label>Note</label>
                                                            <input type="text" class="form-control" name="order_vehicle_note" placeholder="vehicle description or note" value="">
                                                        </div>

                                                        <!-- Hidden Fields -->
                                                        <div class="form-group col-md-3 col-12" hidden>
                                                            <label>Estimated Time</label>
                                                            <input type="text" class="form-control" id="estimatedTime" name="order_duration" placeholder="time" value="">
                                                        </div>
                                                        <div class="form-group col-md-3 col-12" hidden>
                                                            <label>Price</label>
                                                            <input type="text" class="form-control" id="estimatedPrice" name="order_amount" placeholder="Price" value="">
                                                        </div>
                                                        <div class="form-group col-md-3 col-12" hidden>
                                                            <label>Services</label>
                                                            <input type="text" class="form-control" id="orderServices" name="order_services[]" placeholder="service" value="">
                                                        </div>
                                                        <div class="form-group col-md-3 col-12" hidden>
                                                            <label>Store Materials</label>
                                                            <input type="text" class="form-control" id="orderMaterials" name="order_materials[]" placeholder="materials" value="">
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="form-group mb-0 col-8">
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" name="remember" class="custom-control-input" id="newsletter">
                                                                <div class="text-muted form-text">
                                                                    <h6 id="estimationInfo">Estimating . . .</h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group mb-0 col-4">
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
                </section>
            </div>

            <!-- Footer -->
            <?= $this->include('admin/includes/footer') ?>
        </div>
    </div>

    <!-- JavaScript Assets -->
    <?= $this->include('admin/includes/asset_scripts') ?>
    
    <script src="<?= base_url('assets/admin/bundles/datatables/datatables.min.js') ?>"></script>
    <script src="<?= base_url('assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') ?>"></script>
    <script src="<?= base_url('assets/admin/bundles/jquery-ui/jquery-ui.min.js') ?>"></script>
    <script src="<?= base_url('assets/admin/bundles/js/page/datatables.js') ?>"></script>
    <script src="<?= base_url('assets/admin/bundles/prism/prism.js') ?>"></script>
    <script src="<?= base_url('assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.js') ?>"></script>
    <script src="<?= base_url('assets/admin/bundles/bootstrap-timepicker/js/bootstrap-timepicker.min.js') ?>"></script>
    <script src="<?= base_url('assets/admin/bundles/sweetalert/sweetalert.min.js') ?>"></script>
    <script src="<?= base_url('assets/admin/bundles/select2/dist/js/select2.full.min.js') ?>"></script>
    <script src="<?= base_url('assets/admin/bundles/js/page/sweetalert.js') ?>"></script>
    <script src="<?= base_url('assets/admin/bundles/js/page/chat.js') ?>"></script>
    <script src="<?= base_url('assets/admin/bundles/js/custom.js') ?>"></script>

    <script>
        window.agentURLInJSON = '<?= base_url('orders/json') ?>';

        // Initialize Select2
        $(document).ready(function() {
            $('.select2').select2();
            
            // Initialize vehicle search
            $('#vehicle-parent').select2({
                ajax: {
                    url: '<?= base_url('orders/json') ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            term: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data.results
                        };
                    },
                    cache: true
                },
                minimumInputLength: 1
            });
        });

        function getVin(sel) {
            $("#customerId").val('0');

            if (sel.value > 0) {
                $.ajax({
                    type: "get",
                    url: '<?= base_url('orders/vehicle_info') ?>',
                    data: { id: sel.value },
                    success: function(response) {
                        response = JSON.parse(response);
                        $("#customerId").val(response.result.vehicle_id);
                        $("#vehicleBrand").val(response.result.vehicle_brand_id).change();
                        $("#customerName").val(response.result.customer_name);
                        $("#customerPhone").val(response.result.customer_phone);
                        $("#engineNumber").val(response.result.vehicle_engine_no);
                        $("#plateNumber").val(response.result.vehicle_plate_no);
                        $("#manufacturedYears").val(response.result.vehicle_manufactured_year);
                    },
                    error: function() {
                        $('.alert').html('Error occurred. Please try again.');
                    }
                });
            } else {
                $("#customerFound").val('0');
                $(".vin_info").attr("readonly", false);
            }
        }

        function timePrice() {
            var selectedS = $('select#servicesSelected').val();

            $.ajax({
                type: "post",
                url: '<?= base_url('orders/estimationAPI') ?>',
                data: { 
                    id: selectedS,
                    <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                },
                success: function(response) {
                    console.log(response);
                    response = JSON.parse(response);
                    $("#estimatedPrice").val(response.result.estimated_price);
                    $("#estimatedTime").val(response.result.estimated_time);
                    $("#orderServices").val(response.result.services);
                    $("#orderMaterials").val(response.result.materials);
                    var amount = response.result.estimated_price.toFixed(2).replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,");
                    var convertedMinutes = ConvertMinutes(response.result.estimated_time);
                    $("#estimationInfo").text('Price: ' + amount + ' ETB, Estimation Time: '+ convertedMinutes);
                },
                error: function() {
                    $('.alert').html('Error occurred. Please try again.');
                }
            });
        }

        function ConvertMinutes(num) {
            const d = Math.floor(num / 1440);
            const h = Math.floor((num - (d * 1440)) / 60);
            const m = Math.round(num % 60);

            if (d > 0) {
                return (d + " days, " + h + " hours, " + m + " minutes");
            } else if (h > 0) {
                return (h + " hours, " + m + " minutes");
            } else {
                return (m + " minutes");
            }
        }

        // Search functionality
        $('#myInput').on('keyup', function() {
            const value = $(this).val().toLowerCase();
            $('.chat-list li').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });
    </script>
</body>
</html>