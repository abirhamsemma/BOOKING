<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - Payroll<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Payroll <?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Payroll</a></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

                    <div class="row">
                        <div class="col-12">
                            <!-- Flash Messages -->
                            <?php if (session()->getFlashdata('success')): ?>
                                <div class="alert alert-success alert-dismissible show fade">
                                    <div class="alert-body">
                                        <button class="close" data-dismiss="alert">
                                            <span>×</span>
                                        </button>
                                        <b>Success</b>, <?= esc(session()->getFlashdata('success')) ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (session()->getFlashdata('fail')): ?>
                                <div class="alert alert-danger alert-dismissible show fade">
                                    <div class="alert-body">
                                        <button class="close" data-dismiss="alert">
                                            <span>×</span>
                                        </button>
                                        <b>Failed</b>, <?= esc(session()->getFlashdata('fail')) ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Month/Year Selection -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="card-title">Select Payroll Period</h5>
                                </div>
                                <div class="card-body">
                                    <form method="get" action="<?= site_url('admin/employee/payroll') ?>" class="row g-3">
                                        <div class="col-md-4">
                                            <label for="month" class="form-label">Month</label>
                                            <select name="month" id="month" class="form-control" required>
                                                <option value="">Select Month</option>
                                                <option value="01" <?= ($selected_month ?? '') == '01' ? 'selected' : '' ?>>January</option>
                                                <option value="02" <?= ($selected_month ?? '') == '02' ? 'selected' : '' ?>>February</option>
                                                <option value="03" <?= ($selected_month ?? '') == '03' ? 'selected' : '' ?>>March</option>
                                                <option value="04" <?= ($selected_month ?? '') == '04' ? 'selected' : '' ?>>April</option>
                                                <option value="05" <?= ($selected_month ?? '') == '05' ? 'selected' : '' ?>>May</option>
                                                <option value="06" <?= ($selected_month ?? '') == '06' ? 'selected' : '' ?>>June</option>
                                                <option value="07" <?= ($selected_month ?? '') == '07' ? 'selected' : '' ?>>July</option>
                                                <option value="08" <?= ($selected_month ?? '') == '08' ? 'selected' : '' ?>>August</option>
                                                <option value="09" <?= ($selected_month ?? '') == '09' ? 'selected' : '' ?>>September</option>
                                                <option value="10" <?= ($selected_month ?? '') == '10' ? 'selected' : '' ?>>October</option>
                                                <option value="11" <?= ($selected_month ?? '') == '11' ? 'selected' : '' ?>>November</option>
                                                <option value="12" <?= ($selected_month ?? '') == '12' ? 'selected' : '' ?>>December</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="year" class="form-label">Year</label>
                                            <select name="year" id="year" class="form-control" required>
                                                <option value="">Select Year</option>
                                                <?php for($i = date('Y'); $i >= 2020; $i--): ?>
                                                    <option value="<?= $i ?>" <?= ($selected_year ?? '') == $i ? 'selected' : '' ?>>
                                                        <?= $i ?>
                                                    </option>
                                                <?php endfor; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">&nbsp;</label>
                                            <div>
                                                <button type="submit" class="btn btn-primary">Generate Payroll</button>
                                                <a href="<?= site_url('admin/employee/payroll') ?>" class="btn btn-secondary">Current Month</a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <h4>Payroll Management - <?= $current_month ?? date('F Y') ?></h4>
                                    <div class="card-header-action">
                                        <button class="btn btn-primary" onclick="window.print()">
                                            <i class="fas fa-print"></i> Print Payroll
                                        </button>
                                        <button class="btn btn-success" id="exportPayroll">
                                            <i class="fas fa-file-excel"></i> Export Excel
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <!-- Payroll Summary -->
                                    <div class="row mb-4">
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                            <div class="card card-statistic-1">
                                                <div class="card-icon bg-primary">
                                                    <i class="fas fa-users"></i>
                                                </div>
                                                <div class="card-wrap">
                                                    <div class="card-header">
                                                        <h4>Total Employees</h4>
                                                    </div>
                                                    <div class="card-body">
                                                        <?= $total_employees ?? 0 ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                            <div class="card card-statistic-1">
                                                <div class="card-icon bg-success">
                                                    <i class="fas fa-money-bill-wave"></i>
                                                </div>
                                                <div class="card-wrap">
                                                    <div class="card-header">
                                                        <h4>Total Salary</h4>
                                                    </div>
                                                    <div class="card-body">
                                                        ETB <?= number_format($total_net_salary ?? 0, 2) ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                            <div class="card card-statistic-1">
                                                <div class="card-icon bg-warning">
                                                    <i class="fas fa-calendar-check"></i>
                                                </div>
                                                <div class="card-wrap">
                                                    <div class="card-header">
                                                        <h4>Present Days</h4>
                                                    </div>
                                                    <div class="card-body">
                                                        <?= number_format($total_present_days ?? 0, 1) ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                            <div class="card card-statistic-1">
                                                <div class="card-icon bg-info">
                                                    <i class="fas fa-calculator"></i>
                                                </div>
                                                <div class="card-wrap">
                                                    <div class="card-header">
                                                        <h4>Basic Salary</h4>
                                                    </div>
                                                    <div class="card-body">
                                                        ETB <?= number_format($total_basic_salary ?? 0, 2) ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-striped" id="payroll-table">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Employee Name</th>
                                                    <th>Branch</th>
                                                    <th>Role</th>
                                                    <th>Present Days</th>
                                                    <th>Basic Salary</th>
                                                    <th>Calculated Salary</th>
                                                    <th>Deductions</th>
                                                    <th>Allowances</th>
                                                    <th>Net Salary</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (!empty($payroll_data) && is_array($payroll_data)): ?>
                                                    <?php $count = 1; ?>
                                                    <?php foreach ($payroll_data as $payroll): ?>
                                                        <tr>
                                                            <td><?= $count++ ?></td>
                                                            <td>
                                                                <?= esc(ucwords($payroll['employee']['employee_first_name'] . ' ' . 
                                                                    ($payroll['employee']['employee_middle_name'] ? $payroll['employee']['employee_middle_name'] . ' ' : '') . 
                                                                    $payroll['employee']['employee_last_name'])) ?>
                                                            </td>
                                                            <td><?= esc($payroll['employee']['branch_name'] ?? 'N/A') ?></td>
                                                            <td><?= esc($payroll['employee']['role_name'] ?? 'N/A') ?></td>
                                                            <td>
                                                                <span class="badge badge-info"><?= number_format($payroll['present_days'] ?? 0, 1) ?> days</span>
                                                            </td>
                                                            <td>ETB <?= number_format($payroll['basic_salary'] ?? 0, 2) ?></td>
                                                            <td>ETB <?= number_format($payroll['calculated_salary'] ?? 0, 2) ?></td>
                                                            <td>ETB <?= number_format($payroll['deductions'] ?? 0, 2) ?></td>
                                                            <td>ETB <?= number_format($payroll['allowances'] ?? 0, 2) ?></td>
                                                            <td>
                                                                <strong>ETB <?= number_format($payroll['net_salary'] ?? 0, 2) ?></strong>
                                                            </td>
                                                            <td>
                                                                <?php if (($payroll['net_salary'] ?? 0) > 0): ?>
                                                                    <span class="badge badge-success">Payable</span>
                                                                <?php else: ?>
                                                                    <span class="badge badge-warning">No Salary</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <button class="btn btn-icon btn-info view-details"
                                                                    data-toggle="modal" 
                                                                    data-target="#viewDetailsModal"
                                                                    data-employee-id="<?= $payroll['employee']['employee_id'] ?>"
                                                                    data-employee-name="<?= $payroll['employee']['employee_first_name'] . ' ' . $payroll['employee']['employee_last_name'] ?>"
                                                                    data-branch="<?= $payroll['employee']['branch_name'] ?? 'N/A' ?>"
                                                                    data-role="<?= $payroll['employee']['role_name'] ?? 'N/A' ?>"
                                                                    data-present-days="<?= $payroll['present_days'] ?? 0 ?>"
                                                                    data-basic-salary="<?= $payroll['basic_salary'] ?? 0 ?>"
                                                                    data-calculated-salary="<?= $payroll['calculated_salary'] ?? 0 ?>"
                                                                    data-deductions="<?= $payroll['deductions'] ?? 0 ?>"
                                                                    data-allowances="<?= $payroll['allowances'] ?? 0 ?>"
                                                                    data-net-salary="<?= $payroll['net_salary'] ?? 0 ?>">
                                                                    <i class="fas fa-eye"></i>
                                                                </button>
                                                                <button class="btn btn-icon btn-success process-payment"
                                                                    data-toggle="modal" 
                                                                    data-target="#processPaymentModal"
                                                                    data-employee-id="<?= $payroll['employee']['employee_id'] ?>"
                                                                    data-employee-name="<?= $payroll['employee']['employee_first_name'] . ' ' . $payroll['employee']['employee_last_name'] ?>"
                                                                    data-salary-amount="<?= $payroll['net_salary'] ?? 0 ?>">
                                                                    <i class="fas fa-money-bill-wave"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="12" class="text-center">No payroll data available for the selected period</td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
              

    <!-- View Details Modal -->
    <div class="modal fade" id="viewDetailsModal" tabindex="-1" role="dialog" aria-labelledby="viewDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewDetailsModalLabel">Payroll Details - <span id="detailEmployeeName"></span></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Employee Information</h6>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Employee ID:</th>
                                    <td id="detailEmployeeId"></td>
                                </tr>
                                <tr>
                                    <th>Name:</th>
                                    <td id="detailEmployeeFullName"></td>
                                </tr>
                                <tr>
                                    <th>Branch:</th>
                                    <td id="detailBranch"></td>
                                </tr>
                                <tr>
                                    <th>Role:</th>
                                    <td id="detailRole"></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6>Salary Breakdown</h6>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Present Days:</th>
                                    <td id="detailPresentDays"></td>
                                </tr>
                                <tr>
                                    <th>Basic Salary:</th>
                                    <td id="detailBasicSalary"></td>
                                </tr>
                                <tr>
                                    <th>Calculated Salary:</th>
                                    <td id="detailCalculatedSalary"></td>
                                </tr>
                                <tr>
                                    <th>Allowances:</th>
                                    <td id="detailAllowances"></td>
                                </tr>
                                <tr>
                                    <th>Deductions:</th>
                                    <td id="detailDeductions"></td>
                                </tr>
                                <tr class="table-success">
                                    <th><strong>Net Salary:</strong></th>
                                    <td><strong id="detailNetSalary"></strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6>Attendance Summary</h6>
                            <div id="attendanceDetails">
                                <!-- Attendance details will be loaded here via AJAX -->
                                <p class="text-muted">Attendance records for the selected period.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="printDetails()">Print Details</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Process Payment Modal -->
    <div class="modal fade" id="processPaymentModal" tabindex="-1" role="dialog" aria-labelledby="processPaymentModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="processPaymentModalLabel">Process Payment</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="paymentForm" method="post" action="<?= site_url('admin/employee/process-payment') ?>">
                    <?= csrf_field() ?>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="paymentEmployeeName">Employee Name</label>
                            <input type="text" class="form-control" id="paymentEmployeeName" readonly>
                            <input type="hidden" name="employee_id" id="paymentEmployeeId">
                        </div>
                        <div class="form-group">
                            <label for="paymentAmount">Amount to Pay</label>
                            <input type="text" class="form-control" id="paymentAmount" name="amount" readonly>
                        </div>
                        <div class="form-group">
                            <label for="paymentMethod">Payment Method</label>
                            <select class="form-control" id="paymentMethod" name="payment_method" required>
                                <option value="">Select Payment Method</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="cash">Cash</option>
                                <option value="check">Check</option>
                                <option value="mobile_money">Mobile Money</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="paymentDate">Payment Date</label>
                            <input type="date" class="form-control" id="paymentDate" name="payment_date" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="paymentNotes">Notes (Optional)</label>
                            <textarea class="form-control" id="paymentNotes" name="notes" rows="3" placeholder="Any additional notes..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Process Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    
  <script>
    $(document).ready(function() {
        $('#payroll-table').DataTable({
            "paging": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "order": [[0, 'asc']]
        });

        // View Details Modal
        $('#viewDetailsModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var modal = $(this);
            
            // Set modal data
            var employeeName = button.data('employee-name');
            modal.find('#detailEmployeeName').text(employeeName);
            modal.find('#detailEmployeeId').text(button.data('employee-id'));
            modal.find('#detailEmployeeFullName').text(employeeName);
            modal.find('#detailBranch').text(button.data('branch'));
            modal.find('#detailRole').text(button.data('role'));
            modal.find('#detailPresentDays').text(button.data('present-days') + ' days');
            modal.find('#detailBasicSalary').text('ETB ' + formatCurrency(button.data('basic-salary')));
            modal.find('#detailCalculatedSalary').text('ETB ' + formatCurrency(button.data('calculated-salary')));
            modal.find('#detailDeductions').text('ETB ' + formatCurrency(button.data('deductions')));
            modal.find('#detailAllowances').text('ETB ' + formatCurrency(button.data('allowances')));
            modal.find('#detailNetSalary').text('ETB ' + formatCurrency(button.data('net-salary')));
            
            // Show loading state
            $('#attendanceDetails').html(`
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2">Loading attendance details...</p>
                </div>
            `);
            
            // Load attendance details via AJAX
            loadAttendanceDetails(button.data('employee-id'));
        });

        // Process Payment Modal
        $('#processPaymentModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var modal = $(this);
            
            // Set modal data
            modal.find('#paymentEmployeeName').val(button.data('employee-name'));
            modal.find('#paymentEmployeeId').val(button.data('employee-id'));
            
            var salaryAmount = parseFloat(button.data('salary-amount'));
            modal.find('#paymentAmount').val('ETB ' + formatCurrency(salaryAmount));
            
            // Store the actual amount for form submission
            modal.find('#paymentAmount').data('actual-amount', salaryAmount);
            
            // Reset form
            $('#paymentForm')[0].reset();
            $('#paymentDate').val(new Date().toISOString().split('T')[0]);
        });

        // Payment Form Submission
        $('#paymentForm').on('submit', function(e) {
            e.preventDefault();
            
            var form = $(this);
            var submitBtn = form.find('button[type="submit"]');
            var modal = $('#processPaymentModal');
            
            // Get the actual amount from data attribute
            var actualAmount = $('#paymentAmount').data('actual-amount');
            
            // Prepare form data
            var formData = new FormData();
            formData.append('employee_id', $('#paymentEmployeeId').val());
            formData.append('amount', actualAmount);
            formData.append('payment_method', $('#paymentMethod').val());
            formData.append('payment_date', $('#paymentDate').val());
            formData.append('notes', $('#paymentNotes').val());
            formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
            
            submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');
            
            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        showAlert('success', response.message + (response.reference ? ' Reference: ' + response.reference : ''));
                        modal.modal('hide');
                        
                        // Update the button state in the table
                        var employeeId = $('#paymentEmployeeId').val();
                        var row = $('button[data-employee-id="' + employeeId + '"].process-payment').closest('tr');
                        row.find('.process-payment').prop('disabled', true).html('<i class="fas fa-check"></i>').removeClass('btn-success').addClass('btn-secondary');
                        row.find('.badge-success').text('Paid').removeClass('badge-success').addClass('badge-info');
                        
                    } else {
                        showAlert('error', response.message || 'Payment processing failed!');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Payment error:', error);
                    showAlert('error', 'An error occurred while processing payment! Please try again.');
                },
                complete: function() {
                    submitBtn.prop('disabled', false).html('Process Payment');
                }
            });
        });

        // Export to Excel
        $('#exportPayroll').on('click', function() {
            // Simple table export (you can enhance this with a library like SheetJS)
            exportToExcel();
        });

        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
    });

    function loadAttendanceDetails(employeeId) {
        $.ajax({
            url: '<?= site_url('admin/employee/get-attendance-details') ?>',
            type: 'GET',
            data: {
                employee_id: employeeId,
                month: '<?= $selected_month ?? date('m') ?>',
                year: '<?= $selected_year ?? date('Y') ?>'
            },
            success: function(response) {
                $('#attendanceDetails').html(response);
            },
            error: function(xhr, status, error) {
                $('#attendanceDetails').html(`
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i> 
                        Failed to load attendance details. Please try again.
                    </div>
                `);
                console.error('Attendance details error:', error);
            }
        });
    }

    function formatCurrency(amount) {
        return parseFloat(amount).toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function printDetails() {
        var printContent = document.querySelector('#viewDetailsModal .modal-content').innerHTML;
        var originalContent = document.body.innerHTML;
        
        // Create a print-friendly version
        var printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Payroll Details - Print</title>
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap.min.css">
                <style>
                    @media print {
                        .btn { display: none; }
                        .modal-footer { display: none; }
                    }
                    body { padding: 20px; }
                    .table { font-size: 14px; }
                </style>
            </head>
            <body>
                ${printContent}
            </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.print();
    }

    function exportToExcel() {
        // Simple CSV export
        var csv = [];
        var rows = document.querySelectorAll('#payroll-table tr');
        
        for (var i = 0; i < rows.length; i++) {
            var row = [], cols = rows[i].querySelectorAll('td, th');
            
            for (var j = 0; j < cols.length; j++) {
                // Remove action buttons from export
                if (j < cols.length - 1) { // Exclude last column (actions)
                    var text = cols[j].innerText.replace(/,/g, '');
                    row.push(text);
                }
            }
            
            csv.push(row.join(','));
        }

        // Download CSV file
        var csvFile = new Blob([csv.join('\n')], {type: 'text/csv'});
        var downloadLink = document.createElement('a');
        downloadLink.download = 'payroll-<?= $current_month ?? 'report' ?>.csv';
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.style.display = 'none';
        document.body.appendChild(downloadLink);
        downloadLink.click();
        document.body.removeChild(downloadLink);
        
        showAlert('success', 'Payroll data exported successfully!');
    }

    function showAlert(type, message) {
        var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        var icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';
        
        var alertHtml = `
            <div class="alert ${alertClass} alert-dismissible show fade">
                <div class="alert-body">
                    <button class="close" data-dismiss="alert">
                        <span>×</span>
                    </button>
                    <i class="fas ${icon}"></i> ${message}
                </div>
            </div>
        `;
        
        // Remove existing alerts
        $('.alert-dismissible').remove();
        
        // Add new alert
        $('.section .row .col-12').prepend(alertHtml);
        
        // Auto remove after 5 seconds
        setTimeout(function() {
            $('.alert-dismissible').fadeOut(300, function() {
                $(this).remove();
            });
        }, 5000);
    }
</script>

<?= $this->endSection() ?>