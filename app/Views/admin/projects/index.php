<?php
$active_menu = $active_menu ?? 'projects';
?>

<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>

<?= $this->section('page_title') ?><?= $page_title ?><?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<div class="breadcrumb-item active"><?= $page_title ?></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .project-card { transition: transform 0.2s; }
    .project-card:hover { transform: translateY(-3px); }
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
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
                    <div class="card-icon bg-warning">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>In Progress</h4>
                        </div>
                        <div class="card-body">
                            <?= count(array_filter($projects, fn($p) => $p['status'] === 'In Progress')) ?>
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
                            <h4>Tasks Completed</h4>
                        </div>
                        <div class="card-body">
                            <?= count(array_filter($tasks, fn($t) => $t['status'] === 'Completed')) ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-info">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Avg Progress</h4>
                        </div>
                        <div class="card-body">
                            <?= round(array_sum(array_column($projects, 'progress')) / count($projects)) ?>%
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Projects List -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Active Projects</h4>
                        <div class="card-header-action">
                            <button class="btn btn-primary">
                                <i class="fas fa-plus"></i> New Project
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php foreach ($projects as $project): ?>
                        <div class="project-card border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="mb-1"><?= $project['name'] ?></h6>
                                    <p class="text-muted small mb-2"><?= $project['description'] ?></p>
                                </div>
                                <span class="badge badge-<?= 
                                    $project['status'] === 'In Progress' ? 'warning' : 
                                    ($project['status'] === 'Planning' ? 'info' : 'secondary')
                                ?>">
                                    <?= $project['status'] ?>
                                </span>
                            </div>
                            
                            <div class="row mb-2">
                                <div class="col-md-6">
                                    <small class="text-muted">Manager:</small>
                                    <strong><?= $project['manager'] ?></strong>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">Team:</small>
                                    <strong><?= $project['team_size'] ?> members</strong>
                                </div>
                            </div>

                            <div class="progress mb-2">
                                <div class="progress-bar" style="width: <?= $project['progress'] ?>%">
                                    <?= $project['progress'] ?>%
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted">Timeline: <?= $project['start_date'] ?> - <?= $project['end_date'] ?></small>
                                </div>
                                <div class="btn-group">
                                    <button class="btn btn-primary btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-info btn-sm">
                                        <i class="fas fa-chart-line"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Tasks & Quick Actions -->
            <div class="col-md-4">
                <!-- Recent Tasks -->
                <div class="card">
                    <div class="card-header">
                        <h4>Recent Tasks</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled list-unstyled-border">
                            <?php foreach (array_slice($tasks, 0, 5) as $task): ?>
                            <li class="media">
                                <div class="media-body">
                                    <div class="media-title"><?= $task['description'] ?></div>
                                    <span class="text-small text-muted">Project: <?= $task['project_name'] ?></span>
                                </div>
                                <div class="media-items">
                                    <div class="media-item">
                                        <span class="badge badge-<?= 
                                            $task['status'] === 'Completed' ? 'success' : 
                                            ($task['status'] === 'In Progress' ? 'warning' : 'secondary')
                                        ?>">
                                            <?= $task['status'] ?>
                                        </span>
                                    </div>
                                </div>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="card">
                    <div class="card-header">
                        <h4>Project Status</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="projectChart" height="200"></canvas>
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
                                <i class="fas fa-tasks"></i> Create Task
                            </button>
                            <button class="btn btn-outline-success">
                                <i class="fas fa-file-export"></i> Export Report
                            </button>
                            <button class="btn btn-outline-warning">
                                <i class="fas fa-calendar"></i> Schedule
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
    const projectChart = new Chart(document.getElementById('projectChart'), {
        type: 'doughnut',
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