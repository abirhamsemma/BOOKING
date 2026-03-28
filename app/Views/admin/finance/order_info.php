<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - order_info<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Dashboard Overview<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
                    <div class="row">
                        <div class="col-12">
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
                            <?php endif; ?>
                            
                            <?php if (session()->getFlashdata('fail')): ?>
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
                    </div>
                

                <section class="section">
                    <div class="section-body">
                        <div class="row mt-sm-4">
                            <div class="col-12 col-md-12 col-lg-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h4>Maintenance Details</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="py-4">
                                            <p class="clearfix">
                                                <span class="float-left">Order Number</span>
                                                <span class="float-right text-muted"><?= $all_orders['order_id'] ?? '' ?></span>
                                            </p>
                                            <p class="clearfix">
                                                <span class="float-left">Payment Status</span>
                                                <span class="float-right text-muted">
                                                    <?php if (($all_orders['order_status'] ?? '') == 'completed'): ?>
                                                        <span class="btn btn-sm btn-success"><?= ucwords('PAID') ?></span>
                                                    <?php else: ?>
                                                        <span class="btn btn-sm btn-danger"><?= ucwords('UNPAID') ?></span>
                                                    <?php endif; ?>
                                                </span>
                                            </p>
                                            <p class="clearfix">
                                                <span class="float-left">Reception Name</span>
                                                <span class="float-right text-muted"><?= ucwords($all_orders['reception_name'] ?? '') ?></span>
                                            </p>
                                            <p class="clearfix">
                                                <span class="float-left">Mechanic Name</span>
                                                <span class="float-right text-muted"><?= ucwords($all_orders['mechanic_name'] ?? '') ?></span>
                                            </p>
                                            <p class="clearfix">
                                                <span class="float-left">Technician Name</span>
                                                <span class="float-right text-muted"><?= ucwords($all_orders['technician_name'] ?? '') ?></span>
                                            </p>
                                            <p class="clearfix">
                                                <span class="float-left">Finance Name</span>
                                                <span class="float-right text-muted"><?= ucwords($all_orders['finance_name'] ?? '') ?></span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-8">
                                <div class="card">
                                    <div class="padding-20">
                                        <div class="tab-content tab-bordered" id="myTab3Content">
                                            <div class="tab-pane fade show active" id="about" role="tabpanel" aria-labelledby="home-tab2">
                                                <div class="row">
                                                    <div class="col-md-4 col-6 b-r">
                                                        <strong>Full Name</strong>
                                                        <br>
                                                        <p class="text-muted"><?= ($all_orders['customer_first_name'] ?? '') . ' ' . ($all_orders['customer_middle_name'] ?? '') ?></p>
                                                    </div>
                                                    <div class="col-md-4 col-6 b-r">
                                                        <strong>Mobile</strong>
                                                        <br>
                                                        <p class="text-muted"><?= $all_orders['customer_phone'] ?? '' ?></p>
                                                    </div>
                                                    <div class="col-md-4 col-6 b-r">
                                                        <strong>VIN</strong>
                                                        <br>
                                                        <p class="text-muted"><?= $all_orders['vehicle_vin'] ?? '' ?></p>
                                                    </div>
                                                    <div class="col-md-4 col-6 b-r">
                                                        <strong>Vehicle Brand</strong>
                                                        <br>
                                                        <p class="text-muted"><?= $all_orders['setting_vehicle_brand_name'] ?? '' ?></p>
                                                    </div>
                                                    <div class="col-md-4 col-6 b-r">
                                                        <strong>Vehicle Plate</strong>
                                                        <br>
                                                        <p class="text-muted"><?= $all_orders['vehicle_plate_no'] ?? '' ?></p>
                                                    </div>
                                                    <div class="col-md-4 col-6 b-r">
                                                        <strong>Order Status</strong>
                                                        <br>
                                                        <p class="text-muted"><?= ucwords($all_orders['order_status'] ?? '') ?></p>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <h4>Finance</h4>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <strong>Service</strong>
                                                        <ul>
                                                            <li><?= ucwords(str_replace(array('{','}','"'), array('','',''), $all_orders['all_service_names'] ?? '')) ?></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <strong>Amount</strong>
                                                        <ul>
                                                            <li><?= number_format($all_orders['order_amount'] ?? 0, 2) ?> ETB</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

           <?= $this->endSection() ?>

