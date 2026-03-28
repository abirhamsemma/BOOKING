<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - Invoice<?= $this->endSection() ?>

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
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                                <li class="breadcrumb-item"><a href="<?= base_url('finance') ?>">Finance</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Invoice</li>
                            </ol>
                        </nav>
                        <div class="text-md-right">
                            <a onclick="printDiv('printablediv')" class="btn btn-warning btn-icon icon-left">
                                <i class="fas fa-print"></i> Print
                            </a>
                            <br><br>
                        </div>
                        <div class="invoice" id="printablediv">
                            <div class="invoice-print">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="invoice-title">
                                            <h2>Invoice</h2>
                                            <div class="invoice-number">
                                                Order #<?= $all_orders['order_id'] ?? '' ?>
                                                <br>
                                                <?php if (($all_orders['order_status'] ?? '') == 'completed'): ?>
                                                    <span class="btn btn-sm btn-success"><?= ucwords('PAID') ?></span>
                                                <?php else: ?>
                                                    <span class="btn btn-sm btn-danger"><?= ucwords('UNPAID') ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <address>
                                                    <strong>Billed To:</strong><br>
                                                    <?= ucwords(($all_orders['customer_first_name'] ?? '') . ' ' . ($all_orders['customer_middle_name'] ?? '')) ?><br>
                                                    <?= ($all_orders['customer_phone'] ?? '') ? ucwords($all_orders['customer_phone']) . '<br>' : '' ?>
                                                    <?= ($all_orders['setting_vehicle_brand_name'] ?? '') . ' - ' . ($all_orders['vehicle_plate_no'] ?? '') ?><br>
                                                    <?= $all_orders['vehicle_vin'] ?? '' ?><br>
                                                    Addis Ababa, Ethiopia
                                                </address>
                                            </div>
                                            <div class="col-md-6 text-md-right">
                                                <address>
                                                    <div class="card-body">
                                                        <figure class="avatar mr-2 avatar-xl">
                                                            <img src="<?= base_url() ?>public/assets/admin/bundles/img/logo.png" style="background-color: white;" alt="Logo">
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
                                                    <?= ucwords($all_orders['order_payment_type'] ?? '') ?><br>
                                                </address>
                                            </div>
                                            <div class="col-md-6 text-md-right">
                                                <address>
                                                    <strong>Order Date:</strong><br>
                                                    <?= date('d-m-Y H:i', strtotime($all_orders['order_repair_date'] ?? 'now')) ?><br><br>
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
                                                    <td><?= ucwords(str_replace(array('{','}','"'), array('','',''), $all_orders['all_service_names'] ?? '')) ?></td>
                                                    <td class="text-center"><b><?= number_format($all_orders['order_amount'] ?? 0, 2) ?> ETB</b></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="row mt-4">
                                            <div class="col-lg-8">
                                                <?php if (($all_orders['order_payment_type'] ?? '') == 'transfer' && !empty($all_orders['order_payment_type']) && ($all_orders['order_status'] ?? '') == 'completed'): ?>
                                                    <div class="images">
                                                        <div class="gallery">
                                                            <div class="gallery-item" style="width:300px; height:250px" 
                                                                data-image="<?= $all_orders['order_payment_sleep'] ?>" 
                                                                data-title="Receipt Date: <?= date('d-m-Y H:i', strtotime($all_orders['order_repair_date'] ?? 'now')) ?>, Accepted By: <?= ucwords($all_orders['finance_name'] ?? '') ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                        </div>
                    </div>
                </section>
           <?= $this->endSection() ?>

<?= $this->section('scripts') ?>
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
            //Restore original HTML
            document.body.innerHTML = oldPage;
        }
    </script>

<?= $this->endSection() ?>