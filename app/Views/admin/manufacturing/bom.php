<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - Dashboard<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Dashboard Overview<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
        .sidebar {
            background: #2c3e50;
            min-height: 100vh;
            color: white;
        }
        .main-content {
            background: #f8f9fa;
            min-height: 100vh;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.2s;
            margin-bottom: 20px;
        }
        .card:hover {
            transform: translateY(-2px);
        }
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        .status-draft {
            background: #fff3cd;
            color: #856404;
        }
        .progress {
            height: 8px;
            border-radius: 10px;
        }
        .stat-card {
            text-align: center;
            padding: 20px;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #2c3e50;
        }
        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
        }
        .navbar-brand {
            font-weight: 600;
        }
        .table th {
            border-top: none;
            font-weight: 600;
            color: #495057;
        }
</style>
<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
        <div class="row">
            <!-- Main Content -->
            
                <!-- Header -->
                <!-- <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
                    <div class="container-fluid">
                        <span class="navbar-brand">
                            <i class="fas fa-industry"></i> Manufacturing Module - Bill of Materials
                        </span>
                        <div class="navbar-nav ms-auto">
                            <span class="navbar-text">
                                <i class="fas fa-user"></i> Admin User
                            </span>
                        </div>
                    </div>
                </nav> -->

                <!-- Page Header -->
                <div class="container-fluid py-4 bg-light border-bottom">
                    <div class="row align-items-center">
                        <div class="col">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="#">Manufacturing</a></li>
                                    <li class="breadcrumb-item active">Bill of Materials</li>
                                </ol>
                            </nav>
                            <h2 class="h4 mb-0 mt-2"><?= $page_title ?></h2>
                            <p class="text-muted mb-0">Manage your Bill of Materials and production components</p>
                        </div>
                        <div class="col-auto">
                            <button class="btn btn-primary">
                                <i class="fas fa-plus"></i> New BOM
                            </button>
                            <button class="btn btn-outline-secondary">
                                <i class="fas fa-download"></i> Export
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="container-fluid py-4">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="card stat-card border-primary">
                                <div class="stat-number text-primary"><?= count($bom_list) ?></div>
                                <div class="stat-label">Total BOMs</div>
                                <div class="small text-muted">All BOM versions</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card stat-card border-success">
                                <div class="stat-number text-success"><?= count(array_filter($bom_list, fn($bom) => $bom['status'] === 'Active')) ?></div>
                                <div class="stat-label">Active BOMs</div>
                                <div class="small text-muted">Currently in use</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card stat-card border-warning">
                                <div class="stat-number text-warning"><?= count(array_filter($bom_list, fn($bom) => $bom['status'] === 'Draft')) ?></div>
                                <div class="stat-label">Draft BOMs</div>
                                <div class="small text-muted">Under development</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card stat-card border-info">
                                <div class="stat-number text-info"><?= array_sum(array_column($bom_list, 'components')) ?></div>
                                <div class="stat-label">Total Components</div>
                                <div class="small text-muted">Across all BOMs</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="container-fluid pb-4">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                    <h5 class="card-title mb-0">Bill of Materials List</h5>
                                    <span class="badge bg-light text-dark">Showing <?= count($bom_list) ?> BOMs</span>
                                </div>
                                <div class="card-body">
                                    <!-- Search and Filters -->
                                    <div class="row mb-4">
                                        <div class="col-md-8">
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                                <input type="text" class="form-control" placeholder="Search BOMs by product name, code, or ID...">
                                                <button class="btn btn-outline-primary" type="button">Search</button>
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-end">
                                            <div class="btn-group">
                                                <button class="btn btn-outline-primary active">All</button>
                                                <button class="btn btn-outline-primary">Active</button>
                                                <button class="btn btn-outline-primary">Draft</button>
                                                <button class="btn btn-outline-primary">
                                                    <i class="fas fa-filter"></i> Filter
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- BOM Table -->
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>BOM ID</th>
                                                    <th>Product Details</th>
                                                    <th>Version</th>
                                                    <th>Status</th>
                                                    <th>Components</th>
                                                    <th>Created Date</th>
                                                    <th>Total Cost</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($bom_list as $bom): ?>
                                                <tr>
                                                    <td>
                                                        <strong class="text-primary"><?= $bom['id'] ?></strong>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="bg-primary rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                                <i class="fas fa-box text-white"></i>
                                                            </div>
                                                            <div>
                                                                <strong class="d-block"><?= $bom['product_name'] ?></strong>
                                                                <small class="text-muted"><?= $bom['product_code'] ?></small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-light text-dark border">v<?= $bom['version'] ?></span>
                                                    </td>
                                                    <td>
                                                        <span class="status-badge <?= $bom['status'] == 'Active' ? 'status-active' : 'status-draft' ?>">
                                                            <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                                                            <?= $bom['status'] ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-info"><?= $bom['components'] ?> items</span>
                                                    </td>
                                                    <td><?= date('M d, Y', strtotime($bom['created_date'])) ?></td>
                                                    <td>
                                                        <strong class="text-success">ETB <?= number_format($bom['total_cost'], 2) ?></strong>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm">
                                                            <button class="btn btn-outline-primary" title="View Details">
                                                                <i class="fas fa-eye"></i>
                                                            </button>
                                                            <button class="btn btn-outline-secondary" title="Edit BOM">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <button class="btn btn-outline-info" title="Copy BOM">
                                                                <i class="fas fa-copy"></i>
                                                            </button>
                                                            <button class="btn btn-outline-danger" title="Delete">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Pagination -->
                                    <nav class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Showing 1 to <?= count($bom_list) ?> of <?= count($bom_list) ?> entries
                                        </div>
                                        <ul class="pagination mb-0">
                                            <li class="page-item disabled">
                                                <a class="page-link" href="#">Previous</a>
                                            </li>
                                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                                            <li class="page-item">
                                                <a class="page-link" href="#">Next</a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Section -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                    <h6 class="card-title mb-0">BOM Cost Distribution</h6>
                                    <i class="fas fa-chart-pie text-primary"></i>
                                </div>
                                <div class="card-body">
                                    <canvas id="costChart" height="250"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                    <h6 class="card-title mb-0">BOM Status Overview</h6>
                                    <i class="fas fa-chart-bar text-primary"></i>
                                </div>
                                <div class="card-body">
                                    <canvas id="statusChart" height="250"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    

    <!-- JavaScript -->



<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Cost Distribution Chart
        const costChart = new Chart(document.getElementById('costChart'), {
            type: 'doughnut',
            data: {
                labels: ['Raw Materials', 'Labor Cost', 'Overhead', 'Packaging', 'Transport'],
                datasets: [{
                    data: [45, 25, 15, 10, 5],
                    backgroundColor: [
                        '#4e73df',
                        '#1cc88a',
                        '#36b9cc',
                        '#f6c23e',
                        '#e74a3b'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    }
                }
            }
        });

        // Status Overview Chart
        const statusChart = new Chart(document.getElementById('statusChart'), {
            type: 'bar',
            data: {
                labels: ['Active', 'Draft', 'Archived', 'Under Review'],
                datasets: [{
                    label: 'Number of BOMs',
                    data: [8, 3, 2, 1],
                    backgroundColor: [
                        '#1cc88a',
                        '#f6c23e',
                        '#e74a3b',
                        '#36b9cc'
                    ],
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Simple animation for cards
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });

        // Add hover effects to table rows
        const tableRows = document.querySelectorAll('tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#f8f9fa';
            });
            row.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '';
            });
        });
    </script>
<?= $this->endSection() ?>