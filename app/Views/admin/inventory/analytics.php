<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.css">
<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Inventory</li>
        <li class="breadcrumb-item active">Analytics</li>
    </ol>
</nav>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Analytics Overview Cards -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-primary">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Total Inventory Value</h4>
                </div>
                <div class="card-body">
                    ETB <?= number_format($analytics['total_inventory_value'] ?? 0, 2) ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-success">
                <i class="fas fa-sync-alt"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Monthly Turnover</h4>
                </div>
                <div class="card-body">
                    <?= number_format($analytics['monthly_turnover'] ?? 0, 1) ?>x
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-info">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Stock Accuracy</h4>
                </div>
                <div class="card-body">
                    <?= number_format($analytics['stock_accuracy'] ?? 0, 1) ?>%
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-warning">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Carrying Cost</h4>
                </div>
                <div class="card-body">
                    ETB <?= number_format($analytics['carrying_cost'] ?? 0, 2) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Movement Trend Chart -->
    <div class="col-lg-8 col-md-12 col-12 col-sm-12">
        <div class="card">
            <div class="card-header">
                <h4>Stock Movement Trend</h4>
            </div>
            <div class="card-body">
                <canvas id="movementTrendChart" height="158"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Top Products by Value -->
    <div class="col-lg-4 col-md-12 col-12 col-sm-12">
        <div class="card">
            <div class="card-header">
                <h4>Top Products by Value</h4>
            </div>
            <div class="card-body">
                <div class="summary">
                    <?php if (!empty($topProducts)): ?>
                        <?php foreach ($topProducts as $product): ?>
                        <div class="summary-item">
                            <div class="media">
                                <div class="media-body">
                                    <h6><?= $product['product_name'] ?></h6>
                                    <div class="text-muted">ETB <?= number_format($product['value'], 2) ?></div>
                                </div>
                                <div class="media-right">
                                    <div class="text-primary"><?= number_format($product['percentage'], 1) ?>%</div>
                                </div>
                            </div>
                            <div class="progress mb-2">
                                <div class="progress-bar bg-primary" style="width: <?= $product['percentage'] ?>%"></div>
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
    <!-- Category Distribution -->
    <div class="col-lg-6 col-md-6 col-12 col-sm-6">
        <div class="card">
            <div class="card-header">
                <h4>Inventory by Category</h4>
            </div>
            <div class="card-body">
                <canvas id="categoryChart" height="200"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Stock Status Overview -->
    <div class="col-lg-6 col-md-6 col-12 col-sm-6">
        <div class="card">
            <div class="card-header">
                <h4>Stock Status Overview</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Count</th>
                                <th>Percentage</th>
                                <th>Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="badge bg-success">In Stock</span></td>
                                <td>32</td>
                                <td>71.1%</td>
                                <td>ETB 1,850,000</td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-warning">Low Stock</span></td>
                                <td>8</td>
                                <td>17.8%</td>
                                <td>ETB 350,000</td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-danger">Out of Stock</span></td>
                                <td>5</td>
                                <td>11.1%</td>
                                <td>ETB 250,000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js"></script>
<script>
$(document).ready(function() {
    // Movement Trend Chart
    var ctx1 = document.getElementById("movementTrendChart").getContext('2d');
    var movementTrendChart = new Chart(ctx1, {
        type: 'line',
        data: {
            labels: <?= json_encode($movementTrend['labels'] ?? []) ?>,
            datasets: [{
                label: 'Inbound',
                data: <?= json_encode($movementTrend['inbound'] ?? []) ?>,
                borderWidth: 2,
                backgroundColor: 'rgba(63, 82, 227, .8)',
                borderColor: 'rgba(63, 82, 227, .8)',
                borderWidth: 2.5,
                pointBackgroundColor: '#ffffff',
                pointRadius: 4
            }, {
                label: 'Outbound',
                data: <?= json_encode($movementTrend['outbound'] ?? []) ?>,
                borderWidth: 2,
                backgroundColor: 'rgba(254, 86, 83, .8)',
                borderColor: 'rgba(254, 86, 83, .8)',
                borderWidth: 2.5,
                pointBackgroundColor: '#ffffff',
                pointRadius: 4
            }]
        },
        options: {
            legend: {
                display: true
            },
            scales: {
                yAxes: [{
                    gridLines: {
                        drawBorder: false,
                        color: '#f2f2f2',
                    },
                    ticks: {
                        beginAtZero: true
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

    // Category Distribution Chart
    var ctx2 = document.getElementById("categoryChart").getContext('2d');
    var categoryChart = new Chart(ctx2, {
        type: 'pie',
        data: {
            datasets: [{
                data: <?= json_encode($categoryDistribution['values'] ?? []) ?>,
                backgroundColor: [
                    '#4e73df',
                    '#1cc88a',
                    '#36b9cc',
                    '#f6c23e'
                ],
                label: 'Dataset 1'
            }],
            labels: <?= json_encode($categoryDistribution['labels'] ?? []) ?>,
        },
        options: {
            responsive: true,
            legend: {
                position: 'bottom',
            },
        }
    });
});
</script>
<?= $this->endSection() ?>