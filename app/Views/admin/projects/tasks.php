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
    .task-card { border-left: 4px solid; transition: transform 0.2s; }
    .task-card:hover { transform: translateY(-3px); }
    .task-priority-high { border-left-color: #dc3545; }
    .task-priority-medium { border-left-color: #ffc107; }
    .task-priority-low { border-left-color: #28a745; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <!-- Task Statistics -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Tasks</h4>
                        </div>
                        <div class="card-body">
                            <?= count($tasks) ?>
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
                            <?= count(array_filter($tasks, fn($t) => $t['status'] === 'Completed')) ?>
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
                            <?= count(array_filter($tasks, fn($t) => $t['status'] === 'In Progress')) ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-info">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Pending</h4>
                        </div>
                        <div class="card-body">
                            <?= count(array_filter($tasks, fn($t) => $t['status'] === 'Pending')) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Tasks List -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Project Tasks</h4>
                        <div class="card-header-action">
                            <div class="btn-group">
                                <button class="btn btn-primary active">All</button>
                                <button class="btn btn-primary">High Priority</button>
                                <button class="btn btn-primary">Due Soon</button>
                            </div>
                            <button class="btn btn-primary">
                                <i class="fas fa-plus"></i> New Task
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php foreach ($tasks as $task): ?>
                        <div class="task-card card mb-3 task-priority-<?= strtolower($task['priority']) ?>">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h6><?= $task['description'] ?></h6>
                                        <p class="text-muted small mb-0">Project: <?= $task['project_name'] ?></p>
                                    </div>
                                    <div class="text-right">
                                        <span class="badge badge-<?= 
                                            $task['priority'] === 'High' ? 'danger' : 
                                            ($task['priority'] === 'Medium' ? 'warning' : 'success')
                                        ?> mb-2">
                                            <?= $task['priority'] ?> Priority
                                        </span>
                                        <div>
                                            <span class="badge badge-<?= 
                                                $task['status'] === 'Completed' ? 'success' : 
                                                ($task['status'] === 'In Progress' ? 'warning' : 'secondary')
                                            ?>">
                                                <?= $task['status'] ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <small class="text-muted d-block">Assigned To</small>
                                        <strong><?= $task['assignee'] ?></strong>
                                    </div>
                                    <div class="col-md-6">
                                        <small class="text-muted d-block">Due Date</small>
                                        <strong class="text-<?= $task['status'] === 'Pending' ? 'danger' : 'success' ?>">
                                            <?= $task['due_date'] ?>
                                        </strong>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <small class="text-muted d-block">Estimated Hours</small>
                                        <strong><?= $task['estimated_hours'] ?> hrs</strong>
                                    </div>
                                    <div class="col-md-6">
                                        <small class="text-muted d-block">Actual Hours</small>
                                        <strong class="text-<?= $task['actual_hours'] > $task['estimated_hours'] ? 'danger' : 'success' ?>">
                                            <?= $task['actual_hours'] ?> hrs
                                        </strong>
                                    </div>
                                </div>

                                <div class="mt-3 pt-3 border-top">
                                    <div class="btn-group w-100">
                                        <button class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                        <button class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button class="btn btn-success btn-sm">
                                            <i class="fas fa-check"></i> Complete
                                        </button>
                                        <button class="btn btn-info btn-sm">
                                            <i class="fas fa-comment"></i> Comment
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Task Overview -->
            <div class="col-md-4">
                <!-- Quick Task Creation -->
                <div class="card">
                    <div class="card-header">
                        <h4>Create Quick Task</h4>
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="form-group">
                                <label>Task Description</label>
                                <input type="text" class="form-control" placeholder="Enter task description">
                            </div>
                            <div class="form-group">
                                <label>Assign To</label>
                                <select class="form-control">
                                    <option>John Smith</option>
                                    <option>Mike Johnson</option>
                                    <option>Sarah Wilson</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Due Date</label>
                                <input type="date" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Priority</label>
                                <select class="form-control">
                                    <option>High</option>
                                    <option>Medium</option>
                                    <option>Low</option>
                                </select>
                            </div>
                            <button class="btn btn-primary btn-block">Create Task</button>
                        </form>
                    </div>
                </div>

                <!-- Task Statistics -->
                <div class="card">
                    <div class="card-header">
                        <h4>Task Overview</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="taskOverviewChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const taskOverviewChart = new Chart(document.getElementById('taskOverviewChart'), {
        type: 'pie',
        data: {
            labels: ['Completed', 'In Progress', 'Pending'],
            datasets: [{
                data: [1, 2, 1],
                backgroundColor: ['#28a745', '#ffc107', '#6c757d']
            }]
        }
    });
</script>
<?= $this->endSection() ?>