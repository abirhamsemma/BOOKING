<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - inventory_history<?= $this->endSection() ?>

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
                    <div class="row">
                        <div class="col-12">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                                    <li class="breadcrumb-item"><a href="<?= base_url('setting') ?>">Settings</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Inventory History</li>
                                </ol>
                            </nav>
                             <div class="card-body">
                                <?php if(session()->getFlashdata('success')): ?>
                                <div class="alert alert-success alert-dismissible show fade">
                                    <div class="alert-body">
                                        <button class="close" data-dismiss="alert">
                                            <span>×</span>
                                        </button>
                                        <b>Success</b>, <?= session()->getFlashdata('success') ?>
                                    </div>
                                </div>
                                <?php elseif(session()->getFlashdata('fail')): ?>
                                <div class="alert alert-danger alert-dismissible show fade">
                                    <div class="alert-body">
                                        <button class="close" data-dismiss="alert">
                                            <span>×</span>
                                        </button>
                                        <b>Failed</b>, <?= session()->getFlashdata('fail') ?>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                             <div class="card">
                                <div class="card-header">
                                    <h4>Inventory History</h4>
                                </div>
                                
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="table-1">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">#</th>
                                                    <th>Date</th>
                                                    <th>Branch</th>
                                                    <th>Type</th>
                                                    <th>Item</th>
                                                    <th>Quantity</th>
                                                    <th>Order Info</th>
                                                    <th>Description</th>
                                                    <th>Responsible User</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                if (!empty($inventory_histories)) {
                                                    $count = 0;
                                                    foreach ($inventory_histories as $inventory): 
                                                        $count++;
                                                ?>
                                                <tr>
                                                    <td><?= $count ?></td>
                                                    <td><?= date('d-m-Y h:i:s', strtotime($inventory->inventory_history_created_date)) ?></td>
                                                    <td>
                                                        <?php if($inventory->inventory_history_type_id == 2): ?>
                                                            <b>From :</b> <?= ucwords($inventory->branch_name ?? '') ?><br>
                                                            <b>To :</b> <?= ucwords($inventory->receiver_branch_name ?? '') ?>
                                                        <?php else: ?>
                                                            <?= ucwords($inventory->branch_name ?? '') ?>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php 
                                                        if($inventory->inventory_history_type_id == 1) {
                                                            echo 'Purchase';
                                                        } else if($inventory->inventory_history_type_id == 2) {
                                                            echo 'Transfer';
                                                        } else {
                                                            echo 'Service';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?= $inventory->inventory_product_name ?? '' ?></td>
                                                    <td><?= $inventory->inventory_history_quantity ?></td>
                                                    <td>
                                                        <?php if($inventory->inventory_history_type_id == 3): ?>
                                                            <?php if(!empty($inventory->vehicle_vin) || !empty($inventory->finance_name)): ?>
                                                                <b>Customer:</b> <?= ucwords($inventory->customer_name ?? 'N/A') ?> | 
                                                                <b>VIN :</b> <?= ucwords($inventory->vehicle_vin ?? 'N/A') ?> | <br>
                                                                <b>Vehicle :</b> <?= ucwords($inventory->setting_vehicle_brand_name ?? 'N/A') ?>(<?= ucwords($inventory->vehicle_plate_no ?? 'N/A') ?>) |
                                                                <b>Finance name :</b> <?= ucwords($inventory->finance_name ?? 'N/A') ?> | <br>
                                                                <b>Reception name :</b> <?= ucwords($inventory->reception_name ?? 'N/A') ?> | 
                                                                <b>Technician name :</b> <?= ucwords($inventory->technician_name ?? 'N/A') ?> | <br>
                                                                <b>Mechanic name :</b> <?= ucwords($inventory->mechanic_name ?? 'N/A') ?> | 
                                                                <b>Order ID :</b> <?= ucwords($inventory->order_id ?? 'N/A') ?>
                                                            <?php else: ?>
                                                                -
                                                            <?php endif; ?>
                                                        <?php else: ?>
                                                            -
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= $inventory->inventory_history_description ?></td>
                                                    <td><?= ucwords(($inventory->user_first_name ?? '') . '&nbsp;' . ($inventory->user_middle_name ?? '')) ?></td>
                                                </tr>
                                                <?php 
                                                    endforeach;
                                                } else {
                                                    echo '<tr><td colspan="9" class="text-center">No inventory history found</td></tr>';
                                                }
                                                ?>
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

<?= $this->endSection() ?>

