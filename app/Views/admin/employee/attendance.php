<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - Dashboard<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Dashboard Overview<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
        .digital-clock {
            width: 200px;
            height: 60px;
            color: #ffffff;
            border: 2px solid #999;
            border-radius: 4px;
            text-align: center;
            font: 50px/60px 'DIGITAL', Helvetica;
            background: linear-gradient(90deg, #000, #555);
        }
</style>
<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
            <!-- Main Content -->
            
                <section class="section">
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
                            
                            <div class="card">
                                <div class="card-header">
                                    <h4>Attendance - <?= date('d-m-Y') ?></h4>
                                    <div class="card-header-action">
                                        <div class="digital-clock">00:00:00</div>
                                        <!-- Add Report Button -->
                                        <button class="btn btn-icon btn-info" data-toggle="modal" data-target="#attendanceReportModal">
                                            <i class="fas fa-chart-bar"></i> View Reports
                                        </button>
                                        <!-- Quick Report Buttons -->
                                        <div class="btn-group ml-2">
                                            <button class="btn btn-outline-info btn-sm quick-report" data-type="daily">
                                                <i class="fas fa-calendar-day"></i> Daily
                                            </button>
                                            <button class="btn btn-outline-info btn-sm quick-report" data-type="monthly">
                                                <i class="fas fa-calendar-alt"></i> Monthly
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="table-1">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">#</th>
                                                    <th>Name</th>
                                                    <th>Phone</th>
                                                    <th>Role</th>
                                                    <th>Logged In Time</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (!empty($users) && is_array($users)): ?>
                                                    <?php $count = 1; ?>
                                                    <?php foreach ($users as $user): ?>
                                                        <tr>
                                                            <td><?= $count++ ?></td>
                                                            <td><?= esc(ucwords($user['user_first_name'] . ' ' . $user['user_middle_name'] . ' ' . $user['user_last_name'])) ?></td>
                                                            <td><?= esc($user['user_phone']) ?></td>
                                                            <td><?= esc($user['role_name'] ?? 'N/A') ?></td>
                                                            <td>
                                                                <!-- Morning Attendance -->
                                                                <?php if (!empty($user['attendance']) && is_array($user['attendance'])): ?>
                                                                    <?php foreach($user['attendance'] as $attendance): ?>
                                                                        <?php if (date('d-m-Y') == date('d-m-Y', strtotime($attendance['employer_attendance_date']))): ?>
                                                                            <i class="fas fa-sun"></i> 
                                                                            <?= date('d-m-Y h:i', strtotime($attendance['employer_attendance_morning_attendance_datetime'] ?? date('d-m-Y h:i'))) ?>
                                                                            <?php if ($attendance['employer_attendance_morning_attendance_status'] == '1'): ?>
                                                                                <div class="badge badge-success badge-shadow">Present</div>
                                                                            <?php elseif($attendance['employer_attendance_morning_attendance_status'] == '2'): ?>
                                                                                <div class="badge badge-danger badge-shadow">Absent</div>
                                                                            <?php elseif($attendance['employer_attendance_morning_attendance_status'] == '3'): ?>
                                                                                <div class="badge badge-info badge-shadow">Excused</div>
                                                                            <?php else: ?>
                                                                                <div class="badge badge-warning badge-shadow">Pending</div>
                                                                            <?php endif; ?>
                                                                            <?php break; ?>
                                                                        <?php endif; ?>
                                                                    <?php endforeach; ?>
                                                                <?php else: ?>
                                                                    <i class="fas fa-sun"></i> <?= date('d-m-Y, h:i') ?>
                                                                    <div class="badge badge-warning badge-shadow">Pending</div>
                                                                <?php endif; ?>
                                                                <br><hr />
                                                                <!-- Afternoon Attendance -->
                                                                <?php if (!empty($user['attendance']) && is_array($user['attendance'])): ?>
                                                                    <?php foreach($user['attendance'] as $attendance): ?>
                                                                        <?php if (date('d-m-Y') == date('d-m-Y', strtotime($attendance['employer_attendance_date']))): ?>
                                                                            <i class="fas fa-moon"></i> 
                                                                            <?= date('d-m-Y h:i', strtotime($attendance['employer_attendance_afternoon_attendance_datetime'] ?? date('d-m-Y h:i'))) ?>
                                                                            <?php if ($attendance['employer_attendance_afternoon_attendance_status'] == '1'): ?>
                                                                                <div class="badge badge-success badge-shadow">Present</div>
                                                                            <?php elseif($attendance['employer_attendance_afternoon_attendance_status'] == '2'): ?>
                                                                                <div class="badge badge-danger badge-shadow">Absent</div>
                                                                            <?php elseif($attendance['employer_attendance_afternoon_attendance_status'] == '3'): ?>
                                                                                <div class="badge badge-info badge-shadow">Excused</div>
                                                                            <?php else: ?>
                                                                                <div class="badge badge-warning badge-shadow">Pending</div>
                                                                            <?php endif; ?>
                                                                            <?php break; ?>
                                                                        <?php endif; ?>
                                                                    <?php endforeach; ?>
                                                                <?php else: ?>
                                                                    <i class="fas fa-moon"></i> <?= date('d-m-Y, h:i') ?>
                                                                    <div class="badge badge-warning badge-shadow">Pending</div>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <button class="btn btn-icon btn-warning morningAttendanceModal"
                                                                    data-toggle="tooltip" data-placement="bottom"
                                                                    title="Morning Attendance"
                                                                    data-idm="<?= $user['user_id'] ?>"
                                                                    data-namem="<?= esc(ucwords($user['user_first_name'].' '.$user['user_middle_name'])) ?>">
                                                                    <i class="fas fa-sun"></i> Morning
                                                                </button>

                                                                <button class="btn btn-icon btn-warning afternoonAttendanceModal"
                                                                    data-toggle="tooltip" data-placement="bottom"
                                                                    title="Afternoon Attendance"
                                                                    data-ida="<?= $user['user_id'] ?>"
                                                                    data-namea="<?= esc(ucwords($user['user_first_name'].' '.$user['user_middle_name'])) ?>">
                                                                    <i class="fas fa-moon"></i> Afternoon
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="6" class="text-center">No users found</td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Morning Attendance Modal -->
                <div class="modal fade" id="morningAttendanceModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= site_url('employee/attendance') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title"><b class="text-danger">Morning Attendance</b> - <b id="userMorningName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <input type="hidden" id="userMorningId" name="attendance_user_id">
                                        <select class="form-control" name="attendance_type_id" required>
                                            <option value="1">Present</option>
                                            <option value="2">Absent</option>
                                            <option value="3">Excused</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="morning_attendance">Fill Attendance</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Afternoon Attendance Modal -->
                <div class="modal fade" id="afternoonAttendanceModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= site_url('employee/attendance') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title"><b class="text-danger">Afternoon Attendance</b> - <b id="userAfternoonName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <input type="hidden" id="userAfternoonId" name="attendance_user_id">
                                        <select class="form-control" name="attendance_type_id" required>
                                            <option value="1">Present</option>
                                            <option value="2">Absent</option>
                                            <option value="3">Excused</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="afternoon_attendance">Fill Attendance</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

              
              <!-- Attendance Report Modal -->
     <div class="modal fade" id="attendanceReportModal" tabindex="-1" role="dialog" aria-hidden="true">
     <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-chart-bar"></i> Attendance Reports</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="attendanceReportForm" method="GET" action="<?= site_url('admin/employee/attendance-report') ?>">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Report Type *</label>
                                <select class="form-control" name="report_type" id="reportType" required>
                                    <option value="">Select Report Type</option>
                                    <option value="daily">Daily Report</option>
                                    <option value="monthly">Monthly Summary</option>
                                    <option value="employee">Employee Report</option>
                                    <option value="department">Department Report</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Date Range</label>
                                <input type="text" class="form-control daterange-custom" name="date_range" 
                                       placeholder="Select Date Range" value="<?= date('Y-m-01') ?> - <?= date('Y-m-t') ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row" id="employeeSelection" style="display: none;">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Select Employee</label>
                                <select class="form-control select2" name="employee_id" id="employeeSelect">
                                    <option value="">All Employees</option>
                                    <?php if (!empty($users) && is_array($users)): ?>
                                        <?php foreach ($users as $user): ?>
                                            <option value="<?= $user['user_id'] ?>">
                                                <?= esc(ucwords($user['user_first_name'] . ' ' . $user['user_last_name'])) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row" id="monthSelection" style="display: none;">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Month</label>
                                <select class="form-control" name="month" id="reportMonth">
                                    <option value="">Select Month</option>
                                    <?php for($i = 1; $i <= 12; $i++): ?>
                                        <option value="<?= sprintf('%02d', $i) ?>" <?= ($i == date('m')) ? 'selected' : '' ?>>
                                            <?= date('F', mktime(0, 0, 0, $i, 1)) ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Year</label>
                                <select class="form-control" name="year" id="reportYear">
                                    <option value="">Select Year</option>
                                    <?php for($i = date('Y'); $i >= 2020; $i--): ?>
                                        <option value="<?= $i ?>" <?= ($i == date('Y')) ? 'selected' : '' ?>>
                                            <?= $i ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Export Format</label>
                                <select class="form-control" name="export_format">
                                    <option value="view">View in Browser</option>
                                    <option value="pdf">Export as PDF</option>
                                    <option value="excel">Export as Excel</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-whitesmoke br">
                <button type="button" class="btn btn-primary" id="generateReport">
                    <i class="fas fa-cog"></i> Generate Report
                </button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
  </div>

         <?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// In your attendance.php view - UPDATE THIS
$(document).ready(function() {
    // ... your existing clock code ...
    
    // GENERATE REPORT BUTTON - NOW WORKING
    $(document).on('click', '#generateReport', function(e) {
        e.preventDefault();
        console.log('Generate Report clicked - FINAL WORKING VERSION');
        
        var reportType = $('#reportType').val();
        if (!reportType) {
            alert('Please select a report type first');
            return false;
        }
        
        // Build URL - THIS NOW WORKS!
        var baseUrl = '<?= site_url('admin/employee/attendance-report') ?>';
        var url = baseUrl + '?report_type=' + encodeURIComponent(reportType);
        
        // Add date range
        var dateRange = $('input[name="date_range"]').val();
        if (dateRange) {
            url += '&date_range=' + encodeURIComponent(dateRange);
        }
        
        // Add export format
        var exportFormat = $('select[name="export_format"]').val();
        if (exportFormat && exportFormat !== 'view') {
            url += '&export_format=' + encodeURIComponent(exportFormat);
        }
        
        console.log('Navigating to:', url);
        
        // Navigate to report
        if (exportFormat === 'pdf' || exportFormat === 'excel') {
            window.open(url, '_blank');
        } else {
            window.location.href = url;
        }
        
        return false;
    });
    
    // Quick reports
    $('.quick-report').click(function(e) {
        e.preventDefault();
        var type = $(this).data('type');
        $('#reportType').val(type);
        $('#attendanceReportModal').modal('show');
    });
});
</script>
<?= $this->endSection() ?>
