<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.css">
<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Inventory</li>
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>
</nav>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Inventory Overview Cards -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-primary">
                <i class="fas fa-boxes"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Total Products</h4>
                </div>
                <div class="card-body">
                    <?= $totalProducts ?? 0 ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-warning">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Low Stock Items</h4>
                </div>
                <div class="card-body">
                    <?= $lowStockItems ?? 0 ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-success">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Total Value</h4>
                </div>
                <div class="card-body">
                    ETB <?= number_format($totalValue ?? 0, 2) ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-danger">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Out of Stock</h4>
                </div>
                <div class="card-body">
                    <?= $outOfStock ?? 0 ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Inventory Chart -->
    <div class="col-lg-8 col-md-12 col-12 col-sm-12">
        <div class="card">
            <div class="card-header">
                <h4>Inventory by Category</h4>
            </div>
            <div class="card-body">
                <canvas id="inventoryChart" height="158"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Stock Alerts -->
    <div class="col-lg-4 col-md-12 col-12 col-sm-12">
        <div class="card">
            <div class="card-header">
                <h4>Stock Alerts</h4>
            </div>
            <div class="card-body">
                <div class="summary">
                    <?php if (!empty($stockAlerts)): ?>
                        <?php foreach ($stockAlerts as $alert): ?>
                        <div class="summary-item">
                            <div class="media">
                                <div class="media-body">
                                    <h6><?= $alert['product_name'] ?></h6>
                                    <div class="text-muted">
                                        Stock: <?= $alert['current_stock'] ?> | 
                                        Reorder: <?= $alert['reorder_level'] ?>
                                    </div>
                                </div>
                                <div class="media-right">
                                    <div class="text-<?= $alert['status'] == 'critical' ? 'danger' : 'warning' ?>">
                                        <i class="fas fa-exclamation-circle"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-center text-success">No stock alerts</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Movements -->
    <div class="col-lg-12 col-md-12 col-12 col-sm-12">
        <div class="card">
            <div class="card-header">
                <h4>Recent Stock Movements</h4>
                <div class="card-header-action">
                    <a href="<?= site_url('inventory/movements') ?>" class="btn btn-primary">View All</a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Type</th>
                                <th>Quantity</th>
                                <th>Reference</th>
                                <th>Date</th>
                                <th>Warehouse</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recentMovements)): ?>
                                <?php foreach ($recentMovements as $movement): ?>
                                <tr>
                                    <td><?= $movement['product_name'] ?></td>
                                    <td>
                                        <span class="badge bg-<?= 
                                            $movement['type'] == 'inbound' ? 'success' : 
                                            ($movement['type'] == 'outbound' ? 'warning' : 'info')
                                        ?>">
                                            <?= ucfirst($movement['type']) ?>
                                        </span>
                                    </td>
                                    <td class="<?= $movement['quantity'] > 0 ? 'text-success' : 'text-danger' ?>">
                                        <?= $movement['quantity'] > 0 ? '+' . $movement['quantity'] : $movement['quantity'] ?>
                                    </td>
                                    <td><?= $movement['reference'] ?></td>
                                    <td><?= date('M d, Y', strtotime($movement['date'])) ?></td>
                                    <td><?= $movement['warehouse'] ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">No recent movements</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js"></script>
<script>
$(document).ready(function() {
    // Inventory Chart
    var ctx = document.getElementById("inventoryChart").getContext('2d');
    var inventoryChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: <?= json_encode($chartData['values'] ?? []) ?>,
                backgroundColor: <?= json_encode($chartData['colors'] ?? []) ?>,
                label: 'Inventory Distribution'
            }],
            labels: <?= json_encode($chartData['labels'] ?? []) ?>,
        },
        options: {
            responsive: true,
            legend: {
                position: 'bottom',
            },
        }
    });
});
</script>
<?= $this->endSection() ?>