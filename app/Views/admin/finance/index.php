<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - Finance<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Finance Management<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('finance') ?>">Finance</a></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<!-- DataTables CSS -->
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">

<!-- Additional CSS -->
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/chocolat/dist/css/chocolat.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/dropzonejs/dropzone.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/prism/prism.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/bootstrap-timepicker/css/bootstrap-timepicker.min.css">

<style type="text/css">
    .image-upload > input[type=file] {
        display: none;
        cursor: pointer;
    }
    #more {display: none;}
    
    /* Enhanced Table Styles */
    .table-enhanced {
        font-size: 0.9rem;
    }
    .table-enhanced th {
        /* background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); */
        color: white;
        border: none;
        font-weight: 600;
        padding: 12px 8px;
    }
    .table-enhanced td {
        padding: 10px 8px;
        vertical-align: middle;
    }
    .status-badge {
        padding: 4px 8px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }
    .amount-cell {
        font-weight: 700;
        color: #2ecc71;
    }
    .action-buttons {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
    }
    .action-buttons .btn {
        border-radius: 6px;
        padding: 6px 10px;
        font-size: 0.8rem;
    }
    .customer-info {
        max-width: 200px;
    }
    .customer-name {
        font-weight: 600;
        color: #2c3e50;
    }
    .customer-phone {
        font-size: 0.8rem;
        color: #7f8c8d;
    }
    .vehicle-info {
        font-size: 0.85rem;
        color: #34495e;
    }
    .receipt-thumbnail {
        width: 40px;
        height: 40px;
        border-radius: 6px;
        object-fit: cover;
        cursor: pointer;
        transition: transform 0.2s;
    }
    .receipt-thumbnail:hover {
        transform: scale(1.1);
    }
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
        transform: translateY(-1px);
        transition: all 0.2s;
    }
    .dataTables_filter input {
        border-radius: 20px;
        border: 1px solid #ddd;
        padding: 6px 12px;
    }
    .dataTables_length select {
        border-radius: 6px;
        border: 1px solid #ddd;
        padding: 4px 8px;
    }
    /* Status Colors */
    .status-completed { background: #d4edda; color: #155724; }
    .status-on_payment { background: #cce7ff; color: #004085; }
    .status-active { background: #f8d7da; color: #721c24; }
    .status-pending { background: #fff3cd; color: #856404; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Flash Messages -->
<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible show fade">
        <div class="alert-body">
            <button class="close" data-dismiss="alert">
                <span>×</span>
            </button>
            <i class="fas fa-check-circle mr-2"></i>
            <b>Success</b>, <?= session()->getFlashdata('success'); ?>
        </div>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('fail')): ?>
    <div class="alert alert-danger alert-dismissible show fade">
        <div class="alert-body">
            <button class="close" data-dismiss="alert">
                <span>×</span>
            </button>
            <i class="fas fa-exclamation-circle mr-2"></i>
            <b>Failed</b>, <?= session()->getFlashdata('fail'); ?>
        </div>
    </div>
<?php endif; ?>

<!-- Enhanced Stats Cards -->
<!-- Dynamic Stats Cards - Calculated from Table Data -->
<div class="row">
    <!-- Today's Paid -->
    <div class="col-xl-3 col-lg-6">
        <div class="card card-statistic-1">
            <div class="card-icon bg-success">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Paid Amount</h4>
                </div>
                <div class="card-body" id="cardTodayPaid">
                    <?= number_format($finance_paid ?? 0, 2) ?> ETB
                </div>
                <div class="card-footer">
                    <small class="text-success" id="cardPaidCount">
                        <i class="fas fa-check-circle mr-1"></i>
                        <?= $completed_count ?? 0 ?> completed
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Today's Unpaid -->
    <div class="col-xl-3 col-lg-6">
        <div class="card card-statistic-1">
            <div class="card-icon bg-warning">
                <i class="fas fa-clock"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Unpaid Amount</h4>
                </div>
                <div class="card-body" id="cardTodayUnpaid">
                    <?= number_format($finance_unpaid ?? 0, 2) ?> ETB
                </div>
                <div class="card-footer">
                    <small class="text-warning" id="cardUnpaidCount">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        <?= ($pending_count ?? 0) + ($on_payment_count ?? 0) + ($active_count ?? 0) ?> pending
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Today's Total -->
    <div class="col-xl-3 col-lg-6">
        <div class="card card-statistic-1">
            <div class="card-icon bg-primary">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Total Amount</h4>
                </div>
                <div class="card-body" id="cardTodayTotal">
                    <?= number_format($finance_all ?? 0, 2) ?> ETB
                </div>
                <div class="card-footer">
                    <small class="text-primary" id="cardTotalCount">
                        <i class="fas fa-receipt mr-1"></i>
                        <?= $total_orders ?? 0 ?> orders
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Total Orders -->
    <div class="col-xl-3 col-lg-6">
        <div class="card card-statistic-1">
            <div class="card-icon bg-info">
                <i class="fas fa-list"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Total Orders</h4>
                </div>
                <div class="card-body" id="cardTotalOrders">
                    <?= $total_orders ?? 0 ?>
                </div>
                <div class="card-footer">
                    <small class="text-info" id="cardStatusCount">
                        <i class="fas fa-tasks mr-1"></i>
                        <?= $completed_count ?? 0 ?> paid, <?= ($pending_count ?? 0) + ($on_payment_count ?? 0) + ($active_count ?? 0) ?> pending
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<!-- <div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Quick Actions</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 col-sm-6 mb-2">
                        <button class="btn btn-outline-primary btn-block" id="filterCompleted">
                            <i class="fas fa-check-circle mr-2"></i>Show Completed
                        </button>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-2">
                        <button class="btn btn-outline-warning btn-block" id="filterPending">
                            <i class="fas fa-clock mr-2"></i>Show Pending
                        </button>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-2">
                        <button class="btn btn-outline-info btn-block" id="filterOnPayment">
                            <i class="fas fa-money-check mr-2"></i>Show On Payment
                        </button>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-2">
                        <button class="btn btn-outline-secondary btn-block" id="showAll">
                            <i class="fas fa-list mr-2"></i>Show All
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->

<!-- Enhanced Orders Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Order Transactions</h4>
                <div class="card-header-action">
                    <div class="btn-group">
                        <button class="btn btn-primary" id="exportExcel">
                            <i class="fas fa-file-excel mr-2"></i>Export Excel
                        </button>
                        <button class="btn btn-success" id="refreshTable">
                            <i class="fas fa-sync-alt mr-2"></i>Refresh
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-enhanced" id="financeTable">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>Service Date</th>
                                <th>Client Information</th>
                                <th>Vehicle Details</th>
                                <th>Amount</th>
                                <th>Duration</th>
                                <th>Services</th>
                                <th>Status</th>
                                <th>Receipt</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($all_orders)): ?>
                                <?php $count = 0; ?>
                                <?php foreach ($all_orders as $all_order): ?>
                                    <tr data-status="<?= $all_order['order_status'] ?>">
                                        <td class="text-center"><?= ++$count ?></td>
                                        <td>
                                            <div class="text-nowrap">
                                                <i class="fas fa-calendar-alt mr-2 text-primary"></i>
                                                <?= date('d M Y', strtotime($all_order['order_repair_date'])) ?>
                                            </div>
                                            <small class="text-muted">
                                                <?= date('H:i', strtotime($all_order['order_repair_date'])) ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="customer-info">
                                                <div class="customer-name">
                                                    <i class="fas fa-user mr-2 text-info"></i>
                                                    <?= ucwords($all_order['customer_name']) ?>
                                                </div>
                                                <div class="customer-phone">
                                                    <i class="fas fa-phone mr-2"></i>
                                                    <?= $all_order['customer_phone'] ?: 'No Phone' ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="vehicle-info">
                                                <div><i class="fas fa-car mr-2 text-warning"></i>
                                                    <?= $all_order['setting_vehicle_brand_name'] ?>
                                                </div>
                                                <small class="text-muted">
                                                    <i class="fas fa-tag mr-2"></i>
                                                    <?= $all_order['vehicle_plate_no'] ?>
                                                </small>
                                            </div>
                                        </td>
                                        <td class="amount-cell">
                                            <i class="fas fa-ethereum mr-2"></i>
                                            <?= number_format($all_order['order_amount'], 2) ?> ETB
                                        </td>
                                        <td>
                                            <span class="badge badge-light">
                                                <i class="fas fa-clock mr-2"></i>
                                                <?= $all_order['order_duration'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-info" data-toggle="tooltip" 
                                                  title="<?= $all_order['order_services_name'] ?>">
                                                <i class="fas fa-tools mr-2"></i>
                                                <?= strlen($all_order['order_services_name']) > 20 ? 
                                                   substr($all_order['order_services_name'], 0, 20) . '...' : 
                                                   $all_order['order_services_name'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php 
                                            $statusClass = 'status-' . $all_order['order_status'];
                                            $statusText = $all_order['order_status'] == 'on_payment' ? 
                                                         'On Payment' : ucwords($all_order['order_status']);
                                            ?>
                                            <span class="status-badge <?= $statusClass ?>">
                                                <i class="fas fa-circle mr-2" style="font-size: 6px;"></i>
                                                <?= $statusText ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <?php
                                            if (($all_order['order_payment_type'] == 'transfer') && ($all_order['order_status'] == 'completed')) {
                                                $image_address = $all_order['order_payment_sleep'];
                                            } elseif (($all_order['order_payment_type'] == 'cash') && ($all_order['order_status'] == 'completed')) {
                                                $image_address = base_url() . 'assets/admin/bundles/img/cash.png';
                                            } else {
                                                $image_address = base_url() . 'assets/admin/bundles/img/unpaid.png';
                                            }
                                            ?>
                                            <img src="<?= $image_address ?>" 
                                                 class="receipt-thumbnail" 
                                                 data-toggle="tooltip"
                                                 title="Click to view receipt"
                                                 onclick="viewReceipt('<?= $image_address ?>', '<?= $all_order['customer_name'] ?>')">
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="<?= base_url('order_info/' . $all_order['order_id']) ?>" 
                                                   class="btn btn-icon btn-info btn-sm"
                                                   data-toggle="tooltip" data-placement="top"
                                                   title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                
                                                <?php if ($all_order['order_status'] == 'pending'): ?>
                                                    <button class="btn btn-icon btn-secondary btn-sm" disabled
                                                            data-toggle="tooltip" data-placement="top"
                                                            title="Invoice unavailable for pending orders">
                                                        <i class="fas fa-receipt"></i>
                                                    </button>
                                                <?php else: ?>
                                                    <a href="<?= base_url('order_invoice/' . $all_order['order_id']) ?>" 
                                                       class="btn btn-icon btn-primary btn-sm"
                                                       data-toggle="tooltip" data-placement="top"
                                                       title="Generate Invoice">
                                                        <i class="fas fa-receipt"></i>
                                                    </a>
                                                <?php endif; ?>
                                                
                                                <?php if ($all_order['order_status'] == 'on_payment'): ?>
                                                    <button class="btn btn-icon btn-success btn-sm paymentModal"
                                                            data-toggle="tooltip" data-placement="top"
                                                            title="Confirm Payment"
                                                            data-id="<?= $all_order['order_id'] ?>"
                                                            data-amount="<?= number_format($all_order['order_amount'], 2) ?> ETB"
                                                            data-duration="<?= $all_order['order_duration'] ?>"
                                                            data-service="<?= $all_order['order_services_name'] ?>"
                                                            data-name="<?= $all_order['customer_name'] ?>"
                                                            data-phone="<?= $all_order['customer_phone'] ?>"
                                                            data-vin="<?= $all_order['vehicle_vin'] ?>"
                                                            data-vinfo="<?= ucwords($all_order['setting_vehicle_brand_name'] . ' - ' . $all_order['vehicle_plate_no']) ?>">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                <?php elseif ($all_order['order_status'] == 'completed'): ?>
                                                    <button class="btn btn-icon btn-success btn-sm" disabled
                                                            data-toggle="tooltip" data-placement="top"
                                                            title="Payment Completed">
                                                        <i class="fas fa-check-double"></i>
                                                    </button>
                                                <?php else: ?>
                                                    <button class="btn btn-icon btn-outline-secondary btn-sm" disabled
                                                            data-toggle="tooltip" data-placement="top"
                                                            title="Awaiting Service Completion">
                                                        <i class="fas fa-clock"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="10" class="text-center py-4">
                                        <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No orders found</h5>
                                        <p class="text-muted">There are no financial transactions to display.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal (Keep your existing modal) -->
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <!-- Your existing modal content remains the same -->
</div>

<!-- Receipt Viewer Modal -->
<div class="modal fade" id="receiptModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Receipt Preview - <span id="receiptCustomerName"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <img id="receiptImage" src="" alt="Receipt" class="img-fluid" style="max-height: 70vh;">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <a href="#" id="downloadReceipt" class="btn btn-primary" download>
                    <i class="fas fa-download mr-2"></i>Download
                </a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<!-- DataTables JS -->
<script src="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/js/page/datatables.js"></script>

<!-- Gallery JS -->
<script src="<?= base_url() ?>public/assets/admin/bundles/chocolat/dist/js/jquery.chocolat.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/js/page/gallery1.js"></script>

<!-- Additional JS -->
<script src="<?= base_url() ?>public/assets/admin/bundles/prism/prism.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/bootstrap-timepicker/js/bootstrap-timepicker.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/cleave-js/dist/addons/cleave-phone.us.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/sweetalert/sweetalert.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/js/page/sweetalert.js"></script>

<script>
    $(document).ready(function() {
        // Initialize DataTable with PROPER pagination
        var table = $('#financeTable').DataTable({
            "pageLength": 10,
            "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
            "order": [[1, 'desc']],
            "language": {
                "search": "_INPUT_",
                "searchPlaceholder": "Search orders...",
                "lengthMenu": "Show _MENU_ entries",
                "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                "infoEmpty": "No matching records found",
                "infoFiltered": "(filtered from _MAX_ total entries)",
                "zeroRecords": "No matching records found",
                "paginate": {
                    "first": "First",
                    "last": "Last",
                    "next": "Next",
                    "previous": "Previous"
                }
            },
            "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"row"<"col-sm-12"tr>><"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            "initComplete": function() {
                initializeQuickFilters();
                initializeExportFunctionality();
                updateRecordCount();
                updateCardStats(); // Initialize card stats
            },
            "drawCallback": function() {
                updateRecordCount();
                updateCardStats(); // Update cards on every table update
            }
        });

        // Update card statistics based on filtered table data
        function updateCardStats() {
            let totalAmount = 0;
            let paidAmount = 0;
            let unpaidAmount = 0;
            let totalOrders = 0;
            let completedCount = 0;
            let pendingCount = 0;
            let onPaymentCount = 0;
            let activeCount = 0;

            // Calculate statistics from filtered rows
            table.rows({ search: 'applied' }).every(function() {
                const data = this.data();
                const amountText = data[4]; // Amount column
                const statusCell = $(data[7]); // Status column
                const statusText = statusCell.find('.status-badge').text().toLowerCase().trim();
                
                // Extract amount number
                const amountMatch = amountText.match(/([\d,]+\.?\d*)/);
                const amount = amountMatch ? parseFloat(amountMatch[1].replace(/,/g, '')) : 0;
                
                totalAmount += amount;
                totalOrders++;

                // Count by status
                if (statusText.includes('completed')) {
                    completedCount++;
                    paidAmount += amount;
                } else if (statusText.includes('pending')) {
                    pendingCount++;
                    unpaidAmount += amount;
                } else if (statusText.includes('on payment')) {
                    onPaymentCount++;
                    unpaidAmount += amount;
                } else if (statusText.includes('active')) {
                    activeCount++;
                    unpaidAmount += amount;
                }
            });

            // Update card values
            $('#cardTodayPaid').text(formatCurrency(paidAmount));
            $('#cardTodayUnpaid').text(formatCurrency(unpaidAmount));
            $('#cardTodayTotal').text(formatCurrency(totalAmount));
            $('#cardTotalOrders').text(totalOrders);
            
            // Update card footers with counts
            $('#cardPaidCount').text(completedCount + ' completed');
            $('#cardUnpaidCount').text((pendingCount + onPaymentCount + activeCount) + ' pending');
            $('#cardTotalCount').text(totalOrders + ' orders');
            $('#cardStatusCount').text(completedCount + ' paid, ' + (pendingCount + onPaymentCount + activeCount) + ' pending');
        }

        // Format currency
        function formatCurrency(amount) {
            return amount.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) + ' ETB';
        }

        // FIXED Quick Filter Buttons - Search by data-status attribute
        function initializeQuickFilters() {
            // Show All
            $('#showAll').on('click', function() {
                table.search('').columns().search('').draw();
                setActiveButton($(this));
                showFilterNotification('Showing all orders');
            });

            // Filter by Completed
            $('#filterCompleted').on('click', function() {
                table.columns().search('').draw();
                table.column(7).nodes().to$().each(function(i, td) {
                    var row = $(td).closest('tr');
                    if (row.data('status') === 'completed') {
                        row.show();
                    } else {
                        row.hide();
                    }
                });
                table.draw(false);
                setActiveButton($(this));
                showFilterNotification('Showing completed payments only');
            });

            // Filter by Pending
            $('#filterPending').on('click', function() {
                table.columns().search('').draw();
                table.column(7).nodes().to$().each(function(i, td) {
                    var row = $(td).closest('tr');
                    if (row.data('status') === 'pending') {
                        row.show();
                    } else {
                        row.hide();
                    }
                });
                table.draw(false);
                setActiveButton($(this));
                showFilterNotification('Showing pending payments only');
            });

            // Filter by On Payment
            $('#filterOnPayment').on('click', function() {
                table.columns().search('').draw();
                table.column(7).nodes().to$().each(function(i, td) {
                    var row = $(td).closest('tr');
                    if (row.data('status') === 'on_payment') {
                        row.show();
                    } else {
                        row.hide();
                    }
                });
                table.draw(false);
                setActiveButton($(this));
                showFilterNotification('Showing orders awaiting payment confirmation');
            });

            // Filter by Active
            $('#filterActive').on('click', function() {
                table.columns().search('').draw();
                table.column(7).nodes().to$().each(function(i, td) {
                    var row = $(td).closest('tr');
                    if (row.data('status') === 'active') {
                        row.show();
                    } else {
                        row.hide();
                    }
                });
                table.draw(false);
                setActiveButton($(this));
                showFilterNotification('Showing active orders');
            });

            // Clear All Filters
            $('#clearFilters').on('click', function() {
                table.search('').columns().search('').draw();
                $('.dataTables_filter input').val('');
                setActiveButton($('#showAll'));
                showFilterNotification('All filters cleared');
            });

            // Set active button style
            function setActiveButton(button) {
                $('.quick-actions .btn').removeClass('btn-primary active').addClass('btn-outline-primary');
                $('.quick-actions .btn-outline-secondary').removeClass('btn-outline-secondary').addClass('btn-outline-primary');
                button.removeClass('btn-outline-primary btn-outline-secondary').addClass('btn-primary active');
            }
        }

        // Export Functionality
        function initializeExportFunctionality() {
            $('#exportExcel').on('click', function() {
                const button = $(this);
                const originalText = button.html();
                
                button.html('<i class="fas fa-spinner fa-spin mr-2"></i>Exporting...');
                button.prop('disabled', true);

                setTimeout(() => {
                    // Simple CSV export
                    exportToCSV();
                    
                    button.html(originalText);
                    button.prop('disabled', false);
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Export Started!',
                        text: 'Your CSV file download should begin shortly.',
                        confirmButtonText: 'OK'
                    });
                }, 1000);
            });

            // Refresh Table
            $('#refreshTable').on('click', function() {
                const button = $(this);
                const originalText = button.html();
                
                button.html('<i class="fas fa-spinner fa-spin mr-2"></i>Refreshing...');
                button.prop('disabled', true);

                setTimeout(() => {
                    table.draw();
                    button.html(originalText);
                    button.prop('disabled', false);
                    showFilterNotification('Table refreshed successfully');
                }, 800);
            });
        }

        // Simple CSV Export
        function exportToCSV() {
            let csv = [];
            // Add headers
            csv.push(['ID', 'Date', 'Customer', 'Vehicle', 'Amount', 'Duration', 'Services', 'Status'].join(','));

            // Add data rows
            table.rows({ search: 'applied' }).every(function() {
                const data = this.data();
                const row = [
                    data[0], // ID
                    $(data[1]).text().trim(), // Date
                    $(data[2]).text().trim(), // Customer
                    $(data[3]).text().trim(), // Vehicle
                    data[4], // Amount
                    data[5], // Duration
                    data[6], // Services
                    $(data[7]).text().trim()  // Status text only
                ].join(',');
                csv.push(row);
            });

            const csvContent = csv.join('\n');
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            
            link.setAttribute('href', url);
            link.setAttribute('download', `finance_export_${new Date().toISOString().split('T')[0]}.csv`);
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // Update record count display
        function updateRecordCount() {
            const totalRecords = table.rows().count();
            const filteredRecords = table.rows({ search: 'applied' }).count();
            const countText = filteredRecords === totalRecords ? 
                `Showing all ${totalRecords} records` : 
                `Showing ${filteredRecords} of ${totalRecords} records`;
            
            $('#currentFilterText').text(countText);
        }

        // Notification function
        function showFilterNotification(message) {
            // Remove existing notifications
            $('.filter-notification').remove();
            
            const notification = $(`
                <div class="filter-notification alert alert-info alert-dismissible fade show" role="alert" style="position: fixed; top: 80px; right: 20px; z-index: 9999; min-width: 300px;">
                    <i class="fas fa-filter mr-2"></i>
                    ${message}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            `);
            
            $('body').append(notification);
            
            setTimeout(() => {
                notification.alert('close');
            }, 3000);
        }

        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();

        // Payment modal functionality
        $('.paymentModal').on('click', function() {
            const orderId = $(this).data('id');
            const amount = $(this).data('amount');
            const duration = $(this).data('duration');
            const service = $(this).data('service');
            const name = $(this).data('name');
            const phone = $(this).data('phone');
            const vin = $(this).data('vin');
            const vinfo = $(this).data('vinfo');
            
            $('#orderId').val(orderId);
            $('#financeAmount').text(amount);
            $('#financeDuration').text(duration);
            $('#financeServices').text(service);
            $('#financeCustomerName').text(name);
            $('#financeCustomerPhone').text(phone);
            $('#financeVIN').text(vin);
            $('#financeVehicleInfo').text(vinfo);
            
            $('#paymentModal').modal('show');
        });

        // Payment method change handler
        $('#paymentMethod').on('change', function() {
            if ($(this).val() === 'cash') {
                $('.imagePhoto').hide();
                $('#bank_payment_button').removeAttr('required');
            } else {
                $('.imagePhoto').show();
                $('#bank_payment_button').attr('required', 'required');
            }
        });

    });

    // Receipt viewer function
    function viewReceipt(imageSrc, customerName) {
        $('#receiptImage').attr('src', imageSrc);
        $('#receiptCustomerName').text(customerName);
        $('#downloadReceipt').attr('href', imageSrc);
        $('#receiptModal').modal('show');
    }

    // Image functions
    function bank_screenshoot(fileInput) {
        var files = fileInput.files;
        for (var i = 0; i < files.length; i++) {
            var file = files[i];
            var imageType = /image.*/;
            if (!file.type.match(imageType)) {
                continue;
            }
            var img = document.getElementById("bank_payment");
            img.file = file;
            var reader = new FileReader();
            reader.onload = (function(aImg) {
                return function(e) {
                    aImg.src = e.target.result;
                };
            })(img);
            reader.readAsDataURL(file);
        }
    }

    function image(val) {
        if (val) {
            $('.nm').text("");
        }
    }
</script>
<?= $this->endSection() ?>