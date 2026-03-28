<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - Dashboard<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Dashboard Overview<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
        .report-header {
            background: linear-gradient(135deg, #c4c5c9ff 0%, #e0dbe6ff 100%);
            color: black;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .summary-card {
            border-left: 4px solid #007bff;
            background: #f8f9fa;
        }
</style>
<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
                <section class="section">
                    <div class="section-header">
                        <h1>Attendance Reports</h1>
                        <div class="section-header-breadcrumb">
                            <div class="breadcrumb-item active"><a href="<?= site_url('admin/dashboard') ?>">Dashboard</a></div>
                            <div class="breadcrumb-item"><a href="<?= site_url('admin/employee/attendance') ?>">Attendance</a></div>
                            <div class="breadcrumb-item">Attendance Report</div>
                        </div>
                    </div>

                    <div class="section-body">
                        <!-- Report Header -->
                        <div class="report-header">
                            <div class="row">
                                <div class="col-md-8">
                                    <h4>
                                        <i class="fas fa-chart-bar"></i> 
                                        <?= ucfirst($report_type ?? 'Attendance') ?> Report 
                                        <?php if(isset($date_range) && !empty($date_range)): ?>
                                            - <?= $date_range ?>
                                        <?php else: ?>
                                            - <?= date('F Y') ?>
                                        <?php endif; ?>
                                    </h4>
                                    <p class="mb-0">Generated on <?= date('F d, Y h:i A') ?></p>
                                </div>
                                <div class="col-md-4 text-right">
                                    <div class="btn-group">
                                        <button class="btn btn-light" onclick="window.print()">
                                            <i class="fas fa-print"></i> Print
                                        </button>
                                        <button class="btn btn-light" onclick="exportToExcel()">
                                            <i class="fas fa-file-excel"></i> Excel
                                        </button>
                                        <a href="<?= site_url('admin/employee/attendance') ?>" class="btn btn-light">
                                            <i class="fas fa-arrow-left"></i> Back
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Report Summary -->
                        <div class="row">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                <div class="card card-statistic-1 summary-card">
                                    <div class="card-icon bg-primary">
                                        <i class="fas fa-chart-bar"></i>
                                    </div>
                                    <div class="card-wrap">
                                        <div class="card-header">
                                            <h4>Report Type</h4>
                                        </div>
                                        <div class="card-body">
                                            <?= ucfirst($report_type ?? 'N/A') ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                <div class="card card-statistic-1 summary-card">
                                    <div class="card-icon bg-success">
                                        <i class="fas fa-calendar"></i>
                                    </div>
                                    <div class="card-wrap">
                                        <div class="card-header">
                                            <h4>Period</h4>
                                        </div>
                                        <div class="card-body">
                                            <?= $date_range ? substr($date_range, 0, 10) : date('M Y') ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                <div class="card card-statistic-1 summary-card">
                                    <div class="card-icon bg-warning">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="card-wrap">
                                        <div class="card-header">
                                            <h4>Generated</h4>
                                        </div>
                                        <div class="card-body">
                                            <?= date('H:i') ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                <div class="card card-statistic-1 summary-card">
                                    <div class="card-icon bg-info">
                                        <i class="fas fa-database"></i>
                                    </div>
                                    <div class="card-wrap">
                                        <div class="card-header">
                                            <h4>Status</h4>
                                        </div>
                                        <div class="card-body">
                                            Ready
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Report Data -->
                        <div class="card">
                            <div class="card-header">
                                <h4>Report Data</h4>
                                <div class="card-header-action">
                                    <div class="btn-group">
                                        <a href="<?= site_url('admin/employee/attendance-report') ?>?report_type=daily&date_range=<?= date('Y-m-01') ?> - <?= date('Y-m-t') ?>" class="btn btn-outline-primary">
                                            Daily Report
                                        </a>
                                        <a href="<?= site_url('admin/employee/attendance-report') ?>?report_type=monthly" class="btn btn-outline-info">
                                            Monthly Report
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- <div class="alert alert-success alert-has-icon">
                                    <div class="alert-icon"><i class="far fa-lightbulb"></i></div>
                                    <div class="alert-body">
                                        <div class="alert-title">Success</div>
                                        The attendance report system is now fully functional. You can view different types of reports using the buttons above.
                                    </div>
                                </div> -->

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Report Details</h5>
                                            </div>
                                            <div class="card-body">
                                                <table class="table table-bordered">
                                                    <tr>
                                                        <th width="40%">Report Type:</th>
                                                        <td><span class="badge badge-primary"><?= esc(ucfirst($report_type)) ?></span></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Date Range:</th>
                                                        <td><?= esc($date_range ?: 'Current month') ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Generated Date:</th>
                                                        <td><?= date('F j, Y') ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Generated Time:</th>
                                                        <td><?= date('g:i A') ?></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Quick Actions</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="list-group">
                                                    <a href="<?= site_url('admin/employee/attendance') ?>" class="list-group-item list-group-item-action">
                                                        <i class="fas fa-arrow-left mr-2"></i> Back to Attendance Management
                                                    </a>
                                                    <a href="<?= site_url('admin/employee/attendance-report') ?>?report_type=employee" class="list-group-item list-group-item-action">
                                                        <i class="fas fa-user mr-2"></i> Employee-wise Report
                                                    </a>
                                                    <a href="<?= site_url('admin/employee/attendance-report') ?>?report_type=department" class="list-group-item list-group-item-action">
                                                        <i class="fas fa-building mr-2"></i> Department-wise Report
                                                    </a>
                                                    <a href="<?= site_url('admin/employee/payroll') ?>" class="list-group-item list-group-item-action">
                                                        <i class="fas fa-money-bill-wave mr-2"></i> Go to Payroll
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Placeholder for future report data -->
                                <div class="mt-4">
                                    <h5>Report Preview</h5>
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Employee</th>
                                                    <th>Department</th>
                                                    <th>Present Days</th>
                                                    <th>Absent Days</th>
                                                    <th>Attendance %</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td colspan="5" class="text-center text-muted">
                                                        <i class="fas fa-info-circle mr-2"></i>
                                                        Report data will be displayed here based on the selected criteria.
                                                    </td>
                                                </tr>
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
    <script>
        $(document).ready(function() {
            // Initialize DataTable if needed
            $('.table').DataTable({
                "paging": false,
                "searching": false,
                "info": false
            });

            // Excel Export Function
            function exportToExcel() {
                let table = document.querySelector('.table');
                let html = table.outerHTML;
                let url = 'data:application/vnd.ms-excel;charset=utf-8,' + encodeURIComponent(html);
                let downloadLink = document.createElement('a');
                downloadLink.href = url;
                downloadLink.download = 'attendance_report_<?= date('Y_m_d') ?>.xls';
                document.body.appendChild(downloadLink);
                downloadLink.click();
                document.body.removeChild(downloadLink);
            }

            // Make export function global
            window.exportToExcel = exportToExcel;
        });
    </script>
<?= $this->endSection() ?>
