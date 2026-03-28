?= $this->extend('admin/layouts/base_layout') ?>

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
        
        /* Enhanced Form Styles */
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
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
            color: #667eea;
            font-weight: 600;
        }
        
        /* Enhanced Form Controls */
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
        }
        .required-star {
            color: #dc3545;
            margin-left: 4px;
        }
        
        /* Card Enhancements */
        .card {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: none;
            border-radius: 10px;
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 20px;
        }
        .card-header h4 {
            margin: 0;
            font-weight: 600;
        }
        
        /* Button Enhancements */
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 6px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        
        /* Form Wizard Navigation */
        .wizard-navigation {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding: 20px 0;
            border-top: 1px solid #e0e0e0;
        }
        
        /* Quick Actions */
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
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        
        /* Field Validation */
        .is-invalid {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
        }
        .is-valid {
            border-color: #28a745 !important;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25) !important;
        }
        .invalid-feedback {
            display: block;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875em;
            color: #dc3545;
        }
        
        /* Loading State */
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
        
        /* Alert Enhancements */
        .custom-alert {
            border-radius: 10px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .alert-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }
        .alert-danger {
            background: linear-gradient(135deg, #dc3545 0%, #e83e8c 100%);
            color: white;
        }
        .alert-info {
            background: linear-gradient(135deg, #17a2b8 0%, #6f42c1 100%);
            color: white;
        }
        .alert-warning {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
            color: white;
        }
        
        /* Success Animation */
        @keyframes successPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        .success-pulse {
            animation: successPulse 0.6s ease-in-out;
        }
        
        /* Responsive Design */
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
                        <h1>Customer & Vehicle Registration</h1>
                        <div class="section-header-breadcrumb">
                            <div class="breadcrumb-item"><a href="<?= base_url() ?>">Dashboard</a></div>
                            <div class="breadcrumb-item"><a href="<?= base_url('customers') ?>">Customers</a></div>
                            <div class="breadcrumb-item active">New Registration</div>
                        </div>
                    </div>

                    <div class="section-body">
                        <div class="row">
                            <div class="col-12">
                                <!-- Server-side Alerts -->
                                <?php 
                                $session = \Config\Services::session();
                                if ($session->getFlashdata('success')) { ?>
                                    <div class="alert alert-success custom-alert alert-dismissible show fade">
                                        <div class="alert-body">
                                            <button class="close" data-dismiss="alert">
                                                <span>×</span>
                                            </button>
                                            <i class="fas fa-check-circle"></i>
                                            <strong>Success!</strong> <?php echo $session->getFlashdata('success'); ?>
                                        </div>
                                    </div>
                                <?php } else if ($session->getFlashdata('fail')) { ?>
                                    <div class="alert alert-danger custom-alert alert-dismissible show fade">
                                        <div class="alert-body">
                                            <button class="close" data-dismiss="alert">
                                                <span>×</span>
                                            </button>
                                            <i class="fas fa-exclamation-circle"></i>
                                            <strong>Failed!</strong> <?php echo $session->getFlashdata('fail'); ?>
                                        </div>
                                    </div>
                                <?php } ?>
                                
                                <!-- Client-side Alerts Container -->
                                <div id="clientAlerts"></div>

                                <!-- Quick Actions -->
                                <div class="quick-actions">
                                    <div class="quick-action-btn" onclick="fillSampleData()">
                                        <i class="fas fa-magic"></i> Fill Sample Data
                                    </div>
                                    <div class="quick-action-btn" onclick="clearForm()">
                                        <i class="fas fa-broom"></i> Clear Form
                                    </div>
                                    <div class="quick-action-btn" onclick="validateForm()">
                                        <i class="fas fa-check-circle"></i> Validate Form
                                    </div>
                                    <div class="quick-action-btn" onclick="showFormStatus()">
                                        <i class="fas fa-info-circle"></i> Form Status
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header">
                                        <h4><i class="fas fa-user-plus"></i> Register New Customer and Vehicle</h4>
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
                                                <div class="step-label">Review & Submit</div>
                                            </div>
                                        </div>

                                        <form id="registrationForm" action="<?= base_url('new_vehicle') ?>" method="post" enctype="multipart/form-data">
                                            <!-- Step 1: Customer Information -->
                                            <div class="form-step-content" id="step1-content">
                                                <h5 class="text-primary mb-4"><i class="fas fa-user-circle"></i> Customer Information</h5>
                                                <div class="form-row">
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">
                                                            First Name <span class="required-star">*</span>
                                                        </label>
                                                        <input type="text" class="form-control" name="customer_first_name" 
                                                               value="<?= old('customer_first_name') ?>" 
                                                               placeholder="Enter first name" required
                                                               oninput="validateField(this)">
                                                        <div class="invalid-feedback">Please enter a valid first name</div>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">
                                                            Middle Name <span class="required-star">*</span>
                                                        </label>
                                                        <input type="text" class="form-control" name="customer_middle_name" 
                                                               value="<?= old('customer_middle_name') ?>" 
                                                               placeholder="Enter middle name" required
                                                               oninput="validateField(this)">
                                                        <div class="invalid-feedback">Please enter a valid middle name</div>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">
                                                            Last Name <span class="required-star">*</span>
                                                        </label>
                                                        <input type="text" class="form-control" name="customer_last_name" 
                                                               value="<?= old('customer_last_name') ?>" 
                                                               placeholder="Enter last name" required
                                                               oninput="validateField(this)">
                                                        <div class="invalid-feedback">Please enter a valid last name</div>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-row">
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">
                                                            Gender <span class="required-star">*</span>
                                                        </label>
                                                        <select class="form-control" name="customer_gender" required onchange="validateField(this)">
                                                            <option value="">Select Gender</option>   
                                                            <option value="Male" <?= old('customer_gender') == 'Male' ? 'selected' : '' ?>>Male</option>
                                                            <option value="Female" <?= old('customer_gender') == 'Female' ? 'selected' : '' ?>>Female</option>
                                                        </select>
                                                        <div class="invalid-feedback">Please select gender</div>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">
                                                            Phone Number <span class="required-star">*</span>
                                                        </label>
                                                        <input type="text" class="form-control" name="customer_phone" 
                                                               value="<?= old('customer_phone') ?>" 
                                                               placeholder="Enter phone number" required
                                                               oninput="validatePhone(this)">
                                                        <div class="invalid-feedback">Please enter a valid phone number</div>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">
                                                            Driving License Expiry <span class="required-star">*</span>
                                                        </label>
                                                        <input type="date" class="form-control" name="customer_driving_expired_date" 
                                                               value="<?= old('customer_driving_expired_date') ?>" 
                                                               min="<?= date('Y-m-d') ?>" required
                                                               onchange="validateDate(this)">
                                                        <div class="invalid-feedback">Please select a valid future date</div>
                                                    </div>
                                                </div>
                                                
                                                <div class="wizard-navigation">
                                                    <button type="button" class="btn btn-secondary" onclick="goToStep(2)">
                                                        Next <i class="fas fa-arrow-right"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Step 2: Vehicle Information -->
                                            <div class="form-step-content" id="step2-content" style="display: none;">
                                                <h5 class="text-primary mb-4"><i class="fas fa-car"></i> Vehicle Information</h5>
                                                <div class="form-row">
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">
                                                            VIN <span class="required-star">*</span>
                                                        </label>
                                                        <input type="text" class="form-control" name="vehicle_vin" 
                                                               value="<?= old('vehicle_vin') ?>" 
                                                               placeholder="Vehicle Identification Number" required
                                                               oninput="validateVIN(this)">
                                                        <div class="invalid-feedback">Please enter a valid VIN (17 characters)</div>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">
                                                            Manufactured Year <span class="required-star">*</span>
                                                        </label>
                                                        <input type="number" class="form-control" name="vehicle_manufactured_year" 
                                                               value="<?= old('vehicle_manufactured_year') ?>" 
                                                               min="2000" max="<?= date('Y') + 1 ?>" step="1" 
                                                               placeholder="e.g., 2023" required
                                                               oninput="validateYear(this)">
                                                        <div class="invalid-feedback">Please enter a valid year (2000-<?= date('Y') + 1 ?>)</div>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">
                                                            Vehicle Brand <span class="required-star">*</span>
                                                        </label>
                                                        <select class="form-control" name="vehicle_brand_id" required onchange="validateField(this)">
                                                            <option value="">Select Vehicle Brand</option>   
                                                            <?php if(!empty($brands)): ?>
                                                                <?php foreach($brands as $brand): ?>
                                                                    <option value="<?= $brand->setting_vehicle_brand_id ?>" 
                                                                            <?= old('vehicle_brand_id') == $brand->setting_vehicle_brand_id ? 'selected' : '' ?>>
                                                                        <?= $brand->setting_vehicle_brand_name ?>
                                                                    </option>   
                                                                <?php endforeach; ?>
                                                            <?php endif; ?>
                                                        </select>
                                                        <div class="invalid-feedback">Please select a vehicle brand</div>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-row">
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">
                                                            Engine No <span class="required-star">*</span>
                                                        </label>
                                                        <input type="text" class="form-control" name="vehicle_engine_no" 
                                                               value="<?= old('vehicle_engine_no') ?>" 
                                                               placeholder="Engine number" required
                                                               oninput="validateField(this)">
                                                        <div class="invalid-feedback">Please enter engine number</div>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">
                                                            Plate No <span class="required-star">*</span>
                                                        </label>
                                                        <input type="text" class="form-control" name="vehicle_plate_no" 
                                                               value="<?= old('vehicle_plate_no') ?>" 
                                                               placeholder="License plate number" required
                                                               oninput="validateField(this)">
                                                        <div class="invalid-feedback">Please enter plate number</div>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">
                                                            Third Party Expiry <span class="required-star">*</span>
                                                        </label>
                                                        <input type="date" class="form-control" name="vehicle_third_party_expred_date" 
                                                               value="<?= old('vehicle_third_party_expred_date') ?>" 
                                                               min="<?= date('Y-m-d') ?>" required
                                                               onchange="validateDate(this)">
                                                        <div class="invalid-feedback">Please select a valid future date</div>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-row">
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">
                                                            Insurance Expiry <span class="required-star">*</span>
                                                        </label>
                                                        <input type="date" class="form-control" name="vehicle_insurance_expred_date" 
                                                               value="<?= old('vehicle_insurance_expred_date') ?>" 
                                                               min="<?= date('Y-m-d') ?>" required
                                                               onchange="validateDate(this)">
                                                        <div class="invalid-feedback">Please select a valid future date</div>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="form-label">
                                                            BOLO Expiry <span class="required-star">*</span>
                                                        </label>
                                                        <input type="date" class="form-control" name="vehicle_bolo_expired_date" 
                                                               value="<?= old('vehicle_bolo_expired_date') ?>" 
                                                               min="<?= date('Y-m-d') ?>" required
                                                               onchange="validateDate(this)">
                                                        <div class="invalid-feedback">Please select a valid future date</div>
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

                                            <!-- Step 3: Review & Submit -->
                                            <div class="form-step-content" id="step3-content" style="display: none;">
                                                <h5 class="text-primary mb-4"><i class="fas fa-clipboard-check"></i> Review & Submit</h5>
                                                
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="card mb-4">
                                                            <div class="card-header bg-light">
                                                                <h6><i class="fas fa-user"></i> Customer Details</h6>
                                                            </div>
                                                            <div class="card-body">
                                                                <div id="review-customer"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="card mb-4">
                                                            <div class="card-header bg-light">
                                                                <h6><i class="fas fa-car"></i> Vehicle Details</h6>
                                                            </div>
                                                            <div class="card-body">
                                                                <div id="review-vehicle"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="alert alert-info custom-alert">
                                                    <i class="fas fa-info-circle"></i>
                                                    <strong>Important:</strong> Please review all information before submitting. Once submitted, the customer and vehicle will be registered in the system.
                                                </div>
                                                
                                                <div class="wizard-navigation">
                                                    <button type="button" class="btn btn-secondary" onclick="goToStep(2)">
                                                        <i class="fas fa-arrow-left"></i> Previous
                                                    </button>
                                                    <button type="submit" class="btn btn-success btn-lg" id="submitBtn">
                                                        <i class="fas fa-paper-plane"></i> Submit Registration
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
        
        // Alert System Functions
        function showAlert(message, type = 'info', duration = 5000) {
            const alertTypes = {
                'success': { class: 'alert-success', icon: 'fa-check-circle' },
                'error': { class: 'alert-danger', icon: 'fa-exclamation-circle' },
                'warning': { class: 'alert-warning', icon: 'fa-exclamation-triangle' },
                'info': { class: 'alert-info', icon: 'fa-info-circle' }
            };
            
            const alertConfig = alertTypes[type] || alertTypes.info;
            
            const alertHtml = `
                <div class="alert ${alertConfig.class} custom-alert alert-dismissible show fade success-pulse">
                    <div class="alert-body">
                        <button class="close" data-dismiss="alert">
                            <span>×</span>
                        </button>
                        <i class="fas ${alertConfig.icon}"></i>
                        <strong>${type.charAt(0).toUpperCase() + type.slice(1)}!</strong> ${message}
                    </div>
                </div>
            `;
            
            const alertsContainer = document.getElementById('clientAlerts');
            alertsContainer.innerHTML = alertHtml + alertsContainer.innerHTML;
            
            // Auto remove after duration
            if (duration > 0) {
                setTimeout(() => {
                    const alert = alertsContainer.querySelector('.alert');
                    if (alert) {
                        alert.remove();
                    }
                }, duration);
            }
        }
        
        function showSuccess(message, duration = 5000) {
            showAlert(message, 'success', duration);
        }
        
        function showError(message, duration = 5000) {
            showAlert(message, 'error', duration);
        }
        
        function showWarning(message, duration = 5000) {
            showAlert(message, 'warning', duration);
        }
        
        function showInfo(message, duration = 5000) {
            showAlert(message, 'info', duration);
        }
        
        // Form Navigation Functions
        function goToStep(step) {
            // Validate current step before proceeding
            if (step > currentStep && !validateStep(currentStep)) {
                showError('Please fix the validation errors before proceeding.');
                highlightInvalidFields(currentStep);
                return;
            }
            
            // Hide all steps
            document.querySelectorAll('.form-step-content').forEach(el => {
                el.style.display = 'none';
            });
            
            // Remove active class from all steps
            document.querySelectorAll('.form-step').forEach(el => {
                el.classList.remove('step-active');
            });
            
            // Show target step and mark as active
            document.getElementById(`step${step}-content`).style.display = 'block';
            document.getElementById(`step${step}`).classList.add('step-active');
            
            // Mark previous steps as completed
            for (let i = 1; i < step; i++) {
                document.getElementById(`step${i}`).classList.add('step-completed');
            }
            
            currentStep = step;
            
            // Show success message when moving to next step
            if (step > 1) {
                showSuccess(`Successfully completed step ${step - 1}! Moving to step ${step}.`, 3000);
            }
            
            // Update review section if we're on step 3
            if (step === 3) {
                updateReviewSection();
                showInfo('Please review all information before submitting.', 4000);
            }
        }
        
        function validateStep(step) {
            let isValid = true;
            const stepContent = document.getElementById(`step${step}-content`);
            
            // Get all required fields in current step
            const requiredFields = stepContent.querySelectorAll('[required]');
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                    field.classList.add('is-valid');
                }
            });
            
            return isValid;
        }
        
        function highlightInvalidFields(step) {
            const stepContent = document.getElementById(`step${step}-content`);
            const invalidFields = stepContent.querySelectorAll('.is-invalid');
            
            if (invalidFields.length > 0) {
                showWarning(`Found ${invalidFields.length} validation error(s). Please check the highlighted fields.`);
                
                // Scroll to first invalid field
                invalidFields[0].scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'center' 
                });
            }
        }
        
        // Field Validation Functions
        function validateField(field) {
            if (field.value.trim()) {
                field.classList.remove('is-invalid');
                field.classList.add('is-valid');
                showSuccess(`${field.name.replace(/_/g, ' ')} looks good!`, 2000);
            } else {
                field.classList.remove('is-valid');
                field.classList.add('is-invalid');
            }
        }
        
        function validatePhone(field) {
            const phoneRegex = /^[0-9+\-\s()]{10,}$/;
            if (phoneRegex.test(field.value)) {
                field.classList.remove('is-invalid');
                field.classList.add('is-valid');
                showSuccess('Phone number format is valid!', 2000);
            } else {
                field.classList.remove('is-valid');
                field.classList.add('is-invalid');
                showError('Please enter a valid phone number.', 3000);
            }
        }
        
        function validateDate(field) {
            const selectedDate = new Date(field.value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            if (selectedDate >= today) {
                field.classList.remove('is-invalid');
                field.classList.add('is-valid');
                showSuccess('Date is valid!', 2000);
            } else {
                field.classList.remove('is-valid');
                field.classList.add('is-invalid');
                showError('Please select a future date.', 3000);
            }
        }
        
        function validateYear(field) {
            const currentYear = new Date().getFullYear();
            const year = parseInt(field.value);
            
            if (year >= 2000 && year <= currentYear + 1) {
                field.classList.remove('is-invalid');
                field.classList.add('is-valid');
                showSuccess('Manufactured year is valid!', 2000);
            } else {
                field.classList.remove('is-valid');
                field.classList.add('is-invalid');
                showError(`Please enter a year between 2000 and ${currentYear + 1}.`, 3000);
            }
        }
        
        function validateVIN(field) {
            if (field.value.length >= 10) { // Basic VIN validation
                field.classList.remove('is-invalid');
                field.classList.add('is-valid');
                showSuccess('VIN format is valid!', 2000);
            } else {
                field.classList.remove('is-valid');
                field.classList.add('is-invalid');
                showError('VIN should be at least 10 characters long.', 3000);
            }
        }
        
        // Review Section Functions
        function updateReviewSection() {
            // Customer review
            const customerReview = document.getElementById('review-customer');
            customerReview.innerHTML = `
                <p><strong>Name:</strong> ${document.querySelector('[name="customer_first_name"]').value} ${document.querySelector('[name="customer_middle_name"]').value} ${document.querySelector('[name="customer_last_name"]').value}</p>
                <p><strong>Gender:</strong> ${document.querySelector('[name="customer_gender"]').value}</p>
                <p><strong>Phone:</strong> ${document.querySelector('[name="customer_phone"]').value}</p>
                <p><strong>License Expiry:</strong> ${formatDate(document.querySelector('[name="customer_driving_expired_date"]').value)}</p>
            `;
            
            // Vehicle review
            const vehicleReview = document.getElementById('review-vehicle');
            const brandSelect = document.querySelector('[name="vehicle_brand_id"]');
            const brandName = brandSelect.options[brandSelect.selectedIndex].text;
            
            vehicleReview.innerHTML = `
                <p><strong>VIN:</strong> ${document.querySelector('[name="vehicle_vin"]').value}</p>
                <p><strong>Brand:</strong> ${brandName}</p>
                <p><strong>Year:</strong> ${document.querySelector('[name="vehicle_manufactured_year"]').value}</p>
                <p><strong>Engine No:</strong> ${document.querySelector('[name="vehicle_engine_no"]').value}</p>
                <p><strong>Plate No:</strong> ${document.querySelector('[name="vehicle_plate_no"]').value}</p>
                <p><strong>Third Party Expiry:</strong> ${formatDate(document.querySelector('[name="vehicle_third_party_expred_date"]').value)}</p>
                <p><strong>Insurance Expiry:</strong> ${formatDate(document.querySelector('[name="vehicle_insurance_expred_date"]').value)}</p>
                <p><strong>BOLO Expiry:</strong> ${formatDate(document.querySelector('[name="vehicle_bolo_expired_date"]').value)}</p>
            `;
        }
        
        function formatDate(dateString) {
            if (!dateString) return 'N/A';
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
        }
        
        // Quick Actions Functions
        function fillSampleData() {
            // Customer sample data
            document.querySelector('[name="customer_first_name"]').value = 'John';
            document.querySelector('[name="customer_middle_name"]').value = 'Michael';
            document.querySelector('[name="customer_last_name"]').value = 'Doe';
            document.querySelector('[name="customer_gender"]').value = 'Male';
            document.querySelector('[name="customer_phone"]').value = '+251911223344';
            
            const futureDate = new Date();
            futureDate.setFullYear(futureDate.getFullYear() + 2);
            document.querySelector('[name="customer_driving_expired_date"]').value = futureDate.toISOString().split('T')[0];
            
            // Vehicle sample data
            document.querySelector('[name="vehicle_vin"]').value = '1HGCM82633A123456';
            document.querySelector('[name="vehicle_manufactured_year"]').value = '2023';
            if (document.querySelector('[name="vehicle_brand_id"]').options.length > 1) {
                document.querySelector('[name="vehicle_brand_id"]').value = document.querySelector('[name="vehicle_brand_id"]').options[1].value;
            }
            document.querySelector('[name="vehicle_engine_no"]').value = 'ENG2023XYZ789';
            document.querySelector('[name="vehicle_plate_no"]').value = 'AA123BB';
            
            document.querySelector('[name="vehicle_third_party_expred_date"]').value = futureDate.toISOString().split('T')[0];
            document.querySelector('[name="vehicle_insurance_expred_date"]').value = futureDate.toISOString().split('T')[0];
            document.querySelector('[name="vehicle_bolo_expired_date"]').value = futureDate.toISOString().split('T')[0];
            
            // Validate all fields
            document.querySelectorAll('input, select').forEach(field => {
                if (field.value) validateField(field);
            });
            
            showSuccess('Sample data filled successfully! You can now review and submit the form.', 4000);
        }
        
        function clearForm() {
            Swal.fire({
                title: 'Clear Form?',
                text: 'This will reset all form data. This action cannot be undone!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, clear it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('registrationForm').reset();
                    document.querySelectorAll('.is-valid, .is-invalid').forEach(el => {
                        el.classList.remove('is-valid', 'is-invalid');
                    });
                    goToStep(1);
                    showInfo('Form cleared successfully!', 3000);
                }
            });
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
                showSuccess('All form fields are valid! You can proceed to submit the form.', 4000);
            } else {
                showError(`Found ${errorCount} validation error(s). Please fix the highlighted fields before submitting.`, 5000);
                highlightInvalidFields(currentStep);
            }
            
            return isValid;
        }
        
        function showFormStatus() {
            let filledFields = 0;
            let totalFields = 0;
            
            document.querySelectorAll('input, select').forEach(field => {
                if (field.name) {
                    totalFields++;
                    if (field.value.trim()) {
                        filledFields++;
                    }
                }
            });
            
            const progress = Math.round((filledFields / totalFields) * 100);
            
            Swal.fire({
                title: 'Form Status',
                html: `
                    <div class="progress mb-3" style="height: 20px;">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: ${progress}%" aria-valuenow="${progress}" 
                             aria-valuemin="0" aria-valuemax="100">
                            ${progress}%
                        </div>
                    </div>
                    <p><strong>Completion:</strong> ${progress}%</p>
                    <p><strong>Filled Fields:</strong> ${filledFields} out of ${totalFields}</p>
                    <p><strong>Current Step:</strong> ${currentStep} of 3</p>
                `,
                icon: 'info',
                confirmButtonText: 'Continue'
            });
        }
        
        // Form submission handler
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            if (!validateForm()) {
                e.preventDefault();
                showError('Please fix the validation errors before submitting.', 5000);
                return;
            }
            
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.classList.add('btn-loading');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
            
            // Show submission confirmation
            Swal.fire({
                title: 'Submit Registration?',
                text: 'Please confirm that all information is correct before submitting.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, submit it!',
                cancelButtonText: 'Review again'
            }).then((result) => {
                if (!result.isConfirmed) {
                    e.preventDefault();
                    submitBtn.classList.remove('btn-loading');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Submit Registration';
                    showInfo('Submission cancelled. Please review the form again.', 3000);
                } else {
                    showSuccess('Form submitted successfully! Processing registration...', 3000);
                    // Form will submit normally
                }
            });
        });
        
        // Initialize form
        document.addEventListener('DOMContentLoaded', function() {
            // Set minimum dates to today
            const today = new Date().toISOString().split('T')[0];
            document.querySelectorAll('input[type="date"]').forEach(input => {
                input.min = today;
            });
            
            // Show welcome message
            setTimeout(() => {
                showInfo('Welcome to Customer & Vehicle Registration! Use the quick actions to get started.', 5000);
            }, 1000);
        });
    </script>

<?= $this->endSection() ?>
   