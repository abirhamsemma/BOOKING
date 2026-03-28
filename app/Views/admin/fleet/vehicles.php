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
<style>
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .vehicle-card { transition: transform 0.2s; }
        .vehicle-card:hover { transform: translateY(-5px); }
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 mb-1"><?= $page_title ?></h2>
                <p class="text-muted mb-0">Manage all vehicles in your fleet</p>
            </div>
            <div>
                <button class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Vehicle
                </button>
                <button class="btn btn-outline-secondary">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </div>
        </div>

        <!-- Vehicle Cards -->
        <div class="row g-4">
            <?php foreach ($vehicles as $vehicle): ?>
            <div class="col-md-6 col-lg-3">
                <div class="card vehicle-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h6 class="card-title mb-1"><?= $vehicle['model'] ?></h6>
                                <p class="text-muted small mb-0"><?= $vehicle['vehicle_type'] ?></p>
                            </div>
                            <span class="badge bg-<?= $vehicle['status'] === 'Active' ? 'success' : 'warning' ?>">
                                <?= $vehicle['status'] ?>
                            </span>
                        </div>
                        
                        <div class="vehicle-info mb-3">
                            <div class="row text-center">
                                <div class="col-6 border-end">
                                    <small class="text-muted d-block">Plate No</small>
                                    <strong><?= $vehicle['plate_number'] ?></strong>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Year</small>
                                    <strong><?= $vehicle['year'] ?></strong>
                                </div>
                            </div>
                        </div>

                        <div class="vehicle-details">
                            <div class="d-flex justify-content-between text-muted small mb-2">
                                <span>Driver:</span>
                                <strong><?= $vehicle['driver'] ?></strong>
                            </div>
                            <div class="d-flex justify-content-between text-muted small mb-2">
                                <span>Fuel:</span>
                                <strong><?= $vehicle['fuel_consumption'] ?></strong>
                            </div>
                            <div class="d-flex justify-content-between text-muted small">
                                <span>Location:</span>
                                <strong><?= $vehicle['current_location'] ?></strong>
                            </div>
                        </div>

                        <div class="mt-3 pt-3 border-top">
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Next Service</small>
                                <small class="text-warning"><?= $vehicle['next_maintenance'] ?></small>
                            </div>
                            <div class="progress mt-1" style="height: 4px;">
                                <div class="progress-bar bg-warning" style="width: 60%"></div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <div class="btn-group w-100">
                                <button class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-outline-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-outline-info btn-sm">
                                    <i class="fas fa-map-marker-alt"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
   

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
<?= $this->endSection() ?> 

