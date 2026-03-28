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
    .gantt-task { background: #e9ecef; border-radius: 4px; padding: 8px; margin-bottom: 5px; }
    .gantt-progress { height: 8px; background: #dee2e6; border-radius: 4px; overflow: hidden; }
    .gantt-progress-bar { height: 100%; background: #28a745; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Project Gantt Chart</h4>
                <div class="card-header-action">
                    <div class="btn-group">
                        <button class="btn btn-primary active">Monthly</button>
                        <button class="btn btn-primary">Weekly</button>
                        <button class="btn btn-primary">Daily</button>
                    </div>
                    <button class="btn btn-info">
                        <i class="fas fa-download"></i> Export
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Gantt Chart Timeline -->
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 200px;">Project/Task</th>
                                <th>Jan</th>
                                <th>Feb</th>
                                <th>Mar</th>
                                <th>Apr</th>
                                <th>May</th>
                                <th>Jun</th>
                                <th>Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($projects as $project): ?>
                            <tr>
                                <td>
                                    <strong><?= $project['name'] ?></strong>
                                    <br><small class="text-muted"><?= $project['manager'] ?></small>
                                </td>
                                <td colspan="6">
                                    <div class="gantt-task">
                                        <div class="gantt-progress">
                                            <div class="gantt-progress-bar" style="width: <?= $project['progress'] ?>%"></div>
                                        </div>
                                        <small class="text-muted">
                                            <?= $project['start_date'] ?> - <?= $project['end_date'] ?>
                                            (<?= $project['progress'] ?>% Complete)
                                        </small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-<?= 
                                        $project['progress'] >= 80 ? 'success' : 
                                        ($project['progress'] >= 50 ? 'warning' : 'danger')
                                    ?>">
                                        <?= $project['progress'] ?>%
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Project Timeline Visualization -->
                <div class="mt-4">
                    <h6>Project Timeline Visualization</h6>
                    <?php foreach ($projects as $project): ?>
                    <div class="row align-items-center mb-3">
                        <div class="col-md-3">
                            <strong><?= $project['name'] ?></strong>
                            <br><small class="text-muted"><?= $project['manager'] ?></small>
                        </div>
                        <div class="col-md-7">
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar" style="width: <?= $project['progress'] ?>%">
                                    <?= $project['progress'] ?>%
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 text-right">
                            <span class="badge badge-<?= 
                                $project['status'] === 'In Progress' ? 'warning' : 
                                ($project['status'] === 'Planning' ? 'info' : 'success')
                            ?>">
                                <?= $project['status'] ?>
                            </span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- Gantt chart specific scripts can go here -->
<?= $this->endSection() ?>