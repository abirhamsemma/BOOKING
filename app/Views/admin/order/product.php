<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - product<?= $this->endSection() ?>

<?= $this->section('page_title') ?>product <?= $this->endSection() ?>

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
                            <!-- Left Side - Order List -->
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
                                                        <?php if (!empty($all_orders)): ?>
                                                            <?php foreach ($all_orders as $order): ?>
                                                                <?php
                                                                $class_name = '';
                                                                $progress_name = '';
                                                                if ($order->order_status == 'pending') {
                                                                    $class_name = 'bg-warning';
                                                                    $progress_name = 'Not Assigned';
                                                                } else if ($order->order_status == 'dispatching') {
                                                                    $class_name = 'bg-warning';
                                                                    $progress_name = 'Dispatching';
                                                                } else if ($order->order_status == 'active') {
                                                                    $class_name = 'bg_success';
                                                                    $progress_name = 'On Progress';
                                                                } else if ($order->order_status == 'completed') {
                                                                    $class_name = 'bg_info';
                                                                    $progress_name = 'Completed';
                                                                } else if ($order->order_status == 'on_payment') {
                                                                    $class_name = 'bg_info';
                                                                    $progress_name = 'On Payment';
                                                                } else if ($order->order_status == 'delayed') {
                                                                    $class_name = 'bg_danger';
                                                                    $progress_name = 'Delayed';
                                                                }
                                                                ?>
                                                                <div class="progress" data-height="15" style="height: 15px;">
                                                                    <div class="progress-bar <?= $class_name ?>" data-width="100%" value="Warning" style="width: 50%;">
                                                                        <b><?= ucwords($progress_name) ?> - <?= ucwords($order->vehicle_vin ?? 'N/A') ?> - <?= date('d-m-Y | H:i', strtotime($order->order_repair_date ?? 'now')) ?></b>
                                                                    </div>
                                                                </div>
                                                                <li class="clearfix" onclick="getPaging(this.id)" value="<?= $order->order_id ?>" id="<?= $order->order_id ?>">
                                                                    <div class="about">
                                                                        <div class="name">
                                                                            <b>
                                                                                <i class="fa fa-sort-numeric-down" style="color:#FFA116"></i>&nbsp;<?= $order->order_id ?>
                                                                                <i class="fa fa-car" style="color:#FFA116"></i>&nbsp;
                                                                                <?= ucwords(($order->setting_vehicle_brand_name ?? 'Unknown') . '(' . ($order->vehicle_plate_no ?? 'N/A') . ')') ?>
                                                                                <i class="fa fa-user" style="color:#FFA116"></i>&nbsp;<?= ucwords(($order->customer_first_name ?? '') . ' ' . ($order->customer_middle_name ?? '')) ?>
                                                                                <i class="fas fa-money-bill" style="color:#FFA116"></i> <?= number_format($order->order_amount ?? 0, 2) ?> ETB
                                                                                <i class="far fa-clock" style="color:#FFA116"></i> <?= str_replace('.', ' Hours ', $order->formatted_order_duration ?? '0') . ' Minutes' ?>
                                                                                <i class="fa fa-wrench" style="color:#FFA116"></i>&nbsp;<?= $order->technician_name ?? 'N/A' ?>
                                                                                <i class="fas fa-map-marker" style="color:#FFA116"></i>&nbsp;<?= $order->branch_name ?? 'N/A' ?>
                                                                            </b>
                                                                        </div>
                                                                        <div class="status">
                                                                            <i class="fa fa-cogs" style="color:#FFA116"></i>&nbsp;
                                                                            <?php
                                                                            if (!empty($order->all_service_names)) {
                                                                                echo ucwords(str_replace(['{', '}', '"'], '', $order->all_service_names));
                                                                            } else {
                                                                                echo 'No services';
                                                                            }
                                                                            ?>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                            <?php endforeach; ?>
                                                        <?php else: ?>
                                                            <li class="clearfix">
                                                                <div class="about">
                                                                    <div class="name text-center">
                                                                        <b>No orders found</b>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        <?php endif; ?>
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

                                <?php if (isset($error)): ?>
                                    <div class="alert alert-warning alert-dismissible show fade">
                                        <div class="alert-body">
                                            <button class="close" data-dismiss="alert">
                                                <span>×</span>
                                            </button>
                                            <b>Warning</b>, <?= $error ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <div class="card author-box people-list">
                                    <div class="card-header">
                                        <h4>Product Order</h4>
                                        <div class="card-header-action">
                                            <div class="btn-group btn-sm">
                                                <a href="#" class="btn btn-info btn-sm">Duplicate</a>
                                                <a href="#" class="btn btn-warning btn-sm">Edit</a>
                                                <a href="#" class="btn btn-success btn-sm">Complete</a>
                                                <a href="#" class="btn btn-danger btn-sm">Cancel</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="padding-0">
                                        <div class="tab-content tab-bordered" id="myTab3Content">
                                            <form action="<?= site_url('product') ?>" method="POST" class="needs-validation">
                                                <?= csrf_field() ?>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <?php if (!empty($inventories)): ?>
                                                            <?php foreach ($inventories as $inventory): ?>
                                                                <div class="col-md-4">
                                                                    <div class="m-b-20 card">
                                                                        <div class="card-body card-type-3">
                                                                            <ul class="chat-list list-unstyled m-b-0">
                                                                                <li class="clearfix">
                                                                                    <div class="about">
                                                                                        <div class="name">
                                                                                            <b>
                                                                                                <i class="fa fa-cube" style="color:#FFA116"></i>&nbsp;
                                                                                                <?= ucwords(($inventory->product->inventory_product_name ?? 'Unknown Product') . ' (' . ($inventory->product->inventory_product_description ?? 'No description') . ')') ?>
                                                                                                <br>
                                                                                                <i class="fas fa-money-bill" style="color:#FFA116"></i>
                                                                                                <?= number_format($inventory->product->inventory_product_price ?? 0, 2) ?> ETB
                                                                                                <br>
                                                                                                <i class="fa fa-sort-numeric-down" style="color:#FFA116"></i>
                                                                                                <?= $inventory->inventory_product_quantity ?? 0 ?> Qty
                                                                                            </b>
                                                                                        </div>
                                                                                        <div class="status mt-2">
                                                                                            <div class="form-group">
                                                                                                <div class="input-group mb-3">
                                                                                                    <input type="number" 
                                                                                                           class="form-control form-control-sm" 
                                                                                                           placeholder="Order Quantity" 
                                                                                                           aria-label="Order Quantity"
                                                                                                           name="product_quantity[<?= $inventory->inventory_id ?>]"
                                                                                                           min="1" 
                                                                                                           max="<?= $inventory->inventory_product_quantity ?? 1 ?>">
                                                                                                    <div class="input-group-append">
                                                                                                        <button class="btn btn-primary btn-sm" type="button">
                                                                                                            <i class="fa fa-plus"></i> Add
                                                                                                        </button>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php endforeach; ?>
                                                        <?php else: ?>
                                                            <div class="col-12">
                                                                <div class="alert alert-info">
                                                                    <i class="fa fa-info-circle"></i> No inventory products found.
                                                                </div>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>

                                                    <div class="row mt-4">
                                                        <div class="form-group mb-0 col-7">
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" name="agree_terms" class="custom-control-input" id="agreeTerms" required>
                                                                <label class="custom-control-label" for="agreeTerms">I agree with the terms and conditions</label>
                                                                <div class="text-muted form-text mt-2">
                                                                    <h6 id="estimationInfo" class="text-info">Total Price: 0.00 ETB</h6>
                                                                    <h6 id="materialInfos" class="text-success">
                                                                        <span class="text-success" id="materialInfoActive">All items available</span>
                                                                        <span class="text-danger" id="materialInfoInactive"></span>
                                                                    </h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group mb-0 col-5">
                                                            <div class="modal-footer bg-whitesmoke br">
                                                                <select class="form-control" name="user_id" required>
                                                                    <option value="">Served By</option>
                                                                    <?php if (!empty($users)): ?>
                                                                        <?php foreach ($users as $user): ?>
                                                                            <option value="<?= $user->user_id ?>">
                                                                                <?= ucwords(($user->user_first_name ?? '') . ' ' . ($user->user_middle_name ?? '')) ?>
                                                                            </option>
                                                                        <?php endforeach; ?>
                                                                    <?php else: ?>
                                                                        <option value="">No users available</option>
                                                                    <?php endif; ?>
                                                                </select>
                                                                <div class="mt-2">
                                                                    <button type="submit" class="btn btn-primary" name="new_order" value="1">
                                                                        <i class="fa fa-shopping-cart"></i> Place Order
                                                                    </button>
                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                                </div>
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





















