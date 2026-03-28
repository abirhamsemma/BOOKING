<?php
$active_menu = $active_menu ?? 'manufacturing';
?>
<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - Dashboard<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Dashboard Overview<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
 <style>
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .profit-high { color: #28a745; }
        .profit-medium { color: #ffc107; }
        .profit-low { color: #dc3545; }
        .cost-breakdown { height: 120px; }
</style>
<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 mb-1"><?= $page_title ?></h2>
                <p class="text-muted mb-0">Production cost analysis and profitability</p>
            </div>
            <div>
                <button class="btn btn-primary">
                    <i class="fas fa-calculator"></i> Calculate Costs
                </button>
                <button class="btn btn-outline-success">
                    <i class="fas fa-file-export"></i> Export Report
                </button>
            </div>
        </div>

        <!-- Cost Summary -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card text-center p-3 border-primary">
                    <div class="h2 text-primary mb-1">ETB <?= number_format(array_sum(array_column($cost_data, 'total_cost')), 2) ?></div>
                    <div class="text-muted">Total Production Cost</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3 border-success">
                    <div class="h2 text-success mb-1">ETB <?= number_format(array_sum(array_column($cost_data, 'selling_price')) - array_sum(array_column($cost_data, 'total_cost')), 2) ?></div>
                    <div class="text-muted">Total Profit</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3 border-info">
                    <div class="h2 text-info mb-1"><?= round(array_sum(array_column($cost_data, 'profit_margin')) / count($cost_data), 2) ?>%</div>
                    <div class="text-muted">Average Margin</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3 border-warning">
                    <div class="h2 text-warning mb-1"><?= array_sum(array_column($cost_data, 'production_volume')) ?></div>
                    <div class="text-muted">Total Units</div>
                </div>
            </div>
        </div>

        <!-- Cost Analysis Table -->
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Product Cost Analysis</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Material Cost</th>
                                <th>Labor Cost</th>
                                <th>Overhead</th>
                                <th>Total Cost</th>
                                <th>Selling Price</th>
                                <th>Profit Margin</th>
                                <th>Production Volume</th>
                                <th>Total Profit</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cost_data as $cost): ?>
                            <tr>
                                <td><strong><?= $cost['product_name'] ?></strong></td>
                                <td>ETB <?= number_format($cost['material_cost'], 2) ?></td>
                                <td>ETB <?= number_format($cost['labor_cost'], 2) ?></td>
                                <td>ETB <?= number_format($cost['overhead_cost'], 2) ?></td>
                                <td><strong>ETB <?= number_format($cost['total_cost'], 2) ?></strong></td>
                                <td><strong class="text-success">ETB <?= number_format($cost['selling_price'], 2) ?></strong></td>
                                <td>
                                    <span class="badge profit-<?= 
                                        $cost['profit_margin'] > 45 ? 'high' : 
                                        ($cost['profit_margin'] > 40 ? 'medium' : 'low')
                                    ?>">
                                        <?= $cost['profit_margin'] ?>%
                                    </span>
                                </td>
                                <td><?= $cost['production_volume'] ?> units</td>
                                <td>
                                    <strong class="text-success">
                                        ETB <?= number_format(($cost['selling_price'] - $cost['total_cost']) * $cost['production_volume'], 2) ?>
                                    </strong>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Cost Breakdown Charts -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-white">
                        <h6 class="card-title mb-0">Cost Structure by Product</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="costStructureChart" height="300"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-white">
                        <h6 class="card-title mb-0">Profit Margin Comparison</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="profitMarginChart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Individual Product Cost Breakdown -->
        <div class="row mt-4">
            <?php foreach ($cost_data as $cost): ?>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header bg-white text-center">
                        <h6 class="card-title mb-0"><?= $cost['product_name'] ?></h6>
                    </div>
                    <div class="card-body text-center">
                        <div class="cost-breakdown mb-3">
                            <canvas id="costChart<?= $cost['product_name'] ?>" height="100"></canvas>
                        </div>
                        <div class="row text-center">
                            <div class="col-6">
                                <small class="text-muted">Cost</small>
                                <div class="fw-bold">ETB <?= number_format($cost['total_cost'], 2) ?></div>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Price</small>
                                <div class="fw-bold text-success">ETB <?= number_format($cost['selling_price'], 2) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

 

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Cost Structure Chart
        const costStructureChart = new Chart(document.getElementById('costStructureChart'), {
            type: 'bar',
            data: {
                labels: ['Wooden Chair', 'Office Desk', 'Bookshelf', 'Conference Table'],
                datasets: [
                    {
                        label: 'Material Cost',
                        data: [250, 650, 400, 1200],
                        backgroundColor: '#4e73df'
                    },
                    {
                        label: 'Labor Cost',
                        data: [120, 350, 200, 800],
                        backgroundColor: '#1cc88a'
                    },
                    {
                        label: 'Overhead',
                        data: [80, 200, 180, 500],
                        backgroundColor: '#36b9cc'
                    }
                ]
            },
            options: {
                scales: {
                    x: {
                        stacked: true
                    },
                    y: {
                        stacked: true,
                        beginAtZero: true
                    }
                }
            }
        });

        // Profit Margin Chart
        const profitMarginChart = new Chart(document.getElementById('profitMarginChart'), {
            type: 'bar',
            data: {
                labels: ['Wooden Chair', 'Office Desk', 'Bookshelf', 'Conference Table'],
                datasets: [{
                    label: 'Profit Margin %',
                    data: [44.44, 50.00, 41.03, 52.00],
                    backgroundColor: ['#28a745', '#28a745', '#ffc107', '#28a745']
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            }
                        }
                    }
                }
            }
        });

        // Individual product cost breakdown charts
        <?php foreach ($cost_data as $cost): ?>
        new Chart(document.getElementById('costChart<?= $cost['product_name'] ?>'), {
            type: 'doughnut',
            data: {
                labels: ['Material', 'Labor', 'Overhead'],
                datasets: [{
                    data: [
                        <?= $cost['material_cost'] ?>,
                        <?= $cost['labor_cost'] ?>,
                        <?= $cost['overhead_cost'] ?>
                    ],
                    backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc']
                }]
            },
            options: {
                cutout: '60%',
                plugins: { legend: { display: false } }
            }
        });
        <?php endforeach; ?>
    </script>
<?= $this->endSection() ?>