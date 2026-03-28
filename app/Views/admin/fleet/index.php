<?php
$active_menu = $active_menu ?? 'fleet';
?>

<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - Dashboard<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Dashboard Overview<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<!-- Chart.js -->
 <style>
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 20px; transition: transform 0.2s; }
        .card:hover { transform: translateY(-2px); }
        .stat-card { text-align: center; padding: 25px; }
        .stat-number { font-size: 2.5rem; font-weight: bold; margin-bottom: 5px; }
        .stat-label { color: #6c757d; font-size: 0.9rem; }
        .vehicle-status-active { background: #d4edda; color: #155724; }
        .vehicle-status-maintenance { background: #fff3cd; color: #856404; }
        .vehicle-status-inactive { background: #f8d7da; color: #721c24; }
        .table th { border-top: none; font-weight: 600; color: #495057; background: #f8f9fa; }
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 mb-1"><?= $page_title ?></h2>
                <p class="text-muted mb-0">Manage your fleet vehicles, maintenance, and drivers</p>
            </div>
            <div>
                <button class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Vehicle
                </button>
                <button class="btn btn-outline-secondary">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card stat-card border-primary">
                    <div class="stat-number text-primary"><?= count($vehicles) ?></div>
                    <div class="stat-label">Total Vehicles</div>
                    <div class="small text-muted">In fleet</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card border-success">
                    <div class="stat-number text-success"><?= count(array_filter($vehicles, fn($v) => $v['status'] === 'Active')) ?></div>
                    <div class="stat-label">Active Vehicles</div>
                    <div class="small text-muted">On the road</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card border-warning">
                    <div class="stat-number text-warning"><?= count(array_filter($vehicles, fn($v) => $v['status'] === 'Maintenance')) ?></div>
                    <div class="stat-label">In Maintenance</div>
                    <div class="small text-muted">Being serviced</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card border-info">
                    <div class="stat-number text-info"><?= count($maintenance) ?></div>
                    <div class="stat-label">Maintenance Jobs</div>
                    <div class="small text-muted">This month</div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Vehicles List -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Fleet Vehicles</h5>
                        <span class="badge bg-light text-dark"><?= count($vehicles) ?> vehicles</span>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Vehicle ID</th>
                                        <th>Vehicle Details</th>
                                        <th>Driver</th>
                                        <th>Status</th>
                                        <th>Next Maintenance</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($vehicles as $vehicle): ?>
                                    <tr>
                                        <td>
                                            <strong class="text-primary"><?= $vehicle['vehicle_id'] ?></strong>
                                            <br><small class="text-muted"><?= $vehicle['plate_number'] ?></small>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                    <i class="fas fa-truck text-white"></i>
                                                </div>
                                                <div>
                                                    <strong class="d-block"><?= $vehicle['model'] ?></strong>
                                                    <small class="text-muted"><?= $vehicle['vehicle_type'] ?> • <?= $vehicle['year'] ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <strong><?= $vehicle['driver'] ?></strong>
                                            <br><small class="text-muted">Assigned</small>
                                        </td>
                                        <td>
                                            <span class="badge vehicle-status-<?= strtolower($vehicle['status']) ?>">
                                                <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                                                <?= $vehicle['status'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted d-block"><?= $vehicle['next_maintenance'] ?></small>
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar bg-warning" style="width: 60%"></div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-outline-warning" title="Maintenance">
                                                    <i class="fas fa-wrench"></i>
                                                </button>
                                                <button class="btn btn-outline-info" title="Track">
                                                    <i class="fas fa-map-marker-alt"></i>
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

            <!-- Maintenance Overview -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Recent Maintenance</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($maintenance as $job): ?>
                        <div class="border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <strong><?= $job['vehicle_name'] ?></strong>
                                <span class="badge bg-<?= $job['status'] === 'Completed' ? 'success' : ($job['status'] === 'In Progress' ? 'warning' : 'info') ?>">
                                    <?= $job['status'] ?>
                                </span>
                            </div>
                            <p class="text-muted small mb-1"><?= $job['type'] ?></p>
                            <p class="small mb-2"><?= $job['description'] ?></p>
                            <div class="d-flex justify-content-between text-muted small">
                                <span>Cost: ETB <?= number_format($job['cost'], 2) ?></span>
                                <span><?= $job['date'] ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <button class="btn btn-outline-primary btn-sm w-100">
                            <i class="fas fa-plus"></i> Schedule Maintenance
                        </button>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="card mt-4">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Fleet Overview</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="fleetChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fleet Overview Chart
        const fleetChart = new Chart(document.getElementById('fleetChart'), {
            type: 'doughnut',
            data: {
                labels: ['Active', 'Maintenance', 'Available'],
                datasets: [{
                    data: [3, 1, 0],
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