<?php
namespace App\Controllers;

class Fleet extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Fleet Management',
            'page_title' => 'Fleet & Vehicle Management',
            'vehicles' => $this->getSampleFleetData(),
            'maintenance' => $this->getSampleMaintenanceData(),
            'active_menu' => 'fleet'
        ];
        
        return view('admin/fleet/index', $data);
    }
    
    public function vehicles()
    {
        $data = [
            'title' => 'Vehicle Management',
            'page_title' => 'Vehicle Management',
            'vehicles' => $this->getSampleFleetData(),
            'active_menu' => 'fleet'
        ];
        
        return view('admin/fleet/vehicles', $data);
    }
    
    public function maintenance()
    {
        $data = [
            'title' => 'Maintenance',
            'page_title' => 'Vehicle Maintenance',
            'maintenance' => $this->getSampleMaintenanceData(),
            'active_menu' => 'fleet'
        ];
        
        return view('admin/fleet/maintenance', $data);
    }
    
    public function fuel()
    {
        $data = [
            'title' => 'Fuel Management',
            'page_title' => 'Fuel Consumption & Tracking',
            'fuel_data' => $this->getSampleFuelData(),
            'active_menu' => 'fleet'
        ];
        
        return view('admin/fleet/fuel', $data);
    }
    
    public function drivers()
    {
        $data = [
            'title' => 'Driver Management',
            'page_title' => 'Driver Management',
            'drivers' => $this->getSampleDriversData(),
            'active_menu' => 'fleet'
        ];
        
        return view('admin/fleet/drivers', $data);
    }

    // Sample Data Methods
    private function getSampleFleetData()
    {
        return [
            [
                'vehicle_id' => 'VH-001',
                'plate_number' => '3-A-12345',
                'vehicle_type' => 'Delivery Truck',
                'model' => 'Toyota Hiace',
                'year' => '2022',
                'status' => 'Active',
                'driver' => 'John Smith',
                'last_maintenance' => '2024-01-15',
                'next_maintenance' => '2024-03-15',
                'fuel_consumption' => '8.5 km/L',
                'current_location' => 'Addis Ababa'
            ],
            [
                'vehicle_id' => 'VH-002',
                'plate_number' => '3-A-12346',
                'vehicle_type' => 'Pickup Truck',
                'model' => 'Ford Ranger',
                'year' => '2021',
                'status' => 'Active',
                'driver' => 'Mike Johnson',
                'last_maintenance' => '2024-01-20',
                'next_maintenance' => '2024-03-20',
                'fuel_consumption' => '10.2 km/L',
                'current_location' => 'Delivery Route'
            ],
            [
                'vehicle_id' => 'VH-003',
                'plate_number' => '3-A-12347',
                'vehicle_type' => 'Delivery Van',
                'model' => 'Mercedes Sprinter',
                'year' => '2023',
                'status' => 'Maintenance',
                'driver' => 'Sarah Wilson',
                'last_maintenance' => '2024-02-01',
                'next_maintenance' => '2024-02-15',
                'fuel_consumption' => '12.5 km/L',
                'current_location' => 'Workshop'
            ],
            [
                'vehicle_id' => 'VH-004',
                'plate_number' => '3-A-12348',
                'vehicle_type' => 'Forklift',
                'model' => 'Toyota 8FGCU25',
                'year' => '2020',
                'status' => 'Active',
                'driver' => 'David Brown',
                'last_maintenance' => '2024-01-25',
                'next_maintenance' => '2024-03-25',
                'fuel_consumption' => 'Electric',
                'current_location' => 'Warehouse A'
            ]
        ];
    }
    
    private function getSampleMaintenanceData()
    {
        return [
            [
                'maintenance_id' => 'MT-001',
                'vehicle_id' => 'VH-003',
                'vehicle_name' => 'Mercedes Sprinter (3-A-12347)',
                'type' => 'Scheduled Maintenance',
                'description' => 'Engine oil change, filter replacement, brake inspection',
                'cost' => '4500.00',
                'date' => '2024-02-01',
                'status' => 'Completed',
                'technician' => 'AutoCare Center',
                'next_service' => '2024-04-01'
            ],
            [
                'maintenance_id' => 'MT-002',
                'vehicle_id' => 'VH-001',
                'vehicle_name' => 'Toyota Hiace (3-A-12345)',
                'type' => 'Tire Replacement',
                'description' => 'Replace all 4 tires with new ones',
                'cost' => '12000.00',
                'date' => '2024-02-05',
                'status' => 'In Progress',
                'technician' => 'Tire Masters',
                'next_service' => '2024-08-05'
            ],
            [
                'maintenance_id' => 'MT-003',
                'vehicle_id' => 'VH-002',
                'vehicle_name' => 'Ford Ranger (3-A-12346)',
                'type' => 'Brake Service',
                'description' => 'Brake pad replacement and fluid change',
                'cost' => '3500.00',
                'date' => '2024-02-10',
                'status' => 'Scheduled',
                'technician' => 'Brake Experts',
                'next_service' => '2024-05-10'
            ]
        ];
    }
    
    private function getSampleFuelData()
    {
        return [
            [
                'vehicle_id' => 'VH-001',
                'vehicle_name' => 'Toyota Hiace',
                'date' => '2024-02-08',
                'liters' => 45.5,
                'cost' => '2500.00',
                'odometer' => 12500,
                'fuel_type' => 'Diesel',
                'station' => 'Total Ethiopia'
            ],
            [
                'vehicle_id' => 'VH-002',
                'vehicle_name' => 'Ford Ranger',
                'date' => '2024-02-07',
                'liters' => 38.2,
                'cost' => '2100.00',
                'odometer' => 18700,
                'fuel_type' => 'Diesel',
                'station' => 'National Oil'
            ],
            [
                'vehicle_id' => 'VH-004',
                'vehicle_name' => 'Toyota Forklift',
                'date' => '2024-02-06',
                'liters' => 0,
                'cost' => '0.00',
                'odometer' => 4500,
                'fuel_type' => 'Electric',
                'station' => 'Charging Station'
            ]
        ];
    }
    
    private function getSampleDriversData()
    {
        return [
            [
                'driver_id' => 'DRV-001',
                'name' => 'John Smith',
                'license_number' => 'ET-123456789',
                'license_type' => 'C1',
                'phone' => '+251 91 123 4567',
                'email' => 'john.smith@company.com',
                'status' => 'Active',
                'assigned_vehicle' => 'VH-001',
                'experience' => '5 years'
            ],
            [
                'driver_id' => 'DRV-002',
                'name' => 'Mike Johnson',
                'license_number' => 'ET-987654321',
                'license_type' => 'C1',
                'phone' => '+251 92 234 5678',
                'email' => 'mike.johnson@company.com',
                'status' => 'Active',
                'assigned_vehicle' => 'VH-002',
                'experience' => '3 years'
            ],
            [
                'driver_id' => 'DRV-003',
                'name' => 'Sarah Wilson',
                'license_number' => 'ET-456789123',
                'license_type' => 'C1',
                'phone' => '+251 93 345 6789',
                'email' => 'sarah.wilson@company.com',
                'status' => 'On Leave',
                'assigned_vehicle' => 'VH-003',
                'experience' => '4 years'
            ]
        ];
    }
    public function reports()
{
    $data = [
        'title' => 'Fleet Reports',
        'page_title' => 'Fleet Analytics & Reports',
        'report_data' => $this->getSampleReportData(),
        'active_menu' => 'fleet'
    ];
    
    return view('admin/fleet/reports', $data);
}

private function getSampleReportData()
{
    return [
        'monthly_costs' => [
            'Jan' => 42000, 'Feb' => 46000, 'Mar' => 39000,
            'Apr' => 51000, 'May' => 48000, 'Jun' => 45000
        ],
        'vehicle_utilization' => [
            'Toyota Hiace' => 85, 'Ford Ranger' => 92, 
            'Mercedes Sprinter' => 45, 'Toyota Forklift' => 78
        ],
        'maintenance_stats' => [
            'scheduled' => 3, 'completed' => 8, 'overdue' => 1
        ]
    ];
}
}