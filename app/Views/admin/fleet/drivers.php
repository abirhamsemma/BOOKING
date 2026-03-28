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
    .driver-card { transition: transform 0.2s; }
    .driver-card:hover { transform: translateY(-5px); }
    .driver-status-active { background: #d4edda; color: #155724; }
    .driver-status-leave { background: #fff3cd; color: #856404; }
    .license-badge { font-size: 0.8rem; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <!-- Driver Statistics -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Drivers</h4>
                        </div>
                        <div class="card-body">
                            <?= count($drivers) ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-success">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Active Drivers</h4>
                        </div>
                        <div class="card-body">
                            <?= count(array_filter($drivers, fn($d) => $d['status'] === 'Active')) ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-warning">
                        <i class="fas fa-user-clock"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>On Leave</h4>
                        </div>
                        <div class="card-body">
                            <?= count(array_filter($drivers, fn($d) => $d['status'] === 'On Leave')) ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-info">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Avg Rating</h4>
                        </div>
                        <div class="card-body">
                            4.2/5
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Drivers Grid -->
        <div class="row">
            <?php foreach ($drivers as $driver): ?>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card driver-card">
                    <div class="card-body">
                        <!-- Driver Header -->
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h6><?= $driver['name'] ?></h6>
                                <p class="text-muted small mb-0">Driver ID: <?= $driver['driver_id'] ?></p>
                            </div>
                            <span class="badge driver-status-<?= strtolower(str_replace(' ', '-', $driver['status'])) ?>">
                                <i class="fas fa-circle mr-1" style="font-size: 8px;"></i>
                                <?= $driver['status'] ?>
                            </span>
                        </div>

                        <!-- Driver Photo & Basic Info -->
                        <div class="text-center mb-3">
                            <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 80px; height: 80px;">
                                <i class="fas fa-user text-white" style="font-size: 2rem;"></i>
                            </div>
                            <div>
                                <span class="badge license-badge badge-dark"><?= $driver['license_type'] ?></span>
                                <small class="text-muted d-block"><?= $driver['license_number'] ?></small>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="driver-contact mb-3">
                            <div class="d-flex justify-content-between text-muted small mb-2">
                                <span><i class="fas fa-phone mr-1"></i> Phone:</span>
                                <strong><?= $driver['phone'] ?></strong>
                            </div>
                            <div class="d-flex justify-content-between text-muted small mb-2">
                                <span><i class="fas fa-envelope mr-1"></i> Email:</span>
                                <strong class="text-truncate" style="max-width: 120px;"><?= $driver['email'] ?></strong>
                            </div>
                            <div class="d-flex justify-content-between text-muted small">
                                <span><i class="fas fa-car mr-1"></i> Vehicle:</span>
                                <strong><?= $driver['assigned_vehicle'] ?? 'Not Assigned' ?></strong>
                            </div>
                        </div>

                        <!-- Experience & Performance -->
                        <div class="driver-performance">
                            <div class="row text-center">
                                <div class="col-6 border-right">
                                    <small class="text-muted d-block">Experience</small>
                                    <strong><?= $driver['experience'] ?></strong>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Rating</small>
                                    <div>
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star-half-alt text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-3 pt-3 border-top">
                            <div class="btn-group w-100">
                                <button class="btn btn-primary btn-sm">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-info btn-sm">
                                    <i class="fas fa-car"></i>
                                </button>
                                <button class="btn btn-success btn-sm">
                                    <i class="fas fa-chart-line"></i>
                                </button>
                                <button class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

            <!-- Add New Driver Card -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card card-hero">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h4>Add New Driver</h4>
                        <div class="card-description">Register a new driver to the fleet</div>
                    </div>
                    <div class="card-body p-0">
                        <div class="tickets-list">
                            <a href="#" class="ticket-item ticket-more">
                                View All <i class="fas fa-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- Driver specific scripts can go here -->
<?= $this->endSection() ?>