<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ========== RESERVED ROUTES ==========
$routes->setDefaultController('Home');
$routes->setDefaultNamespace('App\Controllers');
$routes->set404Override();
$routes->setTranslateURIDashes(false);

// Clear any cached routes
if (is_file(WRITEPATH . 'cache/routes.cache')) {
    unlink(WRITEPATH . 'cache/routes.cache');
}

// ========== AUTH ROUTES ==========
$routes->GET('/', 'Home::index');


// Website route
$routes->GET('test-email', 'Home::send_test_email');


// Company Page
$routes->GET('company-dashboard', 'Company::dashboard');


//Admin Page
$routes->GET('auth', 'Auth::index');
$routes->POST('auth', 'Auth::login');


$routes->GET('auth/sign_out', 'Auth::sign_out');

// ========== DASHBOARD & FINANCE ==========
$routes->GET('dashboard', 'Dashboard::index');
$routes->GET('finance', 'Finance::index');
$routes->GET('order_invoice/(:num)', 'Finance::order_invoice/$1');
$routes->GET('order_info/(:num)', 'Finance::order_info/$1');

// ========== POS ROUTES ==========
// SIMPLE POS ROUTES - UPPERCASE METHODS
$routes->GET('pos', 'Pos::index');
$routes->GET('pos/sessions', 'Pos::sessions');
$routes->GET('pos/transactions', 'Pos::transactions');
$routes->GET('pos/eims', 'Pos::eims');
$routes->GET('pos/searchServices', 'Pos::searchServices');
$routes->GET('pos/getService/(:num)', 'Pos::getService/$1');
$routes->POST('pos/processServiceOrder', 'Pos::processServiceOrder');

// ========== DEBUG ROUTES ==========
$routes->GET('debug-simple', function() {
    return "Simple debug route works!";
});

$routes->GET('debug-set-session', function() {
    session()->set('logged_in', true);
    session()->set('user_id', 1);
    return "Session set! <a href='/pos'>Try POS</a>";
});

$routes->GET('debug-pos-test', function() {
    try {
        $pos = new \App\Controllers\Pos();
        return $pos->index();
    } catch (Exception $e) {
        return "Error: " . $e->getMessage();
    }
});

$routes->GET('debug-session-simple', function() {
    $session = session();
    $data = $session->get();
    
    echo "Session has logged_in: " . ($data['logged_in'] ?? 'NO') . "<br>";
    echo "Session has user_id: " . ($data['user_id'] ?? 'NO') . "<br>";
    echo "<a href='/pos'>Try POS</a>";
});

// ========== ESSENTIAL ROUTES ==========
$routes->GET('service', 'Setting::service');
$routes->POST('service', 'Setting::service');



// ========== USER MANAGEMENT ROUTES ==========
$routes->GET('users', 'Users::index');
$routes->POST('users', 'Users::index');
$routes->GET('users/profile/(:num)', 'Users::profile/$1');
$routes->GET('users/edit_profile/(:num)', 'Users::edit_profile/$1');
$routes->POST('users/edit_profile/(:num)', 'Users::edit_profile/$1');
$routes->GET('users/change_password', 'Users::change_password');
$routes->POST('users/change_password', 'Users::change_password');
$routes->POST('users/generate_user_name', 'Users::generate_user_name');
   


$routes->post('users/create_user', 'Users::create_user');
$routes->post('users/update_user', 'Users::update_user');
$routes->post('users/suspend_user', 'Users::suspend_user');
$routes->post('users/reactivate_user', 'Users::reactivate_user');
$routes->post('users/change_user_password', 'Users::change_user_password');





$routes->group('customers', function($routes) {
    $routes->get('/', 'Vehicle::index');
    $routes->get('new', 'Vehicle::new');
    $routes->post('create', 'Vehicle::create');
    $routes->get('view/(:num)', 'Vehicle::view/$1');
    $routes->get('edit/(:num)', 'Vehicle::edit/$1');
    $routes->post('update/(:num)', 'Vehicle::update/$1');
    $routes->post('suspend', 'Vehicle::suspend');
    $routes->post('reactivate', 'Vehicle::reactivate');
    $routes->get('search', 'Vehicle::search');
    $routes->get('status/(:any)', 'Vehicle::by_status/$1');
    $routes->get('delete/(:num)', 'Vehicle::delete/$1');
    $routes->get('export', 'Vehicle::export');
});



$routes->get('vehicle', 'Vehicle::index');
$routes->get('vehicle/index', 'Vehicle::index');



$routes->get('product', 'Order::product');
$routes->post('product', 'Order::product');

$routes->get('service', 'Order::service');
$routes->post('service', 'Order::service');

// API routes
$routes->get('orders/vehicle_info', 'Order::vehicle_info');
$routes->post('orders/estimationAPI', 'Order::estimationAPI');
$routes->get('orders/json', 'Order::json');
$routes->post('orders/orderInfo', 'Order::orderInfo');


$routes->get('inventory', 'Inventory::index');
$routes->post('inventory', 'Inventory::index');
$routes->get('inventory_item', 'Inventory::item');
$routes->post('inventory_item', 'Inventory::item');
$routes->get('inventory_history', 'Inventory::history');




$routes->get('inventory_type', 'InventoryType::index');
$routes->post('inventory_type', 'InventoryType::index');
 
// Test that routes work
$routes->get('purchase', 'Purchase::index');
$routes->post('purchase', 'Purchase::index');


// Employee Routes
$routes->get('employee', 'Employee::index');
$routes->post('employee', 'Employee::index'); // For form submissions
$routes->get('employee/register', 'Employee::register');
$routes->post('employee/register', 'Employee::register');
$routes->get('employee/attendance', 'Employee::attendance');
$routes->post('employee/attendance', 'Employee::attendance');
$routes->get('employee/payroll', 'Employee::payroll'); // This is the correct route
$routes->get('employee/edit/(:num)', 'Employee::edit/$1');
$routes->get('employee/profile/(:num)', 'Employee::profile/$1');

// Legacy routes for backward compatibility
$routes->get('new_employee', 'Employee::register');
$routes->get('employee_attendance', 'Employee::attendance');
$routes->get('view_employee/(:num)', 'Employee::profile/$1');
$routes->get('edit_employee/(:num)', 'Employee::edit/$1');
$routes->get('employee_payroll', 'Employee::payroll'); // Add this line


$routes->get('admin/employee/get-attendance-details', 'Admin\Employee::getAttendanceDetails');
$routes->post('admin/employee/process-payment', 'Admin\Employee::processPayment');


// Payroll routes - remove the parameterized route for now
$routes->get('admin/employee/payroll', 'Admin\Employee::payroll');

$routes->get('employee/attendance-report', 'Employee::attendanceReport');
$routes->get('test-fixed-route', 'Employee::attendanceReport');


// WORKING EMPLOYEE ROUTES
$routes->get('admin/employee/attendance', 'Employee::attendance');
$routes->get('admin/employee/attendance-report', 'Employee::attendanceReport');
$routes->get('admin/employee/payroll', 'Employee::payroll');


$routes->get('report', 'Report::index');
$routes->get('report/all_order_info', 'Report::all_order_info');
$routes->get('report/expiration_reminder', 'Report::expiration_reminder');
$routes->post('report/all_order_info', 'Report::all_order_info');
$routes->post('report/expiration_reminder', 'Report::expiration_reminder');

$routes->post('debug_update/(:num)', 'Vehicle::debugUpdate/$1');
// Vehicle Routes
$routes->get('customers', 'Vehicle::index');
$routes->get('new_vehicle', 'Vehicle::register');
$routes->post('new_vehicle', 'Vehicle::register');
$routes->get('edit_vehicle/(:num)', 'Vehicle::edit/$1');
$routes->post('edit_vehicle/(:num)', 'Vehicle::edit/$1');
$routes->get('view_vehicle/(:num)', 'Vehicle::profile/$1');
$routes->get('vehicle_history/(:num)', 'Vehicle::history/$1');
$routes->post('view_vehicle/(:num)', 'Vehicle::profile/$1');


// Report routes
$routes->get('report', 'Report::index');
$routes->get('report/tests', 'Report::tests');
$routes->get('report/finance', 'Report::finance');
$routes->match(['get', 'post'], 'report/all_order_info', 'Report::all_order_info');
$routes->get('report/expiration_reminder', 'Report::expiration_reminder');
$routes->get('report/report_one', 'Report::report_one');
$routes->get('report/donation', 'Report::donation');
$routes->get('report/volunteer', 'Report::volunteer');
$routes->get('report/donation_screenshoots', 'Report::donation_screenshoots');
$routes->get('report/service', 'Report::service');


// Settings Routes - MUST come first
$routes->GET('setting', 'Setting::index');
$routes->GET('general_setting', 'Setting::general_setting');
$routes->GET('service', 'Setting::service');
$routes->POST('service', 'Setting::service');
$routes->GET('vehicle_brand', 'Setting::vehicle_brand');
$routes->GET('branch', 'Setting::branch');
$routes->GET('second_r', 'Setting::second_r');
$routes->GET('fourth_r', 'Setting::fourth_r');
$routes->GET('inventory_type', 'Setting::inventory_type');
$routes->GET('service_role_association', 'Setting::service_role_association');
$routes->GET('tax', 'Setting::tax');
$routes->match(['GET', 'POST'], 'vehicle_brand', 'Setting::vehicle_brand');


$routes->match(['GET', 'POST'], 'branch', 'Setting::branch');
// Settings POST routes
$routes->POST('setting/discount', 'Setting::discount');
$routes->POST('setting/customer_reminder', 'Setting::customer_reminder');
$routes->POST('setting/oil_reminder', 'Setting::oil_reminder');



// $routes->get('testLayout', 'TestController::testLayout');

$routes->group('pos', ['filter' => 'auth'], function($routes) {
    $routes->get('/', [Pos::class, 'index']);
    $routes->get('order-info/(:num)', [Pos::class, 'orderInfo/$1']);
    $routes->get('order-invoice/(:num)', [Pos::class, 'orderInvoice/$1']);
    $routes->get('order-details/(:num)', [Pos::class, 'orderDetails/$1']);
});
$routes->get('debug-routes', 'Debug::routes');

// Add this to your Routes.php temporarily
$routes->get('test-layout-direct', function() {
    $data = [
        'title' => 'Direct Layout Test',
        'page_title' => 'Testing Layout Direct'
    ];
    return view('admin/test_layout', $data);
});
$routes->get('test-layout', 'Test::layout');
$routes->get('test-simple', 'Test::index');
$routes->get('test-dashboard', 'Test::dashboardTest');
$routes->get('debug-layouts', 'Debug::index');
$routes->get('debug_profile_view/(:num)', 'Vehicle::debugProfileView/$1');
// 404 Override



$routes->set404Override();

//  Finance Routes
$routes->get('finance/chart-of-accounts', 'Finance::chartOfAccounts');
$routes->get('finance/journal-entries', 'Finance::journalEntries');
$routes->get('finance/banking', 'Finance::banking');
$routes->get('finance/tax', 'Finance::tax');
$routes->get('finance/assets', 'Finance::assets');
$routes->get('finance/budgets', 'Finance::budgets');
$routes->get('finance/cash-flow', 'Finance::cashFlow');
$routes->get('finance/balance-sheet', 'Finance::balanceSheet');


// Advanced Finance Features
$routes->get('finance/advanced/dashboard', 'FinanceAdvanced::dashboard');
$routes->get('finance/advanced/bank-feeds', 'FinanceAdvanced::bankFeeds');
$routes->get('finance/advanced/recurring', 'FinanceAdvanced::recurringTransactions');
$routes->get('finance/advanced/client-portal', 'FinanceAdvanced::clientPortal');
$routes->get('finance/advanced/custom-reports', 'FinanceAdvanced::customReports');
$routes->get('finance/advanced/mobile-receipts', 'FinanceAdvanced::mobileReceipts');
$routes->get('finance/advanced/tax-efiling', 'FinanceAdvanced::taxEFiling');
$routes->get('finance/advanced/payment-gateways', 'FinanceAdvanced::paymentGateways');

// API Routes for bank integration
$routes->post('api/finance/bank-sync', 'FinanceAdvanced::syncBankData');
$routes->post('api/finance/upload-receipt', 'FinanceAdvanced::uploadReceipt');


// Debug routes
$routes->get('finance/debug-cash-flow', 'Finance::debugCashFlow');
$routes->get('finance/cash-flow-test', 'Finance::cashFlowTest');

// Manufacturing Routes
$routes->get('manufacturing/bom', 'Manufacturing::bom');
$routes->get('manufacturing/production-orders', 'Manufacturing::productionOrders');
$routes->get('manufacturing/production-planning', 'Manufacturing::productionPlanning');
$routes->get('manufacturing/quality', 'Manufacturing::quality');
$routes->get('manufacturing/costing', 'Manufacturing::costing');



// Fleet Management Routes
$routes->get('fleet', 'Fleet::index');
$routes->get('fleet/vehicles', 'Fleet::vehicles');
$routes->get('fleet/maintenance', 'Fleet::maintenance');
$routes->get('fleet/fuel', 'Fleet::fuel');
$routes->get('fleet/drivers', 'Fleet::drivers');
$routes->get('fleet/reports', 'Fleet::reports');

// Project Management Routes
$routes->get('projects', 'Projects::index');
$routes->get('projects/all', 'Projects::allProjects');
$routes->get('projects/tasks', 'Projects::tasks');
$routes->get('projects/gantt', 'Projects::gantt');
$routes->get('projects/timesheets', 'Projects::timesheets');
$routes->get('projects/reports', 'Projects::reports'); // Fixed route name
// AI Analytics Routes
$routes->get('analytics', 'Analytics::index');
$routes->get('analytics/predictions', 'Analytics::predictions');
$routes->get('analytics/insights', 'Analytics::insights');
$routes->get('analytics/reports', 'Analytics::reports');
$routes->get('analytics/chatbot', 'Analytics::chatbot');

// AI Specific Routes
$routes->get('ai/demand-forecast', 'Analytics::demandForecast');
$routes->get('ai/document-processing', 'Analytics::documentProcessing');
$routes->get('ai/recommendations', 'Analytics::recommendations');
$routes->get('ai/chatbot', 'Analytics::aiChatbot');

$routes->get('test-routes', 'Test::testRoutes');


$routes->group('sales', ['namespace' => 'App\Controllers'], function($routes) {
    // Dashboard
    $routes->get('dashboard', 'Sales::dashboard');
    
    // Leads & Opportunities
    $routes->get('leads', 'Sales::leads');
    $routes->get('leads/view/(:num)', 'Sales::viewLead/$1');
    $routes->post('leads/store', 'Sales::storeLead');
    $routes->post('leads/update/(:num)', 'Sales::updateLead/$1');
    $routes->get('leads/delete/(:num)', 'Sales::deleteLead/$1');
    
    // Quotations & Orders
    $routes->get('quotations', 'Sales::quotations');
    $routes->get('quotations/view/(:num)', 'Sales::viewQuotation/$1');
    $routes->post('quotations/store', 'Sales::storeQuotation');
    $routes->get('quotations/convert/(:num)', 'Sales::convertQuotation/$1');
    
    // Orders
    $routes->get('orders', 'Sales::orders');
    $routes->get('orders/view/(:num)', 'Sales::viewOrder/$1');
    $routes->post('orders/store', 'Sales::storeOrder');
    
    // Pricing & Catalog
    $routes->get('pricing', 'Sales::pricing');
    $routes->post('pricing/store_product', 'Sales::storeProduct');
    $routes->post('pricing/update_product/(:num)', 'Sales::updateProduct/$1');
    
    // Analytics
    $routes->get('analytics', 'Sales::analytics');
});

$routes->group('inventory', ['namespace' => 'App\Controllers'], function($routes) {
    // Dashboard
    $routes->get('dashboard', 'Inventory::dashboard');
    
    // Products & Stock
    $routes->get('products', 'Inventory::products');
    $routes->get('products/view/(:num)', 'Inventory::viewProduct/$1');
    $routes->post('products/store', 'Inventory::storeProduct');
    $routes->post('products/update/(:num)', 'Inventory::updateProduct/$1');
    $routes->get('products/delete/(:num)', 'Inventory::deleteProduct/$1');
    
    // Warehouses
    $routes->get('warehouses', 'Inventory::warehouses');
    $routes->post('warehouses/store', 'Inventory::storeWarehouse');
    
    // Stock Movements
    $routes->get('movements', 'Inventory::movements');
    $routes->post('movements/adjust', 'Inventory::adjustStock');
    $routes->post('movements/transfer', 'Inventory::transferStock');
    
    // Analytics
    $routes->get('analytics', 'Inventory::analytics');
    // Add to your existing inventory routes group
    $routes->group('inventory', ['namespace' => 'App\Controllers'], function($routes) {
    // ... existing routes ...
    
    // Automation & AI
    $routes->get('automation', 'Inventory::automation');
    $routes->get('forecasting', 'Inventory::forecasting');
    $routes->post('automation/settings', 'Inventory::saveAutomationSettings');
    $routes->post('forecasting/generate', 'Inventory::generateForecast');
    $routes->get('replenishment', 'Inventory::replenishment');
    $routes->post('replenishment/generate', 'Inventory::generateReplenishment');
});
});

$routes->get('pos/debug-eims-flow', 'Pos::debugEIMSDataFlow');




// EIMS Routes
$routes->get('pos/eims', 'Pos::eims');
$routes->post('pos/updateTaxSettings', 'Pos::updateTaxSettings');
$routes->post('pos/syncEIMS', 'Pos::syncEIMS');
$routes->get('pos/generateTaxReport', 'Pos::generateTaxReport');

// Debug and Fix Routes
$routes->get('pos/debug-eims', 'Pos::debugEIMSData');
$routes->get('pos/debug-eims-flow', 'Pos::debugEIMSDataFlow');
$routes->get('pos/fix-tax-table', 'Pos::fixTaxTable');
$routes->get('pos/test-db', 'Pos::testDatabase');

// Report Routes
$routes->get('report', 'Report::index');
$routes->match(['get', 'post'], 'all_order_info', 'Report::all_order_info');
$routes->match(['get', 'post'], 'expiration_reminder', 'Report::expiration_reminder');

// Report routes - UPPERCASE
$routes->GET('report/all_order_info', 'Report::all_order_info');
$routes->GET('all_order_info', 'Report::all_order_info');
$routes->GET('expiration_reminder', 'Report::expiration_reminder');
$routes->POST('report/all_order_info', 'Report::all_order_info');
$routes->POST('expiration_reminder', 'Report::expiration_reminder');


$routes->GET('debug-db-check', function() {
    $db = \Config\Database::connect();
    
    echo "<h1>Database Structure Check</h1>";
    
    // Check if tables exist
    $tables = $db->listTables();
    echo "<h2>Available Tables:</h2>";
    echo "<pre>";
    print_r($tables);
    echo "</pre>";
    
    // Check specific tables data
    $tablesToCheck = [
        'setting_services',
        'customers', 
        'vehicles',
        'employees',
        'branchs',
        'setting_vehicle_brands',
        'setting_tax'
    ];
    
    foreach ($tablesToCheck as $table) {
        echo "<h3>Table: $table</h3>";
        if (in_array($table, $tables)) {
            try {
                $data = $db->table($table)->get()->getResultArray();
                echo "Records found: " . count($data) . "<br>";
                if (count($data) > 0) {
                    echo "<pre>";
                    print_r(array_slice($data, 0, 3)); // Show first 3 records
                    echo "</pre>";
                }
            } catch (Exception $e) {
                echo "Error: " . $e->getMessage() . "<br>";
            }
        } else {
            echo "Table does not exist<br>";
        }
    }
});
$routes->get('pos-debug', 'Pos::debugData');

$routes->get('pos/debug-tables', 'Pos::debugTables');
$routes->get('pos/terminal', 'Pos::terminal');
$routes->get('pos/searchCustomers', 'Pos::searchCustomers');
$routes->get('pos/getCustomerVehicles/(:num)', 'Pos::getCustomerVehicles/$1');
$routes->post('pos/processOrder', 'Pos::processOrder');

// EIMS Routes
$routes->get('pos/eims', 'Pos::eims');
$routes->post('pos/updateTaxSettings', 'Pos::updateTaxSettings');
$routes->post('pos/syncEIMS', 'Pos::syncEIMS');
$routes->get('pos/generateTaxReport', 'Pos::generateTaxReport');

$routes->get('pos/debug-eims', 'Pos::debugEIMSData');





