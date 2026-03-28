<?php
namespace App\Controllers;

class Manufacturing extends BaseController
{
    public function bom()
    {
        $data = [
            'title' => 'Bill of Materials',
            'page_title' => 'Bill of Materials Management',
            'bom_list' => $this->getSampleBOMData(),
            'active_menu' => 'manufacturing'
        ];
        
        return view('admin/manufacturing/bom', $data);
    }
    
    public function productionOrders()
    {
        $data = [
            'title' => 'Production Orders',
            'page_title' => 'Production Orders Management',
            'orders' => $this->getSampleProductionOrders(),
            'active_menu' => 'manufacturing'
        ];
        
        return view('admin/manufacturing/production_orders', $data);
    }
    
    public function productionPlanning()
    {
        $data = [
            'title' => 'Production Planning',
            'page_title' => 'Production Planning & Scheduling',
            'plans' => $this->getSampleProductionPlans(),
            'active_menu' => 'manufacturing'
        ];
        
        return view('admin/manufacturing/production_planning', $data);
    }
    
    public function quality()
    {
        $data = [
            'title' => 'Quality Control',
            'page_title' => 'Quality Control Management',
            'quality_checks' => $this->getSampleQualityChecks(),
            'active_menu' => 'manufacturing'
        ];
        
        return view('admin/manufacturing/quality', $data);
    }
    
    public function costing()
    {
        $data = [
            'title' => 'Cost Analysis',
            'page_title' => 'Production Cost Analysis',
            'cost_data' => $this->getSampleCostData(),
            'active_menu' => 'manufacturing'
        ];
        
        return view('admin/manufacturing/costing', $data);
    }
    
    // Sample data methods
    private function getSampleBOMData()
    {
        return [
            [
                'id' => 'BOM-001',
                'product_name' => 'Wooden Chair',
                'product_code' => 'WC-001',
                'version' => '1.0',
                'status' => 'Active',
                'created_date' => '2024-01-15',
                'total_cost' => '450.00',
                'components' => 8
            ],
            [
                'id' => 'BOM-002',
                'product_name' => 'Office Desk',
                'product_code' => 'OD-001',
                'version' => '1.2',
                'status' => 'Active',
                'created_date' => '2024-01-10',
                'total_cost' => '1200.00',
                'components' => 12
            ]
        ];
    }
    
    private function getSampleProductionOrders()
    {
        return [
            [
                'order_no' => 'PO-2024-001',
                'product_name' => 'Wooden Chair',
                'quantity' => 100,
                'start_date' => '2024-02-01',
                'end_date' => '2024-02-10',
                'status' => 'In Progress',
                'completion' => 65,
                'priority' => 'High',
                'work_center' => 'Assembly Line A'
            ],
            [
                'order_no' => 'PO-2024-002',
                'product_name' => 'Office Desk',
                'quantity' => 50,
                'start_date' => '2024-02-05',
                'end_date' => '2024-02-20',
                'status' => 'Planned',
                'completion' => 0,
                'priority' => 'Medium',
                'work_center' => 'Wood Workshop'
            ],
            [
                'order_no' => 'PO-2024-003',
                'product_name' => 'Conference Table',
                'quantity' => 25,
                'start_date' => '2024-02-10',
                'end_date' => '2024-02-25',
                'status' => 'Not Started',
                'completion' => 0,
                'priority' => 'Low',
                'work_center' => 'Finishing Dept'
            ],
            [
                'order_no' => 'PO-2024-004',
                'product_name' => 'Bookshelf',
                'quantity' => 75,
                'start_date' => '2024-01-25',
                'end_date' => '2024-02-05',
                'status' => 'Completed',
                'completion' => 100,
                'priority' => 'High',
                'work_center' => 'Assembly Line B'
            ]
        ];
    }
    
    private function getSampleProductionPlans()
    {
        return [
            [
                'plan_id' => 'PLAN-001',
                'product_name' => 'Wooden Chair',
                'planned_qty' => 500,
                'month' => 'February 2024',
                'status' => 'On Track',
                'actual_production' => 320,
                'utilization' => 85,
                'work_center' => 'Assembly Line A'
            ],
            [
                'plan_id' => 'PLAN-002',
                'product_name' => 'Office Desk',
                'planned_qty' => 200,
                'month' => 'February 2024',
                'status' => 'Behind Schedule',
                'actual_production' => 80,
                'utilization' => 65,
                'work_center' => 'Wood Workshop'
            ],
            [
                'plan_id' => 'PLAN-003',
                'product_name' => 'Bookshelf',
                'planned_qty' => 300,
                'month' => 'February 2024',
                'status' => 'Ahead of Schedule',
                'actual_production' => 280,
                'utilization' => 92,
                'work_center' => 'Assembly Line B'
            ],
            [
                'plan_id' => 'PLAN-004',
                'product_name' => 'Conference Table',
                'planned_qty' => 100,
                'month' => 'February 2024',
                'status' => 'On Track',
                'actual_production' => 60,
                'utilization' => 78,
                'work_center' => 'Finishing Dept'
            ]
        ];
    }
    
    private function getSampleQualityChecks()
    {
        return [
            [
                'check_id' => 'QC-001',
                'product_name' => 'Wooden Chair',
                'check_type' => 'Final Inspection',
                'inspector' => 'John Doe',
                'date' => '2024-02-08',
                'status' => 'Passed',
                'defects' => 2,
                'batch_no' => 'BATCH-001'
            ],
            [
                'check_id' => 'QC-002',
                'product_name' => 'Office Desk',
                'check_type' => 'Raw Material',
                'inspector' => 'Jane Smith',
                'date' => '2024-02-07',
                'status' => 'Failed',
                'defects' => 5,
                'batch_no' => 'BATCH-002'
            ],
            [
                'check_id' => 'QC-003',
                'product_name' => 'Bookshelf',
                'check_type' => 'Final Inspection',
                'inspector' => 'Mike Johnson',
                'date' => '2024-02-06',
                'status' => 'Passed',
                'defects' => 0,
                'batch_no' => 'BATCH-003'
            ],
            [
                'check_id' => 'QC-004',
                'product_name' => 'Conference Table',
                'check_type' => 'In-Process',
                'inspector' => 'Sarah Wilson',
                'date' => '2024-02-09',
                'status' => 'Pending',
                'defects' => 0,
                'batch_no' => 'BATCH-004'
            ]
        ];
    }
    
    private function getSampleCostData()
    {
        return [
            [
                'product_name' => 'Wooden Chair',
                'material_cost' => 250.00,
                'labor_cost' => 120.00,
                'overhead_cost' => 80.00,
                'total_cost' => 450.00,
                'selling_price' => 650.00,
                'profit_margin' => 44.44,
                'production_volume' => 100
            ],
            [
                'product_name' => 'Office Desk',
                'material_cost' => 650.00,
                'labor_cost' => 350.00,
                'overhead_cost' => 200.00,
                'total_cost' => 1200.00,
                'selling_price' => 1800.00,
                'profit_margin' => 50.00,
                'production_volume' => 50
            ],
            [
                'product_name' => 'Bookshelf',
                'material_cost' => 400.00,
                'labor_cost' => 200.00,
                'overhead_cost' => 180.00,
                'total_cost' => 780.00,
                'selling_price' => 1100.00,
                'profit_margin' => 41.03,
                'production_volume' => 75
            ],
            [
                'product_name' => 'Conference Table',
                'material_cost' => 1200.00,
                'labor_cost' => 800.00,
                'overhead_cost' => 500.00,
                'total_cost' => 2500.00,
                'selling_price' => 3800.00,
                'profit_margin' => 52.00,
                'production_volume' => 25
            ]
        ];
    }
}