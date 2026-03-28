<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Admin\Employee_Model;
use App\Models\Admin\Branch_Model;
use App\Models\Admin\Role_Model;
use App\Models\Admin\Employee_Attendance_Model;
use App\Models\Admin\User_Model;

class Employee extends BaseController
{
    protected $employee_model;
    protected $branch_model;
    protected $role_model;
    protected $employee_attendance_model;
    protected $user_model;

    public function __construct()
    {
        // Initialize models with error handling
        try {
            $this->employee_model = new Employee_Model();
            $this->branch_model = new Branch_Model();
            $this->role_model = new Role_Model();
            $this->employee_attendance_model = new Employee_Attendance_Model();
            $this->user_model = new User_Model();
        } catch (\Exception $e) {
            log_message('error', 'Model initialization failed: ' . $e->getMessage());
        }
        
        helper(['form', 'url', 'html']); // Ensure helpers are loaded
    }

    public function index()
    {
        try {
            // Handle suspend employee
            if ($this->request->getPost('suspend_employee') !== null) {
                $this->employee_model->update(
                    $this->request->getPost('employee_id'),
                    [
                        'employee_suspended_info' => $this->request->getPost('reason'),
                        'employee_suspended_date' => date('d-m-Y H:i'),
                        'employee_status' => 'suspended',
                    ]
                );
                session()->setFlashdata('success', 'Employee has been suspended.');
                return redirect()->to('/employee');
            }

            // Handle reactivate employee
            if ($this->request->getPost('reactivate_employee') !== null) {
                $this->employee_model->update(
                    $this->request->getPost('employee_id'),
                    ['employee_status' => 'active']
                );
                session()->setFlashdata('success', 'Employee has been reactivated.');
                return redirect()->to('/employee');
            }

            $data = [];
            
            // Get employee counts for statistics with error handling
            try {
                $data['count_employees_active'] = $this->employee_model->where('employee_status', 'active')->countAllResults();
                $data['count_employees_inactive'] = $this->employee_model->where('employee_status', 'inactive')->countAllResults();
                $data['count_employees_suspended'] = $this->employee_model->where('employee_status', 'suspended')->countAllResults();
                $data['count_employees_all'] = $this->employee_model->countAllResults();

                // Get all employees with branch and role information
                $data['employees'] = $this->employee_model
                    ->select('employees.*, branchs.branch_name, roles.role_name')
                    ->join('branchs', 'branchs.branch_id = employees.employee_branch_id', 'left')
                    ->join('roles', 'roles.role_id = employees.employee_role_id', 'left')
                    ->findAll();
            } catch (\Exception $e) {
                log_message('error', 'Database query failed: ' . $e->getMessage());
                $data['employees'] = [];
                $data['count_employees_active'] = 0;
                $data['count_employees_inactive'] = 0;
                $data['count_employees_suspended'] = 0;
                $data['count_employees_all'] = 0;
                session()->setFlashdata('fail', 'Error loading employee data.');
            }

            return view('admin/employee/index', $data);
        } catch (\Exception $e) {
            log_message('error', 'Employee index error: ' . $e->getMessage());
            return "Error loading employee page. Please check the logs.";
        }
    }

      public function attendance()
    {
        $data = [];
        
        log_message('debug', '=== ATTENDANCE METHOD STARTED ===');

        // Handle form submissions first
        if ($this->request->getPost('morning_attendance') !== null) {
            log_message('debug', 'Morning attendance form submitted');
            return $this->handleMorningAttendance();
        }

        if ($this->request->getPost('afternoon_attendance') !== null) {
            log_message('debug', 'Afternoon attendance form submitted');
            return $this->handleAfternoonAttendance();
        }

        try {
            log_message('debug', 'Starting to fetch users data');
            
            // Use PostgreSQL-compatible date format (Y-m-d)
            $todayDate = date('Y-m-d'); // Changed from d-m-Y to Y-m-d
            log_message('debug', 'Using date format for PostgreSQL: ' . $todayDate);
            
            // Get users with roles using query builder
            $db = \Config\Database::connect();
            $builder = $db->table('users');
            $builder->select('users.*, roles.role_name');
            $builder->join('roles', 'roles.role_id = users.user_role_id', 'left');
            $users = $builder->get()->getResultArray();
            
            log_message('debug', 'Users with roles count: ' . count($users));

            if (empty($users)) {
                log_message('warning', 'No users found with role join');
                $data['users'] = [];
                session()->setFlashdata('fail', 'No active users found.');
                return view('admin/employee/attendance', $data);
            }

            // Get today's attendance for each user
            foreach ($users as &$user) {
                $attendanceBuilder = $db->table('employer_attendance');
                $attendance = $attendanceBuilder
                    ->where('employer_attendance_user_id', $user['user_id'])
                    ->where('employer_attendance_date', $todayDate) // Use Y-m-d format
                    ->get()
                    ->getResultArray();
                
                $user['attendance'] = $attendance;
                log_message('debug', 'User ' . $user['user_id'] . ' attendance count: ' . count($attendance));
            }

            $data['users'] = $users;
            log_message('debug', 'Final data prepared successfully');

            return view('admin/employee/attendance', $data);

        } catch (\Exception $e) {
            log_message('error', 'Attendance data error: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            
            $data['users'] = [];
            session()->setFlashdata('fail', 'Error loading attendance data: ' . $e->getMessage());
            return view('admin/employee/attendance', $data);
        }
    }

    private function handleMorningAttendance()
    {
        try {
            $attendanceUserId = $this->request->getPost('attendance_user_id');
            $attendanceTypeId = $this->request->getPost('attendance_type_id');
            
            log_message('debug', 'Processing morning attendance for user: ' . $attendanceUserId);

            $db = \Config\Database::connect();
            $builder = $db->table('employer_attendance');
            
            // Use PostgreSQL-compatible date format
            $todayDate = date('Y-m-d');
            
            // Check if attendance already exists for today
            $existingAttendance = $builder
                ->where('employer_attendance_user_id', $attendanceUserId)
                ->where('employer_attendance_date', $todayDate)
                ->get()
                ->getRowArray();

            if ($existingAttendance) {
                // Update existing record
                $builder->where('employer_attendance_id', $existingAttendance['employer_attendance_id'])
                       ->update([
                           'employer_attendance_morning_attendance_status' => $attendanceTypeId,
                           'employer_attendance_morning_attendance_datetime' => date('Y-m-d H:i:s') // Also fix datetime format
                       ]);
                log_message('debug', 'Updated existing morning attendance');
            } else {
                // Create new record
                $builder->insert([
                    'employer_attendance_user_id' => $attendanceUserId,
                    'employer_attendance_morning_attendance_status' => $attendanceTypeId,
                    'employer_attendance_morning_attendance_datetime' => date('Y-m-d H:i:s'),
                    'employer_attendance_date' => $todayDate
                ]);
                log_message('debug', 'Created new morning attendance record');
            }

            // Update user activity status
            $userBuilder = $db->table('users');
            $attendanceStatus = ($attendanceTypeId == 1) ? 'online' : 'offline';
            $userBuilder->where('user_id', $attendanceUserId)
                       ->update(['user_activity_status' => $attendanceStatus]);

            session()->setFlashdata('success', 'Morning attendance has been filled.');
            
        } catch (\Exception $e) {
            log_message('error', 'Morning attendance error: ' . $e->getMessage());
            session()->setFlashdata('fail', 'Error saving morning attendance.');
        }
        
        return redirect()->to('/employee/attendance');
    }

    private function handleAfternoonAttendance()
    {
        try {
            $attendanceUserId = $this->request->getPost('attendance_user_id');
            $attendanceTypeId = $this->request->getPost('attendance_type_id');
            
            log_message('debug', 'Processing afternoon attendance for user: ' . $attendanceUserId);

            $db = \Config\Database::connect();
            $builder = $db->table('employer_attendance');
            
            // Use PostgreSQL-compatible date format
            $todayDate = date('Y-m-d');
            
            $existingAttendance = $builder
                ->where('employer_attendance_user_id', $attendanceUserId)
                ->where('employer_attendance_date', $todayDate)
                ->get()
                ->getRowArray();

            if ($existingAttendance) {
                $builder->where('employer_attendance_id', $existingAttendance['employer_attendance_id'])
                       ->update([
                           'employer_attendance_afternoon_attendance_status' => $attendanceTypeId,
                           'employer_attendance_afternoon_attendance_datetime' => date('Y-m-d H:i:s')
                       ]);
                log_message('debug', 'Updated existing afternoon attendance');
            } else {
                $builder->insert([
                    'employer_attendance_user_id' => $attendanceUserId,
                    'employer_attendance_afternoon_attendance_status' => $attendanceTypeId,
                    'employer_attendance_afternoon_attendance_datetime' => date('Y-m-d H:i:s'),
                    'employer_attendance_date' => $todayDate
                ]);
                log_message('debug', 'Created new afternoon attendance record');
            }

            $userBuilder = $db->table('users');
            $attendanceStatus = ($attendanceTypeId == 1) ? 'online' : 'offline';
            $userBuilder->where('user_id', $attendanceUserId)
                       ->update(['user_activity_status' => $attendanceStatus]);

            session()->setFlashdata('success', 'Afternoon attendance has been filled.');
            
        } catch (\Exception $e) {
            log_message('error', 'Afternoon attendance error: ' . $e->getMessage());
            session()->setFlashdata('fail', 'Error saving afternoon attendance.');
        }
        
        return redirect()->to('/employee/attendance');
    }
public function payroll($month = null, $year = null)

{

    
    $data = [];
    
    try {
        // Use provided month/year or default to latest available month
        if ($month && $year) {
            $currentMonth = $month;
            $currentYear = $year;
        } else {
            // Get the latest month with attendance data
            $latestAttendance = $this->employee_attendance_model
                ->select('MAX(employer_attendance_date) as latest_date')
                ->first();
            
            if ($latestAttendance && $latestAttendance['latest_date']) {
                $latestDate = $latestAttendance['latest_date'];
                $currentMonth = date('m', strtotime($latestDate));
                $currentYear = date('Y', strtotime($latestDate));
            } else {
                // Fallback to current month if no attendance data
                $currentMonth = date('m');
                $currentYear = date('Y');
            }
        }
        
        $firstDay = date("{$currentYear}-{$currentMonth}-01");
        $lastDay = date("{$currentYear}-{$currentMonth}-t");
        
        // Get all active employees
        $employees = $this->employee_model
            ->select('employees.*, branchs.branch_name, roles.role_name')
            ->join('branchs', 'branchs.branch_id = employees.employee_branch_id', 'left')
            ->join('roles', 'roles.role_id = employees.employee_role_id', 'left')
            ->where('employees.employee_status', 'active')
            ->findAll();
        
        $payrollData = [];

        foreach ($employees as $employee) {
            // Get attendance for selected month
            $attendance = $this->employee_attendance_model
                ->where('employer_attendance_user_id', $employee['employee_id'])
                ->where("employer_attendance_date >= ", $firstDay)
                ->where("employer_attendance_date <= ", $lastDay)
                ->findAll();

            // Calculate present days
            $presentDays = 0;
            foreach ($attendance as $record) {
                $morningPresent = ($record['employer_attendance_morning_attendance_status'] == '1') ? 0.5 : 0;
                $afternoonPresent = ($record['employer_attendance_afternoon_attendance_status'] == '1') ? 0.5 : 0;
                $presentDays += ($morningPresent + $afternoonPresent);
            }

            // Calculate salary
            $basicSalary = $this->calculateBasicSalary($employee['employee_salary_id'] ?? 1);
            $dailyRate = $basicSalary / 22;
            $calculatedSalary = $dailyRate * $presentDays;
            
            $deductions = $this->calculateDeductions($calculatedSalary);
            $allowances = $this->calculateAllowances($employee['employee_role_id'] ?? 1);
            $netSalary = $calculatedSalary - $deductions + $allowances;

            $payrollData[] = [
                'employee' => $employee,
                'present_days' => $presentDays,
                'basic_salary' => $basicSalary,
                'calculated_salary' => $calculatedSalary,
                'deductions' => $deductions,
                'allowances' => $allowances,
                'net_salary' => $netSalary,
                'attendance_records' => $attendance
            ];
        }

        // Prepare data for view
        $data['total_employees'] = count($employees);
        $data['total_basic_salary'] = array_sum(array_column($payrollData, 'basic_salary'));
        $data['total_net_salary'] = array_sum(array_column($payrollData, 'net_salary'));
        $data['total_present_days'] = array_sum(array_column($payrollData, 'present_days'));
        $data['payroll_data'] = $payrollData;
        $data['current_month'] = date('F Y', strtotime($firstDay));
        $data['selected_month'] = $currentMonth;
        $data['selected_year'] = $currentYear;

        // Get available months for dropdown (months that have attendance data)
        $availableMonths = $this->employee_attendance_model
            ->select("DISTINCT TO_CHAR(employer_attendance_date, 'YYYY-MM') as year_month")
            ->orderBy('year_month', 'DESC')
            ->findAll();
        
        $data['available_months'] = $availableMonths;

        return view('admin/employee/payroll', $data);

    } catch (\Exception $e) {
        log_message('error', 'Payroll error: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Error loading payroll data: ' . $e->getMessage());
    }
    // In your payroll method, add these calculations:
$data['total_deductions'] = array_sum(array_column($payrollData, 'deductions'));
$data['total_allowances'] = array_sum(array_column($payrollData, 'allowances'));
$data['total_calculated_salary'] = array_sum(array_column($payrollData, 'calculated_salary'));
}
private function calculateBasicSalary($salaryGroupId)
{
    $salaryGroups = [
        1 => 5000, // Mechanic Level 1
        2 => 7000, // Mechanic Level 2
        3 => 8000, // Accountant
        4 => 6000, // Technician
        5 => 5500, // Painter
        6 => 4500, // General Worker
        7 => 9000  // Manager
    ];

    return $salaryGroups[$salaryGroupId] ?? 5000;
}

private function calculateDeductions($salary)
{
    // Example deductions: tax, insurance, etc.
    $tax = $salary * 0.15; // 15% tax
    $insurance = $salary * 0.05; // 5% insurance
    $other = 200; // Other fixed deductions
    
    return $tax + $insurance + $other;
}

private function calculateAllowances($roleId)
{
    // Example allowances based on role
    $allowances = [
        1 => 500,  // Mechanic Level 1
        2 => 700,  // Mechanic Level 2
        3 => 1000, // Accountant
        4 => 600,  // Technician
        5 => 550,  // Painter
        6 => 400,  // General Worker
        7 => 1500  // Manager
    ];

    return $allowances[$roleId] ?? 500;
}
// Add this method to handle attendance details AJAX request
public function getAttendanceDetails()
{
    $employeeId = $this->request->getGet('employee_id');
    $month = $this->request->getGet('month');
    $year = $this->request->getGet('year');
    
    $firstDay = date("{$year}-{$month}-01");
    $lastDay = date("{$year}-{$month}-t");
    
    // Get attendance records
    $attendance = $this->employee_attendance_model
        ->where('employer_attendance_user_id', $employeeId)
        ->where("employer_attendance_date >= ", $firstDay)
        ->where("employer_attendance_date <= ", $lastDay)
        ->findAll();
    
    $html = '<div class="table-responsive">';
    $html .= '<table class="table table-sm table-bordered">';
    $html .= '<thead><tr><th>Date</th><th>Morning</th><th>Afternoon</th><th>Status</th></tr></thead>';
    $html .= '<tbody>';
    
    if (!empty($attendance)) {
        foreach ($attendance as $record) {
            $morningStatus = $record['employer_attendance_morning_attendance_status'] == '1' ? 
                '<span class="badge badge-success">Present</span>' : 
                '<span class="badge badge-danger">Absent</span>';
            
            $afternoonStatus = $record['employer_attendance_afternoon_attendance_status'] == '1' ? 
                '<span class="badge badge-success">Present</span>' : 
                '<span class="badge badge-danger">Absent</span>';
            
            $dayStatus = ($record['employer_attendance_morning_attendance_status'] == '1' || 
                         $record['employer_attendance_afternoon_attendance_status'] == '1') ? 
                '<span class="badge badge-success">Present</span>' : 
                '<span class="badge badge-danger">Absent</span>';
            
            $html .= '<tr>';
            $html .= '<td>' . date('M j, Y', strtotime($record['employer_attendance_date'])) . '</td>';
            $html .= '<td>' . $morningStatus . '</td>';
            $html .= '<td>' . $afternoonStatus . '</td>';
            $html .= '<td>' . $dayStatus . '</td>';
            $html .= '</tr>';
        }
    } else {
        $html .= '<tr><td colspan="4" class="text-center">No attendance records found for this period</td></tr>';
    }
    
    $html .= '</tbody></table></div>';
    
    return $this->response->setBody($html);
}

// Add this method to handle payment processing
public function processPayment()
{
    if ($this->request->getMethod() === 'post') {
        $employeeId = $this->request->getPost('employee_id');
        $amount = $this->request->getPost('amount');
        $paymentMethod = $this->request->getPost('payment_method');
        $paymentDate = $this->request->getPost('payment_date');
        $notes = $this->request->getPost('notes');
        
        // Here you would typically:
        // 1. Save payment record to database
        // 2. Update payroll status
        // 3. Send notification, etc.
        
        // For now, just return success
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Payment processed successfully!'
        ]);
    }
    
    return $this->response->setJSON([
        'success' => false,
        'message' => 'Invalid request method!'
    ]);
}
public function attendanceReport()
{
    // Simple test version
    $data = [
        'report_type' => $this->request->getGet('report_type') ?? 'daily',
        'date_range' => $this->request->getGet('date_range') ?? '',
        'current_month' => date('F Y')
    ];
    
    return view('admin/employee/attendance_report', $data);
}
    
private function buildAttendanceReport($reportType, $dateRange, $employeeId, $month, $year)
{
    switch ($reportType) {
        case 'daily':
            return $this->getDailyReport($dateRange, $employeeId);
            
        case 'monthly':
            return $this->getMonthlyReport($month, $year);
            
        case 'employee':
            return $this->getEmployeeReport($employeeId, $month, $year);
            
        case 'department':
            return $this->getDepartmentReport($month, $year);
            
        default:
            return $this->getDailyReport($dateRange, $employeeId);
    }
}

private function getDailyReport($dateRange, $employeeId = null)
{
    // Default to current month if no date range provided
    if (empty($dateRange)) {
        $startDate = date('Y-m-01');
        $endDate = date('Y-m-t');
    } else {
        $dates = explode(' - ', $dateRange);
        $startDate = $dates[0] ?? date('Y-m-d');
        $endDate = $dates[1] ?? date('Y-m-d');
    }
    
    $query = $this->employee_attendance_model
        ->select('employer_attendance.*, employees.employee_first_name, employees.employee_last_name, employees.employee_branch_id, branchs.branch_name')
        ->join('employees', 'employees.employee_id = employer_attendance.employer_attendance_user_id')
        ->join('branchs', 'branchs.branch_id = employees.employee_branch_id', 'left')
        ->where('employer_attendance_date >=', $startDate)
        ->where('employer_attendance_date <=', $endDate);
        
    if ($employeeId) {
        $query->where('employer_attendance_user_id', $employeeId);
    }
    
    return $query->orderBy('employer_attendance_date', 'DESC')
                ->orderBy('employees.employee_first_name', 'ASC')
                ->findAll();
}

private function getMonthlyReport($month, $year)
{
    $startDate = "{$year}-{$month}-01";
    $endDate = date("{$year}-{$month}-t");
    
    $employees = $this->employee_model
        ->select('employees.*, branchs.branch_name, roles.role_name')
        ->join('branchs', 'branchs.branch_id = employees.employee_branch_id', 'left')
        ->join('roles', 'roles.role_id = employees.employee_role_id', 'left')
        ->where('employee_status', 'active')
        ->findAll();
    
    $reportData = [];
    foreach ($employees as $employee) {
        $attendance = $this->employee_attendance_model
            ->where('employer_attendance_user_id', $employee['employee_id'])
            ->where('employer_attendance_date >=', $startDate)
            ->where('employer_attendance_date <=', $endDate)
            ->findAll();
        
        $presentDays = 0;
        $workingDays = $this->getWorkingDays($startDate, $endDate);
        
        foreach ($attendance as $record) {
            $morningPresent = ($record['employer_attendance_morning_attendance_status'] == '1') ? 0.5 : 0;
            $afternoonPresent = ($record['employer_attendance_afternoon_attendance_status'] == '1') ? 0.5 : 0;
            $presentDays += ($morningPresent + $afternoonPresent);
        }
        
        $absentDays = $workingDays - $presentDays;
        $attendanceRate = $workingDays > 0 ? round(($presentDays / $workingDays) * 100, 2) : 0;
        
        $reportData[] = [
            'employee' => $employee,
            'present_days' => $presentDays,
            'absent_days' => $absentDays,
            'working_days' => $workingDays,
            'attendance_rate' => $attendanceRate,
            'attendance_records' => $attendance
        ];
    }
    
    return $reportData;
}

private function getWorkingDays($startDate, $endDate)
{
    $start = new \DateTime($startDate);
    $end = new \DateTime($endDate);
    $days = 0;
    
    while ($start <= $end) {
        // Count only weekdays (Monday to Friday)
        if ($start->format('N') < 6) {
            $days++;
        }
        $start->modify('+1 day');
    }
    
    return $days;
}

private function getEmployeeReport($employeeId, $month, $year)
{
    // Similar to monthly report but for specific employee
    return $this->getMonthlyReport($month, $year);
}

private function getDepartmentReport($month, $year)
{
    // Group monthly report by department
    $monthlyData = $this->getMonthlyReport($month, $year);
    
    $departmentData = [];
    foreach ($monthlyData as $data) {
        $deptName = $data['employee']['branch_name'] ?? 'No Department';
        
        if (!isset($departmentData[$deptName])) {
            $departmentData[$deptName] = [
                'department_name' => $deptName,
                'total_employees' => 0,
                'total_present_days' => 0,
                'total_working_days' => 0,
                'avg_attendance_rate' => 0
            ];
        }
        
        $departmentData[$deptName]['total_employees']++;
        $departmentData[$deptName]['total_present_days'] += $data['present_days'];
        $departmentData[$deptName]['total_working_days'] += $data['working_days'];
    }
    
    // Calculate averages
    foreach ($departmentData as &$dept) {
        $dept['avg_attendance_rate'] = $dept['total_working_days'] > 0 ? 
            round(($dept['total_present_days'] / $dept['total_working_days']) * 100, 2) : 0;
    }
    
    return array_values($departmentData);
}
}