<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\admin\Order_model;
use App\Models\admin\Service_model;
use App\Models\admin\Order_view_model;

class Finance extends BaseController
{
    protected $db;
    protected $orderModel;
    protected $serviceModel;
    protected $orderViewModel;

    public function __construct()
    {
        helper('finance'); // Load the finance helper
   
    
        $this->db = \Config\Database::connect();
        $this->orderModel = new Order_model();
        $this->serviceModel = new Service_model();
        $this->orderViewModel = new Order_view_model();
    }

    /**
     * Payment status 
     * 1 = Pending
     * 2 = On Progress
     * 3 = Payment
     * 4 = Completed
     */
    public function index()
    {
        // Check if user is logged in
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth');
        }

        // Handle payment form submission
        if ($this->request->getPost('payment') !== null) {
            $image = '';
            
            if ($this->request->getPost('payment_type') == 'cash') {
                $image = '';
            } else {
                $file = $this->request->getFile('sleep_photo');
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move(ROOTPATH . 'public/uploads/sleep/', $newName);
                    $image = base_url('uploads/sleep/' . $newName);
                }
            }

            // Use the Order model to update (WRITE OPERATION)
            $this->orderModel->where('order_id', $this->request->getPost('order_id'))
                    ->set([
                        'order_status' => 'completed',
                        'order_payment_sleep' => $image,
                        'order_end_time' => date('d-m-Y H:i'),
                        'order_payment_type' => $this->request->getPost('payment_type'),
                        'order_finance_id' => session()->get('user_id')
                    ])->update();

            session()->setFlashdata('success', "Payment has been paid successfully.");
            return redirect()->to('/finance');
        }

        $data = [];
        
        // Get finance statistics using model's sql method
        $finance = $this->orderModel->sql("
            SELECT 
                COALESCE(sum(order_amount), 0) as all_amount,
                COALESCE((select sum(order_amount) as unpaid from orders where order_status != 'completed' and order_end_time::date = now()::date), 0) as unpaid,
                COALESCE((select sum(order_amount) as paid from orders where order_status = 'completed' and order_end_time::date = now()::date), 0) as paid
            FROM 
                orders
            where 
                order_end_time::date = now()::date
        ");
        
        $finance = !empty($finance) ? $finance[0] : null;
        $data['finance_paid'] = $finance->paid ?? 0;
        $data['finance_unpaid'] = $finance->unpaid ?? 0;
        $data['finance_all'] = $finance->all_amount ?? 0;

        // Get orders data
        $orders = $this->orderViewModel->getOrdersWithPaymentStatus();
        
        $data['all_orders'] = [];
        
        // REAL DATA FOR CARDS - Calculate from actual orders
        $today = date('Y-m-d');
        $cardStats = [
            'today_paid' => 0,
            'today_unpaid' => 0,
            'today_total' => 0,
            'total_orders' => 0,
            'completed_count' => 0,
            'pending_count' => 0,
            'on_payment_count' => 0,
            'active_count' => 0,
            'weekly_revenue' => 0,
            'monthly_revenue' => 0
        ];

        foreach ($orders as $order) {
            $services_name = '';
            if (isset($order['order_services'])) {
                $materials = str_replace(array('{','}'), array('',''), $order['order_services']);
                $new_material = explode(",", $materials);
                $services_name = $this->get_services_name($new_material);
            }

            $new_orders = [
                "order_id" => $order['order_id'] ?? '',
                "order_vehicle_assignment_id" => $order['order_vehicle_assignment_id'] ?? '',
                "order_repair_date" => $order['order_repair_date'] ?? '',
                "order_amount" => $order['order_amount'] ?? 0,
                "order_status" => $order['order_status'] ?? 'pending',
                "order_services" => $order['order_services'] ?? '',
                "order_store_tools" => $order['order_store_tools'] ?? '',
                "order_vehicle_kilometer" => $order['order_vehicle_kilometer'] ?? '',
                "order_vehicle_note" => $order['order_vehicle_note'] ?? '',
                "order_duration" => $this->con_min_days($order['order_duration'] ?? 0),
                "customer_car_assignment_vehicle_id" => $order['customer_car_assignment_vehicle_id'] ?? '',
                "customer_car_assignment_customer_id" => $order['customer_car_assignment_customer_id'] ?? '',
                "reception_name" => $order['reception_name'] ?? '',
                "technician_name" => $order['technician_name'] ?? '',
                "mechanic_name" => $order['mechanic_name'] ?? '',
                "settings_fourth_r_alignment" => $order['settings_fourth_r_alignment'] ?? '',
                "settings_second_r_alignment" => $order['settings_second_r_alignment'] ?? '',
                "customer_name" => ($order['customer_first_name'] ?? '') . ' ' . ($order['customer_middle_name'] ?? ''),
                "customer_phone" => $order['customer_phone'] ?? '',
                "vehicle_vin" => $order['vehicle_vin'] ?? '',
                "vehicle_plate_no" => $order['vehicle_plate_no'] ?? '',
                "setting_vehicle_brand_name" => $order['setting_vehicle_brand_name'] ?? '',
                "order_services_name" => $services_name,
                "order_payment_type" => $order['order_payment_type'] ?? '',
                "order_payment_sleep" => $order['order_payment_sleep'] ?? '',
                "finance_name" => $order['finance_name'] ?? ''
            ];
            array_push($data['all_orders'], $new_orders);

            // Calculate real statistics for cards
            $orderDate = date('Y-m-d', strtotime($order['order_repair_date'] ?? 'now'));
            $orderAmount = floatval($order['order_amount'] ?? 0);
            $orderStatus = $order['order_status'] ?? 'pending';

            // Total orders count
            $cardStats['total_orders']++;

            // Status counts
            switch ($orderStatus) {
                case 'completed':
                    $cardStats['completed_count']++;
                    if ($orderDate == $today) {
                        $cardStats['today_paid'] += $orderAmount;
                    }
                    break;
                case 'pending':
                    $cardStats['pending_count']++;
                    if ($orderDate == $today) {
                        $cardStats['today_unpaid'] += $orderAmount;
                    }
                    break;
                case 'on_payment':
                    $cardStats['on_payment_count']++;
                    if ($orderDate == $today) {
                        $cardStats['today_unpaid'] += $orderAmount;
                    }
                    break;
                case 'active':
                    $cardStats['active_count']++;
                    if ($orderDate == $today) {
                        $cardStats['today_unpaid'] += $orderAmount;
                    }
                    break;
            }

            // Today's total
            if ($orderDate == $today) {
                $cardStats['today_total'] += $orderAmount;
            }

            // Weekly revenue (last 7 days)
            $weekAgo = date('Y-m-d', strtotime('-7 days'));
            if ($orderDate >= $weekAgo && $orderStatus == 'completed') {
                $cardStats['weekly_revenue'] += $orderAmount;
            }

            // Monthly revenue (current month)
            $currentMonth = date('Y-m');
            if (date('Y-m', strtotime($orderDate)) == $currentMonth && $orderStatus == 'completed') {
                $cardStats['monthly_revenue'] += $orderAmount;
            }
        }

        // Assign real card data
        $data['finance_paid'] = $cardStats['today_paid'];
        $data['finance_unpaid'] = $cardStats['today_unpaid'];
        $data['finance_all'] = $cardStats['today_total'];
        $data['total_orders'] = $cardStats['total_orders'];
        $data['completed_count'] = $cardStats['completed_count'];
        $data['pending_count'] = $cardStats['pending_count'];
        $data['on_payment_count'] = $cardStats['on_payment_count'];
        $data['active_count'] = $cardStats['active_count'];
        $data['weekly_revenue'] = $cardStats['weekly_revenue'];
        $data['monthly_revenue'] = $cardStats['monthly_revenue'];

        $data['title'] = 'Finance Management - Booking';
        $data['user'] = [
            'name' => session()->get('user_full_name'),
            'role' => session()->get('user_role'),
            'branch' => session()->get('user_branch')
        ];

        return view('admin/finance/index', $data);
    }

    // ... rest of your methods remain the same (order_info, order_invoice, etc.)

    private function get_services_name($services)
    {
        $all_services = [];
        foreach ($services as $id) {
            $s_id = (int) $id;
            $s_name = preg_replace('/[0-9]+/', '', $id);
            
            $service_info = $this->serviceModel->where([
                'setting_service_status' => 'active',
                'setting_service_id' => $s_id,
            ])->first();

            if ($service_info) {
                if ($s_name == 'H') {
                    $name = ucwords($service_info['setting_service_name']) . ' (High)';
                } else if ($s_name == 'M') {
                    $name = ucwords($service_info['setting_service_name']) . ' (Medium)';
                } else if ($s_name == 'S') {
                    $name = ucwords($service_info['setting_service_name']) . ' (Low)';
                } else {
                    $name = ucwords($service_info['setting_service_name']);
                }
                array_push($all_services, $name);
            }
        }
        
        return implode(', ', $all_services);
    }

    private function con_min_days($minutes)
    {
        if (empty($minutes)) return '0 min';
        
        if ($minutes < 60) {
            return $minutes . ' min';
        } else if ($minutes < 1440) {
            $hours = floor($minutes / 60);
            $remaining_minutes = $minutes % 60;
            return $hours . ' hr ' . $remaining_minutes . ' min';
        } else {
            $days = floor($minutes / 1440);
            $remaining_hours = floor(($minutes % 1440) / 60);
            return $days . ' day ' . $remaining_hours . ' hr';
        }
    }













    public function chartOfAccounts()
    {
        $data = [
            'title' => 'Chart of Accounts',
            'page_title' => 'Chart of Accounts',
            'accounts' => $this->getSampleAccounts(),
            'active_menu' => 'finance'
        ];
        
        return view('admin/finance/chart_of_accounts', $data);
    }
    
    public function journalEntries()
    {
        $data = [
            'title' => 'Journal Entries',
            'page_title' => 'General Journal Entries',
            'entries' => $this->getSampleJournalEntries(),
            'active_menu' => 'finance'
        ];
        
        return view('admin/finance/journal_entries', $data);
    }
    
    public function banking()
    {
        $data = [
            'title' => 'Banking',
            'page_title' => 'Bank Accounts & Reconciliation',
            'bank_accounts' => $this->getSampleBankAccounts(),
            'transactions' => $this->getSampleBankTransactions(),
            'active_menu' => 'finance'
        ];
        
        return view('admin/finance/banking', $data);
    }
    
    public function tax()
    {
        $data = [
            'title' => 'Tax Management',
            'page_title' => 'Tax Management & Compliance',
            'tax_rates' => $this->getSampleTaxRates(),
            'tax_returns' => $this->getSampleTaxReturns(),
            'active_menu' => 'finance'
        ];
        
        return view('admin/finance/tax', $data);
    }
    
    public function assets()
    {
        $data = [
            'title' => 'Fixed Assets',
            'page_title' => 'Fixed Assets Management',
            'assets' => $this->getSampleAssets(),
            'depreciation' => $this->getSampleDepreciation(),
            'active_menu' => 'finance'
        ];
        
        return view('admin/finance/assets', $data);
    }
    
    public function budgets()
    {
        $data = [
            'title' => 'Budgets',
            'page_title' => 'Budget Planning & Management',
            'budgets' => $this->getSampleBudgets(),
            'variance' => $this->getSampleVariance(),
            'active_menu' => 'finance'
        ];
        
        return view('admin/finance/budgets', $data);
    }
    
    public function cashFlow()
    {
        $data = [
            'title' => 'Cash Flow Statement',
            'page_title' => 'Cash Flow Statement',
            'cash_flow' => $this->getSampleCashFlow(),
            'period' => 'Q1 2024',
            'active_menu' => 'finance'
        ];
        
        return view('admin/finance/cash_flow', $data);
    }
    
    public function balanceSheet()
    {
        $data = [
            'title' => 'Balance Sheet',
            'page_title' => 'Balance Sheet',
            'balance_sheet' => $this->getSampleBalanceSheet(),
            'period' => 'As of March 31, 2024',
            'active_menu' => 'finance'
        ];
        
        return view('admin/finance/balance_sheet', $data);
    }

    // Sample Data Methods - ALL NUMBERS AS FLOATS, NOT STRINGS
    private function getSampleAccounts()
    {
        return [
            ['account_code' => '1000', 'account_name' => 'Cash and Cash Equivalents', 'account_type' => 'Assets', 'balance' => '450,000.00', 'status' => 'Active'],
            ['account_code' => '1100', 'account_name' => 'Accounts Receivable', 'account_type' => 'Assets', 'balance' => '280,000.00', 'status' => 'Active'],
            ['account_code' => '1200', 'account_name' => 'Inventory', 'account_type' => 'Assets', 'balance' => '350,000.00', 'status' => 'Active'],
            ['account_code' => '2000', 'account_name' => 'Accounts Payable', 'account_type' => 'Liabilities', 'balance' => '180,000.00', 'status' => 'Active'],
            ['account_code' => '3000', 'account_name' => 'Owner\'s Equity', 'account_type' => 'Equity', 'balance' => '750,000.00', 'status' => 'Active'],
            ['account_code' => '4000', 'account_name' => 'Sales Revenue', 'account_type' => 'Revenue', 'balance' => '1,200,000.00', 'status' => 'Active']
        ];
    }
    
    private function getSampleJournalEntries()
    {
        return [
            ['entry_no' => 'JE-2024-001', 'date' => '2024-03-01', 'description' => 'Office supplies purchase', 'debit_account' => 'Office Expenses', 'credit_account' => 'Cash', 'amount' => '2,500.00', 'status' => 'Posted'],
            ['entry_no' => 'JE-2024-002', 'date' => '2024-03-05', 'description' => 'Equipment depreciation', 'debit_account' => 'Depreciation Expense', 'credit_account' => 'Accumulated Depreciation', 'amount' => '8,000.00', 'status' => 'Posted'],
            ['entry_no' => 'JE-2024-003', 'date' => '2024-03-10', 'description' => 'Sales revenue recognition', 'debit_account' => 'Accounts Receivable', 'credit_account' => 'Sales Revenue', 'amount' => '45,000.00', 'status' => 'Draft']
        ];
    }
    
    private function getSampleBankAccounts()
    {
        return [
            ['bank_name' => 'Commercial Bank of Ethiopia', 'account_number' => '100025487963', 'account_type' => 'Current Account', 'balance' => '250,000.00', 'currency' => 'ETB'],
            ['bank_name' => 'Dashen Bank', 'account_number' => '200036985214', 'account_type' => 'Savings Account', 'balance' => '150,000.00', 'currency' => 'ETB'],
            ['bank_name' => 'Awash Bank', 'account_number' => '300047896325', 'account_type' => 'Business Account', 'balance' => '350,000.00', 'currency' => 'USD']
        ];
    }
    
    private function getSampleBankTransactions()
    {
        return [
            ['date' => '2024-03-08', 'description' => 'Supplier Payment - XYZ Company', 'type' => 'Debit', 'amount' => '45,000.00', 'balance' => '205,000.00'],
            ['date' => '2024-03-07', 'description' => 'Customer Receipt - ABC Corp', 'type' => 'Credit', 'amount' => '80,000.00', 'balance' => '250,000.00'],
            ['date' => '2024-03-05', 'description' => 'Bank Charges', 'type' => 'Debit', 'amount' => '500.00', 'balance' => '170,000.00']
        ];
    }
    
    private function getSampleTaxRates()
    {
        return [
            ['tax_type' => 'VAT', 'rate' => '15%', 'applicable_to' => 'Goods and Services', 'filing_frequency' => 'Monthly'],
            ['tax_type' => 'Income Tax', 'rate' => '30%', 'applicable_to' => 'Business Profit', 'filing_frequency' => 'Annual'],
            ['tax_type' => 'Withholding Tax', 'rate' => '2%', 'applicable_to' => 'Payments to Suppliers', 'filing_frequency' => 'Monthly']
        ];
    }
    
    private function getSampleTaxReturns()
    {
        return [
            ['return_period' => 'February 2024', 'tax_type' => 'VAT', 'filing_date' => '2024-03-15', 'amount' => '45,000.00', 'status' => 'Filed'],
            ['return_period' => 'January 2024', 'tax_type' => 'VAT', 'filing_date' => '2024-02-15', 'amount' => '38,000.00', 'status' => 'Paid']
        ];
    }
    
    private function getSampleAssets()
    {
        return [
            ['asset_id' => 'AST-001', 'asset_name' => 'Delivery Truck', 'purchase_date' => '2023-01-15', 'purchase_cost' => '450,000.00', 'current_value' => '380,000.00', 'depreciation_method' => 'Straight Line'],
            ['asset_id' => 'AST-002', 'asset_name' => 'Office Furniture', 'purchase_date' => '2023-03-20', 'purchase_cost' => '120,000.00', 'current_value' => '95,000.00', 'depreciation_method' => 'Straight Line'],
            ['asset_id' => 'AST-003', 'asset_name' => 'Computer Equipment', 'purchase_date' => '2023-06-10', 'purchase_cost' => '85,000.00', 'current_value' => '65,000.00', 'depreciation_method' => 'Reducing Balance']
        ];
    }
    
    private function getSampleDepreciation()
    {
        return [
            ['asset_name' => 'Delivery Truck', 'period' => 'March 2024', 'depreciation_amount' => '7,500.00', 'accumulated_depreciation' => '70,000.00'],
            ['asset_name' => 'Office Furniture', 'period' => 'March 2024', 'depreciation_amount' => '2,000.00', 'accumulated_depreciation' => '25,000.00']
        ];
    }
    
    private function getSampleBudgets()
    {
        return [
            ['department' => 'Sales', 'account' => 'Advertising', 'budget_amount' => '50,000.00', 'actual_spent' => '45,000.00', 'variance' => '-5,000.00', 'variance_percent' => '-10%'],
            ['department' => 'Operations', 'account' => 'Supplies', 'budget_amount' => '30,000.00', 'actual_spent' => '35,000.00', 'variance' => '+5,000.00', 'variance_percent' => '+16.67%'],
            ['department' => 'Administration', 'account' => 'Utilities', 'budget_amount' => '15,000.00', 'actual_spent' => '14,000.00', 'variance' => '-1,000.00', 'variance_percent' => '-6.67%']
        ];
    }
    
    private function getSampleVariance()
    {
        return [
            'total_budget' => '500,000.00',
            'total_actual' => '485,000.00',
            'total_variance' => '-15,000.00',
            'variance_percent' => '-3%'
        ];
    }
    
    private function getSampleCashFlow()
    {
        return [
            'operating_activities' => [
                'net_income' => 150000.00, // FLOAT, not string
                'depreciation' => 25000.00, // FLOAT, not string
                'accounts_receivable' => -45000.00, // FLOAT, not string
                'accounts_payable' => 30000.00, // FLOAT, not string
                'net_cash_operations' => 160000.00 // FLOAT, not string
            ],
            'investing_activities' => [
                'equipment_purchase' => -80000.00, // FLOAT, not string
                'property_acquisition' => -120000.00, // FLOAT, not string
                'net_cash_investing' => -200000.00 // FLOAT, not string
            ],
            'financing_activities' => [
                'loan_proceeds' => 100000.00, // FLOAT, not string
                'dividends_paid' => -25000.00, // FLOAT, not string
                'net_cash_financing' => 75000.00 // FLOAT, not string
            ],
            'net_increase' => 35000.00, // FLOAT, not string
            'beginning_cash' => 150000.00, // FLOAT, not string
            'ending_cash' => 185000.00 // FLOAT, not string
        ];
    }
    
    private function getSampleBalanceSheet()
    {
        return [
            'assets' => [
                'current_assets' => [
                    'cash' => 185000.00, // FLOAT, not string
                    'accounts_receivable' => 280000.00, // FLOAT, not string
                    'inventory' => 350000.00, // FLOAT, not string
                    'total_current' => 815000.00 // FLOAT, not string
                ],
                'fixed_assets' => [
                    'property' => 500000.00, // FLOAT, not string
                    'equipment' => 250000.00, // FLOAT, not string
                    'accumulated_depreciation' => -95000.00, // FLOAT, not string
                    'total_fixed' => 655000.00 // FLOAT, not string
                ],
                'total_assets' => 1470000.00 // FLOAT, not string
            ],
            'liabilities' => [
                'current_liabilities' => [
                    'accounts_payable' => 180000.00, // FLOAT, not string
                    'short_term_loan' => 100000.00, // FLOAT, not string
                    'total_current' => 280000.00 // FLOAT, not string
                ],
                'long_term_liabilities' => [
                    'long_term_loan' => 300000.00, // FLOAT, not string
                    'total_long_term' => 300000.00 // FLOAT, not string
                ],
                'total_liabilities' => 580000.00 // FLOAT, not string
            ],
            'equity' => [
                'share_capital' => 500000.00, // FLOAT, not string
                'retained_earnings' => 390000.00, // FLOAT, not string
                'total_equity' => 890000.00 // FLOAT, not string
            ],
            'liabilities_equity_total' => 1470000.00 // FLOAT, not string
        ];
    }
    public function debugCashFlow()
{
    $cash_flow = $this->getSampleCashFlow();
    echo "<pre>";
    print_r($cash_flow);
    echo "</pre>";
    
    // Check the structure
    echo "<h3>Operating Activities Structure:</h3>";
    echo "<pre>";
    var_dump($cash_flow['operating_activities']);
    echo "</pre>";
    
    // Test accessing each key
    echo "<h3>Testing individual keys:</h3>";
    foreach ($cash_flow['operating_activities'] as $key => $value) {
        echo "Key: $key - Value: ";
        var_dump($value);
        echo "<br>";
    }
}
}