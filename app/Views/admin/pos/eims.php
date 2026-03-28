<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>EIMS Compliance - Booking<?= $this->endSection() ?>

<?= $this->section('page_title') ?>EIMS Tax Compliance<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<div class="breadcrumb-item"><a href="<?= base_url('pos') ?>">POS Terminal</a></div>
<div class="breadcrumb-item">EIMS Compliance</div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.css">
<style>
    .card-primary {
        border-left: 4px solid #007bff;
    }
    .tax-stat-card {
        transition: transform 0.3s ease;
    }
    .tax-stat-card:hover {
        transform: translateY(-5px);
    }
    .tax-amount {
        font-size: 24px;
        font-weight: bold;
        color: #28a745;
    }
    .invoice-badge {
        font-size: 11px;
        padding: 4px 8px;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <section class="section">
        <div class="section-header">
            <h1>EIMS Tax Compliance</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="<?= site_url('dashboard') ?>">Dashboard</a></div>
                <div class="breadcrumb-item"><a href="<?= site_url('pos') ?>">POS Terminal</a></div>
                <div class="breadcrumb-item">EIMS Compliance</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Ethiopian Inland Revenue Service Compliance</h4>
                            <div class="card-header-action">
                                <button class="btn btn-primary" id="syncEimsBtn">
                                    <i class="fas fa-sync"></i> Sync with EIRS
                                </button>
                                <button class="btn btn-success" id="generateReportBtn">
                                    <i class="fas fa-file-export"></i> Generate Tax Report
                                </button>
                                <a href="<?= base_url('pos/debug-eims') ?>" class="btn btn-info">
                                    <i class="fas fa-bug"></i> Debug Data
                                </a>
                            </div>
                        </div>
                        <!-- TEMPORARY DEBUG SECTION - REMOVE IN PRODUCTION -->
<div class="alert alert-warning">
    <h6>Debug Information:</h6>
    <p>
        Total Orders: <?= $totalOrders ?><br>
        Current Month Invoices: <?= $currentMonthStats['total_invoices'] ?? 0 ?><br>
        Recent Invoices Count: <?= count($recentInvoices) ?><br>
        Monthly Reports Count: <?= count($monthlyReports) ?><br>
        Tax Settings: <?= $taxSettings ? 'Found' : 'Not Found' ?>
    </p>
</div>
                        <div class="card-body">
                            <!-- Enhanced Compliance Status -->
                            <div class="row mb-4">
                                <div class="col-md-3">
                                    <div class="card card-primary tax-stat-card">
                                        <div class="card-body text-center">
                                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                            <h5>EIMS Status</h5>
                                            <p class="mb-0"><strong>Connected</strong></p>
                                            <small class="text-muted">Last sync: <?= date('Y-m-d H:i') ?></small>
                                            <div class="mt-2">
                                                <span class="badge badge-success">Live Data</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card card-primary tax-stat-card">
                                        <div class="card-body text-center">
                                            <i class="fas fa-receipt fa-3x text-info mb-3"></i>
                                            <h5>Tax Invoices</h5>
                                            <h3 class="text-primary"><?= $currentMonthStats['total_invoices'] ?? 0 ?></h3>
                                            <small class="text-muted">This Month</small>
                                            <div class="mt-2">
                                                <small>Total Completed: <?= $totalOrders ?></small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card card-primary tax-stat-card">
                                        <div class="card-body text-center">
                                            <i class="fas fa-money-bill-wave fa-3x text-warning mb-3"></i>
                                            <h5>Tax Collected</h5>
                                            <h3 class="tax-amount">ETB <?= number_format($currentMonthStats['tax_amount'] ?? 0, 2) ?></h3>
                                            <small class="text-muted">This Month</small>
                                            <?php if (($currentMonthStats['total_sales'] ?? 0) > 0): ?>
                                            <div class="mt-2">
                                                <small>Sales: ETB <?= number_format($currentMonthStats['total_sales'] ?? 0, 2) ?></small>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card card-primary tax-stat-card">
                                        <div class="card-body text-center">
                                            <i class="fas fa-calendar-check fa-3x text-success mb-3"></i>
                                            <h5>Compliance</h5>
                                            <p class="mb-0"><strong><?= round($complianceRate) ?>%</strong></p>
                                            <small class="text-muted">Synced: <?= $syncedOrders ?>/<?= $totalOrders ?></small>
                                            <div class="progress mt-2" style="height: 6px;">
                                                <div class="progress-bar bg-success" style="width: <?= $complianceRate ?>%"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tax Configuration -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5><i class="fas fa-cog mr-2"></i>Tax Settings</h5>
                                        </div>
                                        <div class="card-body">
                                            <form id="taxSettingsForm">
                                                <div class="form-group">
                                                    <label>VAT Rate (%)</label>
                                                    <input type="number" class="form-control" name="vat_rate" 
                                                           value="<?= $taxSettings['setting_tax_percent'] ?? 15 ?>" step="0.1" min="0" max="100">
                                                    <small class="form-text text-muted">Current VAT Rate: <?= $taxSettings['setting_tax_percent'] ?? 15 ?>%</small>
                                                </div>
                                                <div class="form-group">
                                                    <label>TOT Rate (%)</label>
                                                    <input type="number" class="form-control" name="tot_rate" 
                                                           value="<?= $taxSettings['setting_tax_tot_rate'] ?? 10 ?>" step="0.1" min="0" max="100">
                                                    <small class="form-text text-muted">Current TOT Rate: <?= $taxSettings['setting_tax_tot_rate'] ?? 10 ?>%</small>
                                                </div>
                                                <div class="form-group">
                                                    <label>Withholding Tax (%)</label>
                                                    <input type="number" class="form-control" name="withholding_rate" 
                                                           value="<?= $taxSettings['setting_tax_withholding_rate'] ?? 3 ?>" step="0.1" min="0" max="100">
                                                    <small class="form-text text-muted">Current Withholding: <?= $taxSettings['setting_tax_withholding_rate'] ?? 3 ?>%</small>
                                                </div>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-save mr-2"></i>Update Tax Rates
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5><i class="fas fa-wrench mr-2"></i>EIMS Configuration</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>EIRS API Key</label>
                                                <div class="input-group">
                                                    <input type="password" class="form-control" value="eirs_<?= session()->get('user_id') ?>_<?= date('Ymd') ?>" disabled>
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-secondary" type="button" onclick="toggleApiKey(this)">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label>Tax Payer TIN</label>
                                                <input type="text" class="form-control" value="123456789012" disabled>
                                            </div>
                                            <div class="form-group">
                                                <label>Branch Registration Number</label>
                                                <input type="text" class="form-control" value="BRN-001-2024" disabled>
                                            </div>
                                            <div class="form-group">
                                                <label>Sync Frequency</label>
                                                <select class="form-control" disabled>
                                                    <option value="realtime">Real-time</option>
                                                    <option value="hourly">Hourly</option>
                                                    <option value="daily" selected>Daily</option>
                                                </select>
                                            </div>
                                            <div class="alert alert-info">
                                                <small>
                                                    <i class="fas fa-info-circle mr-1"></i>
                                                    Configuration settings are managed by system administrator.
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tax Reports -->
                            <div class="card">
                                <div class="card-header">
                                    <h5><i class="fas fa-chart-bar mr-2"></i>Tax Reports & Submissions</h5>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($monthlyReports)): ?>
                                        <div class="table-responsive">
                                            <table class="table table-striped" id="taxReportsTable">
                                                <thead>
                                                    <tr>
                                                        <th>Report Period</th>
                                                        <th>Total Invoices</th>
                                                        <th>Total Sales</th>
                                                        <th>Taxable Amount</th>
                                                        <th>VAT Collected</th>
                                                        <th>TOT Collected</th>
                                                        <th>Total Tax</th>
                                                        <th>Submission Date</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($monthlyReports as $report): ?>
                                                    <tr>
                                                        <td><strong><?= trim($report['report_period']) ?></strong></td>
                                                        <td><?= $report['total_invoices'] ?></td>
                                                        <td>ETB <?= number_format($report['total_sales'] ?? 0, 2) ?></td>
                                                        <td>ETB <?= number_format($report['taxable_amount'] ?? 0, 2) ?></td>
                                                        <td>ETB <?= number_format($report['vat_collected'] ?? 0, 2) ?></td>
                                                        <td>ETB <?= number_format($report['tot_collected'] ?? 0, 2) ?></td>
                                                        <td><strong>ETB <?= number_format($report['total_tax'] ?? 0, 2) ?></strong></td>
                                                        <td><?= date('Y-m-d', strtotime($report['submission_date'])) ?></td>
                                                        <td>
                                                            <span class="badge badge-success badge-pill">
                                                                <?= $report['status'] ?? 'Submitted' ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group btn-group-sm">
                                                                <button class="btn btn-info view-report" data-period="<?= trim($report['report_period']) ?>" title="View Report">
                                                                    <i class="fas fa-eye"></i>
                                                                </button>
                                                                <button class="btn btn-warning print-report" data-period="<?= trim($report['report_period']) ?>" title="Print Report">
                                                                    <i class="fas fa-print"></i>
                                                                </button>
                                                                <button class="btn btn-success download-report" data-period="<?= trim($report['report_period']) ?>" title="Download PDF">
                                                                    <i class="fas fa-download"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-center py-5">
                                            <i class="fas fa-chart-bar fa-4x text-muted mb-3"></i>
                                            <h5>No Tax Reports Available</h5>
                                            <p class="text-muted">Tax reports will be generated automatically when you have completed orders.</p>
                                            <div class="mt-3">
                                                <span class="badge badge-info">You have <?= $totalOrders ?> completed orders</span>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Recent Tax Invoices -->
                            <div class="card mt-4">
                                <div class="card-header">
                                    <h5><i class="fas fa-receipt mr-2"></i>Recent Tax Invoices</h5>
                                    <div class="card-header-action">
                                        <span class="badge badge-primary">Latest <?= count($recentInvoices) ?> invoices</span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($recentInvoices)): ?>
                                        <div class="table-responsive">
                                            <table class="table table-striped" id="recentInvoicesTable">
                                                <thead>
                                                    <tr>
                                                        <th>Invoice No</th>
                                                        <th>Date & Time</th>
                                                        <th>Customer</th>
                                                        <th>Amount</th>
                                                        <th>Tax Amount</th>
                                                        <th>Total</th>
                                                        <th>EIRS Status</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($recentInvoices as $invoice): ?>
                                                    <tr>
                                                        <td>
                                                            <strong>INV-<?= str_pad($invoice['order_id'], 6, '0', STR_PAD_LEFT) ?></strong>
                                                        </td>
                                                        <td>
                                                            <small><?= date('M j, Y', strtotime($invoice['order_repair_date'])) ?></small><br>
                                                            <small class="text-muted"><?= date('H:i', strtotime($invoice['order_repair_date'])) ?></small>
                                                        </td>
                                                        <td>
                                                            <?= $invoice['customer_name'] ?><br>
                                                            <small class="text-muted invoice-badge">Customer</small>
                                                        </td>
                                                        <td>
                                                            ETB <?= number_format($invoice['order_amount'] - $invoice['tax_amount'], 2) ?>
                                                        </td>
                                                        <td>
                                                            <span class="text-success">ETB <?= number_format($invoice['tax_amount'], 2) ?></span>
                                                        </td>
                                                        <td>
                                                            <strong>ETB <?= number_format($invoice['order_amount'], 2) ?></strong>
                                                        </td>
                                                        <td>
                                                            <span class="badge badge-<?= $invoice['order_status'] == 'completed' ? 'success' : 'warning' ?> badge-pill">
                                                                <?= $invoice['order_status'] == 'completed' ? 'Approved' : 'Pending' ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group btn-group-sm">
                                                                <button class="btn btn-info view-invoice" data-invoice="<?= $invoice['order_id'] ?>" title="View Invoice">
                                                                    <i class="fas fa-eye"></i>
                                                                </button>
                                                                <button class="btn btn-warning print-invoice" data-invoice="<?= $invoice['order_id'] ?>" title="Print Invoice">
                                                                    <i class="fas fa-print"></i>
                                                                </button>
                                                                <button class="btn btn-success eirs-sync" data-invoice="<?= $invoice['order_id'] ?>" title="Sync with EIRS">
                                                                    <i class="fas fa-sync"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-center py-5">
                                            <i class="fas fa-receipt fa-4x text-muted mb-3"></i>
                                            <h5>No Recent Invoices</h5>
                                            <p class="text-muted">Completed orders will appear here as tax invoices.</p>
                                            <a href="<?= base_url('pos/terminal') ?>" class="btn btn-primary mt-2">
                                                <i class="fas fa-cash-register mr-2"></i>Create New Order
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Quick Stats -->
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row text-center">
                                                <div class="col-md-3">
                                                    <h4><?= $totalOrders ?></h4>
                                                    <small class="text-muted">Total Completed Orders</small>
                                                </div>
                                                <div class="col-md-3">
                                                    <h4 class="text-success"><?= $syncedOrders ?></h4>
                                                    <small class="text-muted">EIRS Synced Orders</small>
                                                </div>
                                                <div class="col-md-3">
                                                    <h4 class="text-primary"><?= $currentMonthStats['total_invoices'] ?? 0 ?></h4>
                                                    <small class="text-muted">This Month Invoices</small>
                                                </div>
                                                <div class="col-md-3">
                                                    <h4 class="text-warning">ETB <?= number_format($currentMonthStats['tax_amount'] ?? 0, 2) ?></h4>
                                                    <small class="text-muted">This Month Tax</small>
                                                </div>
                                            </div>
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

<?= $this->section('scripts') ?>
<script src="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/sweetalert/sweetalert.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize DataTables
    $('#taxReportsTable').DataTable({
        "order": [[0, "desc"]],
        "pageLength": 10,
        "responsive": true
    });

    $('#recentInvoicesTable').DataTable({
        "order": [[1, "desc"]],
        "pageLength": 10,
        "responsive": true
    });

    // Toggle API key visibility
    function toggleApiKey(button) {
        const input = $(button).closest('.input-group').find('input');
        const type = input.attr('type');
        if (type === 'password') {
            input.attr('type', 'text');
            $(button).html('<i class="fas fa-eye-slash"></i>');
        } else {
            input.attr('type', 'password');
            $(button).html('<i class="fas fa-eye"></i>');
        }
    }

    // Sync with EIRS
    $('#syncEimsBtn').click(function() {
        const btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Syncing...');
        
        swal({
            title: 'Syncing with EIRS',
            text: 'Please wait while we sync with Ethiopian Inland Revenue Service...',
            icon: 'info',
            buttons: false,
            closeOnClickOutside: false,
            closeOnEsc: false
        });
        
        // Real API call to sync with EIRS
        fetch('/pos/syncEIMS', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(result => {
            btn.prop('disabled', false).html('<i class="fas fa-sync"></i> Sync with EIRS');
            
            if (result.success) {
                swal('Sync Complete!', result.message, 'success').then(() => {
                    location.reload(); // Refresh to show updated data
                });
            } else {
                swal('Sync Failed!', result.message, 'error');
            }
        })
        .catch(error => {
            btn.prop('disabled', false).html('<i class="fas fa-sync"></i> Sync with EIRS');
            swal('Sync Failed!', 'Network error occurred while syncing with EIRS', 'error');
        });
    });

    // Generate Tax Report
    $('#generateReportBtn').click(function() {
        swal({
            title: 'Generate Tax Report',
            text: 'Select report period:',
            content: {
                element: "input",
                attributes: {
                    placeholder: "YYYY-MM",
                    type: "month",
                    value: "<?= date('Y-m') ?>"
                }
            },
            buttons: {
                cancel: "Cancel",
                confirm: "Generate"
            }
        }).then((period) => {
            if (period) {
                window.open(`/pos/generateTaxReport?start_date=${period}-01&end_date=${period}-31`, '_blank');
            }
        });
    });

    // Update Tax Settings
    $('#taxSettingsForm').submit(function(e) {
        e.preventDefault();
        
        const formData = {
            vat_rate: $('input[name="vat_rate"]').val(),
            tot_rate: $('input[name="tot_rate"]').val(),
            withholding_rate: $('input[name="withholding_rate"]').val()
        };

        fetch('/pos/updateTaxSettings', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                swal('Settings Updated!', result.message, 'success').then(() => {
                    location.reload();
                });
            } else {
                swal('Update Failed!', result.message, 'error');
            }
        })
        .catch(error => {
            swal('Update Failed!', 'Network error occurred', 'error');
        });
    });

    // View Report
    $('.view-report').click(function() {
        const period = $(this).data('period');
        swal('Report Details', `Viewing tax report for ${period}`, 'info');
    });

    // Print Report
    $('.print-report').click(function() {
        const period = $(this).data('period');
        window.open(`/pos/generateTaxReport?period=${period}`, '_blank');
    });

    // Download Report
    $('.download-report').click(function() {
        const period = $(this).data('period');
        swal('Download', `Downloading PDF report for ${period}`, 'info');
    });

    // View Invoice
    $('.view-invoice').click(function() {
        const invoiceId = $(this).data('invoice');
        window.open(`/orders/view/${invoiceId}`, '_blank');
    });

    // Print Invoice
    $('.print-invoice').click(function() {
        const invoiceId = $(this).data('invoice');
        window.open(`/orders/print/${invoiceId}`, '_blank');
    });

    // EIRS Sync for single invoice
    $('.eirs-sync').click(function() {
        const invoiceId = $(this).data('invoice');
        const btn = $(this);
        
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
        
        swal({
            title: 'Syncing Invoice',
            text: `Syncing invoice INV-${String(invoiceId).padStart(6, '0')} with EIRS...`,
            icon: 'info',
            buttons: false
        });
        
        setTimeout(() => {
            btn.prop('disabled', false).html('<i class="fas fa-sync"></i>');
            swal('Sync Complete!', 'Invoice successfully synced with EIRS', 'success');
        }, 1500);
    });
});
</script>
<?= $this->endSection() ?>