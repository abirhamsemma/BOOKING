<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - profile<?= $this->endSection() ?>

<?= $this->section('page_title') ?>vehicle profile<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-bottom: none;
    }
    .modal-header .close {
        color: white;
        text-shadow: none;
        opacity: 0.8;
    }
    .modal-header .close:hover {
        opacity: 1;
    }
    .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 8px;
    }
    .is-invalid {
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
    }
    .invalid-feedback {
        display: block;
        width: 100%;
        margin-top: 0.25rem;
        font-size: 0.875em;
        color: #dc3545;
    }
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 6px;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    
    /* Enhanced Styles */
    .customer-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
        font-weight: bold;
        margin: 0 auto 15px;
    }
    .status-badge {
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 20px;
    }
    .quick-stats {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
    }
    .stat-card {
        flex: 1;
        background: #f8f9fa;
        border-radius: 10px;
        padding: 15px;
        text-align: center;
        border-left: 4px solid #667eea;
    }
    .stat-number {
        font-size: 24px;
        font-weight: bold;
        color: #667eea;
        margin-bottom: 5px;
    }
    .stat-label {
        font-size: 12px;
        color: #6c757d;
        text-transform: uppercase;
    }
    .vehicle-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        border-radius: 10px;
        overflow: hidden;
    }
    .vehicle-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .vehicle-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 15px 20px;
    }
    .vehicle-details {
        padding: 20px;
    }
    .detail-item {
        margin-bottom: 10px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f0f0f0;
    }
    .detail-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }
    .action-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    .expiry-badge {
        font-size: 11px;
        padding: 3px 8px;
        border-radius: 12px;
    }
    .no-vehicles {
        text-align: center;
        padding: 40px 20px;
    }
    .no-vehicles i {
        font-size: 48px;
        margin-bottom: 15px;
    }
    
    /* Loading States */
    .btn-loading {
        position: relative;
        color: transparent !important;
    }
    .btn-loading:after {
        content: '';
        position: absolute;
        width: 20px;
        height: 20px;
        top: 50%;
        left: 50%;
        margin: -10px 0 0 -10px;
        border: 2px solid #ffffff;
        border-radius: 50%;
        border-right-color: transparent;
        animation: spin 1s linear infinite;
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .quick-stats {
            flex-direction: column;
        }
        .action-buttons {
            flex-direction: column;
        }
        .vehicle-header h4 {
            font-size: 16px;
        }
    }
</style> 
<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>


            <!-- Main Content -->
                <section class="section">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                            <li class="breadcrumb-item"><a href="<?= base_url('customers') ?>">Customers</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Customer Profile</li>
                        </ol>
                    </nav>
                  
                    <div class="row">
                        <div class="col-12">
                            <?php 
                            $session = \Config\Services::session();
                            if ($session->getFlashdata('success')) { ?>
                                <div class="alert alert-success alert-dismissible show fade">
                                    <div class="alert-body">
                                        <button class="close" data-dismiss="alert">
                                            <span>×</span>
                                        </button>
                                        <i class="fas fa-check-circle"></i>
                                        <b>Success</b>, <?php echo $session->getFlashdata('success'); ?>
                                    </div>
                                </div>
                            <?php } else if ($session->getFlashdata('fail')) { ?>
                                <div class="alert alert-danger alert-dismissible show fade">
                                    <div class="alert-body">
                                        <button class="close" data-dismiss="alert">
                                            <span>×</span>
                                        </button>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <b>Failed</b>, <?php echo $session->getFlashdata('fail'); ?>
                                    </div>
                                </div>
                            <?php } ?>
                            
                            <!-- Client-side Alerts -->
                            <div id="clientAlerts"></div>
                        </div>
                    </div>
                </section>

                <section class="section">
                    <div class="section-body">
                        <div class="row mt-sm-4">
                            <div class="col-12 col-md-12 col-lg-4">
                                <!-- Customer Profile Card -->
                                <div class="card">
                                    <div class="card-header">
                                        <h4>Customer Profile</h4>
                                        <div class="card-header-action">
                                            <div class="action-buttons">
                                                <button class="btn btn-warning editCustomerModal" 
                                                        data-toggle="tooltip" 
                                                        data-placement="bottom"
                                                        data-original-title="Edit Customer Information"
                                                        type="button">
                                                    <i class="fas fa-edit"></i> Edit Customer
                                                </button>
                                                <?php if(($customer_info->customer_status ?? '') == 'active'): ?>
                                                    <button class="btn btn-outline-danger" 
                                                            onclick="suspendCustomer()"
                                                            data-toggle="tooltip"
                                                            data-placement="bottom"
                                                            data-original-title="Suspend Customer">
                                                        <i class="fas fa-user-slash"></i> Suspend
                                                    </button>
                                                <?php else: ?>
                                                    <button class="btn btn-outline-success" 
                                                            onclick="activateCustomer()"
                                                            data-toggle="tooltip"
                                                            data-placement="bottom"
                                                            data-original-title="Activate Customer">
                                                        <i class="fas fa-user-check"></i> Activate
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body text-center">
                                        <!-- Customer Avatar -->
                                        <div class="customer-avatar">
                                            <?= strtoupper(substr($customer_info->customer_first_name ?? '', 0, 1) . substr($customer_info->customer_middle_name ?? '', 0, 1)) ?>
                                        </div>
                                        
                                        <h5><?= ucwords(($customer_info->customer_first_name ?? '') . ' ' . ($customer_info->customer_middle_name ?? '')) ?></h5>
                                        <p class="text-muted">Customer ID: #<?= $customer_info->customer_id ?? '' ?></p>
                                        
                                        <!-- Quick Stats -->
                                        <div class="quick-stats">
                                            <div class="stat-card">
                                                <div class="stat-number"><?= $total_vehicles ?? 0 ?></div>
                                                <div class="stat-label">Vehicles</div>
                                            </div>
                                            <div class="stat-card">
                                                <div class="stat-number">
                                                    <?php 
                                                    $activeCount = 0;
                                                    if (!empty($vehicle_info)) {
                                                        foreach($vehicle_info as $vehicle) {
                                                            if (($vehicle->vehicle_status ?? 'active') == 'active') {
                                                                $activeCount++;
                                                            }
                                                        }
                                                    }
                                                    echo $activeCount;
                                                    ?>
                                                </div>
                                                <div class="stat-label">Active</div>
                                            </div>
                                        </div>

                                        <!-- Customer Details -->
                                        <div class="py-3">
                                            <div class="detail-item">
                                                <span class="float-left"><strong>Phone</strong></span>
                                                <span class="float-right text-muted">
                                                    <i class="fas fa-phone"></i> <?= $customer_info->customer_phone ?? 'N/A' ?>
                                                </span>
                                            </div>
                                            <div class="detail-item">
                                                <span class="float-left"><strong>Gender</strong></span>
                                                <span class="float-right text-muted">
                                                    <i class="fas fa-<?= ($customer_info->customer_gender ?? '') == 'Male' ? 'male' : 'female' ?>"></i> 
                                                    <?= ucwords($customer_info->customer_gender ?? 'N/A') ?>
                                                </span>
                                            </div>
                                            <div class="detail-item">
                                                <span class="float-left"><strong>License Expiry</strong></span>
                                                <span class="float-right text-muted">
                                                    <?php if(!empty($customer_info->customer_driving_expired_date)): ?>
                                                        <?php 
                                                        $expiryDate = new DateTime($customer_info->customer_driving_expired_date);
                                                        $today = new DateTime();
                                                        $daysLeft = $today->diff($expiryDate)->days;
                                                        $badgeClass = $daysLeft < 30 ? 'badge-danger' : ($daysLeft < 90 ? 'badge-warning' : 'badge-success');
                                                        ?>
                                                        <span class="badge <?= $badgeClass ?> expiry-badge">
                                                            <?= date('d M Y', strtotime($customer_info->customer_driving_expired_date)) ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge badge-secondary expiry-badge">N/A</span>
                                                    <?php endif; ?>
                                                </span>
                                            </div>
                                            <div class="detail-item">
                                                <span class="float-left"><strong>Status</strong></span>
                                                <span class="float-right text-muted">
                                                    <?php if(($customer_info->customer_status ?? '') == 'active'): ?>
                                                        <span class="badge badge-success status-badge">
                                                            <i class="fas fa-check-circle"></i> Active
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge badge-danger status-badge">
                                                            <i class="fas fa-exclamation-circle"></i> Suspended
                                                        </span>
                                                    <?php endif; ?>
                                                </span>
                                            </div>
                                            <?php if(($customer_info->customer_status ?? '') == 'suspend' && !empty($customer_info->customer_suspended_info)): ?>
                                                <div class="detail-item">
                                                    <span class="float-left"><strong>Suspend Reason</strong></span>
                                                    <span class="float-right text-muted">
                                                        <small><?= $customer_info->customer_suspended_info ?></small>
                                                    </span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-12 col-md-12 col-lg-8">
                                <?php if (!empty($vehicle_info)): ?>
                                    <?php foreach($vehicle_info as $vehicle): ?>
                                        <?php
                                        // Calculate expiry status
                                        $expiries = [
                                            'third_party' => $vehicle->vehicle_third_party_expred_date ?? null,
                                            'insurance' => $vehicle->vehicle_insurance_expred_date ?? null,
                                            'bolo' => $vehicle->vehicle_bolo_expired_date ?? null
                                        ];
                                        
                                        $urgentExpiries = 0;
                                        $warningExpiries = 0;
                                        
                                        foreach ($expiries as $expiry) {
                                            if (!empty($expiry)) {
                                                $expiryDate = new DateTime($expiry);
                                                $today = new DateTime();
                                                $daysLeft = $today->diff($expiryDate)->days;
                                                
                                                if ($daysLeft < 30) $urgentExpiries++;
                                                elseif ($daysLeft < 90) $warningExpiries++;
                                            }
                                        }
                                        ?>
                                        
                                        <div class="card vehicle-card mb-4">
                                            <div class="vehicle-header">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h4 class="mb-0">
                                                        <i class="fas fa-car"></i> 
                                                        <?= $vehicle->brand ?? 'Unknown Brand' ?> - 
                                                        <?= $vehicle->vehicle_plate_no ?? 'N/A' ?>
                                                    </h4>
                                                    <div class="action-buttons">
                                                        <button class="btn btn-sm btn-light editVehicleModal"
                                                                data-toggle="tooltip" 
                                                                data-placement="top"
                                                                data-original-title="Edit Vehicle Information"
                                                                data-eid="<?= $vehicle->vehicle_id ?? '' ?>"
                                                                data-evin="<?= $vehicle->vehicle_vin ?? '' ?>"
                                                                data-ebrand="<?= $vehicle->vehicle_brand_id ?? '' ?>"
                                                                data-eplate="<?= $vehicle->vehicle_plate_no ?? '' ?>"
                                                                data-eengine="<?= $vehicle->vehicle_engine_no ?? '' ?>"
                                                                data-ethird="<?= !empty($vehicle->vehicle_third_party_expred_date) ? date('Y-m-d', strtotime($vehicle->vehicle_third_party_expred_date)) : '' ?>"
                                                                data-einsurance="<?= !empty($vehicle->vehicle_insurance_expred_date) ? date('Y-m-d', strtotime($vehicle->vehicle_insurance_expred_date)) : '' ?>"
                                                                data-ebolo="<?= !empty($vehicle->vehicle_bolo_expired_date) ? date('Y-m-d', strtotime($vehicle->vehicle_bolo_expired_date)) : '' ?>"
                                                                data-emanufacture="<?= $vehicle->vehicle_manufactured_year ?? '' ?>">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </button>
                                                        <a href="<?= base_url('vehicle_history/'.($vehicle->vehicle_id ?? '')) ?>" 
                                                           class="btn btn-sm btn-primary"
                                                           data-toggle="tooltip"
                                                           data-placement="top"
                                                           data-original-title="View Vehicle History">
                                                            <i class="fas fa-history"></i> History
                                                        </a>
                                                    </div>
                                                </div>
                                                
                                                <!-- Expiry Alerts -->
                                                <?php if ($urgentExpiries > 0 || $warningExpiries > 0): ?>
                                                    <div class="mt-2">
                                                        <?php if ($urgentExpiries > 0): ?>
                                                            <span class="badge badge-danger mr-2">
                                                                <i class="fas fa-exclamation-triangle"></i> 
                                                                <?= $urgentExpiries ?> urgent expiry<?= $urgentExpiries > 1 ? 's' : '' ?>
                                                            </span>
                                                        <?php endif; ?>
                                                        <?php if ($warningExpiries > 0): ?>
                                                            <span class="badge badge-warning">
                                                                <i class="fas fa-clock"></i> 
                                                                <?= $warningExpiries ?> warning<?= $warningExpiries > 1 ? 's' : '' ?>
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <div class="vehicle-details">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="detail-item">
                                                            <strong><i class="fas fa-barcode"></i> VIN</strong>
                                                            <p class="text-muted mb-0"><?= $vehicle->vehicle_vin ?? 'N/A' ?></p>
                                                        </div>
                                                        <div class="detail-item">
                                                            <strong><i class="fas fa-calendar-alt"></i> Manufactured Year</strong>
                                                            <p class="text-muted mb-0"><?= $vehicle->vehicle_manufactured_year ?? 'N/A' ?></p>
                                                        </div>
                                                        <div class="detail-item">
                                                            <strong><i class="fas fa-cog"></i> Engine Number</strong>
                                                            <p class="text-muted mb-0"><?= $vehicle->vehicle_engine_no ?? 'N/A' ?></p>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="detail-item">
                                                            <strong><i class="fas fa-id-card"></i> Plate Number</strong>
                                                            <p class="text-muted mb-0"><?= $vehicle->vehicle_plate_no ?? 'N/A' ?></p>
                                                        </div>
                                                        <div class="detail-item">
                                                            <strong><i class="fas fa-calendar-check"></i> Registered Date</strong>
                                                            <p class="text-muted mb-0">
                                                                <?= !empty($vehicle->vehicle_registered_date) ? date('d M Y H:i', strtotime($vehicle->vehicle_registered_date)) : 'N/A' ?>
                                                            </p>
                                                        </div>
                                                        <div class="detail-item">
                                                            <strong><i class="fas fa-tachometer-alt"></i> Status</strong>
                                                            <p class="mb-0">
                                                                <?php if(($vehicle->vehicle_status ?? 'active') == 'active'): ?>
                                                                    <span class="badge badge-success">Active</span>
                                                                <?php else: ?>
                                                                    <span class="badge badge-danger">Inactive</span>
                                                                <?php endif; ?>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <!-- Expiry Details -->
                                                <div class="mt-3 pt-3 border-top">
                                                    <h6><i class="fas fa-clock"></i> Document Expiries</h6>
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <small class="text-muted">Third Party</small>
                                                            <div>
                                                                <?php if(!empty($vehicle->vehicle_third_party_expred_date)): ?>
                                                                    <?php 
                                                                    $expiryDate = new DateTime($vehicle->vehicle_third_party_expred_date);
                                                                    $today = new DateTime();
                                                                    $daysLeft = $today->diff($expiryDate)->days;
                                                                    $badgeClass = $daysLeft < 30 ? 'badge-danger' : ($daysLeft < 90 ? 'badge-warning' : 'badge-success');
                                                                    ?>
                                                                    <span class="badge <?= $badgeClass ?>">
                                                                        <?= date('d M Y', strtotime($vehicle->vehicle_third_party_expred_date)) ?>
                                                                    </span>
                                                                <?php else: ?>
                                                                    <span class="badge badge-secondary">N/A</span>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <small class="text-muted">Insurance</small>
                                                            <div>
                                                                <?php if(!empty($vehicle->vehicle_insurance_expred_date)): ?>
                                                                    <?php 
                                                                    $expiryDate = new DateTime($vehicle->vehicle_insurance_expred_date);
                                                                    $today = new DateTime();
                                                                    $daysLeft = $today->diff($expiryDate)->days;
                                                                    $badgeClass = $daysLeft < 30 ? 'badge-danger' : ($daysLeft < 90 ? 'badge-warning' : 'badge-success');
                                                                    ?>
                                                                    <span class="badge <?= $badgeClass ?>">
                                                                        <?= date('d M Y', strtotime($vehicle->vehicle_insurance_expred_date)) ?>
                                                                    </span>
                                                                <?php else: ?>
                                                                    <span class="badge badge-secondary">N/A</span>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <small class="text-muted">BOLO</small>
                                                            <div>
                                                                <?php if(!empty($vehicle->vehicle_bolo_expired_date)): ?>
                                                                    <?php 
                                                                    $expiryDate = new DateTime($vehicle->vehicle_bolo_expired_date);
                                                                    $today = new DateTime();
                                                                    $daysLeft = $today->diff($expiryDate)->days;
                                                                    $badgeClass = $daysLeft < 30 ? 'badge-danger' : ($daysLeft < 90 ? 'badge-warning' : 'badge-success');
                                                                    ?>
                                                                    <span class="badge <?= $badgeClass ?>">
                                                                        <?= date('d M Y', strtotime($vehicle->vehicle_bolo_expired_date)) ?>
                                                                    </span>
                                                                <?php else: ?>
                                                                    <span class="badge badge-secondary">N/A</span>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="card">
                                        <div class="no-vehicles">
                                            <i class="fas fa-car fa-3x text-muted mb-3"></i>
                                            <h4>No Vehicles Found</h4>
                                            <p class="text-muted mb-4">This customer doesn't have any vehicles assigned yet.</p>
                                            <button class="btn btn-primary">
                                                <i class="fas fa-plus"></i> Add First Vehicle
                                            </button>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Edit Customer Modal -->
                <div class="modal fade" id="editCustomerModal" tabindex="-1" role="dialog" aria-labelledby="editCustomerModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <form action="<?= base_url('view_vehicle/' . ($customer_info->customer_id ?? '')) ?>" method="POST" id="customerForm">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editCustomerModalLabel">
                                        <i class="fas fa-user-edit"></i> Edit Customer Information
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="edit_customer" value="1">
                                    
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label class="form-label">First name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="customer_first_name" 
                                                   value="<?= $customer_info->customer_first_name ?? '' ?>" 
                                                   required oninput="validateField(this)">
                                            <input type="hidden" name="customer_id" value="<?= $customer_info->customer_id ?? '' ?>">
                                            <div class="invalid-feedback">Please enter first name</div>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="form-label">Middle name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="customer_middle_name" 
                                                   value="<?= $customer_info->customer_middle_name ?? '' ?>" 
                                                   required oninput="validateField(this)">
                                            <div class="invalid-feedback">Please enter middle name</div>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="form-label">Last name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="customer_last_name" 
                                                   value="<?= $customer_info->customer_last_name ?? '' ?>" 
                                                   required oninput="validateField(this)">
                                            <div class="invalid-feedback">Please enter last name</div>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label class="form-label">Gender <span class="text-danger">*</span></label>
                                            <select class="form-control" name="customer_gender" required onchange="validateField(this)">
                                                <option value="Male" <?= ($customer_info->customer_gender ?? '') == 'Male' ? 'selected' : '' ?>>Male</option>
                                                <option value="Female" <?= ($customer_info->customer_gender ?? '') == 'Female' ? 'selected' : '' ?>>Female</option>
                                            </select>
                                            <div class="invalid-feedback">Please select gender</div>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="form-label">Phone number <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="customer_phone" 
                                                   value="<?= $customer_info->customer_phone ?? '' ?>" 
                                                   required oninput="validatePhone(this)">
                                            <div class="invalid-feedback">Please enter valid phone number</div>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="form-label">Driving License Expiry <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" name="customer_driving_expired_date" 
                                                   value="<?= !empty($customer_info->customer_driving_expired_date) ? date('Y-m-d', strtotime($customer_info->customer_driving_expired_date)) : '' ?>" 
                                                   required onchange="validateDate(this)">
                                            <div class="invalid-feedback">Please select valid date</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                        <i class="fas fa-times"></i> Cancel
                                    </button>
                                    <button type="submit" class="btn btn-primary" id="updateCustomerBtn">
                                        <i class="fas fa-save"></i> Update Customer
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Edit Vehicle Modal -->
                <div class="modal fade" id="editVehicleModal" tabindex="-1" role="dialog" aria-labelledby="editVehicleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <form action="<?= base_url('view_vehicle/' . ($customer_info->customer_id ?? '')) ?>" method="POST" id="vehicleForm">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editVehicleModalLabel">
                                        <i class="fas fa-car"></i> Edit Vehicle Information
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="edit_vehicle" value="1">
                                    
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label class="form-label">VIN <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="vehicleVin" name="vehicle_vin" required oninput="validateVIN(this)">
                                            <input type="hidden" class="form-control" id="vehicleId" name="vehicle_id">
                                            <div class="invalid-feedback">Please enter valid VIN (min 10 characters)</div>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="form-label">Manufactured year <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="vehicleManufactureYear" 
                                                   min="2000" max="<?= date('Y') + 1 ?>" step="1" 
                                                   name="vehicle_manufactured_year" required oninput="validateYear(this)">
                                            <div class="invalid-feedback">Please enter valid year (2000-<?= date('Y') + 1 ?>)</div>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="form-label">Vehicle brand <span class="text-danger">*</span></label>
                                            <select class="form-control" name="vehicle_brand_id" id="vehicleBrand" required onchange="validateField(this)">
                                                <?php if(!empty($brands)): ?>
                                                    <?php foreach($brands as $brand): ?>
                                                        <option value="<?= $brand->setting_vehicle_brand_id ?>"><?= $brand->setting_vehicle_brand_name ?></option>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </select>
                                            <div class="invalid-feedback">Please select vehicle brand</div>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label class="form-label">Vehicle Engine No <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="vehicleEngine" name="vehicle_engine_no" required oninput="validateField(this)">
                                            <div class="invalid-feedback">Please enter engine number</div>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="form-label">Vehicle Plate No <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="vehiclePlate" name="vehicle_plate_no" required oninput="validateField(this)">
                                            <div class="invalid-feedback">Please enter plate number</div>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="form-label">Third Party Expiry <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" id="vehicleThird" name="vehicle_third_party_expred_date" required onchange="validateDate(this)">
                                            <div class="invalid-feedback">Please select valid date</div>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label class="form-label">Insurance Expiry <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" id="vehicleInsurance" name="vehicle_insurance_expred_date" required onchange="validateDate(this)">
                                            <div class="invalid-feedback">Please select valid date</div>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="form-label">BOLO Expiry <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" id="vehicleBolo" name="vehicle_bolo_expired_date" required onchange="validateDate(this)">
                                            <div class="invalid-feedback">Please select valid date</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                        <i class="fas fa-times"></i> Cancel
                                    </button>
                                    <button type="submit" class="btn btn-primary" id="updateVehicleBtn">
                                        <i class="fas fa-save"></i> Update Vehicle
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

             
  
    <!-- DataTables JS -->
   <?= $this->endSection() ?>

<?= $this->section('scripts') ?>
  <script>
        $(document).ready(function() {
            // Edit Customer Modal
            $('.editCustomerModal').on('click', function() {
                $('#editCustomerModal').modal('show');
            });
            
            // Edit Vehicle Modal
            $('.editVehicleModal').on('click', function() {
                var id = $(this).data('eid');
                var vin = $(this).data('evin');
                var brand = $(this).data('ebrand');
                var plate = $(this).data('eplate');
                var engine = $(this).data('eengine');
                var third = $(this).data('ethird');
                var insurance = $(this).data('einsurance');
                var bolo = $(this).data('ebolo');
                var manufacture = $(this).data('emanufacture');
                
                $('#vehicleId').val(id);
                $('#vehicleVin').val(vin);
                $('#vehicleBrand').val(brand);
                $('#vehiclePlate').val(plate);
                $('#vehicleEngine').val(engine);
                $('#vehicleThird').val(third);
                $('#vehicleInsurance').val(insurance);
                $('#vehicleBolo').val(bolo);
                $('#vehicleManufactureYear').val(manufacture);
                
                $('#editVehicleModal').modal('show');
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
   