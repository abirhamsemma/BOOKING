<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>POS Sessions - Booking<?= $this->endSection() ?>

<?= $this->section('page_title') ?>POS Sessions Management<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<div class="breadcrumb-item"><a href="<?= base_url('pos') ?>">POS Terminal</a></div>
<div class="breadcrumb-item">POS Sessions</div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/sweetalert/sweetalert.min.css">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <section class="section">
        <div class="section-header">
            <h1>POS Sessions</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="<?= site_url('dashboard') ?>">Dashboard</a></div>
                <div class="breadcrumb-item"><a href="<?= site_url('pos') ?>">POS Terminal</a></div>
                <div class="breadcrumb-item">POS Sessions</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Active POS Sessions</h4>
                            <div class="card-header-action">
                                <button class="btn btn-primary" id="startSessionBtn">
                                    <i class="fas fa-plus"></i> Start New Session
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Session Statistics -->
                            <div class="row mb-4">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                    <div class="card card-statistic-1">
                                        <div class="card-icon bg-primary">
                                            <i class="fas fa-cash-register"></i>
                                        </div>
                                        <div class="card-wrap">
                                            <div class="card-header">
                                                <h4>Active Sessions</h4>
                                            </div>
                                            <div class="card-body">1</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                    <div class="card card-statistic-1">
                                        <div class="card-icon bg-success">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </div>
                                        <div class="card-wrap">
                                            <div class="card-header">
                                                <h4>Today's Revenue</h4>
                                            </div>
                                            <div class="card-body">ETB 25,430</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                    <div class="card card-statistic-1">
                                        <div class="card-icon bg-warning">
                                            <i class="fas fa-receipt"></i>
                                        </div>
                                        <div class="card-wrap">
                                            <div class="card-header">
                                                <h4>Transactions</h4>
                                            </div>
                                            <div class="card-body">47</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                    <div class="card card-statistic-1">
                                        <div class="card-icon bg-info">
                                            <i class="fas fa-users"></i>
                                        </div>
                                        <div class="card-wrap">
                                            <div class="card-header">
                                                <h4>Operators</h4>
                                            </div>
                                            <div class="card-body">3</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Active Sessions Table -->
                            <div class="table-responsive">
                                <table class="table table-striped" id="sessionsTable">
                                    <thead>
                                        <tr>
                                            <th>Session ID</th>
                                            <th>Operator</th>
                                            <th>Start Time</th>
                                            <th>Opening Balance</th>
                                            <th>Current Balance</th>
                                            <th>Transactions</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>PS-001</td>
                                            <td>Abel Mulugeta</td>
                                            <td>2024-01-15 08:30:15</td>
                                            <td>ETB 5,000.00</td>
                                            <td>ETB 30,430.00</td>
                                            <td>47</td>
                                            <td><div class="badge badge-success">Active</div></td>
                                            <td>
                                                <button class="btn btn-sm btn-warning" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger" title="Close Session">
                                                    <i class="fas fa-lock"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Session History -->
                            <div class="mt-5">
                                <h5>Recent Session History</h5>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Session ID</th>
                                                <th>Operator</th>
                                                <th>Date</th>
                                                <th>Duration</th>
                                                <th>Total Sales</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>PS-20240114</td>
                                                <td>Berhanu Aladem</td>
                                                <td>2024-01-14</td>
                                                <td>8h 15m</td>
                                                <td>ETB 42,150.00</td>
                                                <td><div class="badge badge-secondary">Closed</div></td>
                                            </tr>
                                            <tr>
                                                <td>PS-20240113</td>
                                                <td>Abel Mulugeta</td>
                                                <td>2024-01-13</td>
                                                <td>7h 45m</td>
                                                <td>ETB 38,750.00</td>
                                                <td><div class="badge badge-secondary">Closed</div></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Start Session Modal -->
<div class="modal fade" id="startSessionModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Start New POS Session</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="sessionForm">
                    <div class="form-group">
                        <label>Operator</label>
                        <select class="form-control" required>
                            <option value="">Select Operator</option>
                            <option value="1">Abel Mulugeta</option>
                            <option value="2">Berhanu Aladem</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Opening Cash Balance</label>
                        <input type="number" class="form-control" value="5000" required>
                        <small class="form-text text-muted">Amount in Ethiopian Birr (ETB)</small>
                    </div>
                    <div class="form-group">
                        <label>Branch</label>
                        <select class="form-control" required>
                            <option value="1">Megenagna</option>
                            <option value="2">Goro</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmStartSession">Start Session</button>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/sweetalert/sweetalert.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.js"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#sessionsTable').DataTable();

    // Start Session Modal
    $('#startSessionBtn').click(function() {
        $('#startSessionModal').modal('show');
    });

    // Confirm Start Session
    $('#confirmStartSession').click(function() {
        $('#startSessionModal').modal('hide');
        swal('Session Started!', 'New POS session has been started successfully.', 'success');
    });

    // Close Session
    $('.btn-danger').click(function() {
        swal({
            title: 'Close Session?',
            text: 'Are you sure you want to close this POS session?',
            icon: 'warning',
            buttons: true,
            dangerMode: true,
        })
        .then((willClose) => {
            if (willClose) {
                swal('Session Closed!', 'POS session has been closed successfully.', 'success');
            }
        });
    });
});
</script>
<?= $this->endSection() ?>