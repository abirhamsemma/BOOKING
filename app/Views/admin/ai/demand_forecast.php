<?php
$active_menu = $active_menu ?? 'analytics';
?>

<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>

<?= $this->section('page_title') ?><?= $page_title ?><?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<div class="breadcrumb-item"><a href="<?= base_url('analytics') ?>">AI Analytics</a></div>
<div class="breadcrumb-item active"><?= $page_title ?></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .forecast-card { transition: transform 0.2s; border-left: 4px solid; }
    .forecast-card:hover { transform: translateY(-3px); }
    .trend-up { border-left-color: #28a745; }
    .trend-down { border-left-color: #dc3545; }
    .confidence-high { color: #28a745; }
    .confidence-medium { color: #ffc107; }
    .confidence-low { color: #dc3545; }
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <!-- AI Statistics -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Forecast Accuracy</h4>
                        </div>
                        <div class="card-body">
                            85%
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-success">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Products Tracked</h4>
                        </div>
                        <div class="card-body">
                            <?= count($forecast_data) ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-info">
                        <i class="fas fa-brain"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>AI Model</h4>
                        </div>
                        <div class="card-body">
                            LSTM v2.1
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-warning">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Last Updated</h4>
                        </div>
                        <div class="card-body">
                            Today
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Demand Forecast Table -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Demand Forecast - Next 30 Days</h4>
                        <div class="card-header-action">
                            <button class="btn btn-primary">
                                <i class="fas fa-sync-alt"></i> Refresh Forecast
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php foreach ($forecast_data as $forecast): ?>
                        <div class="forecast-card card mb-3 trend-<?= $forecast['trend'] ?>">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h6><?= $forecast['product'] ?></h6>
                                        <p class="text-muted small mb-0">Seasonal Factor: <?= $forecast['seasonal_factor'] ?></p>
                                    </div>
                                    <div class="text-right">
                                        <span class="badge badge-<?= $forecast['trend'] === 'up' ? 'success' : 'danger' ?>">
                                            <i class="fas fa-arrow-<?= $forecast['trend'] === 'up' ? 'up' : 'down' ?> mr-1"></i>
                                            <?= $forecast['trend'] === 'up' ? 'Increasing' : 'Decreasing' ?>
                                        </span>
                                    </div>
                                </div>

                                <div class="row text-center mb-3">
                                    <div class="col-4 border-right">
                                        <small class="text-muted d-block">Current</small>
                                        <strong><?= $forecast['current_month'] ?> units</strong>
                                    </div>
                                    <div class="col-4 border-right">
                                        <small class="text-muted d-block">Forecast</small>
                                        <strong class="text-<?= $forecast['trend'] === 'up' ? 'success' : 'danger' ?>">
                                            <?= $forecast['next_month_forecast'] ?> units
                                        </strong>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted d-block">Confidence</small>
                                        <strong class="confidence-<?= 
                                            $forecast['confidence'] >= 85 ? 'high' : 
                                            ($forecast['confidence'] >= 70 ? 'medium' : 'low')
                                        ?>">
                                            <?= $forecast['confidence'] ?>%
                                        </strong>
                                    </div>
                                </div>

                                <div class="mt-2">
                                    <small class="text-primary">
                                        <i class="fas fa-lightbulb mr-1"></i>
                                        <?= $forecast['recommended_action'] ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Demand Trends Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Demand Trends - 12 Months</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="demandTrendsChart" height="400"></canvas>
                    </div>
                </div>

                <!-- Forecast Accuracy -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h4>Forecast Accuracy</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="accuracyChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- AI Model Details -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>AI Model Information</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <strong>Model Type:</strong> LSTM Neural Network<br>
                                <strong>Training Data:</strong> 24 months historical data<br>
                                <strong>Features:</strong> Seasonality, Trends, External Factors
                            </div>
                            <div class="col-md-4">
                                <strong>Accuracy:</strong> 85% ± 5%<br>
                                <strong>Update Frequency:</strong> Daily<br>
                                <strong>Last Training:</strong> 2024-02-07
                            </div>
                            <div class="col-md-4">
                                <strong>Confidence Threshold:</strong> 70%<br>
                                <strong>Data Sources:</strong> Sales, Inventory, Market Trends<br>
                                <strong>Model Version:</strong> v2.1.3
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
<script>
    // Demand Trends Chart
    const demandTrendsChart = new Chart(document.getElementById('demandTrendsChart'), {
        type: 'line',
        data: {
            labels: <?= json_encode($trends['labels']) ?>,
            datasets: [{
                label: 'Wooden Chair',
                data: <?= json_encode($trends['wooden_chair']) ?>,
                borderColor: '#4e73df',
                backgroundColor: 'rgba(78, 115, 223, 0.1)',
                fill: true
            }, {
                label: 'Office Desk',
                data: <?= json_encode($trends['office_desk']) ?>,
                borderColor: '#1cc88a',
                backgroundColor: 'rgba(28, 200, 138, 0.1)',
                fill: true
            }, {
                label: 'Bookshelf',
                data: <?= json_encode($trends['bookshelf']) ?>,
                borderColor: '#36b9cc',
                backgroundColor: 'rgba(54, 185, 204, 0.1)',
                fill: true
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Accuracy Chart
    const accuracyChart = new Chart(document.getElementById('accuracyChart'), {
        type: 'bar',
        data: {
            labels: ['Wooden Chair', 'Office Desk', 'Bookshelf', 'Conference Table'],
            datasets: [{
                label: 'Forecast Accuracy %',
                data: [85, 78, 92, 75],
                backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e']
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100
                }
            }
        }
    });
</script>
<?= $this->endSection() ?>