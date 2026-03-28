<?php
$active_menu = $active_menu ?? 'fleet';
?>

<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>

<?= $this->section('page_title') ?><?= $page_title ?><?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<div class="breadcrumb-item"><a href="<?= base_url('fleet') ?>">Fleet Management</a></div>
<div class="breadcrumb-item active"><?= $page_title ?></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .report-card { transition: transform 0.2s; }
    .report-card:hover { transform: translateY(-3px); }
    .stat-large { font-size: 2.5rem; font-weight: bold; }
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <!-- Report Period Selector -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h6 class="mb-0">Report Period: Last 6 Months</h6>
                    </div>
                    <div class="col-md-6 text-right">
                        <div class="btn-group">
                            <button class="btn btn-primary active">6 Months</button>
                            <button class="btn btn-primary">1 Year</button>
                            <button class="btn btn-primary">Custom</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Key Metrics -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Fleet Cost</h4>
                        </div>
                        <div class="card-body">
                            ETB 271,000
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-success">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Fuel Efficiency</h4>
                        </div>
                        <div class="card-body">
                            8.7 km/L
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-warning">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Utilization</h4>
                        </div>
                        <div class="card-body">
                            75%
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-info">
                        <i class="fas fa-tools"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Maintenance Jobs</h4>
                        </div>
                        <div class="card-body">
                            12
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Cost Analysis -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Fleet Cost Analysis</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="costAnalysisChart" height="300"></canvas>
                    </div>
                </div>
            </div>

            <!-- Cost Breakdown -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Cost Breakdown</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="costBreakdownChart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Reports -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Vehicle Utilization</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="utilizationChart" height="250"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Maintenance History</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="maintenanceHistoryChart" height="250"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Report Actions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Report Actions</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <button class="btn btn-primary btn-lg btn-block">
                                    <i class="fas fa-download"></i> Export PDF Report
                                </button>
                            </div>
                            <div class="col-md-4">
                                <button class="btn btn-success btn-lg btn-block">
                                    <i class="fas fa-file-excel"></i> Export Excel
                                </button>
                            </div>
                            <div class="col-md-4">
                                <button class="btn btn-info btn-lg btn-block">
                                    <i class="fas fa-sync-alt"></i> Generate New Report
                                </button>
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
    // Cost Analysis Chart
    const costAnalysisChart = new Chart(document.getElementById('costAnalysisChart'), {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Fuel Cost',
                data: [42000, 46000, 39000, 51000, 48000, 45000],
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220, 53, 69, 0.1)',
                fill: true
            }, {
                label: 'Maintenance Cost',
                data: [15000, 12000, 18000, 14000, 16000, 13000],
                borderColor: '#ffc107',
                backgroundColor: 'rgba(255, 193, 7, 0.1)',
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

    // Cost Breakdown Chart
    const costBreakdownChart = new Chart(document.getElementById('costBreakdownChart'), {
        type: 'doughnut',
        data: {
            labels: ['Fuel', 'Maintenance', 'Insurance', 'Taxes', 'Other'],
            datasets: [{
                data: [45, 25, 15, 10, 5],
                backgroundColor: ['#dc3545', '#ffc107', '#28a745', '#17a2b8', '#6c757d']
            }]
        }
    });

    // Utilization Chart
    const utilizationChart = new Chart(document.getElementById('utilizationChart'), {
        type: 'bar',
        data: {
            labels: ['Toyota Hiace', 'Ford Ranger', 'Mercedes Sprinter', 'Toyota Forklift'],
            datasets: [{
                label: 'Utilization %',
                data: [85, 92, 45, 78],
                backgroundColor: '#28a745'
            }]
        }
    });

    // Maintenance History Chart
    const maintenanceHistoryChart = new Chart(document.getElementById('maintenanceHistoryChart'), {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Maintenance Jobs',
                data: [8, 12, 6, 15, 9, 11],
                borderColor: '#17a2b8',
                backgroundColor: 'rgba(23, 162, 184, 0.1)',
                fill: true
            }]
        }
    });
</script>
<?= $this->endSection() ?>