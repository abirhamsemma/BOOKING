<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - Dashboard<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Dashboard Overview<?= $this->endSection() ?>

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
        
        /* Enhanced Styles */
        .form-step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }
        .form-step {
            text-align: center;
            flex: 1;
            position: relative;
            z-index: 2;
        }
        .form-step:not(:last-child):after {
            content: '';
            position: absolute;
            top: 15px;
            left: 50%;
            width: 100%;
            height: 2px;
            background: #e0e0e0;
            z-index: 1;
        }
        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e0e0e0;
            color: #666;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-weight: bold;
            position: relative;
            z-index: 2;
        }
        .step-active .step-number {
            background: #007bff;
            color: white;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
        }
        .step-completed .step-number {
            background: #28a745;
            color: white;
        }
        .step-label {
            font-size: 12px;
            color: #666;
            font-weight: 500;
        }
        .step-active .step-label {
            color: #007bff;
            font-weight: 600;
        }
        
        .form-step-content {
            display: none;
        }
        .form-step-content.active {
            display: block;
        }
        
        .wizard-navigation {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding: 20px 0;
            border-top: 1px solid #e0e0e0;
        }
        
        .quick-actions {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .quick-action-btn {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 10px 15px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .quick-action-btn:hover {
            background: #007bff;
            color: white;
            border-color: #007bff;
        }
        
        .is-invalid {
            border-color: #dc3545 !important;
        }
        .is-valid {
            border-color: #28a745 !important;
        }
        .invalid-feedback {
            display: block;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875em;
            color: #dc3545;
        }
        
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
        
        .review-section {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .review-item {
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #dee2e6;
        }
        .review-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        @media (max-width: 768px) {
            .form-step-indicator {
                flex-direction: column;
                gap: 15px;
            }
            .form-step:not(:last-child):after {
                display: none;
            }
            .step-number {
                width: 35px;
                height: 35px;
            }
        }
</style>
<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
                <section class="section">
                    <div class="section-header">
                        <h1>Edit Customer & Vehicle</h1>
                        <div class="section-header-breadcrumb">
                            <div class="breadcrumb-item"><a href="<?= base_url() ?>">Dashboard</a></div>
                            <div class="breadcrumb-item"><a href="<?= base_url('customers') ?>">Customers</a></div>
                            <div class="breadcrumb-item active">Edit Information</div>
                        </div>
                    </div>

                    <div class="section-body">
                        <div class="row">
                            <div class="col-12">
                                <!-- Server-side Alerts -->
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
                                
                                <!-- Client-side Alerts Container -->
                                <div id="clientAlerts"></div>

                                <!-- Quick Actions -->
                                <div class="quick-actions">
                                    <div class="quick-action-btn" onclick="validateForm()">
                                        <i class="fas fa-check-circle"></i> Validate Form
                                    </div>
                                    <div class="quick-action-btn" onclick="resetForm()">
                                        <i class="fas fa-undo"></i> Reset Changes
                                    </div>
                                    <div class="quick-action-btn" onclick="showCurrentData()">
                                        <i class="fas fa-eye"></i> View Current Data
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header">
                                        <h4><i class="fas fa-edit"></i> Edit Customer and Vehicle Information</h4>
                                    </div>
                                    <div class="card-body">
                                        <!-- Form Step Indicator -->
                                        <div class="form-step-indicator">
                                            <div class="form-step step-active" id="step1">
                                                <div class="step-number">1</div>
                                                <div class="step-label">Customer Info</div>
                                            </div>
                                            <div class="form-step" id="step2">
                                                <div class="step-number">2</div>
                                                <div class="step-label">Vehicle Info</div>
                                            </div>
                                            <div class="form-step" id="step3">
                                                <div class="step-number">3</div>
                                                <div class="step-label">Review & Save</div>
                                            </div>
                                        </div>

                                        <form id="editForm" action="<?= base_url('edit_vehicle/'.$vehicle_info->vehicle_id) ?>" method="post" enctype="multipart/form-data">
                                            <!-- Step 1: Customer Information -->
                                            <div class="form-step-content active" id="step1-content">
                                                <h5 class="text-primary mb-4"><i class="fas fa-user-circle"></i> Customer Information</h5>
                                                <div class="form-row">
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">First name <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="customer_first_name" 
                                                               value="<?= old('customer_first_name', $vehicle_info->customer_first_name) ?>" 
                                                               required oninput="validateField(this)">
                                                        <input type="hidden" name="customer_id" value="<?= old('customer_id', $vehicle_info->customer_id) ?>">
                                                        <input type="hidden" name="vehicle_id" value="<?= old('vehicle_id', $vehicle_info->vehicle_id) ?>">
                                                        <div class="invalid-feedback">Please enter first name</div>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">Middle name <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="customer_middle_name" 
                                                               value="<?= old('customer_middle_name', $vehicle_info->customer_middle_name) ?>" 
                                                               required oninput="validateField(this)">
                                                        <div class="invalid-feedback">Please enter middle name</div>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">Last name <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="customer_last_name" 
                                                               value="<?= old('customer_last_name', $vehicle_info->customer_last_name) ?>" 
                                                               required oninput="validateField(this)">
                                                        <div class="invalid-feedback">Please enter last name</div>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-row">
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">Gender <span class="text-danger">*</span></label>
                                                        <select class="form-control" name="customer_gender" required onchange="validateField(this)">
                                                            <option value="Male" <?= (old('customer_gender', $vehicle_info->customer_gender) == 'Male') ? 'selected' : '' ?>>Male</option>
                                                            <option value="Female" <?= (old('customer_gender', $vehicle_info->customer_gender) == 'Female') ? 'selected' : '' ?>>Female</option>
                                                        </select>
                                                        <div class="invalid-feedback">Please select gender</div>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">Phone number <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="customer_phone" 
                                                               value="<?= old('customer_phone', $vehicle_info->customer_phone) ?>" 
                                                               required oninput="validatePhone(this)">
                                                        <div class="invalid-feedback">Please enter valid phone number</div>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">Driving License Expiry <span class="text-danger">*</span></label>
                                                        <input type="date" class="form-control" name="customer_driving_expired_date" 
                                                               value="<?= old('customer_driving_expired_date', date('Y-m-d', strtotime($vehicle_info->customer_driving_expired_date))) ?>" 
                                                               required onchange="validateDate(this)">
                                                        <div class="invalid-feedback">Please select valid date</div>
                                                    </div>
                                                </div>
                                                
                                                <div class="wizard-navigation">
                                                    <button type="button" class="btn btn-primary" onclick="goToStep(2)">
                                                        Next <i class="fas fa-arrow-right"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Step 2: Vehicle Information -->
                                            <div class="form-step-content" id="step2-content">
                                                <h5 class="text-primary mb-4"><i class="fas fa-car"></i> Vehicle Information</h5>
                                                <div class="form-row">
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">VIN <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="vehicle_vin" 
                                                               value="<?= old('vehicle_vin', $vehicle_info->vehicle_vin) ?>" 
                                                               required oninput="validateVIN(this)">
                                                        <div class="invalid-feedback">Please enter VIN (min 10 characters)</div>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">Manufactured year <span class="text-danger">*</span></label>
                                                        <input type="number" class="form-control" name="vehicle_manufactured_year" 
                                                               value="<?= old('vehicle_manufactured_year', $vehicle_info->vehicle_manufactured_year) ?>" 
                                                               min="2000" max="<?= date('Y') + 1 ?>" step="1" required
                                                               oninput="validateYear(this)">
                                                        <div class="invalid-feedback">Please enter valid year (2000-<?= date('Y') + 1 ?>)</div>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">Vehicle brand <span class="text-danger">*</span></label>
                                                        <select class="form-control" name="vehicle_brand_id" required onchange="validateField(this)">
                                                            <option value="">Select Vehicle Brand</option>   
                                                            <?php if(!empty($brands)): ?>
                                                                <?php foreach($brands as $brand): ?>
                                                                    <option value="<?= $brand->setting_vehicle_brand_id ?>" 
                                                                            <?= (old('vehicle_brand_id', $vehicle_info->vehicle_brand_id) == $brand->setting_vehicle_brand_id) ? 'selected' : '' ?>>
                                                                        <?= $brand->setting_vehicle_brand_name ?>
                                                                    </option>   
                                                                <?php endforeach; ?>
                                                            <?php endif; ?>
                                                        </select>
                                                        <div class="invalid-feedback">Please select vehicle brand</div>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-row">
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">Engine No <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="vehicle_engine_no" 
                                                               value="<?= old('vehicle_engine_no', $vehicle_info->vehicle_engine_no) ?>" 
                                                               required oninput="validateField(this)">
                                                        <div class="invalid-feedback">Please enter engine number</div>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">Plate No <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="vehicle_plate_no" 
                                                               value="<?= old('vehicle_plate_no', $vehicle_info->vehicle_plate_no) ?>" 
                                                               required oninput="validateField(this)">
                                                        <div class="invalid-feedback">Please enter plate number</div>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">Third Party Expiry <span class="text-danger">*</span></label>
                                                        <input type="date" class="form-control" name="vehicle_third_party_expred_date" 
                                                               value="<?= old('vehicle_third_party_expred_date', date('Y-m-d', strtotime($vehicle_info->vehicle_third_party_expred_date))) ?>" 
                                                               required onchange="validateDate(this)">
                                                        <div class="invalid-feedback">Please select valid date</div>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-row">
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">Insurance Expiry <span class="text-danger">*</span></label>
                                                        <input type="date" class="form-control" name="vehicle_insurance_expred_date" 
                                                               value="<?= old('vehicle_insurance_expred_date', date('Y-m-d', strtotime($vehicle_info->vehicle_insurance_expred_date))) ?>" 
                                                               required onchange="validateDate(this)">
                                                        <div class="invalid-feedback">Please select valid date</div>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">BOLO Expiry <span class="text-danger">*</span></label>
                                                        <input type="date" class="form-control" name="vehicle_bolo_expired_date" 
                                                               value="<?= old('vehicle_bolo_expired_date', date('Y-m-d', strtotime($vehicle_info->vehicle_bolo_expired_date))) ?>" 
                                                               required onchange="validateDate(this)">
                                                        <div class="invalid-feedback">Please select valid date</div>
                                                    </div>
                                                </div>
                                                
                                                <div class="wizard-navigation">
                                                    <button type="button" class="btn btn-secondary" onclick="goToStep(1)">
                                                        <i class="fas fa-arrow-left"></i> Previous
                                                    </button>
                                                    <button type="button" class="btn btn-primary" onclick="goToStep(3)">
                                                        Next <i class="fas fa-arrow-right"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Step 3: Review & Save -->
                                            <div class="form-step-content" id="step3-content">
                                                <h5 class="text-primary mb-4"><i class="fas fa-clipboard-check"></i> Review Changes</h5>
                                                
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="review-section">
                                                            <h6><i class="fas fa-user"></i> Customer Details</h6>
                                                            <div id="review-customer"></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="review-section">
                                                            <h6><i class="fas fa-car"></i> Vehicle Details</h6>
                                                            <div id="review-vehicle"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="alert alert-info">
                                                    <i class="fas fa-info-circle"></i>
                                                    Please review all changes before saving. Make sure all information is correct.
                                                </div>
                                                
                                                <div class="wizard-navigation">
                                                    <button type="button" class="btn btn-secondary" onclick="goToStep(2)">
                                                        <i class="fas fa-arrow-left"></i> Previous
                                                    </button>
                                                    <button type="submit" class="btn btn-success btn-lg" id="submitBtn">
                                                        <i class="fas fa-save"></i> Save Changes
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
              <?= $this->endSection() ?>

<?= $this->section('scripts') ?>
 <script>
        let currentStep = 1;
        const originalData = {};
        
        // Initialize original data
        document.addEventListener('DOMContentLoaded', function() {
            // Store original form data
            document.querySelectorAll('input, select').forEach(field => {
                if (field.name) {
                    originalData[field.name] = field.value;
                }
            });
            
            // Set minimum dates to today
            const today = new Date().toISOString().split('T')[0];
            document.querySelectorAll('input[type="date"]').forEach(input => {
                input.min = today;
            });
            
            showAlert('You are now editing customer and vehicle information. Please review and update the details as needed.', 'info', 5000);
        });
        
        // Alert System
        function showAlert(message, type = 'info', duration = 4000) {
            const alertClass = type === 'success' ? 'alert-success' : 
                             type === 'error' ? 'alert-danger' : 
                             type === 'warning' ? 'alert-warning' : 'alert-info';
            
            const icon = type === 'success' ? 'fa-check-circle' :
                        type === 'error' ? 'fa-exclamation-circle' :
                        type === 'warning' ? 'fa-exclamation-triangle' : 'fa-info-circle';
            
            const alertHtml = `
                <div class="alert ${alertClass} alert-dismissible show fade">
                    <div class="alert-body">
                        <button class="close" data-dismiss="alert">
                            <span>×</span>
                        </button>
                        <i class="fas ${icon}"></i>
                        ${message}
                    </div>
                </div>
            `;
            
            const alertsContainer = document.getElementById('clientAlerts');
            alertsContainer.innerHTML = alertHtml;
            
            if (duration > 0) {
                setTimeout(() => {
                    const alert = alertsContainer.querySelector('.alert');
                    if (alert) {
                        alert.remove();
                    }
                }, duration);
            }
        }
        
        function goToStep(step) {
            // Validate current step before proceeding
            if (step > currentStep && !validateStep(currentStep)) {
                showAlert('Please fix the validation errors before proceeding.', 'error');
                highlightInvalidFields(currentStep);
                return;
            }
            
            // Hide all steps
            document.querySelectorAll('.form-step-content').forEach(el => {
                el.classList.remove('active');
            });
            
            // Remove active class from all steps
            document.querySelectorAll('.form-step').forEach(el => {
                el.classList.remove('step-active');
            });
            
            // Show target step and mark as active
            document.getElementById(`step${step}-content`).classList.add('active');
            document.getElementById(`step${step}`).classList.add('step-active');
            
            // Mark previous steps as completed
            for (let i = 1; i < step; i++) {
                document.getElementById(`step${i}`).classList.add('step-completed');
            }
            
            currentStep = step;
            
            // Update review section if we're on step 3
            if (step === 3) {
                updateReviewSection();
                checkForChanges();
            }
        }
        
        function validateStep(step) {
            let isValid = true;
            const stepContent = document.getElementById(`step${step}-content`);
            const requiredFields = stepContent.querySelectorAll('[required]');
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            return isValid;
        }
        
        function validateField(field) {
            if (field.value.trim()) {
                field.classList.remove('is-invalid');
            } else {
                field.classList.add('is-invalid');
            }
        }
        
        function validatePhone(field) {
            const phoneRegex = /^[0-9+\-\s()]{10,}$/;
            if (phoneRegex.test(field.value)) {
                field.classList.remove('is-invalid');
            } else {
                field.classList.add('is-invalid');
            }
        }
        
        function validateDate(field) {
            const selectedDate = new Date(field.value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            if (selectedDate >= today) {
                field.classList.remove('is-invalid');
            } else {
                field.classList.add('is-invalid');
            }
        }
        
        function validateYear(field) {
            const currentYear = new Date().getFullYear();
            const year = parseInt(field.value);
            
            if (year >= 2000 && year <= currentYear + 1) {
                field.classList.remove('is-invalid');
            } else {
                field.classList.add('is-invalid');
            }
        }
        
        function validateVIN(field) {
            if (field.value.length >= 10) {
                field.classList.remove('is-invalid');
            } else {
                field.classList.add('is-invalid');
            }
        }
        
        function updateReviewSection() {
            // Customer review
            const customerReview = document.getElementById('review-customer');
            customerReview.innerHTML = `
                <div class="review-item"><strong>Name:</strong> ${document.querySelector('[name="customer_first_name"]').value} ${document.querySelector('[name="customer_middle_name"]').value} ${document.querySelector('[name="customer_last_name"]').value}</div>
                <div class="review-item"><strong>Gender:</strong> ${document.querySelector('[name="customer_gender"]').value}</div>
                <div class="review-item"><strong>Phone:</strong> ${document.querySelector('[name="customer_phone"]').value}</div>
                <div class="review-item"><strong>License Expiry:</strong> ${formatDate(document.querySelector('[name="customer_driving_expired_date"]').value)}</div>
            `;
            
            // Vehicle review
            const vehicleReview = document.getElementById('review-vehicle');
            const brandSelect = document.querySelector('[name="vehicle_brand_id"]');
            const brandName = brandSelect.options[brandSelect.selectedIndex].text;
            
            vehicleReview.innerHTML = `
                <div class="review-item"><strong>VIN:</strong> ${document.querySelector('[name="vehicle_vin"]').value}</div>
                <div class="review-item"><strong>Brand:</strong> ${brandName}</div>
                <div class="review-item"><strong>Year:</strong> ${document.querySelector('[name="vehicle_manufactured_year"]').value}</div>
                <div class="review-item"><strong>Engine No:</strong> ${document.querySelector('[name="vehicle_engine_no"]').value}</div>
                <div class="review-item"><strong>Plate No:</strong> ${document.querySelector('[name="vehicle_plate_no"]').value}</div>
                <div class="review-item"><strong>Third Party Expiry:</strong> ${formatDate(document.querySelector('[name="vehicle_third_party_expred_date"]').value)}</div>
                <div class="review-item"><strong>Insurance Expiry:</strong> ${formatDate(document.querySelector('[name="vehicle_insurance_expred_date"]').value)}</div>
                <div class="review-item"><strong>BOLO Expiry:</strong> ${formatDate(document.querySelector('[name="vehicle_bolo_expired_date"]').value)}</div>
            `;
        }
        
        function formatDate(dateString) {
            if (!dateString) return 'N/A';
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { 
                year: 'numeric', 
                month: 'short', 
                day: 'numeric' 
            });
        }
        
        function checkForChanges() {
            let hasChanges = false;
            const changedFields = [];
            
            document.querySelectorAll('input, select').forEach(field => {
                if (field.name && field.value !== originalData[field.name]) {
                    hasChanges = true;
                    changedFields.push(field.name.replace(/_/g, ' '));
                }
            });
            
            if (hasChanges) {
                showAlert(`You have made changes to ${changedFields.length} field(s). Please review before saving.`, 'warning', 6000);
            } else {
                showAlert('No changes detected. All fields contain their original values.', 'info', 4000);
            }
            
            return hasChanges;
        }
        
        function validateForm() {
            let isValid = true;
            let errorCount = 0;
            
            document.querySelectorAll('[required]').forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                    errorCount++;
                }
            });
            
            if (isValid) {
                showAlert('All form fields are valid! You can proceed to save changes.', 'success', 4000);
            } else {
                showAlert(`Found ${errorCount} validation error(s). Please fix the highlighted fields.`, 'error', 5000);
            }
            
            return isValid;
        }
        
        function resetForm() {
            Swal.fire({
                title: 'Reset Changes?',
                text: 'This will revert all fields to their original values. This action cannot be undone!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, reset changes!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.querySelectorAll('input, select').forEach(field => {
                        if (field.name && originalData[field.name] !== undefined) {
                            field.value = originalData[field.name];
                            field.classList.remove('is-invalid');
                        }
                    });
                    goToStep(1);
                    showAlert('All changes have been reset to original values.', 'info', 4000);
                }
            });
        }
        
        function showCurrentData() {
            const customerName = `${originalData['customer_first_name']} ${originalData['customer_middle_name']} ${originalData['customer_last_name']}`;
            const vehicleInfo = `VIN: ${originalData['vehicle_vin']}, Plate: ${originalData['vehicle_plate_no']}`;
            
            Swal.fire({
                title: 'Current Original Data',
                html: `
                    <div class="text-left">
                        <p><strong>Customer:</strong> ${customerName}</p>
                        <p><strong>Vehicle:</strong> ${vehicleInfo}</p>
                        <p><strong>Phone:</strong> ${originalData['customer_phone']}</p>
                        <hr>
                        <p class="text-muted">This shows the original data before any edits.</p>
                    </div>
                `,
                icon: 'info',
                confirmButtonText: 'OK'
            });
        }
        
        function highlightInvalidFields(step) {
            const stepContent = document.getElementById(`step${step}-content`);
            const invalidFields = stepContent.querySelectorAll('.is-invalid');
            
            if (invalidFields.length > 0) {
                invalidFields[0].scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'center' 
                });
            }
        }
        
        // Form submission handler
        document.getElementById('editForm').addEventListener('submit', function(e) {
            if (!validateForm()) {
                e.preventDefault();
                showAlert('Please fix validation errors before saving.', 'error');
                return;
            }
            
            if (!checkForChanges()) {
                e.preventDefault();
                Swal.fire({
                    title: 'No Changes Detected',
                    text: 'You haven\'t made any changes to the form. Do you want to proceed anyway?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, save anyway',
                    cancelButtonText: 'Review changes'
                }).then((result) => {
                    if (!result.isConfirmed) {
                        e.preventDefault();
                    } else {
                        showAlert('Saving unchanged data...', 'info', 3000);
                    }
                });
            } else {
                const submitBtn = document.getElementById('submitBtn');
                submitBtn.classList.add('btn-loading');
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
                
                showAlert('Saving your changes...', 'info', 3000);
            }
        });
    </script>
<?= $this->endSection() ?>

   
