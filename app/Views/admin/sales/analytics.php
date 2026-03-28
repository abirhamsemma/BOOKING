<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/chart.js/dist/Chart.min.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item">Sales</div>
<div class="breadcrumb-item active">Analytics</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Sales Analytics Dashboard</h4>
                <div class="card-header-action">
                    <div class="btn-group">
                        <button class="btn btn-primary" id="dateRangePicker">
                            <i class="fas fa-calendar"></i> 
                            <span id="dateRangeText">Last 30 Days</span>
                            <i class="fas fa-caret-down"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-primary">
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>Total Revenue</h4>
                                </div>
                                <div class="card-body">
                                    ETB <?= number_format($analytics['total_revenue'] ?? 0, 2) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-success">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>Total Orders</h4>
                                </div>
                                <div class="card-body">
                                    <?= $analytics['total_orders'] ?? 0 ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-warning">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>Average Order Value</h4>
                                </div>
                                <div class="card-body">
                                    ETB <?= number_format($analytics['average_order_value'] ?? 0, 2) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-info">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>Conversion Rate</h4>
                                </div>
                                <div class="card-body">
                                    <?= number_format($analytics['conversion_rate'] ?? 0, 2) ?>%
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Revenue Chart -->
                    <div class="col-lg-8 col-md-12 col-12 col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Revenue Trend</h4>
                            </div>
                            <div class="card-body">
                                <canvas id="revenueChart" height="158"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Top Products -->
                    <div class="col-lg-4 col-md-12 col-12 col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Top Selling Products</h4>
                            </div>
                            <div class="card-body">
                                <div class="summary">
                                    <?php if (!empty($topProducts)): ?>
                                        <?php foreach ($topProducts as $product): ?>
                                        <div class="summary-item">
                                            <div class="media">
                                                <div class="media-body">
                                                    <h6><?= $product['product_name'] ?></h6>
                                                    <div class="text-muted">Sold: <?= $product['quantity_sold'] ?> units</div>
                                                </div>
                                                <div class="media-right">
                                                    <div class="text-primary">ETB <?= number_format($product['revenue'], 2) ?></div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="text-center">No data available</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Sales by Category -->
                    <div class="col-lg-6 col-md-6 col-12 col-sm-6">
                        <div class="card">
                            <div class="card-header">
                                <h4>Sales by Category</h4>
                            </div>
                            <div class="card-body">
                                <canvas id="categoryChart" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sales Performance by Salesperson -->
                    <div class="col-lg-6 col-md-6 col-12 col-sm-6">
                        <div class="card">
                            <div class="card-header">
                                <h4>Sales Performance</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Salesperson</th>
                                                <th>Orders</th>
                                                <th>Revenue</th>
                                                <th>Target</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($salesPerformance)): ?>
                                                <?php foreach ($salesPerformance as $performance): ?>
                                                <tr>
                                                    <td><?= $performance['salesperson_name'] ?></td>
                                                    <td><?= $performance['order_count'] ?></td>
                                                    <td>ETB <?= number_format($performance['revenue'], 2) ?></td>
                                                    <td>
                                                        <div class="progress" data-height="6">
                                                            <div class="progress-bar bg-<?= 
                                                                $performance['achievement_rate'] >= 100 ? 'success' :
                                                                ($performance['achievement_rate'] >= 80 ? 'info' :
                                                                ($performance['achievement_rate'] >= 60 ? 'warning' : 'danger'))
                                                            ?>" data-width="<?= min($performance['achievement_rate'], 100) ?>%">
                                                            </div>
                                                        </div>
                                                        <small><?= number_format($performance['achievement_rate'], 1) ?>%</small>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="4" class="text-center">No data available</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detailed Reports -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Detailed Sales Report</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="detailed-report">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Order #</th>
                                                <th>Customer</th>
                                                <th>Product</th>
                                                <th>Quantity</th>
                                                <th>Unit Price</th>
                                                <th>Total</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($detailedReport)): ?>
                                                <?php foreach ($detailedReport as $report): ?>
                                                <tr>
                                                    <td><?= date('M d, Y', strtotime($report['order_date'])) ?></td>
                                                    <td><?= $report['order_number'] ?></td>
                                                    <td><?= $report['customer_name'] ?></td>
                                                    <td><?= $report['product_name'] ?></td>
                                                    <td><?= $report['quantity'] ?></td>
                                                    <td>ETB <?= number_format($report['unit_price'], 2) ?></td>
                                                    <td>ETB <?= number_format($report['total_amount'], 2) ?></td>
                                                    <td>
                                                        <span class="badge badge-<?= 
                                                            $report['status'] == 'completed' ? 'success' : 
                                                            ($report['status'] == 'pending' ? 'warning' : 'secondary')
                                                        ?>">
                                                            <?= ucfirst($report['status']) ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="8" class="text-center">No data available</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url() ?>public/assets/admin/bundles/chart.js/dist/Chart.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
<script>
$(document).ready(function() {
    // Revenue Chart
    var ctx = document.getElementById("revenueChart").getContext('2d');
    var revenueChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($chartData['labels'] ?? []) ?>,
            datasets: [{
                label: 'Revenue',
                data: <?= json_encode($chartData['revenue'] ?? []) ?>,
                borderWidth: 2,
                backgroundColor: 'rgba(63, 82, 227, .8)',
                borderColor: 'rgba(63, 82, 227, .8)',
                borderWidth: 2.5,
                pointBackgroundColor: '#ffffff',
                pointRadius: 4
            }]
        },
        options: {
            legend: {
                display: false
            },
            scales: {
                yAxes: [{
                    gridLines: {
                        drawBorder: false,
                        color: '#f2f2f2',
                    },
                    ticks: {
                        beginAtZero: true,
                        callback: function(value, index, values) {
                            return 'ETB ' + value;
                        }
                    }
                }],
                xAxes: [{
                    gridLines: {
                        display: false
                    }
                }]
            },
        }
    });

    // Category Chart
    var ctx2 = document.getElementById("categoryChart").getContext('2d');
    var categoryChart = new Chart(ctx2, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: <?= json_encode($categoryData['values'] ?? []) ?>,
                backgroundColor: [
                    '#191d21',
                    '#63ed7a',
                    '#ffa426',
                    '#fc544b',
                    '#6777ef',
                    '#3abaf4'
                ],
                label: 'Dataset 1'
            }],
            labels: <?= json_encode($categoryData['labels'] ?? []) ?>,
        },
        options: {
            responsive: true,
            legend: {
                position: 'bottom',
            },
        }
    });

    // Initialize DataTable for detailed report
    $('#detailed-report').DataTable({
        "pageLength": 10,
        "order": [[0, "desc"]]
    });

    // Date range picker functionality
    $('#dateRangePicker').click(function() {
        // Implement date range picker
        // This would typically integrate with a date range picker library
        console.log('Date range picker clicked');
    });
});
</script>
<?= $this->endSection() ?>