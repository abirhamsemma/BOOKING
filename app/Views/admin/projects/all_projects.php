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
    .project-table-row { transition: background-color 0.2s; }
    .project-table-row:hover { background-color: #f8f9fa; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>All Projects</h4>
                <div class="card-header-action">
                    <div class="btn-group">
                        <button class="btn btn-primary active">All</button>
                        <button class="btn btn-primary">Active</button>
                        <button class="btn btn-primary">Completed</button>
                    </div>
                    <button class="btn btn-primary">
                        <i class="fas fa-plus"></i> New Project
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Project ID</th>
                                <th>Project Name</th>
                                <th>Manager</th>
                                <th>Team Size</th>
                                <th>Progress</th>
                                <th>Status</th>
                                <th>Timeline</th>
                                <th>Budget</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($projects as $project): ?>
                            <tr class="project-table-row">
                                <td>
                                    <strong class="text-primary"><?= $project['project_id'] ?></strong>
                                </td>
                                <td>
                                    <div>
                                        <strong><?= $project['name'] ?></strong>
                                        <br><small class="text-muted"><?= $project['description'] ?></small>
                                    </div>
                                </td>
                                <td><?= $project['manager'] ?></td>
                                <td>
                                    <span class="badge badge-info"><?= $project['team_size'] ?> members</span>
                                </td>
                                <td style="width: 150px;">
                                    <div class="progress">
                                        <div class="progress-bar" style="width: <?= $project['progress'] ?>%">
                                            <?= $project['progress'] ?>%
                                        </div>
                                    </div>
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
                                    <small class="text-muted d-block">Start: <?= $project['start_date'] ?></small>
                                    <small class="text-muted d-block">End: <?= $project['end_date'] ?></small>
                                </td>
                                <td>
                                    <strong>ETB <?= number_format($project['budget'], 2) ?></strong>
                                    <br><small class="text-muted">Spent: ETB <?= number_format($project['spent'], 2) ?></small>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-primary btn-sm" title="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-warning btn-sm" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-info btn-sm" title="Reports">
                                            <i class="fas fa-chart-bar"></i>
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
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- Table specific scripts can go here -->
<?= $this->endSection() ?>