<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - Dashboard<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Dashboard Overview<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Stats Cards -->
<div class="row">
    <div class="col-xl-3 col-lg-6">
        <div class="card">
            <div class="card-body card-type-3">
                <div class="row">
                    <div class="col">
                        <h5 class="text-muted mb-0">Products</h5>
                        <span class="font-weight-bold mb-0"><?= number_format($total_products ?? 500) ?></span>
                    </div>
                    <div class="col-auto">
                        <div class="card-circle l-bg-orange text-white">
                            <i class="fas fa-box"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6">
        <div class="card">
            <div class="card-body card-type-3">
                <div class="row">
                    <div class="col">
                        <h5 class="text-muted mb-0">Customers</h5>
                        <span class="font-weight-bold mb-0"><?= number_format($total_customer ?? 0) ?></span>
                    </div>
                    <div class="col-auto">
                        <div class="card-circle l-bg-green text-white">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6">
        <div class="card">
            <div class="card-body card-type-3">
                <div class="row">
                    <div class="col">
                        <h5 class="text-muted mb-0">Orders</h5>
                        <span class="font-weight-bold mb-0"><?= number_format($total_order ?? 0) ?></span>
                    </div>
                    <div class="col-auto">
                        <div class="card-circle l-bg-purple text-white">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6">
        <div class="card">
            <div class="card-body card-type-3">
                <div class="row">
                    <div class="col">
                        <h5 class="text-muted mb-0">Earning</h5>
                        <span class="font-weight-bold mb-0"><?= number_format($total_amount ?? 0, 2) ?> ETB</span>
                    </div>
                    <div class="col-auto">
                        <div class="card-circle l-bg-cyan text-white">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- First Row Charts -->
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h4>Product Sales</h4>
            </div>
            <div class="card-body">
                <canvas id="bar-chart" width="800" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h4>Branch Performance</h4>
            </div>
            <div class="card-body">
                <canvas id="bar-chart-grouped-two" width="800" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Second Row Charts -->
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h4>Service Analysis</h4>
            </div>
            <div class="card-body">
                <canvas id="bar-chart-grouped" width="800" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h4>Service Categories</h4>
            </div>
            <div class="card-body">
                <canvas id="pie-chart" width="800" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Third Row Charts & Recent Payments -->
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h4>Service Trends</h4>
            </div>
            <div class="card-body">
                <canvas id="line-chart" width="800" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card gradient-bottom">
            <div class="card-header">
                <h4>Recent Payments</h4>
                <div class="card-header-action">
                    <a href="<?= base_url('finance') ?>" class="btn btn-primary">View All</a>
                </div>
            </div>
            <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                <?php if (!empty($finances)): ?>
                    <?php foreach($finances as $finance): ?>
                    <div class="mb-4">
                        <div class="float-right font-weight-bold text-success">
                            <?= number_format($finance['order_amount'] ?? 0, 2) ?> ETB
                        </div>
                        <div class="font-weight-bold">
                            <?= ucwords(($finance['customer_first_name'] ?? '') . ' ' . ($finance['customer_middle_name'] ?? '')) ?>
                        </div>
                        <div class="text-muted small">
                            <i class="fas fa-car mr-1"></i>
                            <?= ucwords(($finance['setting_vehicle_brand_name'] ?? 'Unknown') . ' (' . ($finance['vehicle_plate_no'] ?? 'N/A') . ')' ) ?>
                        </div>
                        <div class="text-muted small">
                            <i class="fas fa-clock mr-1"></i>
                            <?= date('M d, Y H:i', strtotime($finance['order_repair_date'] ?? 'now')) ?>
                        </div>
                    </div>
                    <div class="dropdown-divider"></div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-receipt fa-2x text-muted mb-2"></i>
                        <p class="text-muted">No recent payments found</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Bar Chart - Product Sales
    new Chart(document.getElementById("bar-chart"), {
        type: 'bar',
        data: {
            labels: ["Coffee Machine", "Swift Car Parts", "Office Chair", "HP Core i7", "iPhone 16"],
            datasets: [{
                label: "Total Sales",
                backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850"],
                data: [2478, 5267, 734, 784, 433]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true
                    }
                }]
            },
            legend: {
                display: false
            }
        }
    });

    // Pie Chart - Service Categories
    new Chart(document.getElementById("pie-chart"), {
        type: 'pie',
        data: {
            labels: ["Mechanical", "Electrical", "Body Work", "Maintenance"],
            datasets: [{
                backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9"],
                data: [2050, 1400, 800, 600]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: {
                position: 'bottom'
            }
        }
    });

    // Grouped Bar Chart - Service Analysis
    new Chart(document.getElementById("bar-chart-grouped"), {
        type: 'bar',
        data: {
            labels: ["Suzuki Desire", "Suzuki Swift", "Tucson", "Hybrid Corolla", "B2Z4X"],
            datasets: [{
                    label: "Mechanical",
                    backgroundColor: "#3e95cd",
                    data: [133, 221, 783, 1178, 211]
                },
                {
                    label: "Electrical",
                    backgroundColor: "#8e5ea2",
                    data: [408, 547, 675, 734, 434]
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                xAxes: [{
                    stacked: false
                }],
                yAxes: [{
                    stacked: false
                }]
            }
        }
    });

    // Grouped Bar Chart - Branch Performance
    new Chart(document.getElementById("bar-chart-grouped-two"), {
        type: 'bar',
        data: {
            labels: ["iPhone 16", "Samsung Ultra", "Tecno Y1"],
            datasets: [{
                    label: "Bole Branch",
                    backgroundColor: "#3e95cd",
                    data: [133, 221, 483]
                },
                {
                    label: "Megenagna Branch",
                    backgroundColor: "#8e5ea2",
                    data: [408, 547, 675]
                },
                {
                    label: "40 Minch Branch",
                    backgroundColor: "#3cba9f",
                    data: [108, 647, 75]
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    // Line Chart - Service Trends
    new Chart(document.getElementById("line-chart"), {
        type: 'line',
        data: {
            labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
            datasets: [{
                    data: [486, 114, 106, 106, 107, 215],
                    label: "Body Work",
                    borderColor: "#3e95cd",
                    fill: false
                },
                {
                    data: [282, 350, 411, 502, 635, 709],
                    label: "Oil Change",
                    borderColor: "#8e5ea2",
                    fill: false
                },
                {
                    data: [168, 170, 178, 190, 203, 276],
                    label: "Suspension",
                    borderColor: "#3cba9f",
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            title: {
                display: true,
                text: 'Monthly Service Trends'
            }
        }
    });
</script>
<?= $this->endSection() ?>