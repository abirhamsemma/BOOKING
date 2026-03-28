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
    .maintenance-card { transition: transform 0.2s; border-left: 4px solid; }
    .maintenance-card:hover { transform: translateY(-3px); }
    .status-completed { border-left-color: #28a745; }
    .status-in-progress { border-left-color: #ffc107; }
    .status-scheduled { border-left-color: #17a2b8; }
    .cost-badge { font-size: 0.9rem; font-weight: 600; }
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <!-- Maintenance Statistics -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-tools"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Jobs</h4>
                        </div>
                        <div class="card-body">
                            <?= count($maintenance) ?>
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
                            <h4>In Progress</h4>
                        </div>
                        <div class="card-body">
                            <?= count(array_filter($maintenance, fn($m) => $m['status'] === 'In Progress')) ?>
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
                            <?= count(array_filter($maintenance, fn($m) => $m['status'] === 'Completed')) ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-info">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Cost</h4>
                        </div>
                        <div class="card-body">
                            ETB <?= number_format(array_sum(array_column($maintenance, 'cost')), 2) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Maintenance Jobs -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Maintenance Jobs</h4>
                        <div class="card-header-action">
                            <div class="btn-group">
                                <button class="btn btn-primary active">All</button>
                                <button class="btn btn-primary">In Progress</button>
                                <button class="btn btn-primary">Scheduled</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php foreach ($maintenance as $job): ?>
                        <div class="maintenance-card card mb-3 status-<?= strtolower(str_replace(' ', '-', $job['status'])) ?>">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h6><?= $job['type'] ?></h6>
                                        <p class="text-muted small mb-0"><?= $job['vehicle_name'] ?></p>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge badge-<?= 
                                            $job['status'] === 'Completed' ? 'success' : 
                                            ($job['status'] === 'In Progress' ? 'warning' : 'info')
                                        ?> mb-2">
                                            <?= $job['status'] ?>
                                        </span>
                                        <div class="cost-badge text-<?= $job['cost'] > 5000 ? 'danger' : 'success' ?>">
                                            ETB <?= number_format($job['cost'], 2) ?>
                                        </div>
                                    </div>
                                </div>

                                <p class="small mb-3"><?= $job['description'] ?></p>

                                <div class="row">
                                    <div class="col-md-6">
                                        <small class="text-muted d-block">Technician</small>
                                        <strong><?= $job['technician'] ?></strong>
                                    </div>
                                    <div class="col-md-6">
                                        <small class="text-muted d-block">Service Date</small>
                                        <strong><?= $job['date'] ?></strong>
                                    </div>
                                </div>

                                <?php if($job['status'] === 'Scheduled'): ?>
                                <div class="mt-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">Next Service: <?= $job['next_service'] ?></small>
                                        <div class="btn-group">
                                            <button class="btn btn-success btn-sm">
                                                <i class="fas fa-check"></i> Start
                                            </button>
                                            <button class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i> Reschedule
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <div class="mt-3 pt-3 border-top">
                                    <div class="btn-group w-100">
                                        <button class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye"></i> Details
                                        </button>
                                        <button class="btn btn-outline-warning btn-sm">
                                            <i class="fas fa-edit"></i> Update
                                        </button>
                                        <button class="btn btn-outline-info btn-sm">
                                            <i class="fas fa-file-invoice"></i> Invoice
                                        </button>
                                        <button class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Maintenance Overview -->
            <div class="col-md-4">
                <!-- Upcoming Maintenance -->
                <div class="card">
                    <div class="card-header">
                        <h4>Upcoming Services</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled list-unstyled-border">
                            <li class="media">
                                <div class="media-body">
                                    <div class="media-title">Toyota Hiace</div>
                                    <span class="text-small text-muted">Oil Change</span>
                                </div>
                                <div class="media-items">
                                    <div class="media-item">
                                        <span class="badge badge-warning">Mar 15, 2024</span>
                                    </div>
                                </div>
                            </li>
                            <li class="media">
                                <div class="media-body">
                                    <div class="media-title">Ford Ranger</div>
                                    <span class="text-small text-muted">Tire Rotation</span>
                                </div>
                                <div class="media-items">
                                    <div class="media-item">
                                        <span class="badge badge-info">Mar 20, 2024</span>
                                    </div>
                                </div>
                            </li>
                            <li class="media">
                                <div class="media-body">
                                    <div class="media-title">Toyota Forklift</div>
                                    <span class="text-small text-muted">Battery Check</span>
                                </div>
                                <div class="media-items">
                                    <div class="media-item">
                                        <span class="badge badge-info">Mar 25, 2024</span>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Maintenance Stats -->
                <div class="card">
                    <div class="card-header">
                        <h4>Maintenance Overview</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="maintenanceChart" height="200"></canvas>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card">
                    <div class="card-header">
                        <h4>Quick Actions</h4>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-primary">
                                <i class="fas fa-calendar-plus"></i> Schedule Service
                            </button>
                            <button class="btn btn-outline-success">
                                <i class="fas fa-file-export"></i> Export Report
                            </button>
                            <button class="btn btn-outline-warning">
                                <i class="fas fa-bell"></i> Set Reminders
                            </button>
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
    const maintenanceChart = new Chart(document.getElementById('maintenanceChart'), {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'In Progress', 'Scheduled'],
            datasets: [{
                data: [1, 1, 1],
                backgroundColor: ['#28a745', '#ffc107', '#17a2b8'],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
<?= $this->endSection() ?>