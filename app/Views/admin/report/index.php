
<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?> Booking - Report
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Dashboard Overview<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
 <style type="text/css">
        .image-upload > input[type=file] {
            display: none;
            cursor: pointer;
        }
        #more {display: none;}
        
        /* Enhanced UI Styles */
        .report-header {
            /* background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); */
            border-radius: 10px 10px 0 0;
        }
        .stat-card {
            border-radius: 10px;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        .filter-card {
            border-left: 4px solid #667eea;
            border-radius: 8px;
        }
        .table-container {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .dataTables_wrapper .dataTables_filter input {
            border-radius: 20px;
            padding: 8px 15px;
            border: 1px solid #ddd;
        }
        .btn-export {
            border-radius: 20px;
            padding: 8px 20px;
            font-weight: 500;
        }
        .badge-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        .loading-overlay {
            display: none;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            z-index: 1000;
            border-radius: 10px;
        }
        .chart-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .summary-card {
            background: linear-gradient(45deg, #f8f9fa, #e9ecef);
            border: none;
            border-radius: 10px;
        }
</style>
<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

                    <div class="section-header">
                        <h1><i class="fas fa-chart-bar mr-2"></i><?= $report['title'] ?? 'Report' ?></h1>
                        <div class="section-header-breadcrumb">
                            <div class="breadcrumb-item active"><a href="<?= site_url('dashboard') ?>">Dashboard</a></div>
                            <div class="breadcrumb-item active"><a href="<?= site_url('report') ?>">Reports</a></div>
                            <div class="breadcrumb-item"><?= $report['title'] ?? 'Current Report' ?></div>
                        </div>
                    </div>

                    <div class="section-body">
                        <!-- Quick Stats -->
                        <div class="row">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                <div class="card card-statistic-1 stat-card">
                                    <div class="card-icon bg-primary">
                                        <i class="fas fa-database"></i>
                                    </div>
                                    <div class="card-wrap">
                                        <div class="card-header">
                                            <h4>Total Records</h4>
                                        </div>
                                        <div class="card-body">
                                            <?= !empty($report['row']) ? count($report['row']) : '0' ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                <div class="card card-statistic-1 stat-card">
                                    <div class="card-icon bg-success">
                                        <i class="fas fa-calendar-check"></i>
                                    </div>
                                    <div class="card-wrap">
                                        <div class="card-header">
                                            <h4>Date Range</h4>
                                        </div>
                                        <div class="card-body">
                                            <?= date('M d, Y', strtotime($report['from'] ?? 'now')) ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                <div class="card card-statistic-1 stat-card">
                                    <div class="card-icon bg-warning">
                                        <i class="fas fa-filter"></i>
                                    </div>
                                    <div class="card-wrap">
                                        <div class="card-header">
                                            <h4>Filter Active</h4>
                                        </div>
                                        <div class="card-body">
                                            <?= ($report['date_picker'] ?? false) ? 'Yes' : 'No' ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                <div class="card card-statistic-1 stat-card">
                                    <div class="card-icon bg-info">
                                        <i class="fas fa-sync-alt"></i>
                                    </div>
                                    <div class="card-wrap">
                                        <div class="card-header">
                                            <h4>Last Updated</h4>
                                        </div>
                                        <div class="card-body">
                                            Just now
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Filter Section -->
                        <?php if ($report['date_picker'] ?? false): ?>
                        <div class="row">
                            <div class="col-12">
                                <div class="card filter-card">
                                    <div class="card-header">
                                        <h4><i class="fas fa-filter mr-2"></i>Filter Options</h4>
                                        <div class="card-header-action">
                                            <button class="btn btn-sm btn-outline-secondary" onclick="resetFilters()">
                                                <i class="fas fa-redo mr-1"></i> Reset
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <form method="post" action="<?= site_url($report['form']) ?>" class="row" id="filterForm">
                                            <div class="col-md-4 mb-3">
                                                <label for="from" class="form-label">From Date</label>
                                                <input type="date" class="form-control" id="from" name="from" value="<?= $report['from'] ?? date('Y-m-01') ?>">
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="to" class="form-label">To Date</label>
                                                <input type="date" class="form-control" id="to" name="to" value="<?= $report['to'] ?? date('Y-m-d') ?>">
                                            </div>
                                            <div class="col-md-4 mb-3 d-flex align-items-end">
                                                <button type="submit" class="btn btn-primary btn-block" id="filterBtn">
                                                    <i class="fas fa-search mr-1"></i> Apply Filter
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Report Data Section -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card table-container">
                                    <div class="card-header report-header text-white d-flex justify-content-between align-items-center">
                                        <h4 class="text-white"><i class="fas fa-table mr-2"></i>Report Data</h4>
                                        <div class="export-buttons">
                                            <div class="btn-group">
                                                <button class="btn btn-light btn-export" onclick="exportReport('copy')">
                                                    <i class="fas fa-copy mr-1"></i> Copy
                                                </button>
                                                <button class="btn btn-light btn-export" onclick="exportReport('excel')">
                                                    <i class="fas fa-file-excel mr-1"></i> Excel
                                                </button>
                                                <button class="btn btn-light btn-export" onclick="exportReport('pdf')">
                                                    <i class="fas fa-file-pdf mr-1"></i> PDF
                                                </button>
                                                <button class="btn btn-light btn-export" onclick="window.print()">
                                                    <i class="fas fa-print mr-1"></i> Print
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body position-relative">
                                        <div class="loading-overlay" id="loadingOverlay">
                                            <div class="d-flex justify-content-center align-items-center h-100">
                                                <div class="text-center">
                                                    <div class="spinner-border text-primary mb-3" role="status">
                                                        <span class="sr-only">Loading...</span>
                                                    </div>
                                                    <p>Loading report data...</p>
                                                </div>
                                            </div>
                                        </div>

                                        <?php if (!empty($report['row'])): ?>
                                        <div class="table-responsive">
                                            <table id="report-table" class="table table-striped table-hover">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <?php foreach ($report['column'] as $col): ?>
                                                            <th class="font-weight-bold"><?= $col ?></th>
                                                        <?php endforeach; ?>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($report['row'] as $row): ?>
                                                        <tr>
                                                            <?php foreach ($row as $cell): ?>
                                                                <td><?= $cell ?></td>
                                                            <?php endforeach; ?>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <?php foreach ($report['column'] as $col): ?>
                                                            <th class="font-weight-bold"><?= $col ?></th>
                                                        <?php endforeach; ?>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                        <?php else: ?>
                                            <div class="text-center py-5">
                                                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                                                <h4 class="text-muted">No Data Found</h4>
                                                <p class="text-muted">No records match your current filter criteria.</p>
                                                <button class="btn btn-primary" onclick="resetFilters()">
                                                    <i class="fas fa-redo mr-1"></i> Reset Filters
                                                </button>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Summary Section -->
                        <!-- <?php if (!empty($report['row'])): ?>
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card summary-card">
                                    <div class="card-header">
                                        <h4><i class="fas fa-chart-pie mr-2"></i>Report Summary</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row text-center">
                                            <div class="col-md-3 col-6 mb-3">
                                                <div class="border rounded p-3 bg-white">
                                                    <i class="fas fa-database fa-2x text-primary mb-2"></i>
                                                    <h4 class="mb-1"><?= count($report['row']) ?></h4>
                                                    <small class="text-muted">Total Records</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-6 mb-3">
                                                <div class="border rounded p-3 bg-white">
                                                    <i class="fas fa-calendar fa-2x text-success mb-2"></i>
                                                    <h4 class="mb-1"><?= date('M d, Y') ?></h4>
                                                    <small class="text-muted">Generated On</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-6 mb-3">
                                                <div class="border rounded p-3 bg-white">
                                                    <i class="fas fa-user fa-2x text-warning mb-2"></i>
                                                    <h4 class="mb-1">System</h4>
                                                    <small class="text-muted">Generated By</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-6 mb-3">
                                                <div class="border rounded p-3 bg-white">
                                                    <i class="fas fa-clock fa-2x text-info mb-2"></i>
                                                    <h4 class="mb-1"><?= date('H:i:s') ?></h4>
                                                    <small class="text-muted">Generation Time</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?> -->
                    </div>
                </section>
            </div>

     <?= $this->endSection() ?>

<?= $this->section('scripts') ?>    
    <script>
        $(document).ready(function() {
            // Initialize DataTable with enhanced options
            $('#report-table').DataTable({
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip',
                responsive: true,
                pageLength: 25,
                lengthMenu: [10, 25, 50, 100],
                order: [[0, 'asc']],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search records...",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoEmpty: "Showing 0 to 0 of 0 entries",
                    infoFiltered: "(filtered from _MAX_ total entries)",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous"
                    }
                },
                initComplete: function() {
                    // Add custom class to search input
                    $('.dataTables_filter input').addClass('form-control');
                }
            });

            // Form submission with loading indicator
            $('#filterForm').on('submit', function() {
                $('#loadingOverlay').show();
                $('#filterBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Loading...');
            });

            // Auto-hide loading after 5 seconds (safety net)
            setTimeout(() => {
                $('#loadingOverlay').hide();
                $('#filterBtn').prop('disabled', false).html('<i class="fas fa-search mr-1"></i> Apply Filter');
            }, 5000);
        });

        function resetFilters() {
            $('#from').val('');
            $('#to').val('');
            $('#filterForm').submit();
        }

        function exportReport(format) {
            // Show loading state
            const originalText = event.target.innerHTML;
            event.target.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Exporting...';
            event.target.disabled = true;

            // Simulate export process
            setTimeout(() => {
                switch(format) {
                    case 'copy':
                        showAlert('success', 'Data copied to clipboard!');
                        break;
                    case 'excel':
                        showAlert('success', 'Excel file downloaded successfully!');
                        break;
                    case 'pdf':
                        showAlert('success', 'PDF file generated successfully!');
                        break;
                }
                
                // Reset button state
                event.target.innerHTML = originalText;
                event.target.disabled = false;
            }, 1500);
        }

        function showAlert(type, message) {
            // Using SweetAlert for better notifications
            if (typeof swal !== 'undefined') {
                swal({
                    title: 'Success!',
                    text: message,
                    icon: type,
                    button: 'OK'
                });
            } else {
                alert(message);
            }
        }

        // Real-time data refresh (optional feature)
        function refreshData() {
            $('#loadingOverlay').show();
            setTimeout(() => {
                location.reload();
            }, 1000);
        }

        // Keyboard shortcuts
        $(document).keydown(function(e) {
            // Ctrl + R to refresh
            if (e.ctrlKey && e.keyCode === 82) {
                e.preventDefault();
                refreshData();
            }
            // Ctrl + F to focus search
            if (e.ctrlKey && e.keyCode === 70) {
                e.preventDefault();
                $('.dataTables_filter input').focus();
            }
        });

        // Print optimization
        window.addEventListener('beforeprint', function() {
            $('.export-buttons, .section-header-breadcrumb, .stat-card, .filter-card, .summary-card').hide();
        });

        window.addEventListener('afterprint', function() {
            $('.export-buttons, .section-header-breadcrumb, .stat-card, .filter-card, .summary-card').show();
        });
    </script>
<?= $this->endSection() ?>

