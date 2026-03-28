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
    .timesheet-table-row { transition: background-color 0.2s; }
    .timesheet-table-row:hover { background-color: #f8f9fa; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <!-- Timesheet Statistics -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Hours</h4>
                        </div>
                        <div class="card-body">
                            <?= array_sum(array_column($timesheets, 'hours')) ?>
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
                            <h4>Approved</h4>
                        </div>
                        <div class="card-body">
                            <?= count(array_filter($timesheets, fn($t) => $t['status'] === 'Approved')) ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-warning">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Pending</h4>
                        </div>
                        <div class="card-body">
                            <?= count(array_filter($timesheets, fn($t) => $t['status'] === 'Pending')) ?>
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
                            <h4>Employees</h4>
                        </div>
                        <div class="card-body">
                            <?= count(array_unique(array_column($timesheets, 'employee_name'))) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Employee Timesheets</h4>
                <div class="card-header-action">
                    <div class="btn-group">
                        <button class="btn btn-primary active">This Week</button>
                        <button class="btn btn-primary">This Month</button>
                        <button class="btn btn-primary">All</button>
                    </div>
                    <button class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Timesheet
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Timesheet ID</th>
                                <th>Employee</th>
                                <th>Project</th>
                                <th>Task</th>
                                <th>Date</th>
                                <th>Hours</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($timesheets as $timesheet): ?>
                            <tr class="timesheet-table-row">
                                <td>
                                    <strong class="text-primary"><?= $timesheet['timesheet_id'] ?></strong>
                                </td>
                                <td><?= $timesheet['employee_name'] ?></td>
                                <td><?= $timesheet['project_name'] ?></td>
                                <td>
                                    <small class="text-muted"><?= $timesheet['task_description'] ?></small>
                                </td>
                                <td><?= $timesheet['date'] ?></td>
                                <td>
                                    <strong><?= $timesheet['hours'] ?> hours</strong>
                                </td>
                                <td>
                                    <span class="badge badge-<?= 
                                        $timesheet['status'] === 'Approved' ? 'success' : 'warning'
                                    ?>">
                                        <?= $timesheet['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <?php if($timesheet['status'] === 'Pending'): ?>
                                        <button class="btn btn-success btn-sm" title="Approve">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm" title="Reject">
                                            <i class="fas fa-times"></i>
                                        </button>
                                        <?php endif; ?>
                                        <button class="btn btn-primary btn-sm" title="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-warning btn-sm" title="Edit">
                                            <i class="fas fa-edit"></i>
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
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- Timesheet specific scripts can go here -->
<?= $this->endSection() ?>