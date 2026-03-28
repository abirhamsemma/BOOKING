<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - Dashboard<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Dashboard Overview<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
                <section class="section">
                    <div class="section-body">
                        <div class="row" style="margin: -24px;">
                            <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4">
                                <div class="card">
                                    <div class="body">
                                        <div id="plist" class="people-list">
                                            <div class="chat-search">
                                                <input type="text" id="myInput" class="form-control" placeholder="Search..." />
                                            </div>
                                              <div class="m-b-20">
                                                <div id="chat-scroll">
                                                    <ul class="chat-list list-unstyled m-b-0">
                                                        <?php foreach ($all_orders as $order): ?>
                                                            <?php
                                                            $class_name = '';
                                                            $progress_name = '';
                                                            switch ($order->order_status) {
                                                                case 'pending':
                                                                    $class_name = 'bg-warning';
                                                                    $progress_name = 'Not Assigned';
                                                                    break;
                                                                case 'dispatching':
                                                                    $class_name = 'bg-warning';
                                                                    $progress_name = 'Dispatching';
                                                                    break;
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
                                                                <div class="progress-bar <?= $class_name ?>" data-width="100%" value="Warning" style="width: 50%;">
                                                                    <b><?= ucwords($progress_name) ?> - <?= ucwords($order->vehicle_vin) ?> - <?= date('d-m-Y | H:i', strtotime($order->order_repair_date)) ?></b>
                                                                </div>
                                                            </div>
                                                            <li class="clearfix" onclick="getPaging(this.id)" value="<?= $order->order_id ?>" id="<?= $order->order_id ?>">
                                                                <div class="about">
                                                                    <div class="name">
                                                                        <b>
                                                                            <i class="fa fa-sort-numeric-down" style="color:#FFA116"></i>&nbsp;<?= $order->order_id ?>
                                                                            <i class="fa fa-car" style="color:#FFA116"></i>&nbsp;
                                                                            <?= ucwords($order->setting_vehicle_brand_name) . '(' . $order->vehicle_plate_no . ')' ?>
                                                                            <i class="fa fa-user" style="color:#FFA116"></i>&nbsp;<?= ucwords($order->customer_first_name . ' ' . $order->customer_middle_name) ?>
                                                                            <i class="fas fa-money-bill" style="color:#FFA116"></i> <?= number_format($order->order_amount, 2) ?> ETB
                                                                            <i class="far fa-clock" style="color:#FFA116"></i> <?= str_replace('.', ' Hours ', $order->formatted_order_duration) . ' Minutes' ?>
                                                                            <i class="fa fa-wrench" style="color:#FFA116"></i>&nbsp;<?= $order->technician_name ?>
                                                                            <i class="fas fa-map-marker" style="color:#FFA116"></i>&nbsp;<?= $order->branch_name ?>
                                                                        </b>
                                                                    </div>
                                                                    <div class="status">
                                                                        <i class="fa fa-cogs" style="color:#FFA116"></i>&nbsp;<?= ucwords(str_replace(['{', '}', '"'], '', $order->all_service_names)) ?>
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
                            <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8">
                                <!-- Flash Messages -->
                                    <?php if (session()->has('success')): ?>
                                    <div class="alert alert-success alert-dismissible show fade">
                                        <div class="alert-body">
                                            <button class="close" data-dismiss="alert">
                                                <span>×</span>
                                            </button>
                                            <b>Success</b>, <?= session('success') ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                    <?php if (session()->has('fail')): ?>
                                    <div class="alert alert-danger alert-dismissible show fade">
                                        <div class="alert-body">
                                            <button class="close" data-dismiss="alert">
                                                <span>×</span>
                                            </button>
                                            <b>Failed</b>, <?= session('fail') ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                 <div class="card author-box people-list">
                                    <div class="card-header">
                                        <h4>Service Orders</h4>
                                        <div class="card-header-action">
                                            <div class="btn-group">
                                                <a href="#" class="btn btn-success">Complete</a>
                                                <a href="#" class="btn btn-danger">Cancel</a>
                                            </div>
                                        </div>
                                    </div>
                                     <div class="padding-0">
                                        <div class="tab-content tab-bordered" id="myTab3Content">
                                            <form action="<?= site_url('admin/order/service') ?>" method="POST" class="needs-validation">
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
                                                              <div class="form-group col-md-6 col-12">
                                                            <label>Service</label>
                                                            <select class="form-control select2" name="order_services[]" onchange="timePrice()" id="servicesSelected" multiple style="width:100%" required>
                                                                <?php foreach ($vehicle_services as $vehicle_service): ?>
                                                                    <option value="<?= $vehicle_service->setting_service_payment_id ?>">
                                                                        <?= ucwords($vehicle_service->setting_service_payment_name) ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                            <div class="invalid-feedback">
                                                                Please fill in the last name
                                                            </div>
                                                        </div>
                                                         <div class="form-group col-md-3 col-12" disabled hidden>
                                                            <label>Vehicle Status</label>
                                                            <select class="form-control select2 vin_info" id="vehicleStatus" name="order_vehicle_status" value="">
                                                                <option value="0"></option>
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
                                                            <input type="number" class="form-control" value="" name="order_vehicle_kilometer" placeholder="Vehicle kilometer" required>
                                                        </div>

                                                        <div class="form-group col-md-3 col-12" disabled hidden>
                                                            <label>2nd shift alignment</label>
                                                            <select class="form-control vin_info select2" id="vehicleSecond" name="order_vehicle_second_r_shift_alignment" value="">
                                                                <option value="0"></option>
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
                                                        <div class="form-group col-md-3 col-12" disabled hidden>
                                                            <label>4th shift alignment</label>
                                                            <select class="form-control vin_info select2" placeholder="some message" id="vehicleFourth" name="order_vehicle_fourth_r_shift_alignment" value="">
                                                                <option value="0"></option>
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

                                                        <div class="form-group col-md-3 col-12">
                                                            <label>Note</label>
                                                            <input type="text" class="form-control" name="order_vehicle_note" placeholder="vehicle description or note" value="">
                                                        </div>

                                                        <!-- Hidden fields -->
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
                                                            <label>Available Store Materials</label>
                                                            <input type="text" class="form-control" id="availableAllMaterials" name="order_available_store_material[]" placeholder="materials" value="">
                                                        </div>
                                                        <div class="form-group col-md-3 col-12" hidden>
                                                            <label>Unavailable Store Materials</label>
                                                            <input type="text" class="form-control" id="unavailableAllMaterials" name="order_unavailable_store_material[]" placeholder="materials" value="">
                                                        </div>
                                                        <div class="form-group col-md-3 col-12" hidden>
                                                            <label>All Store Materials</label>
                                                            <input type="text" class="form-control" id="allStoreMaterials" name="order_all_store_material[]" placeholder="materials" value="">
                                                        </div>
                                                    </div>
                                                     <div class="row">
                                                        <div class="form-group mb-0 col-7">
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" name="remember" class="custom-control-input" id="newsletter">
                                                                <div class="text-muted form-text">
                                                                    <h6 id="estimationInfo" class="text-info">Estimating . . .</h6>
                                                                    <h6 id="materialInfos" class="text-success">
                                                                        <span class="text-info" id="materialInfoAll">Inventory Stock Checking . . .</span> 
                                                                        <span class="text-success" id="materialInfoActive"></span>
                                                                        <span class="text-danger" id="materialInfoInactive"></span>
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                            <div class="form-group mb-0 col-5">

                                                            <select class="form-control" name="user_id" required>
                                                                <option value="">Served&nbsp;By</option>
                                                                

                                                                <?php
                                                                // Preselect a user if available from old input or session
                                                                $selectedUser = set_value('user_id') ?? (session()->get('id') ?? session()->get('user_id') ?? null);

                                                                if ($selectedUser) {
                                                                    $label = null;
                                                                    foreach ($users as $u) {
                                                                        $uid = $u->id ?? $u->user_id ?? $u->userId ?? '';
                                                                        if ((string)$uid === (string)$selectedUser) {
                                                                            if (!empty($u->first_name) || !empty($u->last_name)) {
                                                                                $label = trim(($u->first_name ?? '') . ' ' . ($u->last_name ?? ''));
                                                                            } elseif (!empty($u->name)) {
                                                                                $label = $u->name;
                                                                            } elseif (!empty($u->username)) {
                                                                                $label = $u->username;
                                                                            }
                                                                            break;
                                                                        }
                                                                    }
                                                                    if (empty($label)) {
                                                                        $label = 'User ' . $selectedUser;
                                                                    }
                                                                    echo '<option value="' . esc($selectedUser) . '" selected>' . esc(ucwords($label)) . ' (Selected)</option>';
                                                                }
                                                                ?>
                                                                <?php foreach ($users as $user):
                                                                    $uid = $user->id ?? $user->user_id ?? $user->userId ?? '';
                                                                    if (empty($uid)) continue;
                                                                    $fullname = '';
                                                                    if (!empty($user->first_name) || !empty($user->last_name)) {
                                                                        $fullname = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
                                                                    } elseif (!empty($user->name)) {
                                                                        $fullname = $user->name;
                                                                    } elseif (!empty($user->username)) {
                                                                        $fullname = $user->username;
                                                                    } else {
                                                                        $fullname = 'User ' . $uid;
                                                                    }
                                                                ?>
                                                                    <option value="<?= esc($uid) ?>"><?= esc(ucwords($fullname)) ?></option>
                                                                <?php endforeach; ?>
                                                               
                                                            </select>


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

 <?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
        window.agentURLInJSON = '<?= site_url('orders/json') ?>';

        // Search functionality
        document.getElementById('myInput').addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            const items = document.querySelectorAll('.chat-list li');
            
            items.forEach(item => {
                const text = item.textContent.toLowerCase();
                if (text.includes(filter)) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        });

        // Add to cart functionality
        document.querySelectorAll('.btn-primary').forEach(button => {
            button.addEventListener('click', function() {
                const input = this.closest('.input-group').querySelector('input');
                const productId = input.name.match(/\[(.*?)\]/)[1];
                const quantity = input.value;
                
                if (quantity > 0) {
                    // Add to cart logic here
                    alert('Added ' + quantity + ' items to cart');
                } else {
                    alert('Please enter a valid quantity');
                }
            });
        });

        function getPaging(orderId) {
            // Highlight selected order
            document.querySelectorAll('.chat-list li').forEach(li => {
                li.classList.remove('active');
            });
            document.querySelector(`li[id="${orderId}"]`).classList.add('active');
            
            // Load order details
            fetch('<?= site_url('orders/orderInfo') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'id=' + orderId
            })
            .then(response => response.json())
            .then(data => {
                console.log('Order details:', data);
                // Update UI with order details
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }

        // Initialize select2
        $(document).ready(function() {
            $('select').select2();
        });
</script> 

<?= $this->endSection() ?>
  