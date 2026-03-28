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
    .fuel-card { transition: transform 0.2s; }
    .fuel-card:hover { transform: translateY(-3px); }
    .fuel-type-diesel { border-left: 4px solid #ff6b35; }
    .fuel-type-electric { border-left: 4px solid #28a745; }
    .consumption-good { color: #28a745; }
    .consumption-average { color: #ffc107; }
    .consumption-poor { color: #dc3545; }
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <!-- Fuel Statistics -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Fuel Cost</h4>
                        </div>
                        <div class="card-body">
                            ETB <?= number_format(array_sum(array_column($fuel_data, 'cost')), 2) ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-info">
                        <i class="fas fa-gas-pump"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Fuel Used</h4>
                        </div>
                        <div class="card-body">
                            <?= number_format(array_sum(array_column($fuel_data, 'liters')), 1) ?>L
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
                            <h4>Avg Efficiency</h4>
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
                        <i class="fas fa-truck"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Active Vehicles</h4>
                        </div>
                        <div class="card-body">
                            3
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Fuel Records -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Fuel Consumption Records</h4>
                        <div class="card-header-action">
                            <div class="btn-group">
                                <button class="btn btn-primary active">All</button>
                                <button class="btn btn-primary">This Month</button>
                                <button class="btn btn-primary">Diesel</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Vehicle</th>
                                        <th>Fuel Type</th>
                                        <th>Liters</th>
                                        <th>Cost</th>
                                        <th>Odometer</th>
                                        <th>Station</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($fuel_data as $fuel): ?>
                                    <tr>
                                        <td>
                                            <strong><?= $fuel['date'] ?></strong>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary rounded-circle mr-3 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                    <i class="fas fa-truck text-white" style="font-size: 14px;"></i>
                                                </div>
                                                <div>
                                                    <strong class="d-block"><?= $fuel['vehicle_name'] ?></strong>
                                                    <small class="text-muted"><?= $fuel['vehicle_id'] ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?= $fuel['fuel_type'] === 'Diesel' ? 'dark' : 'success' ?>">
                                                <?= $fuel['fuel_type'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <strong><?= $fuel['liters'] ?>L</strong>
                                        </td>
                                        <td>
                                            <strong class="text-danger">ETB <?= number_format($fuel['cost'], 2) ?></strong>
                                        </td>
                                        <td>
                                            <small class="text-muted"><?= number_format($fuel['odometer']) ?> km</small>
                                        </td>
                                        <td>
                                            <small><?= $fuel['station'] ?></small>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <button class="btn btn-primary btn-sm" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-warning btn-sm" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-danger btn-sm" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fuel Efficiency & Charts -->
            <div class="col-md-4">
                <!-- Vehicle Efficiency -->
                <div class="card">
                    <div class="card-header">
                        <h4>Vehicle Efficiency</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled list-unstyled-border">
                            <li class="media">
                                <div class="media-body">
                                    <div class="media-title">Toyota Hiace</div>
                                    <span class="text-small text-muted">8.5 km/L</span>
                                </div>
                                <div class="media-items">
                                    <div class="media-item">
                                        <span class="badge badge-warning">Average</span>
                                    </div>
                                </div>
                            </li>
                            <li class="media">
                                <div class="media-body">
                                    <div class="media-title">Ford Ranger</div>
                                    <span class="text-small text-muted">10.2 km/L</span>
                                </div>
                                <div class="media-items">
                                    <div class="media-item">
                                        <span class="badge badge-success">Good</span>
                                    </div>
                                </div>
                            </li>
                            <li class="media">
                                <div class="media-body">
                                    <div class="media-title">Mercedes Sprinter</div>
                                    <span class="text-small text-muted">12.5 km/L</span>
                                </div>
                                <div class="media-items">
                                    <div class="media-item">
                                        <span class="badge badge-success">Excellent</span>
                                    </div>
                                </div>
                            </li>
                            <li class="media">
                                <div class="media-body">
                                    <div class="media-title">Toyota Forklift</div>
                                    <span class="text-small text-muted">Electric</span>
                                </div>
                                <div class="media-items">
                                    <div class="media-item">
                                        <span class="badge badge-success">Zero Emission</span>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Fuel Cost Chart -->
                <div class="card">
                    <div class="card-header">
                        <h4>Monthly Fuel Cost</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="fuelCostChart" height="200"></canvas>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="card">
                    <div class="card-header">
                        <h4>Fuel Summary</h4>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6 border-right">
                                <small class="text-muted d-block">This Month</small>
                                <strong class="text-danger">ETB 4,600.00</strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Avg Cost/L</small>
                                <strong>ETB 55.00</strong>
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
    const fuelCostChart = new Chart(document.getElementById('fuelCostChart'), {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Fuel Cost (ETB)',
                data: [42000, 46000, 39000, 51000, 48000, 45000],
                backgroundColor: '#dc3545'
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
<?= $this->endSection() ?>