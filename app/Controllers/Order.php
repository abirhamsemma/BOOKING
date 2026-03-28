<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Order extends BaseController
{
    public function __construct()
    {
        // Simple constructor for now
    }

  public function product()
{
    // Check if user is logged in
    if (!session()->get('logged_in')) {
        return redirect()->to('/auth');
    }

    try {
        // Load real data
        $data['vehicle_services'] = $this->settingServicePaymentModel->sql(
            "SELECT 
                *
                ,(select array_agg(voptions.c) AS product_payment_names
                    FROM ( SELECT inventory_products.inventory_product_name
                            FROM inventory_products
                            WHERE (inventory_products.inventory_product_id::text IN ( SELECT unnest(string_to_array(btrim(ss.setting_service_payment_inventory_products::text, '{}'::text), ','::text)) AS unnest
                                    FROM setting_service_payments ss
                                    WHERE ss.setting_service_payment_id = s.setting_service_payment_id))) voptions(c)) AS product_payment_names
                FROM setting_service_payments s
                WHERE setting_service_payment_status = 'active'
                order by setting_service_payment_id desc;"
        );

        $data['inventories'] = $this->inventoryModel
            ->where([
                'inventory_product_quantity>=' => 0,
                'inventory_branch_id' => session()->get('user_branch_id')
            ])
            ->orderBy('inventory_id', 'desc')
            ->findAll();

        $data['all_orders'] = $this->orderViewModel->getFinanceOrders();

        $data['users'] = $this->userModel
            ->select('user_id, user_first_name, user_middle_name, user_last_name, user_phone')
            ->where(['user_branch_id' => session()->get('user_branch_id')])
            ->orderBy('user_id', 'desc')
            ->findAll();

        return view('admin/order/product', $data);

    } catch (\Exception $e) {
        // Fallback to test data if there's an error
        log_message('error', 'Order product error: ' . $e->getMessage());
        
        $data = [
            'vehicle_services' => [],
            'inventories' => [],
            'all_orders' => [],
            'users' => [],
            'error' => 'Loading data, please refresh...'
        ];
        
        return view('admin/order/product', $data);
    }
}

// public function service()
// {
//     // Load the UserModel
//     $userModel = new \App\Models\Admin\UserModel();    
//     // Get all active users (or technicians/service staff)
//     $data['users'] = $userModel->where('status', 1)->findAll();
    
//     // Other data you might need
//     $data['vehicle_brands'] = $vehicleBrandModel->findAll();
//     $data['vehicle_services'] = $serviceModel->findAll();
//     $data['all_orders'] = $orderModel->getAllOrdersWithDetails();
    
//     return view('admin/order/service', $data);
// }

    public function vehicle_info()
    {
        return $this->response->setJSON([
            "result" => [
                "vehicle_id" => 1,
                "vehicle_vin" => "TESTVIN123",
                "customer_name" => "Test Customer",
                "customer_phone" => "123456789",
                "vehicle_engine_no" => "ENG123",
                "vehicle_plate_no" => "ABC123",
                "vehicle_manufactured_year" => "2020",
                "brand" => "Test Brand"
            ]
        ]);
    }

    public function estimationAPI()
    {
        return $this->response->setJSON([
            "result" => [
                "estimated_time" => 120,
                "estimated_price" => 5000,
                "services" => $this->request->getPost('id'),
                "all_needed_materials_id" => [],
                "all_needed_materials_name" => "Test Material",
                "active_materials_id" => [],
                "active_materials_name" => "Available Material",
                "inactive_materials_name" => "Unavailable Material",
                "inactive_materials_id" => []
            ]
        ]);
    }

    public function orderInfo()
    {
        return $this->response->setJSON([
            "result" => [
                "estimated_price" => 7500,
                "estimated_time" => 180,
                "services" => [],
                "active_materials_id" => [],
                "inactive_materials_id" => [],
                "all_needed_materials_id" => [],
                "inactive_materials_name" => "None",
                "active_materials_name" => "All Available",
                "all_needed_materials_name" => "Material 1, Material 2"
            ]
        ]);
    }

    public function json()
    {
        $data = [[
            'id' => 1,
            'text' => 'TESTVIN123'
        ]];

        return $this->response->setJSON([
            "results" => $data,
            "pagination" => ["more" => false]
        ]);
    }
}
        