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
        .quality-passed { background: #d4edda; color: #155724; }
        .quality-failed { background: #f8d7da; color: #721c24; }
        .quality-pending { background: #fff3cd; color: #856404; }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 mb-1"><?= $page_title ?></h2>
                <p class="text-muted mb-0">Quality control checks and defect tracking</p>
            </div>
            <div>
                <button class="btn btn-primary">
                    <i class="fas fa-clipboard-check"></i> New Quality Check
                </button>
                <button class="btn btn-outline-danger">
                    <i class="fas fa-exclamation-triangle"></i> Defect Report
                </button>
            </div>
        </div>

        <!-- Quality Metrics -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card text-center p-3 border-success">
                    <div class="h2 text-success mb-1"><?= count(array_filter($quality_checks, fn($check) => $check['status'] === 'Passed')) ?></div>
                    <div class="text-muted">Passed Checks</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3 border-danger">
                    <div class="h2 text-danger mb-1"><?= count(array_filter($quality_checks, fn($check) => $check['status'] === 'Failed')) ?></div>
                    <div class="text-muted">Failed Checks</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3 border-warning">
                    <div class="h2 text-warning mb-1"><?= count(array_filter($quality_checks, fn($check) => $check['status'] === 'Pending')) ?></div>
                    <div class="text-muted">Pending Checks</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3 border-info">
                    <div class="h2 text-info mb-1"><?= array_sum(array_column($quality_checks, 'defects')) ?></div>
                    <div class="text-muted">Total Defects</div>
                </div>
            </div>
        </div>

        <!-- Quality Checks Table -->
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">Quality Control Checks</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Check ID</th>
                                <th>Product & Batch</th>
                                <th>Check Type</th>
                                <th>Inspector</th>
                                <th>Date</th>
                                <th>Defects Found</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($quality_checks as $check): ?>
                            <tr>
                                <td><strong class="text-primary"><?= $check['check_id'] ?></strong></td>
                                <td>
                                    <div>
                                        <strong><?= $check['product_name'] ?></strong>
                                        <br><small class="text-muted"><?= $check['batch_no'] ?></small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark"><?= $check['check_type'] ?></span>
                                </td>
                                <td><?= $check['inspector'] ?></td>
                                <td><?= $check['date'] ?></td>
                                <td>
                                    <?php if($check['defects'] > 0): ?>
                                        <span class="badge bg-danger"><?= $check['defects'] ?> defects</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">No defects</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge quality-<?= strtolower($check['status']) ?>">
                                        <?= $check['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary">
                                            <i class="fas fa-file-alt"></i>
                                        </button>
                                        <button class="btn btn-outline-warning">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-outline-info">
                                            <i class="fas fa-chart-bar"></i>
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

        <!-- Quality Charts -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-white">
                        <h6 class="card-title mb-0">Quality Check Results</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="qualityChart" height="250"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-white">
                        <h6 class="card-title mb-0">Defects by Product</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="defectsChart" height="250"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Quality Check Results Chart
        const qualityChart = new Chart(document.getElementById('qualityChart'), {
            type: 'pie',
            data: {
                labels: ['Passed', 'Failed', 'Pending'],
                datasets: [{
                    data: [2, 1, 1],
                    backgroundColor: ['#28a745', '#dc3545', '#ffc107']
                }]
            }
        });

        // Defects by Product Chart
        const defectsChart = new Chart(document.getElementById('defectsChart'), {
            type: 'bar',
            data: {
                labels: ['Wooden Chair', 'Office Desk', 'Bookshelf', 'Conference Table'],
                datasets: [{
                    label: 'Defects Found',
                    data: [2, 5, 0, 0],
                    backgroundColor: '#dc3545'
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>