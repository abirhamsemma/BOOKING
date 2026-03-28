<?php
$active_menu = $active_menu ?? 'manufacturing';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .utilization-high { background: #d4edda; color: #155724; }
        .utilization-medium { background: #fff3cd; color: #856404; }
        .utilization-low { background: #f8d7da; color: #721c24; }
        .status-badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 mb-1"><?= $page_title ?></h2>
                <p class="text-muted mb-0">Production planning, scheduling, and capacity utilization</p>
            </div>
            <div>
                <button class="btn btn-primary">
                    <i class="fas fa-calendar-plus"></i> New Plan
                </button>
                <button class="btn btn-outline-success">
                    <i class="fas fa-sync-alt"></i> Update Schedule
                </button>
            </div>
        </div>

        <!-- Statistics -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card text-center p-3 border-primary">
                    <div class="h2 text-primary mb-1"><?= count($plans) ?></div>
                    <div class="text-muted">Active Plans</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3 border-success">
                    <div class="h2 text-success mb-1"><?= array_sum(array_column($plans, 'planned_qty')) ?></div>
                    <div class="text-muted">Planned Units</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3 border-info">
                    <div class="h2 text-info mb-1"><?= array_sum(array_column($plans, 'actual_production')) ?></div>
                    <div class="text-muted">Produced Units</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3 border-warning">
                    <div class="h2 text-warning mb-1"><?= round(array_sum(array_column($plans, 'utilization')) / count($plans)) ?>%</div>
                    <div class="text-muted">Avg Utilization</div>
                </div>
            </div>
        </div>

        <!-- Production Plans Table -->
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Production Plans - February 2024</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Plan ID</th>
                                <th>Product</th>
                                <th>Work Center</th>
                                <th>Planned Qty</th>
                                <th>Actual Production</th>
                                <th>Progress</th>
                                <th>Utilization</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($plans as $plan): ?>
                            <tr>
                                <td><strong class="text-primary"><?= $plan['plan_id'] ?></strong></td>
                                <td><?= $plan['product_name'] ?></td>
                                <td>
                                    <span class="badge bg-light text-dark"><?= $plan['work_center'] ?></span>
                                </td>
                                <td><?= $plan['planned_qty'] ?> units</td>
                                <td><?= $plan['actual_production'] ?> units</td>
                                <td style="width: 150px;">
                                    <?php $progress = ($plan['actual_production'] / $plan['planned_qty']) * 100; ?>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: <?= $progress ?>%">
                                            <?= round($progress) ?>%
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-badge utilization-<?= 
                                        $plan['utilization'] >= 80 ? 'high' : 
                                        ($plan['utilization'] >= 60 ? 'medium' : 'low')
                                    ?>">
                                        <?= $plan['utilization'] ?>%
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= 
                                        $plan['status'] == 'On Track' ? 'success' : 
                                        ($plan['status'] == 'Ahead of Schedule' ? 'info' : 'warning')
                                    ?>">
                                        <?= $plan['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-chart-line"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Gantt Chart Section -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-white">
                        <h6 class="card-title mb-0">Production Schedule - Gantt View</h6>
                    </div>
                    <div class="card-body">
                        <div class="gantt-chart">
                            <?php foreach ($plans as $plan): ?>
                            <div class="row align-items-center mb-3 p-2 border rounded">
                                <div class="col-md-3">
                                    <strong><?= $plan['product_name'] ?></strong>
                                    <br><small class="text-muted"><?= $plan['work_center'] ?></small>
                                </div>
                                <div class="col-md-7">
                                    <div class="progress" style="height: 25px;">
                                        <div class="progress-bar" style="width: <?= ($plan['actual_production'] / $plan['planned_qty']) * 100 ?>%">
                                            <?= $plan['actual_production'] ?>/<?= $plan['planned_qty'] ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2 text-end">
                                    <span class="badge bg-<?= 
                                        $plan['status'] == 'On Track' ? 'success' : 
                                        ($plan['status'] == 'Ahead of Schedule' ? 'info' : 'warning')
                                    ?>">
                                        <?= $plan['status'] ?>
                                    </span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>