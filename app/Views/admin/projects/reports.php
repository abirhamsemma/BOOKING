<?php
$active_menu = $active_menu ?? 'projects';
?>

<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>

<?= $this->section('page_title') ?><?= $page_title ?><?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<div class="breadcrumb-item"><a href="<?= base_url('projects') ?>">Projects</a></div>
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

        <!-- Project Statistics -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Projects</h4>
                        </div>
                        <div class="card-body">
                            <?= count($projects) ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Completed</h4>
                        </div>
                        <div class="card-body">
                            <?= count(array_filter($projects, fn($p) => $p['status'] === 'Completed')) ?>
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
                            <h4>Total Budget</h4>
                        </div>
                        <div class="card-body">
                            ETB <?= number_format(array_sum(array_column($projects, 'budget')), 2) ?>
                        </div>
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
                            <h4>Team Members</h4>
                        </div>
                        <div class="card-body">
                            <?= array_sum(array_column($projects, 'team_size')) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Project Progress Chart -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Project Progress Overview</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="projectProgressChart" height="300"></canvas>
                    </div>
                </div>
            </div>

            <!-- Budget Utilization -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Budget Utilization</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="budgetChart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Reports -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Team Performance</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="teamPerformanceChart" height="250"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Project Status Distribution</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="statusDistributionChart" height="250"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Project Performance Table -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Project Performance Details</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Project Name</th>
                                        <th>Manager</th>
                                        <th>Progress</th>
                                        <th>Budget Utilization</th>
                                        <th>Timeline Status</th>
                                        <th>Team Size</th>
                                        <th>Risk Level</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($projects as $project): ?>
                                    <tr>
                                        <td>
                                            <strong><?= $project['name'] ?></strong>
                                            <br><small class="text-muted"><?= $project['description'] ?></small>
                                        </td>
                                        <td><?= $project['manager'] ?></td>
                                        <td>
                                            <div class="progress" style="height: 10px;">
                                                <div class="progress-bar bg-<?= 
                                                    $project['progress'] >= 80 ? 'success' : 
                                                    ($project['progress'] >= 50 ? 'warning' : 'danger')
                                                ?>" style="width: <?= $project['progress'] ?>%"></div>
                                            </div>
                                            <small><?= $project['progress'] ?>%</small>
                                        </td>
                                        <td>
                                            <strong>ETB <?= number_format($project['spent'], 2) ?></strong>
                                            <br><small class="text-muted">of ETB <?= number_format($project['budget'], 2) ?></small>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?= 
                                                $project['status'] === 'In Progress' ? 'warning' : 
                                                ($project['status'] === 'Planning' ? 'info' : 
                                                ($project['status'] === 'Completed' ? 'success' : 'secondary'))
                                            ?>">
                                                <?= $project['status'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-info"><?= $project['team_size'] ?> members</span>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?= 
                                                $project['progress'] < 30 ? 'danger' : 
                                                ($project['progress'] < 70 ? 'warning' : 'success')
                                            ?>">
                                                <?= $project['progress'] < 30 ? 'High' : 
                                                   ($project['progress'] < 70 ? 'Medium' : 'Low') ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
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
                            <div class="col-md-3">
                                <button class="btn btn-primary btn-lg btn-block">
                                    <i class="fas fa-download"></i> Export PDF
                                </button>
                            </div>
                            <div class="col-md-3">
                                <button class="btn btn-success btn-lg btn-block">
                                    <i class="fas fa-file-excel"></i> Export Excel
                                </button>
                            </div>
                            <div class="col-md-3">
                                <button class="btn btn-info btn-lg btn-block">
                                    <i class="fas fa-chart-bar"></i> Generate Charts
                                </button>
                            </div>
                            <div class="col-md-3">
                                <button class="btn btn-warning btn-lg btn-block">
                                    <i class="fas fa-sync-alt"></i> Refresh Data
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
    // Project Progress Chart
    const projectProgressChart = new Chart(document.getElementById('projectProgressChart'), {
        type: 'bar',
        data: {
            labels: ['New Product Line', 'Factory Automation', 'Quality Control', 'Warehouse Expansion'],
            datasets: [{
                label: 'Progress %',
                data: [45, 15, 70, 0],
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

    // Budget Utilization Chart
    const budgetChart = new Chart(document.getElementById('budgetChart'), {
        type: 'doughnut',
        data: {
            labels: ['New Product Line', 'Factory Automation', 'Quality Control', 'Warehouse Expansion'],
            datasets: [{
                data: [45, 15, 70, 0],
                backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e']
            }]
        }
    });

    // Team Performance Chart
    const teamPerformanceChart = new Chart(document.getElementById('teamPerformanceChart'), {
        type: 'horizontalBar',
        data: {
            labels: ['John Smith', 'Mike Johnson', 'Sarah Wilson', 'David Brown'],
            datasets: [{
                label: 'Performance %',
                data: [85, 92, 78, 65],
                backgroundColor: '#28a745'
            }]
        },
        options: {
            scales: {
                x: {
                    beginAtZero: true,
                    max: 100
                }
            }
        }
    });

    // Status Distribution Chart
    const statusDistributionChart = new Chart(document.getElementById('statusDistributionChart'), {
        type: 'pie',
        data: {
            labels: ['In Progress', 'Planning', 'Not Started', 'Completed'],
            datasets: [{
                data: [2, 1, 1, 0],
                backgroundColor: ['#ffc107', '#17a2b8', '#6c757d', '#28a745']
            }]
        }
    });
</script>
<?= $this->endSection() ?>