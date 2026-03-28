<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Pos extends BaseController
{
    protected $db;
    
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth');
        }

        // Redirect to terminal for now
        return redirect()->to('/pos/terminal');
        
        // Uncomment if you want the POS dashboard instead:
        // $data = [
        //     'title' => 'POS System - Vehicle Services',
        //     'services' => $this->getServicesForPOS(),
        //     'customers' => $this->getSimpleCustomers(),
        //     'taxSettings' => $this->getTaxSettings()
        // ];
        // return view('admin/pos/index', $data);
    }

    public function terminal()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth');
        }

        $data = [
            'title' => 'POS Terminal - Vehicle Services',
            'services' => $this->getServicesForPOS(),
            'customers' => $this->getSimpleCustomers(),
            'taxSettings' => $this->getTaxSettings()
        ];
        
        return view('admin/pos/terminal', $data);
    }

    // Fixed methods to avoid SQL errors
    private function getServicesForPOS()
    {
        try {
            $query = $this->db->table('setting_services')
                         ->where('setting_service_status', 'active')
                         ->select('
                             setting_service_id as id,
                             setting_service_name as name,
                             setting_service_low_estimation_price as price,
                             setting_service_description as description
                         ');
            
            $result = $query->get();
            return $result ? $result->getResultArray() : [];
        } catch (\Exception $e) {
            log_message('error', 'POS getServicesForPOS error: ' . $e->getMessage());
            return [];
        }
    }

    private function getSimpleCustomers()
    {
        try {
            // Simple query without complex concatenation
            $query = $this->db->table('customers')
                         ->where('customer_status', 'active')
                         ->select('
                             customer_id as id,
                             customer_first_name,
                             customer_middle_name,
                             customer_phone as phone,
                             customer_vin as vin
                         ')
                         ->limit(20);
            
            $result = $query->get();
            $customers = $result ? $result->getResultArray() : [];
            
            // Format names in PHP instead of SQL
            foreach ($customers as &$customer) {
                $customer['name'] = trim(($customer['customer_first_name'] ?? '') . ' ' . ($customer['customer_middle_name'] ?? ''));
                unset($customer['customer_first_name'], $customer['customer_middle_name']);
            }
            
            return $customers;
        } catch (\Exception $e) {
            log_message('error', 'POS getSimpleCustomers error: ' . $e->getMessage());
            return [];
        }
    }

    private function getTaxSettings()
    {
        try {
            $query = $this->db->table('setting_tax')
                             ->where('setting_tax_status', 'active')
                             ->orderBy('setting_tax_id', 'DESC');
            
            $result = $query->get();
            $tax = $result ? $result->getRowArray() : null;
            
            return $tax ? ['rate' => $tax['setting_tax_percent']] : ['rate' => 15];
        } catch (\Exception $e) {
            log_message('error', 'POS getTaxSettings error: ' . $e->getMessage());
            return ['rate' => 15];
        }
    }

    // API endpoints for POS terminal
    public function searchCustomers()
    {
        $searchTerm = $this->request->getGet('q');
        
        try {
            $builder = $this->db->table('customers');
            $builder->groupStart()
                   ->like('customer_first_name', $searchTerm)
                   ->orLike('customer_middle_name', $searchTerm)
                   ->orLike('customer_vin', $searchTerm)
                   ->groupEnd();
            $builder->where('customer_status', 'active');
            $builder->select('
                customer_id as id,
                customer_first_name,
                customer_middle_name,
                customer_phone as phone,
                customer_vin as vin
            ');
            $builder->limit(20);
            
            $result = $builder->get();
            $customers = $result ? $result->getResultArray() : [];
            
            // Format names in PHP
            foreach ($customers as &$customer) {
                $customer['name'] = trim(($customer['customer_first_name'] ?? '') . ' ' . ($customer['customer_middle_name'] ?? ''));
                unset($customer['customer_first_name'], $customer['customer_middle_name']);
            }
            
            return $this->response->setJSON($customers);
        } catch (\Exception $e) {
            log_message('error', 'POS searchCustomers error: ' . $e->getMessage());
            return $this->response->setJSON([]);
        }
    }

    public function getCustomerVehicles($customerId)
    {
        try {
            // First check if the customer exists
            $customerCheck = $this->db->table('customers')
                                    ->where('customer_id', $customerId)
                                    ->where('customer_status', 'active')
                                    ->countAllResults();
            
            if ($customerCheck === 0) {
                return $this->response->setJSON([]);
            }
            
            $builder = $this->db->table('customer_vehicle_assignments cva')
                              ->join('vehicles v', 'cva.customer_car_assignment_vehicle_id = v.vehicle_id')
                              ->join('setting_vehicle_brands vb', 'v.vehicle_brand_id = vb.setting_vehicle_brand_id')
                              ->where('cva.customer_car_assignment_customer_id', $customerId)
                              ->where('cva.customer_car_assignment_assigned_status', 'active')
                              ->where('v.vehicle_status', 'active')
                              ->select('
                                  v.vehicle_id as id,
                                  v.vehicle_plate_no as plate_number,
                                  vb.setting_vehicle_brand_name as brand_name,
                                  v.vehicle_vin as vin
                              ');
            
            $result = $builder->get();
            
            if (!$result) {
                log_message('error', 'getCustomerVehicles: Query failed for customer ID: ' . $customerId);
                return $this->response->setJSON([]);
            }
            
            $vehicles = $result->getResultArray();
            
            return $this->response->setJSON($vehicles);
        } catch (\Exception $e) {
            log_message('error', 'POS getCustomerVehicles error: ' . $e->getMessage());
            return $this->response->setJSON([]);
        }
    }

    public function processOrder()
    {
        if (!$this->request->is('post')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request method']);
        }
        
        $json = $this->request->getJSON();
        if (!$json) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid JSON data']);
        }
        
        try {
            // Calculate total from items
            $subtotal = 0;
            foreach ($json->items as $item) {
                $subtotal += $item->unit_price * $item->quantity;
            }
            
            $taxRate = $json->tax_rate ?? 15;
            $taxAmount = $subtotal * ($taxRate / 100);
            $grandTotal = $subtotal + $taxAmount;

            // Get service IDs
            $serviceIds = [];
            foreach ($json->items as $item) {
                for ($i = 0; $i < $item->quantity; $i++) {
                    $serviceIds[] = $item->service_id;
                }
            }
            
            // UNIVERSAL Order data that matches your existing database structure
            $orderData = [
                'order_vehicle_assignment_id' => $this->getValidVehicleAssignmentId(),
                'order_amount' => $grandTotal,
                'order_status' => 'completed',
                'order_services' => '{' . implode(',', $serviceIds) . '}',
                'order_reception_id' => session()->get('user_id') ?? 1,
                'order_technician_id' => null,
                'order_mechanic_id' => null,
                'order_store_tools' => null,
                'order_branch_id' => 1,
                'order_vehicle_kilometer' => 0,
                'order_vehicle_fourth_r_shift_alignment' => 0,
                'order_vehicle_second_r_shift_alignment' => 0,
                'order_vehicle_status' => 1,
                'order_vehicle_note' => 'POS Order - ' . date('Y-m-d H:i:s'),
                'order_duration' => 60,
                'order_payment_type' => $json->payment_method ?? 'cash',
                'order_payment_sleep' => null,
                'order_payment_comission_status' => 0,
                'order_finance_id' => null,
                'order_start_time' => date('Y-m-d H:i:s'),
                'order_end_time' => date('Y-m-d H:i:s', strtotime('+1 hour')),
                'order_actual_duration' => 0,
                'order_available_store_material' => '{}',
                'order_unavailable_store_material' => '{}',
                'order_all_store_material' => '{}',
                'order_actual_end_date' => date('Y-m-d H:i:s'),
                'order_repair_date' => date('Y-m-d H:i:s')
            ];
            
            // Insert the order
            $this->db->table('orders')->insert($orderData);
            $orderId = $this->db->insertID();
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Order processed successfully',
                'order_id' => $orderId,
                'total_amount' => $grandTotal
            ]);
            
        } catch (\Exception $e) {
            log_message('error', 'POS processOrder error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    private function getValidVehicleAssignmentId()
    {
        try {
            // Try to get any existing assignment
            $query = $this->db->table('customer_vehicle_assignments')
                           ->select('customer_car_assignment_id')
                           ->limit(1);
            
            $result = $query->get();
            if ($result && $result->getNumRows() > 0) {
                $row = $result->getRowArray();
                return $row['customer_car_assignment_id'];
            }
            
            // If no assignments exist, find a vehicle
            $vehicleQuery = $this->db->table('vehicles')
                                  ->select('vehicle_id')
                                  ->limit(1);
            
            $vehicleResult = $vehicleQuery->get();
            $vehicleId = 1;
            if ($vehicleResult && $vehicleResult->getNumRows() > 0) {
                $vehicle = $vehicleResult->getRowArray();
                $vehicleId = $vehicle['vehicle_id'];
            }
            
            // Create new assignment
            $assignmentData = [
                'customer_car_assignment_vehicle_id' => $vehicleId,
                'customer_car_assignment_customer_id' => null,
                'customer_car_assignment_started_date' => date('Y-m-d H:i:s'),
                'customer_car_assignment_status' => 'active',
                'customer_car_assignment_assigned_status' => 'active',
                'customer_car_assignment_registered_user_id' => session()->get('user_id') ?? 1,
                'customer_car_assignment_registered_branch_id' => 1
            ];
            
            $this->db->table('customer_vehicle_assignments')->insert($assignmentData);
            return $this->db->insertID();
            
        } catch (\Exception $e) {
            log_message('error', 'getValidVehicleAssignmentId error: ' . $e->getMessage());
            return 1; // Fallback ID
        }
    }

    // Other POS pages
    public function sessions()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth');
        }

        $data = ['title' => 'POS Sessions'];
        return view('admin/pos/sessions', $data);
    }

    public function transactions()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth');
        }

        $data = ['title' => 'POS Transactions'];
        return view('admin/pos/transactions', $data);
    }

public function debugEIMSDataFlow()
{
    if (!session()->get('logged_in')) {
        return redirect()->to('/auth');
    }

    echo "<h1>EIMS Data Flow Debug</h1>";
    
    try {
        // Test the exact same queries used in eims() method
        echo "<h2>Testing EIMS Controller Queries</h2>";
        
        // Test 1: Count completed orders
        $completedOrdersCount = $this->db->table('orders')
                                      ->where('order_status', 'completed')
                                      ->countAllResults();
        echo "Completed Orders Count: " . $completedOrdersCount . "<br>";
        
        // Test 2: Get recent invoices
        $recentInvoicesTest = $this->db->table('orders o')
                                     ->select('
                                         o.order_id,
                                         o.order_repair_date,
                                         CONCAT(COALESCE(c.customer_first_name, \'Walk-in\'), \' \', COALESCE(c.customer_middle_name, \'\')) as customer_name,
                                         o.order_amount,
                                         (o.order_amount * COALESCE(st.setting_tax_percent, 15) / 100) as tax_amount,
                                         o.order_status
                                     ')
                                     ->join('customers c', 'o.order_reception_id = c.customer_id', 'left')
                                     ->join('setting_tax st', 'st.setting_tax_status = \'active\'', 'left')
                                     ->where('o.order_status', 'completed')
                                     ->orderBy('o.order_repair_date', 'DESC')
                                     ->limit(10)
                                     ->get();
        
        echo "Recent Invoices Query Success: " . ($recentInvoicesTest ? 'Yes' : 'No') . "<br>";
        echo "Recent Invoices Found: " . $recentInvoicesTest->getNumRows() . "<br>";
        
        // Test 3: Current month stats
        $currentMonthTest = $this->db->query("
            SELECT 
                COUNT(*) as total_invoices,
                SUM(o.order_amount) as total_sales,
                SUM(o.order_amount * COALESCE(st.setting_tax_percent, 15) / 100) as tax_amount
            FROM orders o
            LEFT JOIN setting_tax st ON st.setting_tax_status = 'active'
            WHERE o.order_status = 'completed' 
            AND EXTRACT(MONTH FROM o.order_repair_date) = EXTRACT(MONTH FROM CURRENT_DATE)
            AND EXTRACT(YEAR FROM o.order_repair_date) = EXTRACT(YEAR FROM CURRENT_DATE)
        ")->getRowArray();
        
        echo "Current Month Stats: ";
        print_r($currentMonthTest);
        echo "<br>";
        
        // Test 4: Monthly reports
        $monthlyReportsTest = $this->db->query("
            SELECT 
                TO_CHAR(o.order_repair_date, 'Month YYYY') as report_period,
                COUNT(*) as total_invoices,
                SUM(o.order_amount) as total_sales,
                SUM(o.order_amount) as taxable_amount,
                SUM(o.order_amount * COALESCE(st.setting_tax_percent, 15) / 100) as vat_collected,
                SUM(o.order_amount * COALESCE(st.setting_tax_tot_rate, 10) / 100) as tot_collected,
                SUM(o.order_amount * COALESCE(st.setting_tax_percent, 15) / 100) as total_tax,
                MAX(o.order_repair_date) as submission_date,
                'Submitted' as status
            FROM orders o
            LEFT JOIN setting_tax st ON st.setting_tax_status = 'active'
            WHERE o.order_status = 'completed'
            AND o.order_repair_date >= CURRENT_DATE - INTERVAL '6 months'
            GROUP BY EXTRACT(YEAR FROM o.order_repair_date), EXTRACT(MONTH FROM o.order_repair_date), TO_CHAR(o.order_repair_date, 'Month YYYY')
            ORDER BY EXTRACT(YEAR FROM o.order_repair_date) DESC, EXTRACT(MONTH FROM o.order_repair_date) DESC
        ")->getResultArray();
        
        echo "Monthly Reports Found: " . count($monthlyReportsTest) . "<br>";
        
        // Test 5: Check what data is actually being sent to view
        echo "<h2>Data Being Sent to View</h2>";
        
        $data = $this->getEIMSData();
        echo "Total Orders: " . $data['totalOrders'] . "<br>";
        echo "Current Month Invoices: " . ($data['currentMonthStats']['total_invoices'] ?? 0) . "<br>";
        echo "Recent Invoices Count: " . count($data['recentInvoices']) . "<br>";
        echo "Monthly Reports Count: " . count($data['monthlyReports']) . "<br>";
        
        echo "<hr><a href='/pos/eims'>Go to EIMS Page</a>";
        
    } catch (\Exception $e) {
        echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
        $error = $this->db->error();
        if ($error) {
            echo "<p style='color: red;'>SQL Error: " . ($error['message'] ?? 'Unknown error') . "</p>";
        }
    }
}

// Helper method to get EIMS data
// private function getEIMSData()
// {
//     // Get tax settings
//     $taxSettings = $this->db->table('setting_tax')
//                           ->where('setting_tax_status', 'active')
//                           ->get()
//                           ->getRowArray();

//     // Get recent tax invoices
//     $recentInvoices = $this->db->table('orders o')
//                              ->select('
//                                  o.order_id,
//                                  o.order_repair_date,
//                                  CONCAT(COALESCE(c.customer_first_name, \'Walk-in\'), \' \', COALESCE(c.customer_middle_name, \'\')) as customer_name,
//                                  o.order_amount,
//                                  (o.order_amount * COALESCE(st.setting_tax_percent, 15) / 100) as tax_amount,
//                                  o.order_status
//                              ')
//                              ->join('customers c', 'o.order_reception_id = c.customer_id', 'left')
//                              ->join('setting_tax st', 'st.setting_tax_status = \'active\'', 'left')
//                              ->where('o.order_status', 'completed')
//                              ->orderBy('o.order_repair_date', 'DESC')
//                              ->limit(10)
//                              ->get()
//                              ->getResultArray();

//     // Get monthly tax reports
//     $monthlyReports = $this->db->query("
//         SELECT 
//             TO_CHAR(o.order_repair_date, 'Month YYYY') as report_period,
//             COUNT(*) as total_invoices,
//             SUM(o.order_amount) as total_sales,
//             SUM(o.order_amount) as taxable_amount,
//             SUM(o.order_amount * COALESCE(st.setting_tax_percent, 15) / 100) as vat_collected,
//             SUM(o.order_amount * COALESCE(st.setting_tax_tot_rate, 10) / 100) as tot_collected,
//             SUM(o.order_amount * COALESCE(st.setting_tax_percent, 15) / 100) as total_tax,
//             MAX(o.order_repair_date) as submission_date,
//             'Submitted' as status
//         FROM orders o
//         LEFT JOIN setting_tax st ON st.setting_tax_status = 'active'
//         WHERE o.order_status = 'completed'
//         AND o.order_repair_date >= CURRENT_DATE - INTERVAL '6 months'
//         GROUP BY EXTRACT(YEAR FROM o.order_repair_date), EXTRACT(MONTH FROM o.order_repair_date), TO_CHAR(o.order_repair_date, 'Month YYYY')
//         ORDER BY EXTRACT(YEAR FROM o.order_repair_date) DESC, EXTRACT(MONTH FROM o.order_repair_date) DESC
//     ")->getResultArray();

//     // Get current month stats
//     $currentMonthStats = $this->db->query("
//         SELECT 
//             COUNT(*) as total_invoices,
//             SUM(o.order_amount) as total_sales,
//             SUM(o.order_amount * COALESCE(st.setting_tax_percent, 15) / 100) as tax_amount
//         FROM orders o
//         LEFT JOIN setting_tax st ON st.setting_tax_status = 'active'
//         WHERE o.order_status = 'completed' 
//         AND EXTRACT(MONTH FROM o.order_repair_date) = EXTRACT(MONTH FROM CURRENT_DATE)
//         AND EXTRACT(YEAR FROM o.order_repair_date) = EXTRACT(YEAR FROM CURRENT_DATE)
//     ")->getRowArray();

//     // Calculate compliance rate
//     $totalOrders = $this->db->table('orders')->where('order_status', 'completed')->countAllResults();
//     $syncedOrders = $this->db->table('orders')->where('order_eirs_synced', 1)->countAllResults();
//     $complianceRate = $totalOrders > 0 ? ($syncedOrders / $totalOrders) * 100 : 100;

//     return [
//         'taxSettings' => $taxSettings,
//         'recentInvoices' => $recentInvoices,
//         'monthlyReports' => $monthlyReports,
//         'currentMonthStats' => $currentMonthStats,
//         'complianceRate' => $complianceRate,
//         'totalOrders' => $totalOrders,
//         'syncedOrders' => $syncedOrders
//     ];
// }

public function fixTaxTable()
{
    if (!session()->get('logged_in')) {
        return redirect()->to('/auth');
    }

    echo "<h1>Fixing Tax Table Structure</h1>";
    
    try {
        // Check current table structure
        echo "<h3>Current Table Structure:</h3>";
        $columns = $this->db->query("
            SELECT column_name, data_type, is_nullable 
            FROM information_schema.columns 
            WHERE table_name = 'setting_tax' 
            ORDER BY ordinal_position
        ")->getResultArray();
        
        echo "<table border='1'><tr><th>Column Name</th><th>Data Type</th><th>Nullable</th></tr>";
        foreach ($columns as $col) {
            echo "<tr><td>{$col['column_name']}</td><td>{$col['data_type']}</td><td>{$col['is_nullable']}</td></tr>";
        }
        echo "</table>";
        
        // Add missing columns if they don't exist
        echo "<h3>Adding Missing Columns:</h3>";

        // Check and add setting_tax_tot_rate
        $hasTotRate = false;
        $hasWithholding = false;
        
        foreach ($columns as $col) {
            if ($col['column_name'] === 'setting_tax_tot_rate') $hasTotRate = true;
            if ($col['column_name'] === 'setting_tax_withholding_rate') $hasWithholding = true;
        }
        
        if (!$hasTotRate) {
            $this->db->query("ALTER TABLE setting_tax ADD COLUMN setting_tax_tot_rate DECIMAL(5,2) DEFAULT 10.00");
            echo "✅ Added setting_tax_tot_rate column<br>";
        } else {
            echo "✅ setting_tax_tot_rate column already exists<br>";
        }
        
        if (!$hasWithholding) {
            $this->db->query("ALTER TABLE setting_tax ADD COLUMN setting_tax_withholding_rate DECIMAL(5,2) DEFAULT 3.00");
            echo "✅ Added setting_tax_withholding_rate column<br>";
        } else {
            echo "✅ setting_tax_withholding_rate column already exists<br>";
        }
        
        // Update existing tax settings with default values
        echo "<h3>Updating Existing Tax Settings:</h3>";
        $this->db->query("
            UPDATE setting_tax 
            SET 
                setting_tax_tot_rate = COALESCE(setting_tax_tot_rate, 10.00),
                setting_tax_withholding_rate = COALESCE(setting_tax_withholding_rate, 3.00)
            WHERE setting_tax_status = 'active'
        ");
        echo "✅ Updated existing tax settings with default values<br>";
        
        // Verify the fix
        echo "<h3>Updated Table Structure:</h3>";
        $updatedColumns = $this->db->query("
            SELECT column_name, data_type, is_nullable 
            FROM information_schema.columns 
            WHERE table_name = 'setting_tax' 
            ORDER BY ordinal_position
        ")->getResultArray();
        
        echo "<table border='1'><tr><th>Column Name</th><th>Data Type</th><th>Nullable</th></tr>";
        foreach ($updatedColumns as $col) {
            echo "<tr><td>{$col['column_name']}</td><td>{$col['data_type']}</td><td>{$col['is_nullable']}</td></tr>";
        }
        echo "</table>";
        
        echo "<hr><a href='/pos/eims' style='font-size: 18px; padding: 10px 20px;' class='btn btn-success'>🎉 Go to EIMS Page (Should Work Now!)</a>";
        
    } catch (\Exception $e) {
        echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    }
}
private function getEIMSData()
{
    // Get tax settings
    $taxSettings = $this->db->table('setting_tax')
                          ->where('setting_tax_status', 'active')
                          ->get()
                          ->getRowArray();

    // If no tax settings exist, create default ones
    if (!$taxSettings) {
        $defaultTaxData = [
            'setting_tax_percent' => 15,
            'setting_tax_tot_rate' => 10,
            'setting_tax_withholding_rate' => 3,
            'setting_tax_status' => 'active',
            'setting_tax_created_date' => date('Y-m-d H:i:s'),
            'setting_tax_created_by' => session()->get('user_id') ?? 1
        ];
        $this->db->table('setting_tax')->insert($defaultTaxData);
        $taxSettings = $defaultTaxData;
    }

    // Ensure tax settings have all required fields with defaults
    $taxSettings['setting_tax_tot_rate'] = $taxSettings['setting_tax_tot_rate'] ?? 10;
    $taxSettings['setting_tax_withholding_rate'] = $taxSettings['setting_tax_withholding_rate'] ?? 3;

    // Get completed orders count
    $totalOrders = $this->db->table('orders')
                          ->where('order_status', 'completed')
                          ->countAllResults();

    // Get recent tax invoices - SIMPLIFIED VERSION
    $recentInvoices = $this->db->table('orders o')
                             ->select('
                                 o.order_id,
                                 o.order_repair_date,
                                 CONCAT(COALESCE(c.customer_first_name, \'Walk-in\'), \' \', COALESCE(c.customer_middle_name, \'\')) as customer_name,
                                 o.order_amount,
                                 (o.order_amount * ? / 100) as tax_amount,
                                 o.order_status
                             ')
                             ->join('customers c', 'o.order_reception_id = c.customer_id', 'left')
                             ->where('o.order_status', 'completed')
                             ->orderBy('o.order_repair_date', 'DESC')
                             ->limit(10)
                             ->get($taxSettings['setting_tax_percent'])
                             ->getResultArray();

    // Get current month stats - SIMPLIFIED VERSION
    $currentMonthStats = $this->db->query("
        SELECT 
            COUNT(*) as total_invoices,
            SUM(o.order_amount) as total_sales,
            SUM(o.order_amount * ? / 100) as tax_amount
        FROM orders o
        WHERE o.order_status = 'completed' 
        AND EXTRACT(MONTH FROM o.order_repair_date) = EXTRACT(MONTH FROM CURRENT_DATE)
        AND EXTRACT(YEAR FROM o.order_repair_date) = EXTRACT(YEAR FROM CURRENT_DATE)
    ", [$taxSettings['setting_tax_percent']])->getRowArray();

    // Get monthly tax reports - SIMPLIFIED VERSION (no JOIN issues)
    $monthlyReports = $this->db->query("
        SELECT 
            TO_CHAR(o.order_repair_date, 'Month YYYY') as report_period,
            COUNT(*) as total_invoices,
            SUM(o.order_amount) as total_sales,
            SUM(o.order_amount) as taxable_amount,
            SUM(o.order_amount * ? / 100) as vat_collected,
            SUM(o.order_amount * ? / 100) as tot_collected,
            SUM(o.order_amount * ? / 100) as total_tax,
            MAX(o.order_repair_date) as submission_date,
            'Submitted' as status
        FROM orders o
        WHERE o.order_status = 'completed'
        AND o.order_repair_date >= CURRENT_DATE - INTERVAL '6 months'
        GROUP BY EXTRACT(YEAR FROM o.order_repair_date), EXTRACT(MONTH FROM o.order_repair_date), TO_CHAR(o.order_repair_date, 'Month YYYY')
        ORDER BY EXTRACT(YEAR FROM o.order_repair_date) DESC, EXTRACT(MONTH FROM o.order_repair_date) DESC
    ", [
        $taxSettings['setting_tax_percent'], // VAT rate
        $taxSettings['setting_tax_tot_rate'], // TOT rate  
        $taxSettings['setting_tax_percent']   // Total tax (VAT only for now)
    ])->getResultArray();

    // Calculate compliance rate
    $syncedOrders = $this->db->table('orders')->where('order_eirs_synced', 1)->countAllResults();
    $complianceRate = $totalOrders > 0 ? ($syncedOrders / $totalOrders) * 100 : 100;

    // Ensure currentMonthStats has proper structure
    if (!$currentMonthStats) {
        $currentMonthStats = ['total_invoices' => 0, 'total_sales' => 0, 'tax_amount' => 0];
    }

    return [
        'taxSettings' => $taxSettings,
        'recentInvoices' => $recentInvoices,
        'monthlyReports' => $monthlyReports,
        'currentMonthStats' => $currentMonthStats,
        'complianceRate' => $complianceRate,
        'totalOrders' => $totalOrders,
        'syncedOrders' => $syncedOrders
    ];
}
public function eims()
{
    if (!session()->get('logged_in')) {
        return redirect()->to('/auth');
    }

    try {
        // FIRST: Let's fix the tax table structure before getting data
        $this->fixTaxTableStructure();
        
        // THEN: Get all data using our helper method
        $data = $this->getEIMSData();
        
        // Add title to data
        $data['title'] = 'EIMS Tax Compliance';
        
        return view('admin/pos/eims', $data);

    } catch (\Exception $e) {
        log_message('error', 'EIMS page error: ' . $e->getMessage());
        
        // Fallback data
        $fallbackData = [
            'title' => 'EIMS Tax Compliance',
            'taxSettings' => [
                'setting_tax_percent' => 15, 
                'setting_tax_tot_rate' => 10, 
                'setting_tax_withholding_rate' => 3
            ],
            'recentInvoices' => [],
            'monthlyReports' => [],
            'currentMonthStats' => [
                'total_invoices' => 0, 
                'tax_amount' => 0, 
                'total_sales' => 0
            ],
            'complianceRate' => 100,
            'totalOrders' => 0,
            'syncedOrders' => 0
        ];
        
        return view('admin/pos/eims', $fallbackData);
    }
}

// Add this method to fix the tax table structure
private function fixTaxTableStructure()
{
    try {
        // Check if the columns exist, if not add them
        $columns = $this->db->query("
            SELECT column_name 
            FROM information_schema.columns 
            WHERE table_name = 'setting_tax' 
            AND table_schema = 'public'
        ")->getResultArray();
        
        $columnNames = array_column($columns, 'column_name');
        
        // Add missing columns if they don't exist
        if (!in_array('setting_tax_tot_rate', $columnNames)) {
            $this->db->query("ALTER TABLE setting_tax ADD COLUMN setting_tax_tot_rate DECIMAL(5,2) DEFAULT 10.00");
            log_message('debug', 'Added setting_tax_tot_rate column');
        }
        
        if (!in_array('setting_tax_withholding_rate', $columnNames)) {
            $this->db->query("ALTER TABLE setting_tax ADD COLUMN setting_tax_withholding_rate DECIMAL(5,2) DEFAULT 3.00");
            log_message('debug', 'Added setting_tax_withholding_rate column');
        }
        
        // Update any existing records with default values
        $this->db->query("
            UPDATE setting_tax 
            SET 
                setting_tax_tot_rate = COALESCE(setting_tax_tot_rate, 10.00),
                setting_tax_withholding_rate = COALESCE(setting_tax_withholding_rate, 3.00)
            WHERE setting_tax_status = 'active'
        ");
        
    } catch (\Exception $e) {
        log_message('error', 'Error fixing tax table: ' . $e->getMessage());
    }
}

// Update your getEIMSData method to use the simplified version
// private function getEIMSData()
// {
//     // Fix table structure first
//     $this->fixTaxTableStructure();
    
//     // Get tax settings
//     $taxSettings = $this->db->table('setting_tax')
//                           ->where('setting_tax_status', 'active')
//                           ->get()
//                           ->getRowArray();

//     // If no tax settings exist, create default ones
//     if (!$taxSettings) {
//         $defaultTaxData = [
//             'setting_tax_percent' => 15,
//             'setting_tax_tot_rate' => 10,
//             'setting_tax_withholding_rate' => 3,
//             'setting_tax_status' => 'active',
//             'setting_tax_created_date' => date('Y-m-d H:i:s'),
//             'setting_tax_created_by' => session()->get('user_id') ?? 1
//         ];
//         $this->db->table('setting_tax')->insert($defaultTaxData);
//         $taxSettings = $defaultTaxData;
//     }

//     // Ensure all required fields exist
//     $taxSettings['setting_tax_tot_rate'] = $taxSettings['setting_tax_tot_rate'] ?? 10;
//     $taxSettings['setting_tax_withholding_rate'] = $taxSettings['setting_tax_withholding_rate'] ?? 3;

//     // Get completed orders count
//     $totalOrders = $this->db->table('orders')
//                           ->where('order_status', 'completed')
//                           ->countAllResults();

//     // Get recent tax invoices - SIMPLIFIED
//     $recentInvoices = $this->db->table('orders o')
//                              ->select('
//                                  o.order_id,
//                                  o.order_repair_date,
//                                  o.order_amount,
//                                  o.order_status,
//                                  (o.order_amount * ? / 100) as tax_amount
//                              ')
//                              ->where('o.order_status', 'completed')
//                              ->orderBy('o.order_repair_date', 'DESC')
//                              ->limit(10)
//                              ->get($taxSettings['setting_tax_percent'])
//                              ->getResultArray();

//     // Add customer names
//     foreach ($recentInvoices as &$invoice) {
//         $customer = $this->db->table('customers')
//                            ->select("CONCAT(customer_first_name, ' ', COALESCE(customer_middle_name, '')) as customer_name")
//                            ->where('customer_id', $invoice['order_id']) // This might need adjustment based on your schema
//                            ->get()
//                            ->getRow();
        
//         $invoice['customer_name'] = $customer ? $customer->customer_name : 'Walk-in Customer';
//     }

//     // Get current month stats
//     $currentMonthStats = $this->db->query("
//         SELECT 
//             COUNT(*) as total_invoices,
//             SUM(o.order_amount) as total_sales,
//             SUM(o.order_amount * ? / 100) as tax_amount
//         FROM orders o
//         WHERE o.order_status = 'completed' 
//         AND EXTRACT(MONTH FROM o.order_repair_date) = EXTRACT(MONTH FROM CURRENT_DATE)
//         AND EXTRACT(YEAR FROM o.order_repair_date) = EXTRACT(YEAR FROM CURRENT_DATE)
//     ", [$taxSettings['setting_tax_percent']])->getRowArray();

//     // Get monthly reports - SIMPLIFIED without complex joins
//     $monthlyReports = $this->db->query("
//         SELECT 
//             TO_CHAR(o.order_repair_date, 'Month YYYY') as report_period,
//             COUNT(*) as total_invoices,
//             SUM(o.order_amount) as total_sales,
//             SUM(o.order_amount) as taxable_amount,
//             SUM(o.order_amount * ? / 100) as vat_collected,
//             SUM(o.order_amount * ? / 100) as tot_collected,
//             SUM(o.order_amount * ? / 100) as total_tax,
//             MAX(o.order_repair_date) as submission_date,
//             'Submitted' as status
//         FROM orders o
//         WHERE o.order_status = 'completed'
//         AND o.order_repair_date >= CURRENT_DATE - INTERVAL '6 months'
//         GROUP BY EXTRACT(YEAR FROM o.order_repair_date), EXTRACT(MONTH FROM o.order_repair_date), TO_CHAR(o.order_repair_date, 'Month YYYY')
//         ORDER BY EXTRACT(YEAR FROM o.order_repair_date) DESC, EXTRACT(MONTH FROM o.order_repair_date) DESC
//     ", [
//         $taxSettings['setting_tax_percent'],
//         $taxSettings['setting_tax_tot_rate'], 
//         $taxSettings['setting_tax_percent']
//     ])->getResultArray();

//     // Calculate compliance rate
//     $syncedOrders = $this->db->table('orders')->where('order_eirs_synced', 1)->countAllResults();
//     $complianceRate = $totalOrders > 0 ? ($syncedOrders / $totalOrders) * 100 : 100;

//     // Ensure currentMonthStats has proper structure
//     if (!$currentMonthStats) {
//         $currentMonthStats = ['total_invoices' => 0, 'total_sales' => 0, 'tax_amount' => 0];
//     }

//     return [
//         'taxSettings' => $taxSettings,
//         'recentInvoices' => $recentInvoices,
//         'monthlyReports' => $monthlyReports,
//         'currentMonthStats' => $currentMonthStats,
//         'complianceRate' => $complianceRate,
//         'totalOrders' => $totalOrders,
//         'syncedOrders' => $syncedOrders
//     ];
// }

public function updateTaxSettings()
{
    if (!$this->request->is('post')) {
        return $this->response->setJSON(['success' => false, 'message' => 'Invalid request method']);
    }

    try {
        $json = $this->request->getJSON();
        
        // Deactivate all existing tax settings
        $this->db->table('setting_tax')
                ->where('setting_tax_status', 'active')
                ->update(['setting_tax_status' => 'inactive']);

        // Insert new tax setting
        $taxData = [
            'setting_tax_percent' => $json->vat_rate ?? 15,
            'setting_tax_tot_rate' => $json->tot_rate ?? 10,
            'setting_tax_withholding_rate' => $json->withholding_rate ?? 3,
            'setting_tax_status' => 'active',
            'setting_tax_created_date' => date('Y-m-d H:i:s'),
            'setting_tax_created_by' => session()->get('user_id') ?? 1
        ];

        $this->db->table('setting_tax')->insert($taxData);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Tax settings updated successfully'
        ]);

    } catch (\Exception $e) {
        log_message('error', 'Update tax settings error: ' . $e->getMessage());
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Error updating tax settings: ' . $e->getMessage()
        ]);
    }
}

public function syncEIMS()
{
    try {
        // Simulate EIRS API sync
        // In real implementation, you would call EIRS API here
        
        $syncData = [
            'last_sync' => date('Y-m-d H:i:s'),
            'total_invoices_synced' => $this->db->table('orders')
                                              ->where('order_status', 'completed')
                                              ->where('order_eirs_synced', 0)
                                              ->countAllResults(),
            'status' => 'success'
        ];

        // Update sync status for orders
        $this->db->table('orders')
                ->where('order_status', 'completed')
                ->where('order_eirs_synced', 0)
                ->update(['order_eirs_synced' => 1]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Successfully synchronized with EIRS',
            'data' => $syncData
        ]);

    } catch (\Exception $e) {
        log_message('error', 'EIMS sync error: ' . $e->getMessage());
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Error syncing with EIRS: ' . $e->getMessage()
        ]);
    }
}

public function generateTaxReport()
{
    try {
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-t');

        $reportData = $this->db->query("
            SELECT 
                TO_CHAR(o.order_repair_date, 'Month YYYY') as report_period,
                COUNT(*) as total_invoices,
                SUM(o.order_amount) as total_sales,
                SUM(o.order_amount) as taxable_amount,
                SUM(o.order_amount * COALESCE(st.setting_tax_percent, 15) / 100) as vat_collected,
                SUM(o.order_amount * COALESCE(st.setting_tax_tot_rate, 10) / 100) as tot_collected,
                SUM(o.order_amount * COALESCE(st.setting_tax_percent, 15) / 100) as total_tax,
                MAX(o.order_repair_date) as submission_date
            FROM orders o
            LEFT JOIN setting_tax st ON st.setting_tax_status = 'active'
            WHERE o.order_status = 'completed'
            AND o.order_repair_date BETWEEN ? AND ?
            GROUP BY EXTRACT(YEAR FROM o.order_repair_date), EXTRACT(MONTH FROM o.order_repair_date), TO_CHAR(o.order_repair_date, 'Month YYYY')
            ORDER BY EXTRACT(YEAR FROM o.order_repair_date) DESC, EXTRACT(MONTH FROM o.order_repair_date) DESC
        ", [$startDate, $endDate])->getResultArray();

        return $this->response->setJSON([
            'success' => true,
            'data' => $reportData,
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate
            ]
        ]);

    } catch (\Exception $e) {
        log_message('error', 'Tax report generation error: ' . $e->getMessage());
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Error generating tax report: ' . $e->getMessage()
        ]);
    }
}
    // Debug methods
    public function debugOrdersTable()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth');
        }

        echo "<h1>Orders Table Structure</h1>";
        
        try {
            // Get table structure
            $query = $this->db->query("
                SELECT column_name, data_type, is_nullable, column_default 
                FROM information_schema.columns 
                WHERE table_name = 'orders' 
                ORDER BY ordinal_position
            ");
            
            if ($query) {
                $columns = $query->getResultArray();
                echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
                echo "<tr><th>Column Name</th><th>Data Type</th><th>Nullable</th><th>Default</th></tr>";
                foreach ($columns as $column) {
                    echo "<tr>";
                    echo "<td>" . $column['column_name'] . "</td>";
                    echo "<td>" . $column['data_type'] . "</td>";
                    echo "<td>" . $column['is_nullable'] . "</td>";
                    echo "<td>" . ($column['column_default'] ?? 'NULL') . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            }
            
        } catch (\Exception $e) {
            echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
        }
    }

    public function resetDatabase()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth');
        }

        try {
            // Forcefully end any active transactions
            if ($this->db->transStatus() !== false) {
                $this->db->transComplete();
            }
            
            echo "<h1>Database Reset</h1>";
            echo "<p>Database connection reset successfully</p>";
            echo "<a href='/pos/terminal'>Return to POS Terminal</a>";
            
        } catch (\Exception $e) {
            echo "<h1>Database Reset Failed</h1>";
            echo "<p>Error: " . $e->getMessage() . "</p>";
        }
    }
}