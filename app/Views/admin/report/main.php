<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Reports Dashboard - Analytics & Insights
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Dashboard Overview<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --info-gradient: linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%);
        --danger-gradient: linear-gradient(135deg, #fd746c 0%, #ff9068 100%);
        --secondary-gradient: linear-gradient(135deg, #7474BF 0%, #348AC7 100%);
        --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .dashboard-header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .report-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: none;
        border-radius: 20px;
        overflow: hidden;
        position: relative;
        background: white;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .report-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--card-gradient);
    }

    .report-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .card-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        background: var(--card-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
    }

    .card-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 4px 12px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .stats-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease;
        border-left: 4px solid;
    }

    .stats-card:hover {
        transform: translateY(-5px);
    }

    .stats-card i {
        font-size: 2rem;
        margin-bottom: 1rem;
    }

    .progress-ring {
        width: 80px;
        height: 80px;
    }

    .progress-ring-circle {
        transition: stroke-dashoffset 0.35s;
        transform: rotate(-90deg);
        transform-origin: 50% 50%;
    }

    .floating-action {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 1000;
    }

    .search-box {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 50px;
        padding: 0.5rem 1.5rem;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .gradient-text {
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .pulse {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    .typewriter {
        overflow: hidden;
        border-right: 3px solid #667eea;
        white-space: nowrap;
        animation: typing 3.5s steps(40, end), blink-caret 0.75s step-end infinite;
    }

    @keyframes typing {
        from { width: 0 }
        to { width: 100% }
    }

    @keyframes blink-caret {
        from, to { border-color: transparent }
        50% { border-color: #667eea }
    }

    .hover-lift {
        transition: transform 0.3s ease;
    }

    .hover-lift:hover {
        transform: translateY(-3px);
    }

    .glass-effect {
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.18);
    }

    /* Table Styles */
    .data-table-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .table-header {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 1.5rem;
    }

    .table-responsive {
        padding: 0 1.5rem;
    }

    .table {
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table th {
        background-color: #f8f9fa;
        border-top: none;
        font-weight: 600;
        padding: 1rem 0.75rem;
        border-bottom: 2px solid #dee2e6;
    }

    .table td {
        padding: 0.75rem;
        vertical-align: middle;
        border-top: 1px solid #e9ecef;
    }

    .table tbody tr:hover {
        background-color: rgba(102, 126, 234, 0.05);
    }

    .badge-status {
        padding: 0.35em 0.65em;
        font-size: 0.75em;
        font-weight: 600;
    }

    .pagination-container {
        padding: 1rem 1.5rem;
        border-top: 1px solid #e9ecef;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .pagination {
        margin-bottom: 0;
    }

    .page-link {
        border: none;
        color: #667eea;
        padding: 0.5rem 0.75rem;
        margin: 0 0.15rem;
        border-radius: 8px;
    }

    .page-item.active .page-link {
        background-color: #667eea;
        border-color: #667eea;
    }

    .page-item.disabled .page-link {
        color: #6c757d;
    }

    .entries-info {
        color: #6c757d;
        font-size: 0.875rem;
    }

    .table-actions {
        display: flex;
        gap: 0.5rem;
    }

    .action-btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
        border-radius: 6px;
    }

    .filter-section {
        background: #f8f9fa;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #e9ecef;
    }

    .filter-row {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .filter-group {
        flex: 1;
        min-width: 200px;
    }

    .filter-group label {
        font-size: 0.875rem;
        font-weight: 500;
        margin-bottom: 0.25rem;
    }

    .export-btn {
        background: linear-gradient(135deg, #28a745, #20c997);
        border: none;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s;
    }

    .export-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
    }
</style>

<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Animated Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="dashboard-header p-4 animate__animated animate__fadeInDown">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="h2 mb-1 gradient-text">
                        <i class="fas fa-chart-network me-2"></i>Analytics Dashboard
                    </h1>
                    <p class="text-muted mb-0 typewriter">Real-time insights and comprehensive reporting tools</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="d-flex justify-content-end align-items-center gap-3">
                        <div class="search-box">
                            <i class="fas fa-search text-muted me-2"></i>
                            <input type="text" class="border-0 bg-transparent" placeholder="Search reports..." style="outline: none; width: 200px;">
                        </div>
                        <div class="btn-group">
                            <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="dropdown">
                                <i class="fas fa-download me-2"></i>Export
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-file-excel me-2 text-success"></i>Excel Export</a></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-file-pdf me-2 text-danger"></i>PDF Report</a></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-file-csv me-2 text-info"></i>CSV Data</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2 text-muted"></i>Export Settings</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Live Stats Row -->
<div class="row mb-4 animate__animated animate__fadeInUp">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card hover-lift" style="border-left-color: #667eea;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-shopping-cart text-primary"></i>
                    <h4 class="mb-0 fw-bold">1,234</h4>
                    <small class="text-muted">Total Orders</small>
                </div>
                <div class="text-primary">
                    <i class="fas fa-arrow-up"></i> 12%
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card hover-lift" style="border-left-color: #4facfe;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-users text-success"></i>
                    <h4 class="mb-0 fw-bold">567</h4>
                    <small class="text-muted">Active Customers</small>
                </div>
                <div class="text-success">
                    <i class="fas fa-arrow-up"></i> 8%
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card hover-lift" style="border-left-color: #f093fb;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-car text-warning"></i>
                    <h4 class="mb-0 fw-bold">890</h4>
                    <small class="text-muted">Vehicles Serviced</small>
                </div>
                <div class="text-warning">
                    <i class="fas fa-arrow-up"></i> 15%
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card hover-lift" style="border-left-color: #fd746c;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-dollar-sign text-info"></i>
                    <h4 class="mb-0 fw-bold">$45,678</h4>
                    <small class="text-muted">Total Revenue</small>
                </div>
                <div class="text-info">
                    <i class="fas fa-arrow-up"></i> 23%
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Order Information Report Table -->
<div class="data-table-container animate__animated animate__fadeIn">
    <div class="table-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3 class="mb-0"><i class="fas fa-clipboard-list me-2"></i>Order Information</h3>
                <p class="mb-0 opacity-75">Complete order details with customer and vehicle information</p>
            </div>
            <button class="export-btn">
                <i class="fas fa-download me-1"></i> Export Report
            </button>
        </div>
    </div>
    
    <div class="filter-section">
        <div class="filter-row">
            <div class="filter-group">
                <label>Date Range</label>
                <select class="form-select form-select-sm">
                    <option>Last 7 days</option>
                    <option>Last 30 days</option>
                    <option>Last 90 days</option>
                    <option>Custom range</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Status</label>
                <select class="form-select form-select-sm">
                    <option>All Statuses</option>
                    <option>Pending</option>
                    <option>Completed</option>
                    <option>Cancelled</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Customer Type</label>
                <select class="form-select form-select-sm">
                    <option>All Customers</option>
                    <option>New</option>
                    <option>Returning</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Search</label>
                <input type="text" class="form-control form-control-sm" placeholder="Search orders...">
            </div>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Vehicle</th>
                    <th>Service Type</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#ORD-001</td>
                    <td>John Smith</td>
                    <td>Toyota Camry 2020</td>
                    <td>Oil Change</td>
                    <td>2023-10-15</td>
                    <td>$89.99</td>
                    <td><span class="badge badge-status bg-success">Completed</span></td>
                    <td>
                        <div class="table-actions">
                            <button class="btn btn-sm btn-outline-primary action-btn">View</button>
                            <button class="btn btn-sm btn-outline-secondary action-btn">Edit</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>#ORD-002</td>
                    <td>Sarah Johnson</td>
                    <td>Honda Civic 2019</td>
                    <td>Brake Service</td>
                    <td>2023-10-14</td>
                    <td>$245.50</td>
                    <td><span class="badge badge-status bg-warning">In Progress</span></td>
                    <td>
                        <div class="table-actions">
                            <button class="btn btn-sm btn-outline-primary action-btn">View</button>
                            <button class="btn btn-sm btn-outline-secondary action-btn">Edit</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>#ORD-003</td>
                    <td>Michael Brown</td>
                    <td>Ford F-150 2021</td>
                    <td>Tire Rotation</td>
                    <td>2023-10-13</td>
                    <td>$59.99</td>
                    <td><span class="badge badge-status bg-success">Completed</span></td>
                    <td>
                        <div class="table-actions">
                            <button class="btn btn-sm btn-outline-primary action-btn">View</button>
                            <button class="btn btn-sm btn-outline-secondary action-btn">Edit</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>#ORD-004</td>
                    <td>Emily Davis</td>
                    <td>Chevrolet Malibu 2018</td>
                    <td>Full Inspection</td>
                    <td>2023-10-12</td>
                    <td>$129.99</td>
                    <td><span class="badge badge-status bg-danger">Cancelled</span></td>
                    <td>
                        <div class="table-actions">
                            <button class="btn btn-sm btn-outline-primary action-btn">View</button>
                            <button class="btn btn-sm btn-outline-secondary action-btn">Edit</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>#ORD-005</td>
                    <td>Robert Wilson</td>
                    <td>Nissan Altima 2022</td>
                    <td>Battery Replacement</td>
                    <td>2023-10-11</td>
                    <td>$189.99</td>
                    <td><span class="badge badge-status bg-success">Completed</span></td>
                    <td>
                        <div class="table-actions">
                            <button class="btn btn-sm btn-outline-primary action-btn">View</button>
                            <button class="btn btn-sm btn-outline-secondary action-btn">Edit</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    
    <div class="pagination-container">
        <div class="entries-info">
            Showing 1 to 5 of 1,234 entries
        </div>
        <nav>
            <ul class="pagination">
                <li class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1">Previous</a>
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

<!-- Finance Reports Table -->
<div class="data-table-container animate__animated animate__fadeIn">
    <div class="table-header" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3 class="mb-0"><i class="fas fa-money-bill-wave me-2"></i>Finance Reports</h3>
                <p class="mb-0 opacity-75">Financial transactions and payment information with analytics</p>
            </div>
            <button class="export-btn">
                <i class="fas fa-download me-1"></i> Export Report
            </button>
        </div>
    </div>
    
    <div class="filter-section">
        <div class="filter-row">
            <div class="filter-group">
                <label>Transaction Type</label>
                <select class="form-select form-select-sm">
                    <option>All Transactions</option>
                    <option>Payments</option>
                    <option>Refunds</option>
                    <option>Adjustments</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Payment Method</label>
                <select class="form-select form-select-sm">
                    <option>All Methods</option>
                    <option>Credit Card</option>
                    <option>Cash</option>
                    <option>Bank Transfer</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Amount Range</label>
                <select class="form-select form-select-sm">
                    <option>Any Amount</option>
                    <option>Under $50</option>
                    <option>$50 - $200</option>
                    <option>Over $200</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Search</label>
                <input type="text" class="form-control form-control-sm" placeholder="Search transactions...">
            </div>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Transaction ID</th>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Method</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#TXN-1001</td>
                    <td>#ORD-001</td>
                    <td>John Smith</td>
                    <td>2023-10-15</td>
                    <td>Payment</td>
                    <td>Credit Card</td>
                    <td>$89.99</td>
                    <td><span class="badge badge-status bg-success">Completed</span></td>
                    <td>
                        <div class="table-actions">
                            <button class="btn btn-sm btn-outline-primary action-btn">Details</button>
                            <button class="btn btn-sm btn-outline-info action-btn">Receipt</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>#TXN-1002</td>
                    <td>#ORD-002</td>
                    <td>Sarah Johnson</td>
                    <td>2023-10-14</td>
                    <td>Payment</td>
                    <td>Cash</td>
                    <td>$245.50</td>
                    <td><span class="badge badge-status bg-warning">Pending</span></td>
                    <td>
                        <div class="table-actions">
                            <button class="btn btn-sm btn-outline-primary action-btn">Details</button>
                            <button class="btn btn-sm btn-outline-info action-btn">Receipt</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>#TXN-1003</td>
                    <td>#ORD-003</td>
                    <td>Michael Brown</td>
                    <td>2023-10-13</td>
                    <td>Refund</td>
                    <td>Credit Card</td>
                    <td>-$59.99</td>
                    <td><span class="badge badge-status bg-success">Processed</span></td>
                    <td>
                        <div class="table-actions">
                            <button class="btn btn-sm btn-outline-primary action-btn">Details</button>
                            <button class="btn btn-sm btn-outline-info action-btn">Receipt</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>#TXN-1004</td>
                    <td>#ORD-004</td>
                    <td>Emily Davis</td>
                    <td>2023-10-12</td>
                    <td>Payment</td>
                    <td>Bank Transfer</td>
                    <td>$129.99</td>
                    <td><span class="badge badge-status bg-danger">Failed</span></td>
                    <td>
                        <div class="table-actions">
                            <button class="btn btn-sm btn-outline-primary action-btn">Details</button>
                            <button class="btn btn-sm btn-outline-info action-btn">Receipt</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>#TXN-1005</td>
                    <td>#ORD-005</td>
                    <td>Robert Wilson</td>
                    <td>2023-10-11</td>
                    <td>Payment</td>
                    <td>Credit Card</td>
                    <td>$189.99</td>
                    <td><span class="badge badge-status bg-success">Completed</span></td>
                    <td>
                        <div class="table-actions">
                            <button class="btn btn-sm btn-outline-primary action-btn">Details</button>
                            <button class="btn btn-sm btn-outline-info action-btn">Receipt</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    
    <div class="pagination-container">
        <div class="entries-info">
            Showing 1 to 5 of 567 entries
        </div>
        <nav>
            <ul class="pagination">
                <li class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1">Previous</a>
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

<!-- Main Reports Grid -->
<div class="row g-4">
    <!-- Order Reports -->
    <div class="col-xl-4 col-md-6">
        <div class="report-card h-100 animate__animated animate__fadeInLeft" style="--card-gradient: var(--primary-gradient); animation-delay: 0.1s;">
            <div class="card-body p-4 text-center position-relative">
                <span class="card-badge glass-effect text-dark">Popular</span>
                <div class="card-icon">
                    <i class="fas fa-clipboard-list pulse"></i>
                </div>
                <h5 class="card-title fw-bold mb-2">Order Information</h5>
                <p class="card-text text-muted mb-3">Complete order details with customer and vehicle information</p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="<?= site_url('report/all_order_info') ?>" class="btn btn-primary btn-sm rounded-pill px-3">
                        <i class="fas fa-eye me-1"></i> View Report
                    </a>
                    <button class="btn btn-outline-primary btn-sm rounded-pill px-3">
                        <i class="fas fa-chart-line me-1"></i> Analytics
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Finance Reports -->
    <div class="col-xl-4 col-md-6">
        <div class="report-card h-100 animate__animated animate__fadeInLeft" style="--card-gradient: var(--success-gradient); animation-delay: 0.2s;">
            <div class="card-body p-4 text-center position-relative">
                <span class="card-badge glass-effect text-dark">Updated</span>
                <div class="card-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <h5 class="card-title fw-bold mb-2">Finance Reports</h5>
                <p class="card-text text-muted mb-3">Financial transactions and payment information with analytics</p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="<?= site_url('report/finance') ?>" class="btn btn-success btn-sm rounded-pill px-3">
                        <i class="fas fa-eye me-1"></i> View Report
                    </a>
                    <button class="btn btn-outline-success btn-sm rounded-pill px-3">
                        <i class="fas fa-download me-1"></i> Export
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Expiration Reminder -->
    <div class="col-xl-4 col-md-6">
        <div class="report-card h-100 animate__animated animate__fadeInLeft" style="--card-gradient: var(--warning-gradient); animation-delay: 0.3s;">
            <div class="card-body p-4 text-center position-relative">
                <span class="card-badge glass-effect text-dark">Alert</span>
                <div class="card-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h5 class="card-title fw-bold mb-2">Expiration Reminder</h5>
                <p class="card-text text-muted mb-3">Track upcoming expirations and service due dates</p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="<?= site_url('report/expiration_reminder') ?>" class="btn btn-warning btn-sm rounded-pill px-3">
                        <i class="fas fa-eye me-1"></i> View Report
                    </a>
                    <button class="btn btn-outline-warning btn-sm rounded-pill px-3">
                        <i class="fas fa-bell me-1"></i> Remind
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Donation Reports -->
    <div class="col-xl-4 col-md-6">
        <div class="report-card h-100 animate__animated animate__fadeInRight" style="--card-gradient: var(--info-gradient); animation-delay: 0.1s;">
            <div class="card-body p-4 text-center position-relative">
                <div class="card-icon">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>
                <h5 class="card-title fw-bold mb-2">Donations</h5>
                <p class="card-text text-muted mb-3">Donation records and contribution details with tracking</p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="<?= site_url('report/donation') ?>" class="btn btn-info btn-sm rounded-pill px-3">
                        <i class="fas fa-eye me-1"></i> View Report
                    </a>
                    <button class="btn btn-outline-info btn-sm rounded-pill px-3">
                        <i class="fas fa-chart-pie me-1"></i> Insights
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Volunteer Reports -->
    <div class="col-xl-4 col-md-6">
        <div class="report-card h-100 animate__animated animate__fadeInRight" style="--card-gradient: var(--danger-gradient); animation-delay: 0.2s;">
            <div class="card-body p-4 text-center position-relative">
                <div class="card-icon">
                    <i class="fas fa-hands-helping"></i>
                </div>
                <h5 class="card-title fw-bold mb-2">Volunteers</h5>
                <p class="card-text text-muted mb-3">Volunteer information and activity tracking system</p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="<?= site_url('report/volunteer') ?>" class="btn btn-danger btn-sm rounded-pill px-3">
                        <i class="fas fa-eye me-1"></i> View Report
                    </a>
                    <button class="btn btn-outline-danger btn-sm rounded-pill px-3">
                        <i class="fas fa-users me-1"></i> Manage
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Screenshot Reports -->
    <div class="col-xl-4 col-md-6">
        <div class="report-card h-100 animate__animated animate__fadeInRight" style="--card-gradient: var(--secondary-gradient); animation-delay: 0.3s;">
            <div class="card-body p-4 text-center position-relative">
                <div class="card-icon">
                    <i class="fas fa-camera"></i>
                </div>
                <h5 class="card-title fw-bold mb-2">Donation Screenshots</h5>
                <p class="card-text text-muted mb-3">Visual records of donation transactions and proofs</p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="<?= site_url('report/donation_screenshoots') ?>" class="btn btn-secondary btn-sm rounded-pill px-3">
                        <i class="fas fa-eye me-1"></i> View Report
                    </a>
                    <button class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="fas fa-images me-1"></i> Gallery
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Reports -->
    <div class="col-xl-4 col-md-6">
        <div class="report-card h-100 animate__animated animate__fadeInUp" style="--card-gradient: linear-gradient(135deg, #666, #999);">
            <div class="card-body p-4 text-center">
                <div class="card-icon text-dark">
                    <i class="fas fa-cogs"></i>
                </div>
                <h5 class="card-title fw-bold mb-2">Service Reports</h5>
                <p class="card-text text-muted mb-3">Service performance and maintenance analytics</p>
                <a href="<?= site_url('report/service') ?>" class="btn btn-dark btn-sm rounded-pill px-3">
                    <i class="fas fa-eye me-1"></i> View Report
                </a>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6">
        <div class="report-card h-100 animate__animated animate__fadeInUp" style="--card-gradient: linear-gradient(135deg, #ffd700, #ffed4e);">
            <div class="card-body p-4 text-center">
                <div class="card-icon text-dark">
                    <i class="fas fa-vial"></i>
                </div>
                <h5 class="card-title fw-bold mb-2">Test Reports</h5>
                <p class="card-text text-muted mb-3">Testing and development reporting tools</p>
                <a href="<?= site_url('report/tests') ?>" class="btn btn-warning btn-sm rounded-pill px-3">
                    <i class="fas fa-eye me-1"></i> View Report
                </a>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6">
        <div class="report-card h-100 animate__animated animate__fadeInUp" style="--card-gradient: var(--dark-gradient);">
            <div class="card-body p-4 text-center">
                <div class="card-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <h5 class="card-title fw-bold mb-2">Advanced Analytics</h5>
                <p class="card-text text-muted mb-3">Comprehensive analytics and insights dashboard</p>
                <a href="<?= site_url('report/report_one') ?>" class="btn btn-primary btn-sm rounded-pill px-3">
                    <i class="fas fa-chart-line me-1"></i> Explore
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Floating Action Button -->
<div class="floating-action">
    <button class="btn btn-primary rounded-circle p-3 shadow-lg" data-bs-toggle="tooltip" data-bs-placement="left" title="Quick Actions">
        <i class="fas fa-plus"></i>
    </button>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Add loading animation to report cards
        const reportCards = document.querySelectorAll('.report-card');
        reportCards.forEach(card => {
            card.addEventListener('click', function(e) {
                if (e.target.tagName === 'A' || e.target.parentElement.tagName === 'A') {
                    const btn = e.target.tagName === 'A' ? e.target : e.target.parentElement;
                    const originalText = btn.innerHTML;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Loading...';
                    btn.disabled = true;
                    
                    setTimeout(() => {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    }, 1500);
                }
            });
        });

        // Animate stats counter (example)
        function animateValue(element, start, end, duration) {
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                element.innerHTML = Math.floor(progress * (end - start) + start).toLocaleString();
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                }
            };
            window.requestAnimationFrame(step);
        }

        // Animate stats on scroll into view
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const statElement = entry.target.querySelector('h4');
                    const currentValue = parseInt(statElement.textContent.replace(',', ''));
                    animateValue(statElement, Math.floor(currentValue * 0.7), currentValue, 2000);
                    observer.unobserve(entry.target);
                }
            });
        });

        document.querySelectorAll('.stats-card').forEach(card => {
            observer.observe(card);
        });

        // Add parallax effect to header
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const parallax = document.querySelector('.dashboard-header');
            if (parallax) {
                parallax.style.transform = `translateY(${scrolled * 0.1}px)`;
            }
        });

        // Search functionality
        const searchInput = document.querySelector('.search-box input');
        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            reportCards.forEach(card => {
                const title = card.querySelector('.card-title').textContent.toLowerCase();
                const description = card.querySelector('.card-text').textContent.toLowerCase();
                if (title.includes(searchTerm) || description.includes(searchTerm)) {
                    card.style.display = 'block';
                    card.classList.add('animate__pulse');
                    setTimeout(() => card.classList.remove('animate__pulse'), 1000);
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // Table row selection
        const tableRows = document.querySelectorAll('.table tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('click', function() {
                this.classList.toggle('table-active');
            });
        });

        // Pagination functionality
        const paginationLinks = document.querySelectorAll('.pagination .page-link');
        paginationLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remove active class from all pagination items
                document.querySelectorAll('.pagination .page-item').forEach(item => {
                    item.classList.remove('active');
                });
                
                // Add active class to clicked item
                this.parentElement.classList.add('active');
                
                // In a real application, you would fetch new data here
                // For this demo, we'll just show a loading state
                const tableBody = this.closest('.data-table-container').querySelector('tbody');
                const originalContent = tableBody.innerHTML;
                
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="9" class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2 mb-0">Loading data...</p>
                        </td>
                    </tr>
                `;
                
                setTimeout(() => {
                    tableBody.innerHTML = originalContent;
                    
                    // Reattach event listeners to new rows
                    const newRows = tableBody.querySelectorAll('tr');
                    newRows.forEach(row => {
                        row.addEventListener('click', function() {
                            this.classList.toggle('table-active');
                        });
                    });
                }, 1000);
            });
        });
    });
</script>
<?= $this->endSection() ?>