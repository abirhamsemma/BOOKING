<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/chart.js/dist/Chart.min.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item">Sales</div>
<div class="breadcrumb-item active">Dashboard</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Sales Overview Cards -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-primary">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Today's Sales</h4>
                </div>
                <div class="card-body">
                    <?= number_format($todaySales ?? 0, 2) ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-success">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Monthly Sales</h4>
                </div>
                <div class="card-body">
                    <?= number_format($monthlySales ?? 0, 2) ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-warning">
                <i class="fas fa-users"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Active Leads</h4>
                </div>
                <div class="card-body">
                    <?= $activeLeads ?? 0 ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-danger">
                <i class="fas fa-file-invoice"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Pending Orders</h4>
                </div>
                <div class="card-body">
                    <?= $pendingOrders ?? 0 ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Sales Chart -->
    <div class="col-lg-8 col-md-12 col-12 col-sm-12">
        <div class="card">
            <div class="card-header">
                <h4>Sales Performance</h4>
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="158"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Sales Pipeline -->
    <div class="col-lg-4 col-md-12 col-12 col-sm-12">
        <div class="card">
            <div class="card-header">
                <h4>Sales Pipeline</h4>
            </div>
            <div class="card-body">
                <div class="summary">
                    <div class="summary-info">
                        <div class="title">Leads</div>
                        <div class="value"><?= $pipeline['leads'] ?? 0 ?></div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-info">
                            <div class="title">Qualified</div>
                            <div class="value"><?= $pipeline['qualified'] ?? 0 ?></div>
                        </div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-info">
                            <div class="title">Proposal</div>
                            <div class="value"><?= $pipeline['proposal'] ?? 0 ?></div>
                        </div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-info">
                            <div class="title">Negotiation</div>
                            <div class="value"><?= $pipeline['negotiation'] ?? 0 ?></div>
                        </div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-info">
                            <div class="title">Closed Won</div>
                            <div class="value text-success"><?= $pipeline['closed_won'] ?? 0 ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Orders -->
    <div class="col-lg-12 col-md-12 col-12 col-sm-12">
        <div class="card">
            <div class="card-header">
                <h4>Recent Orders</h4>
                <div class="card-header-action">
                    <a href="<?= site_url('sales/quotations') ?>" class="btn btn-primary">View All</a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="recent-orders">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recentOrders)): ?>
                                <?php foreach ($recentOrders as $order): ?>
                                <tr>
                                    <td><?= $order['order_number'] ?></td>
                                    <td><?= $order['customer_name'] ?></td>
                                    <td><?= date('M d, Y', strtotime($order['order_date'])) ?></td>
                                    <td><?= number_format($order['total_amount'], 2) ?></td>
                                    <td>
                                        <div class="badge badge-<?= 
                                            $order['status'] == 'completed' ? 'success' : 
                                            ($order['status'] == 'pending' ? 'warning' : 'secondary')
                                        ?>">
                                            <?= ucfirst($order['status']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="<?= site_url('sales/orders/view/' . $order['order_id']) ?>" class="btn btn-sm btn-info">View</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">No recent orders found</td>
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
<script src="<?= base_url() ?>public/assets/admin/bundles/chart.js/dist/Chart.min.js"></script>
<script>
$(document).ready(function() {
    // Sales Chart
    var ctx = document.getElementById("salesChart").getContext('2d');
    var salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($chartData['labels'] ?? []) ?>,
            datasets: [{
                label: 'Sales',
                data: <?= json_encode($chartData['sales'] ?? []) ?>,
                borderWidth: 2,
                backgroundColor: 'rgba(63, 82, 227, .8)',
                borderColor: 'rgba(63, 82, 227, .8)',
                borderWidth: 2.5,
                pointBackgroundColor: '#ffffff',
                pointRadius: 4
            }]
        },
        options: {
            legend: {
                display: false
            },
            scales: {
                yAxes: [{
                    gridLines: {
                        drawBorder: false,
                        color: '#f2f2f2',
                    },
                    ticks: {
                        beginAtZero: true,
                        callback: function(value, index, values) {
                            return 'ETB ' + value;
                        }
                    }
                }],
                xAxes: [{
                    gridLines: {
                        display: false
                    }
                }]
            },
        }
    });
});
</script>
<?= $this->endSection() ?>