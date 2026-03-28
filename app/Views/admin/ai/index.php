<?php
$active_menu = $active_menu ?? 'analytics';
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
        .insight-card { transition: transform 0.2s; border-left: 4px solid; }
        .insight-card:hover { transform: translateY(-3px); }
        .impact-high { border-left-color: #dc3545; }
        .impact-medium { border-left-color: #ffc107; }
        .impact-low { border-left-color: #28a745; }
        .prediction-trend-up { color: #28a745; }
        .prediction-trend-down { color: #dc3545; }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 mb-1"><?= $page_title ?></h2>
                <p class="text-muted mb-0">AI-powered insights and predictions for your business</p>
            </div>
            <div>
                <button class="btn btn-primary">
                    <i class="fas fa-robot"></i> Generate Report
                </button>
                <button class="btn btn-outline-info">
                    <i class="fas fa-sync-alt"></i> Refresh AI
                </button>
            </div>
        </div>

        <!-- AI Stats -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card text-center p-3 border-primary">
                    <div class="h2 text-primary mb-1"><?= count($predictions) ?></div>
                    <div class="text-muted">Active Predictions</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3 border-success">
                    <div class="h2 text-success mb-1"><?= count($insights) ?></div>
                    <div class="text-muted">AI Insights</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3 border-warning">
                    <div class="h2 text-warning mb-1">85%</div>
                    <div class="text-muted">Prediction Accuracy</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3 border-info">
                    <div class="h2 text-info mb-1">24/7</div>
                    <div class="text-muted">AI Monitoring</div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Demand Predictions -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Demand Predictions</h5>
                        <span class="badge bg-primary">AI Generated</span>
                    </div>
                    <div class="card-body">
                        <?php foreach ($predictions as $prediction): ?>
                        <div class="border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="mb-0"><?= $prediction['product'] ?></h6>
                                <span class="badge bg-<?= $prediction['trend'] === 'up' ? 'success' : 'danger' ?>">
                                    <i class="fas fa-arrow-<?= $prediction['trend'] === 'up' ? 'up' : 'down' ?> me-1"></i>
                                    <?= $prediction['trend'] === 'up' ? 'Increasing' : 'Decreasing' ?>
                                </span>
                            </div>
                            <div class="row text-center mb-2">
                                <div class="col-6 border-end">
                                    <small class="text-muted d-block">Current</small>
                                    <strong><?= $prediction['current_demand'] ?> units</strong>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Predicted</small>
                                    <strong class="prediction-trend-<?= $prediction['trend'] ?>">
                                        <?= $prediction['predicted_demand'] ?> units
                                    </strong>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Confidence: <?= $prediction['confidence'] ?>%</small>
                                <small class="text-info"><?= $prediction['timeframe'] ?></small>
                            </div>
                            <div class="mt-2">
                                <small class="text-primary">
                                    <i class="fas fa-lightbulb me-1"></i>
                                    <?= $prediction['recommendation'] ?>
                                </small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- AI Insights -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Business Insights</h5>
                        <span class="badge bg-success">Real-time</span>
                    </div>
                    <div class="card-body">
                        <?php foreach ($insights as $insight): ?>
                        <div class="insight-card card mb-3 impact-<?= strtolower($insight['impact']) ?>">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="card-title mb-0"><?= $insight['title'] ?></h6>
                                    <span class="badge bg-<?= 
                                        $insight['impact'] === 'High' ? 'danger' : 
                                        ($insight['impact'] === 'Medium' ? 'warning' : 'success')
                                    ?>">
                                        <?= $insight['impact'] ?> Impact
                                    </span>
                                </div>
                                <p class="card-text"><?= $insight['description'] ?></p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-light text-dark"><?= $insight['category'] ?></span>
                                    <small class="text-muted">Confidence: <?= $insight['confidence'] ?>%</small>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- AI Performance -->
                <div class="card mt-4">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">AI Model Performance</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="aiPerformanceChart" height="150"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const aiPerformanceChart = new Chart(document.getElementById('aiPerformanceChart'), {
            type: 'bar',
            data: {
                labels: ['Demand Prediction', 'Quality Analysis', 'Cost Optimization', 'Maintenance Alerts'],
                datasets: [{
                    label: 'Accuracy %',
                    data: [85, 92, 78, 89],
                    backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e']
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });
    </script>
</body>
</html>