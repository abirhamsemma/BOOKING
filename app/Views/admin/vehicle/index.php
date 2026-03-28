<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - vehicle<?= $this->endSection() ?>

<?= $this->section('page_title') ?>vehicle <?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?> 
<style type="text/css">
        .image-upload > input[type=file] {
            display: none;
            cursor: pointer;
        }
        #more {display: none;}
</style>
<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>


   
                <section class="section">
                    <div class="section-header">
                        <h1>Customers Management</h1>
                        <div class="section-header-breadcrumb">
                            <div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
                            <div class="breadcrumb-item">Customers</div>
                        </div>
                    </div>

                    <div class="section-body">
                        <!-- Flash Messages -->
                        <?php 
                        $session = \Config\Services::session();
                        if ($session->getFlashdata('success')) { ?>
                            <div class="alert alert-success alert-dismissible show fade">
                                <div class="alert-body">
                                    <button class="close" data-dismiss="alert">
                                        <span>×</span>
                                    </button>
                                    <i class="fas fa-check-circle mr-2"></i>
                                    <?= $session->getFlashdata('success') ?>
                                </div>
                            </div>
                        <?php } else if ($session->getFlashdata('fail')) { ?>
                            <div class="alert alert-danger alert-dismissible show fade">
                                <div class="alert-body">
                                    <button class="close" data-dismiss="alert">
                                        <span>×</span>
                                    </button>
                                    <i class="fas fa-exclamation-circle mr-2"></i>
                                    <?= $session->getFlashdata('fail') ?>
                                </div>
                            </div>
                        <?php } ?>

                        <!-- Statistics Cards -->
                        <div class="row">
                            <div class="col-xl-3 col-lg-6">
                                <div class="card card-statistic">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="text-muted mb-1">Active Customers</h6>
                                                <h4 class="font-weight-bold text-primary"><?= number_format($count_customers_active) ?></h4>
                                                <div class="mt-2">
                                                    <span class="text-success">
                                                        <i class="fas fa-arrow-up mr-1"></i>
                                                        Ready for Service
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="statistic-icon bg-primary">
                                                <i class="fas fa-user-check"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-6">
                                <div class="card card-statistic">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="text-muted mb-1">Inactive</h6>
                                                <h4 class="font-weight-bold text-warning"><?= number_format($count_customers_inactive) ?></h4>
                                                <div class="mt-2">
                                                    <span class="text-warning">
                                                        <i class="fas fa-clock mr-1"></i>
                                                        No Recent Activity
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="statistic-icon bg-warning">
                                                <i class="fas fa-user-clock"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-6">
                                <div class="card card-statistic">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="text-muted mb-1">Suspended</h6>
                                                <h4 class="font-weight-bold text-danger"><?= number_format($count_customers_suspend) ?></h4>
                                                <div class="mt-2">
                                                    <span class="text-danger">
                                                        <i class="fas fa-ban mr-1"></i>
                                                        Temporarily Blocked
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="statistic-icon bg-danger">
                                                <i class="fas fa-user-slash"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                            <div class="col-xl-3 col-lg-6">
                                <div class="card card-statistic">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="text-muted mb-1">Total Customers</h6>
                                                <h4 class="font-weight-bold text-info"><?= number_format($count_customers_all) ?></h4>
                                                <div class="mt-2">
                                                    <span class="text-info">
                                                        <i class="fas fa-users mr-1"></i>
                                                        All Customers
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="statistic-icon bg-info">
                                                <i class="fas fa-users"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Main Customers Table -->
                        <div class="card">
                            <div class="card-header">
                                <h4>
                                    <i class="fas fa-users mr-2"></i>
                                    Customers List
                                </h4>
                                <div class="card-header-action">
                                    <div class="d-flex align-items-center">
                                        <!-- Search Box -->
                                        <div class="input-group search-box mr-3">
                                            <input type="text" class="form-control" placeholder="Search customers..." id="searchInput">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary" type="button">
                                                    <i class="fas fa-search"></i>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <!-- Status Filter -->
                                        <div class="dropdown mr-2">
                                            <button class="btn btn-outline-secondary dropdown-toggle filter-dropdown" type="button" data-toggle="dropdown">
                                                <i class="fas fa-filter mr-1"></i>
                                                Status
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="#" data-status="all">All Status</a>
                                                <a class="dropdown-item" href="#" data-status="active">Active</a>
                                                <a class="dropdown-item" href="#" data-status="inactive">Inactive</a>
                                                <a class="dropdown-item" href="#" data-status="suspend">Suspended</a>
                                            </div>
                                        </div>
                                        
                                        <!-- New Customer Button -->
                                        <a href="<?= base_url('new_vehicle') ?>" class="btn btn-primary btn-icon icon-left">
                                            <i class="fas fa-plus"></i>
                                            New Customer
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover" id="customersTable">
                                        <thead>
                                            <tr>
                                                <th class="text-center">#</th>
                                                <th>Customer</th>
                                                <th>Contact</th>
                                                <th>Vehicle Info</th>
                                                <th>Brand</th>
                                                <th>Registered</th> 
                                                <th>Status</th> 
                                                <th class="text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (!empty($customers_all)) {
                                                $count = 0;
                                                foreach ($customers_all as $customer) { 
                                                    $initial = substr($customer->customer_first_name, 0, 1) . substr($customer->customer_middle_name, 0, 1);
                                                    ?>
                                                    <tr>
                                                        <td class="text-center"><?= ++$count ?></td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="customer-avatar mr-3">
                                                                    <?= strtoupper($initial) ?>
                                                                </div>
                                                                <div>
                                                                    <div class="font-weight-600">
                                                                        <?= ucwords($customer->customer_first_name . ' ' . $customer->customer_middle_name . ' ' . $customer->customer_last_name) ?>
                                                                    </div>
                                                                    <div class="text-small text-muted">
                                                                        ID: CUST-<?= str_pad($customer->customer_id, 4, '0', STR_PAD_LEFT) ?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="font-weight-600"><?= $customer->customer_phone ?></div>
                                                            <div class="text-small text-muted">
                                                                <i class="fas fa-<?= $customer->customer_gender == 'Male' ? 'mars' : 'venus' ?> mr-1"></i>
                                                                <?= ucfirst($customer->customer_gender) ?>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="font-weight-600"><?= $customer->vehicle_vin ?></div>
                                                            <div class="text-small text-muted"><?= $customer->vehicle_plate_no ?></div>
                                                        </td>
                                                        <td>
                                                            <span class="badge badge-light"><?= $customer->brand ?></span>
                                                        </td>
                                                        <td>
                                                            <div class="text-small">
                                                                <?= date('M j, Y', strtotime($customer->customer_registered_date)) ?>
                                                            </div>
                                                            <div class="text-small text-muted">
                                                                <?= date('g:i A', strtotime($customer->customer_registered_date)) ?>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <?php if ($customer->customer_status == 'active') { ?>
                                                                <span class="status-badge badge-success">
                                                                    <i class="fas fa-circle mr-1"></i>
                                                                    Active
                                                                </span>
                                                            <?php } else { ?>
                                                                <span class="status-badge badge-danger">
                                                                    <i class="fas fa-circle mr-1"></i>
                                                                    Suspended
                                                                </span>
                                                            <?php } ?>
                                                        </td>
                                                        <td class="text-center action-buttons">
                                                            <div class="btn-group" role="group">
                                                                <a href="<?= base_url('view_vehicle/'.$customer->customer_id) ?>" 
                                                                   class="btn btn-sm btn-primary"
                                                                   data-toggle="tooltip" 
                                                                   data-placement="top"
                                                                   title="View Profile">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>

                                                                <a href="<?= base_url('edit_vehicle/'.$customer->vehicle_id) ?>" 
                                                                   class="btn btn-sm btn-info"
                                                                   data-toggle="tooltip" 
                                                                   data-placement="top"
                                                                   title="Edit Profile">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                                
                                                                <?php if ($customer->customer_status == 'active') { ?>
                                                                    <button class="btn btn-sm btn-danger suspendModal"
                                                                            data-toggle="tooltip" 
                                                                            data-placement="top"
                                                                            title="Suspend Customer"
                                                                            data-ids="<?= $customer->customer_id ?>"
                                                                            data-names="<?= ucwords($customer->customer_first_name.' '.$customer->customer_middle_name) ?>">
                                                                        <i class="fas fa-pause"></i>
                                                                    </button>
                                                                <?php } else { ?>
                                                                    <button class="btn btn-sm btn-warning reactivateModal"
                                                                            data-toggle="tooltip" 
                                                                            data-placement="top"
                                                                            title="Reactivate Customer"
                                                                            data-idr="<?= $customer->customer_id ?>"
                                                                            data-namer="<?= ucwords($customer->customer_first_name.' '.$customer->customer_middle_name) ?>"
                                                                            data-reasondate="<?= date('d-m-Y H:i', strtotime($customer->customer_suspended_date)) ?>"
                                                                            data-reasonr="<?= ucwords($customer->customer_suspended_info) ?>">
                                                                        <i class="fas fa-play"></i>
                                                                    </button>
                                                                <?php } ?>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php }
                                            } else { ?>
                                                <tr>
                                                    <td colspan="8" class="text-center py-4">
                                                        <div class="empty-state" data-height="200">
                                                            <div class="empty-state-icon">
                                                                <i class="fas fa-users"></i>
                                                            </div>
                                                            <h2>No Customers Found</h2>
                                                            <p class="lead">
                                                                You don't have any customers yet. Let's add your first customer!
                                                            </p>
                                                            <a href="<?= base_url('new_vehicle') ?>" class="btn btn-primary mt-4">
                                                                <i class="fas fa-plus"></i>
                                                                Add New Customer
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            var table = $('#customersTable').DataTable({
                "paging": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
                "language": {
                    "emptyTable": "No customers available",
                    "search": "_INPUT_",
                    "searchPlaceholder": "Search customers...",
                    "lengthMenu": "Show _MENU_ entries",
                    "info": "Showing _START_ to _END_ of _TOTAL_ customers",
                    "paginate": {
                        "previous": "<i class='fas fa-chevron-left'></i>",
                        "next": "<i class='fas fa-chevron-right'></i>"
                    }
                },
                "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>'
            });

            // Search functionality
            $('#searchInput').on('keyup', function() {
                table.search(this.value).draw();
            });

            // Status filter
            $('.dropdown-item[data-status]').on('click', function(e) {
                e.preventDefault();
                var status = $(this).data('status');
                if (status === 'all') {
                    table.column(6).search('').draw();
                } else {
                    table.column(6).search(status).draw();
                }
                $('.filter-dropdown').html('<i class="fas fa-filter mr-1"></i> ' + $(this).text());
            });

            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();

            // Suspend Modal
            $('.suspendModal').on('click', function() {
                var id = $(this).data('ids');
                var name = $(this).data('names');
                $('#customerIdSuspend').val(id);
                $('#customerNameSuspend').text(name);
                $('#suspendModal').modal('show');
            });
            
            // Reactivate Modal
            $('.reactivateModal').on('click', function() {
                var id = $(this).data('idr');
                var name = $(this).data('namer');
                var reason = $(this).data('reasonr');
                var date = $(this).data('reasondate');
                $('#customerIdReactivate').val(id);
                $('#customerNameReactivate').text(name);
                $('#suspendReason').text(reason);
                $('#suspendDate').text(date);
                $('#reactivateModal').modal('show');
            });

            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                $('.alert').fadeTo(500, 0).slideUp(500, function(){
                    $(this).remove(); 
                });
            }, 5000);
        });
    </script>

<?= $this->endSection() ?>

    
   