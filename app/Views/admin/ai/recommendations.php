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
    .recommendation-card { transition: transform 0.2s; border-left: 4px solid; }
    .recommendation-card:hover { transform: translateY(-3px); }
    .impact-high { border-left-color: #dc3545; }
    .impact-medium { border-left-color: #ffc107; }
    .impact-low { border-left-color: #28a745; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <!-- Recommendation Statistics -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Recommendations</h4>
                        </div>
                        <div class="card-body">
                            <?= $performance['total_recommendations'] ?>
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
                            <h4>Adoption Rate</h4>
                        </div>
                        <div class="card-body">
                            <?= $performance['adoption_rate'] ?>%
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
                            <h4>Avg Impact</h4>
                        </div>
                        <div class="card-body">
                            <?= $performance['average_impact'] ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-info">
                        <i class="fas fa-percentage"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Success Rate</h4>
                        </div>
                        <div class="card-body">
                            <?= $performance['success_rate'] ?>%
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- AI Recommendations -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>AI-Powered Recommendations</h4>
                        <div class="card-header-action">
                            <button class="btn btn-primary">
                                <i class="fas fa-sync-alt"></i> Generate New
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php foreach ($recommendations as $rec): ?>
                        <div class="recommendation-card card mb-3 impact-<?= strtolower($rec['impact']) ?>">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h6><?= $rec['type'] ?></h6>
                                        <p class="text-muted mb-0"><?= $rec['description'] ?></p>
                                    </div>
                                    <div class="text-right">
                                        <span class="badge badge-<?= 
                                            $rec['impact'] === 'High' ? 'danger' : 
                                            ($rec['impact'] === 'Medium' ? 'warning' : 'success')
                                        ?> mb-2">
                                            <?= $rec['impact'] ?> Impact
                                        </span>
                                        <div>
                                            <span class="badge badge-info">
                                                Confidence: <?= $rec['confidence'] ?>%
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>Suggested Action:</strong> <?= $rec['action'] ?>
                                    </div>
                                    <div class="btn-group">
                                        <button class="btn btn-success btn-sm">
                                            <i class="fas fa-check"></i> Implement
                                        </button>
                                        <button class="btn btn-warning btn-sm">
                                            <i class="fas fa-clock"></i> Schedule
                                        </button>
                                        <button class="btn btn-info btn-sm">
                                            <i class="fas fa-chart-line"></i> Analyze
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Recommendation Performance -->
            <div class="col-md-4">
                <!-- Performance Chart -->
                <div class="card">
                    <div class="card-header">
                        <h4>Recommendation Performance</h4>
                    </div>
                    <div class="card-body">
                        <div class="text-center">
                            <div class="mb-3">
                                <div class="text-muted">Implementation Rate</div>
                                <div class="h2 text-primary"><?= $performance['adoption_rate'] ?>%</div>
                            </div>
                            <div class="mb-3">
                                <div class="text-muted">Success Rate</div>
                                <div class="h2 text-success"><?= $performance['success_rate'] ?>%</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Impact Analysis -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h4>Impact Analysis</h4>
                    </div>
                    <div class="card-body">
                        <div class="list-unstyled list-unstyled-border">
                            <div class="media">
                                <div class="media-icon bg-danger"><i class="fas fa-money-bill-wave"></i></div>
                                <div class="media-body">
                                    <h6>Revenue Impact</h6>
                                    <div class="text-muted">+ETB 45,000 monthly</div>
                                </div>
                            </div>
                            <div class="media">
                                <div class="media-icon bg-success"><i class="fas fa-box"></i></div>
                                <div class="media-body">
                                    <h6>Inventory Optimization</h6>
                                    <div class="text-muted">-15% carrying costs</div>
                                </div>
                            </div>
                            <div class="media">
                                <div class="media-icon bg-info"><i class="fas fa-users"></i></div>
                                <div class="media-body">
                                    <h6>Customer Satisfaction</h6>
                                    <div class="text-muted">+12% improvement</div>
                                </div>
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
<!-- Recommendation specific scripts can go here -->
<?= $this->endSection() ?>