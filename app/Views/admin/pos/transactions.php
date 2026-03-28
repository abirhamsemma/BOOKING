<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>POS Transactions - Booking<?= $this->endSection() ?>

<?= $this->section('page_title') ?>POS Transactions History<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<div class="breadcrumb-item"><a href="<?= base_url('pos') ?>">POS Terminal</a></div>
<div class="breadcrumb-item">POS Transactions</div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/select2/dist/css/select2.min.css">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <section class="section">
        <div class="section-header">
            <h1>POS Transactions</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="<?= site_url('dashboard') ?>">Dashboard</a></div>
                <div class="breadcrumb-item"><a href="<?= site_url('pos') ?>">POS Terminal</a></div>
                <div class="breadcrumb-item">POS Transactions</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Transaction History</h4>
                            <div class="card-header-action">
                                <div class="btn-group">
                                    <button class="btn btn-primary" id="filterBtn">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                    <button class="btn btn-success" id="exportBtn">
                                        <i class="fas fa-download"></i> Export
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Filter Section -->
                            <div class="row mb-4" id="filterSection" style="display: none;">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <form id="filterForm">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label>Date Range</label>
                                                            <input type="text" class="form-control daterange-cus">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <label>Transaction Type</label>
                                                            <select class="form-control select2">
                                                                <option value="">All Types</option>
                                                                <option value="sale">Sale</option>
                                                                <option value="refund">Refund</option>
                                                                <option value="void">Void</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <label>Payment Method</label>
                                                            <select class="form-control select2">
                                                                <option value="">All Methods</option>
                                                                <option value="cash">Cash</option>
                                                                <option value="card">Card</option>
                                                                <option value="mobile">Mobile Money</option>
                                                                <option value="telebirr">Telebirr</option>
                                                                <option value="cbe">CBE Birr</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <label>Operator</label>
                                                            <select class="form-control select2">
                                                                <option value="">All Operators</option>
                                                                <option value="1">Abel Mulugeta</option>
                                                                <option value="2">Berhanu Aladem</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label>Search</label>
                                                            <input type="text" class="form-control" placeholder="Transaction ID or Customer">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <button type="button" class="btn btn-secondary" id="resetFilter">Reset</button>
                                                    <button type="submit" class="btn btn-primary">Apply Filter</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Transaction Statistics -->
                            <div class="row mb-4">
                                <div class="col-lg-2 col-md-4 col-sm-6 col-12">
                                    <div class="card card-statistic-1">
                                        <div class="card-icon bg-primary">
                                            <i class="fas fa-receipt"></i>
                                        </div>
                                        <div class="card-wrap">
                                            <div class="card-header">
                                                <h4>Total Transactions</h4>
                                            </div>
                                            <div class="card-body">1,247</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-12">
                                    <div class="card card-statistic-1">
                                        <div class="card-icon bg-success">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </div>
                                        <div class="card-wrap">
                                            <div class="card-header">
                                                <h4>Total Revenue</h4>
                                            </div>
                                            <div class="card-body">ETB 1.2M</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-12">
                                    <div class="card card-statistic-1">
                                        <div class="card-icon bg-info">
                                            <i class="fas fa-cash-register"></i>
                                        </div>
                                        <div class="card-wrap">
                                            <div class="card-header">
                                                <h4>Cash Sales</h4>
                                            </div>
                                            <div class="card-body">ETB 850K</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-12">
                                    <div class="card card-statistic-1">
                                        <div class="card-icon bg-warning">
                                            <i class="fas fa-credit-card"></i>
                                        </div>
                                        <div class="card-wrap">
                                            <div class="card-header">
                                                <h4>Card Payments</h4>
                                            </div>
                                            <div class="card-body">ETB 320K</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-12">
                                    <div class="card card-statistic-1">
                                        <div class="card-icon bg-secondary">
                                            <i class="fas fa-mobile-alt"></i>
                                        </div>
                                        <div class="card-wrap">
                                            <div class="card-header">
                                                <h4>Mobile Money</h4>
                                            </div>
                                            <div class="card-body">ETB 130K</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-12">
                                    <div class="card card-statistic-1">
                                        <div class="card-icon bg-danger">
                                            <i class="fas fa-exchange-alt"></i>
                                        </div>
                                        <div class="card-wrap">
                                            <div class="card-header">
                                                <h4>Refunds</h4>
                                            </div>
                                            <div class="card-body">12</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Transactions Table -->
                            <div class="table-responsive">
                                <table class="table table-striped" id="transactionsTable">
                                    <thead>
                                        <tr>
                                            <th>Transaction ID</th>
                                            <th>Date & Time</th>
                                            <th>Customer</th>
                                            <th>Vehicle</th>
                                            <th>Services</th>
                                            <th>Amount</th>
                                            <th>Payment Method</th>
                                            <th>Operator</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>TXN-001234</td>
                                            <td>2024-01-15 14:30:15</td>
                                            <td>Nahom Bitaw</td>
                                            <td>C10211 (Suzuki Dzire)</td>
                                            <td>Oil Change, Filter</td>
                                            <td>ETB 1,350.00</td>
                                            <td><span class="badge badge-success">Cash</span></td>
                                            <td>Abel Mulugeta</td>
                                            <td><span class="badge badge-success">Completed</span></td>
                                            <td>
                                                <button class="btn btn-sm btn-info view-transaction" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-warning" title="Print Receipt">
                                                    <i class="fas fa-print"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>TXN-001233</td>
                                            <td>2024-01-15 13:15:22</td>
                                            <td>Haylu Debebe</td>
                                            <td>B89403 (Suzuki Swift)</td>
                                            <td>Suspension Repair</td>
                                            <td>ETB 4,500.00</td>
                                            <td><span class="badge badge-info">Card</span></td>
                                            <td>Berhanu Aladem</td>
                                            <td><span class="badge badge-success">Completed</span></td>
                                            <td>
                                                <button class="btn btn-sm btn-info view-transaction" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-warning" title="Print Receipt">
                                                    <i class="fas fa-print"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>TXN-001232</td>
                                            <td>2024-01-15 11:45:10</td>
                                            <td>NA NA</td>
                                            <td>B97956 (Suzuki Dzire)</td>
                                            <td>Brake Service</td>
                                            <td>ETB 2,800.00</td>
                                            <td><span class="badge badge-secondary">Telebirr</span></td>
                                            <td>Abel Mulugeta</td>
                                            <td><span class="badge badge-warning">Pending</span></td>
                                            <td>
                                                <button class="btn btn-sm btn-info view-transaction" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger" title="Void Transaction">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Transaction Details Modal -->
<div class="modal fade" id="transactionModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Transaction Details - TXN-001234</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Customer Information</h6>
                        <p><strong>Name:</strong> Nahom Bitaw<br>
                        <strong>Phone:</strong> N/A<br>
                        <strong>Vehicle:</strong> C10211 - Suzuki Dzire</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Transaction Information</h6>
                        <p><strong>Date:</strong> 2024-01-15 14:30:15<br>
                        <strong>Operator:</strong> Abel Mulugeta<br>
                        <strong>Status:</strong> <span class="badge badge-success">Completed</span></p>
                    </div>
                </div>
                
                <h6>Services Provided</h6>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Oil Change</td>
                            <td>ETB 850.00</td>
                            <td>1</td>
                            <td>ETB 850.00</td>
                        </tr>
                        <tr>
                            <td>Oil Filter</td>
                            <td>ETB 500.00</td>
                            <td>1</td>
                            <td>ETB 500.00</td>
                        </tr>
                    </tbody>
                </table>
                
                <div class="row">
                    <div class="col-md-6 offset-md-6">
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Subtotal:</strong></td>
                                <td>ETB 1,350.00</td>
                            </tr>
                            <tr>
                                <td><strong>Tax (3%):</strong></td>
                                <td>ETB 40.50</td>
                            </tr>
                            <tr>
                                <td><strong>Total:</strong></td>
                                <td><strong>ETB 1,390.50</strong></td>
                            </tr>
                            <tr>
                                <td><strong>Payment Method:</strong></td>
                                <td>Cash</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary"><i class="fas fa-print"></i> Print Receipt</button>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/select2/dist/js/select2.full.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.js"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#transactionsTable').DataTable({
        "order": [[1, "desc"]]
    });

    // Initialize Select2
    $('.select2').select2();

    // Initialize Date Range Picker
    $('.daterange-cus').daterangepicker({
        locale: {format: 'YYYY-MM-DD'},
        drops: 'down',
        opens: 'right'
    });

    // Toggle Filter Section
    $('#filterBtn').click(function() {
        $('#filterSection').slideToggle();
    });

    // Reset Filter
    $('#resetFilter').click(function() {
        $('#filterForm')[0].reset();
        $('.select2').val('').trigger('change');
    });

    // View Transaction Details
    $('.view-transaction').click(function() {
        $('#transactionModal').modal('show');
    });

    // Export Functionality
    $('#exportBtn').click(function() {
        // Simulate export
        alert('Export functionality would be implemented here');
    });
});
</script>
<?= $this->endSection() ?>