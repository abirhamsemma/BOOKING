<?php
namespace App\Controllers;

class Projects extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Project Management',
            'page_title' => 'Project & Task Management',
            'projects' => $this->getSampleProjectsData(),
            'tasks' => $this->getSampleTasksData(),
            'active_menu' => 'projects'
        ];
        
        return view('admin/projects/index', $data);
    }
    
    public function allProjects()
    {
        $data = [
            'title' => 'All Projects',
            'page_title' => 'All Projects',
            'projects' => $this->getSampleProjectsData(),
            'active_menu' => 'projects'
        ];
        
        return view('admin/projects/all_projects', $data);
    }
    
    public function tasks()
    {
        $data = [
            'title' => 'Task Management',
            'page_title' => 'Task Management',
            'tasks' => $this->getSampleTasksData(),
            'active_menu' => 'projects'
        ];
        
        return view('admin/projects/tasks', $data);
    }
    
    public function gantt()
    {
        $data = [
            'title' => 'Gantt Chart',
            'page_title' => 'Project Gantt Chart',
            'projects' => $this->getSampleProjectsData(),
            'active_menu' => 'projects'
        ];
        
        return view('admin/projects/gantt', $data);
    }
    
    public function timesheets()
    {
        $data = [
            'title' => 'Timesheets',
            'page_title' => 'Employee Timesheets',
            'timesheets' => $this->getSampleTimesheetsData(),
            'active_menu' => 'projects'
        ];
        
        return view('admin/projects/timesheets', $data);
    }

    // Sample Data Methods
    private function getSampleProjectsData()
    {
        return [
            [
                'project_id' => 'PRJ-001',
                'name' => 'New Product Line Setup',
                'description' => 'Setup production line for new furniture series',
                'manager' => 'Alice Johnson',
                'team_size' => 8,
                'start_date' => '2024-02-01',
                'end_date' => '2024-04-30',
                'status' => 'In Progress',
                'progress' => 45,
                'priority' => 'High',
                'budget' => '500000.00',
                'spent' => '225000.00'
            ],
            [
                'project_id' => 'PRJ-002',
                'name' => 'Factory Automation Upgrade',
                'description' => 'Implement automated assembly systems',
                'manager' => 'Bob Wilson',
                'team_size' => 12,
                'start_date' => '2024-03-01',
                'end_date' => '2024-06-30',
                'status' => 'Planning',
                'progress' => 15,
                'priority' => 'Medium',
                'budget' => '750000.00',
                'spent' => '112500.00'
            ],
            [
                'project_id' => 'PRJ-003',
                'name' => 'Quality Control System',
                'description' => 'Implement new quality monitoring system',
                'manager' => 'Carol Davis',
                'team_size' => 6,
                'start_date' => '2024-01-15',
                'end_date' => '2024-03-15',
                'status' => 'In Progress',
                'progress' => 70,
                'priority' => 'High',
                'budget' => '250000.00',
                'spent' => '175000.00'
            ],
            [
                'project_id' => 'PRJ-004',
                'name' => 'Warehouse Expansion',
                'description' => 'Expand warehouse capacity by 40%',
                'manager' => 'David Brown',
                'team_size' => 10,
                'start_date' => '2024-02-15',
                'end_date' => '2024-05-30',
                'status' => 'Not Started',
                'progress' => 0,
                'priority' => 'Medium',
                'budget' => '300000.00',
                'spent' => '0.00'
            ]
        ];
    }
    
    private function getSampleTasksData()
    {
        return [
            [
                'task_id' => 'TSK-001',
                'project_id' => 'PRJ-001',
                'project_name' => 'New Product Line Setup',
                'description' => 'Procure raw materials for new line',
                'assignee' => 'John Smith',
                'due_date' => '2024-02-15',
                'status' => 'Completed',
                'priority' => 'High',
                'estimated_hours' => 40,
                'actual_hours' => 35
            ],
            [
                'task_id' => 'TSK-002',
                'project_id' => 'PRJ-001',
                'project_name' => 'New Product Line Setup',
                'description' => 'Setup assembly line machinery',
                'assignee' => 'Mike Johnson',
                'due_date' => '2024-03-01',
                'status' => 'In Progress',
                'priority' => 'High',
                'estimated_hours' => 80,
                'actual_hours' => 45
            ],
            [
                'task_id' => 'TSK-003',
                'project_id' => 'PRJ-003',
                'project_name' => 'Quality Control System',
                'description' => 'Install quality sensors in production line',
                'assignee' => 'Sarah Wilson',
                'due_date' => '2024-02-20',
                'status' => 'Pending',
                'priority' => 'Medium',
                'estimated_hours' => 60,
                'actual_hours' => 0
            ],
            [
                'task_id' => 'TSK-004',
                'project_id' => 'PRJ-002',
                'project_name' => 'Factory Automation Upgrade',
                'description' => 'Research and select automation equipment',
                'assignee' => 'David Brown',
                'due_date' => '2024-02-28',
                'status' => 'In Progress',
                'priority' => 'Medium',
                'estimated_hours' => 50,
                'actual_hours' => 25
            ]
        ];
    }
    
    private function getSampleTimesheetsData()
    {
        return [
            [
                'timesheet_id' => 'TS-001',
                'employee_name' => 'John Smith',
                'project_name' => 'New Product Line Setup',
                'task_description' => 'Procure raw materials',
                'date' => '2024-02-08',
                'hours' => 8,
                'status' => 'Approved'
            ],
            [
                'timesheet_id' => 'TS-002',
                'employee_name' => 'Mike Johnson',
                'project_name' => 'New Product Line Setup',
                'task_description' => 'Setup assembly line',
                'date' => '2024-02-08',
                'hours' => 7.5,
                'status' => 'Pending'
            ],
            [
                'timesheet_id' => 'TS-003',
                'employee_name' => 'Sarah Wilson',
                'project_name' => 'Quality Control System',
                'task_description' => 'Sensor installation planning',
                'date' => '2024-02-07',
                'hours' => 6,
                'status' => 'Approved'
            ]
        ];
    }
    public function reports()
{
    $data = [
        'title' => 'Project Reports',
        'page_title' => 'Project Reports & Analytics',
        'projects' => $this->getSampleProjectsData(),
        'report_data' => $this->getSampleReportData(),
        'active_menu' => 'projects'
    ];
    
    return view('admin/projects/reports', $data);
}

private function getSampleReportData()
{
    return [
        'completion_rates' => [
            'New Product Line Setup' => 45,
            'Factory Automation Upgrade' => 15,
            'Quality Control System' => 70,
            'Warehouse Expansion' => 0
        ],
        'budget_utilization' => [
            'New Product Line Setup' => 45,
            'Factory Automation Upgrade' => 15,
            'Quality Control System' => 70,
            'Warehouse Expansion' => 0
        ],
        'team_performance' => [
            'John Smith' => 85,
            'Mike Johnson' => 92,
            'Sarah Wilson' => 78,
            'David Brown' => 65
        ]
    ];
}
}