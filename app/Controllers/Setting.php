<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Setting extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Settings - Booking',
            'active_menu' => 'settings'
        ];
        return view('admin/setting/index', $data);
    }

    public function service()
    {
        log_message('info', 'Setting::service() accessed successfully');
        
        $data = [
            'title' => 'Service - Booking',
            'active_menu' => 'settings'
        ];

        try {
            // Handle POST requests
            if ($this->request->getMethod() === 'POST') {
                return $this->handleServicePost();
            }

            // For GET requests
            $data['inventory_products'] = $this->getInventoryProducts();
            $data['services'] = $this->getServices();

        } catch (\Exception $e) {
            log_message('error', 'Service page error: ' . $e->getMessage());
            $data['services'] = [];
            $data['inventory_products'] = [];
            session()->setFlashdata('fail', 'Error loading service data');
        }

        return view('admin/setting/service', $data);
    }

    private function getInventoryProducts()
    {
        // Dummy data for testing
        return [
            (object)[
                'inventory_product_id' => 1, 
                'inventory_product_name' => 'Oil Filter', 
                'inventory_product_price' => 25.00
            ],
            (object)[
                'inventory_product_id' => 2, 
                'inventory_product_name' => 'Air Filter', 
                'inventory_product_price' => 15.00
            ],
            (object)[
                'inventory_product_id' => 3, 
                'inventory_product_name' => 'Spark Plug', 
                'inventory_product_price' => 8.00
            ],
        ];
    }

    private function getServices()
    {
        // Dummy data for testing
        return [
            (object)[
                'setting_service_payment_id' => 1,
                'setting_service_payment_name' => 'Basic Service',
                'setting_service_payment_service_type' => 1,
                'setting_service_payment_product_type' => 1,
                'product_payment_names' => '{"Oil Filter", "Air Filter"}',
                'setting_service_payment_price' => 100.00,
                'setting_service_payment_time' => 60,
                'setting_service_payment_description' => 'Basic maintenance service',
                'setting_service_payment_created_date' => date('Y-m-d H:i:s'),
                'setting_service_payment_status' => 'active',
                'setting_service_payment_inventory_products' => '{1,2}'
            ],
            (object)[
                'setting_service_payment_id' => 2,
                'setting_service_payment_name' => 'Premium Service',
                'setting_service_payment_service_type' => 2,
                'setting_service_payment_product_type' => 2,
                'product_payment_names' => '{"Spark Plug", "Air Filter"}',
                'setting_service_payment_price' => 200.00,
                'setting_service_payment_time' => 120,
                'setting_service_payment_description' => 'Premium maintenance service',
                'setting_service_payment_created_date' => date('Y-m-d H:i:s'),
                'setting_service_payment_status' => 'active',
                'setting_service_payment_inventory_products' => '{2,3}'
            ]
        ];
    }

    private function handleServicePost()
    {
        $action = $this->getServiceAction();
        
        try {
            switch ($action) {
                case 'new_service':
                    session()->setFlashdata('success', 'New service created successfully');
                    break;
                case 'edit_service':
                    session()->setFlashdata('success', 'Service updated successfully');
                    break;
                case 'suspend_service':
                    session()->setFlashdata('success', 'Service suspended successfully');
                    break;
                case 'reactivate_service':
                    session()->setFlashdata('success', 'Service reactivated successfully');
                    break;
                case 'delete_service':
                    session()->setFlashdata('success', 'Service deleted successfully');
                    break;
                default:
                    session()->setFlashdata('fail', 'Unknown action');
            }
        } catch (\Exception $e) {
            session()->setFlashdata('fail', 'Error: ' . $e->getMessage());
        }

        return redirect()->to('/service');
    }

    private function getServiceAction()
    {
        $posts = ['new_service', 'edit_service', 'suspend_service', 'reactivate_service', 'delete_service'];
        foreach ($posts as $action) {
            if ($this->request->getPost($action) !== null) {
                return $action;
            }
        }
        return 'unknown';
    }

    public function general_setting()
    {
        $data = ['title' => 'General Settings - Booking'];
        return view('admin/setting/general_setting', $data);
    }

  public function vehicle_brand()
{
    // Simple debug
    log_message('info', 'Vehicle brand page accessed');

    $data = [
        'title' => 'Vehicle Brand - Booking',
        'active_menu' => 'settings'
    ];

    try {
        // Handle POST requests
        if ($this->request->getMethod() === 'POST') {
            return $this->handleVehicleBrandPost();
        }

        // For GET requests - get sample brands data
        $data['brands'] = [
            (object)[
                'setting_vehicle_brand_id' => 1,
                'setting_vehicle_brand_name' => 'Toyota',
                'settings_vehicle_brand_created_date' => '2024-01-15 10:00:00',
                'settings_vehicle_brand_status' => 'active'
            ],
            (object)[
                'setting_vehicle_brand_id' => 2,
                'setting_vehicle_brand_name' => 'Honda',
                'settings_vehicle_brand_created_date' => '2024-01-10 14:30:00',
                'settings_vehicle_brand_status' => 'active'
            ],
            (object)[
                'setting_vehicle_brand_id' => 3,
                'setting_vehicle_brand_name' => 'BMW',
                'settings_vehicle_brand_created_date' => '2024-01-05 09:15:00',
                'settings_vehicle_brand_status' => 'suspended'
            ]
        ];

    } catch (\Exception $e) {
        log_message('error', 'Vehicle brand page error: ' . $e->getMessage());
        $data['brands'] = [];
    }

    // Load the brand view
    return view('admin/setting/brand', $data);
}

private function handleVehicleBrandPost()
{
    $action = $this->request->getPost('new_brand') ? 'new_brand' : 'unknown';
    
    if ($action === 'new_brand') {
        $brandName = $this->request->getPost('setting_vehicle_brand_name');
        session()->setFlashdata('success', "Brand '$brandName' created successfully (demo)");
    }

    return redirect()->to('/vehicle_brand');
}
    public function branch()
    {
        $data = [
            'title' => 'Vehicle Brand - Booking',
            'active_menu' => 'settings'
        ];

        try {
            // Handle POST requests
            if ($this->request->getMethod() === 'POST') {
                return $this->handleBranchPost();
            }

            // For GET requests - get brands data
            $data['brands'] = $this->getVehicleBrands();

        } catch (\Exception $e) {
            log_message('error', 'Branch page error: ' . $e->getMessage());
            $data['brands'] = [];
            session()->setFlashdata('fail', 'Error loading vehicle brand data');
        }

        return view('admin/setting/branch', $data);
    }

    private function getVehicleBrands()
    {
        try {
            // Sample data - replace with your actual model calls
            return [
                (object)[
                    'setting_vehicle_brand_id' => 1,
                    'setting_vehicle_brand_name' => 'Toyota',
                    'settings_vehicle_brand_created_date' => '2024-01-15 10:00:00',
                    'settings_vehicle_brand_status' => 'active'
                ],
                (object)[
                    'setting_vehicle_brand_id' => 2,
                    'setting_vehicle_brand_name' => 'Honda',
                    'settings_vehicle_brand_created_date' => '2024-01-10 14:30:00',
                    'settings_vehicle_brand_status' => 'active'
                ],
                (object)[
                    'setting_vehicle_brand_id' => 3,
                    'setting_vehicle_brand_name' => 'BMW',
                    'settings_vehicle_brand_created_date' => '2024-01-05 09:15:00',
                    'settings_vehicle_brand_status' => 'suspended'
                ],
                (object)[
                    'setting_vehicle_brand_id' => 4,
                    'setting_vehicle_brand_name' => 'Mercedes',
                    'settings_vehicle_brand_created_date' => '2024-01-20 08:45:00',
                    'settings_vehicle_brand_status' => 'active'
                ]
            ];
            
            // If you have database model, use this instead:
            /*
            if (class_exists('App\Models\Admin\SettingVehicleBrandModel')) {
                $model = new \App\Models\Admin\SettingVehicleBrandModel();
                return $model->orderBy('setting_vehicle_brand_id', 'DESC')->findAll();
            }
            */
            
        } catch (\Exception $e) {
            log_message('error', 'Get vehicle brands error: ' . $e->getMessage());
            return [];
        }
    }

    private function handleBranchPost()
    {
        $action = $this->getVehicleBrandAction();
        
        try {
            switch ($action) {
                case 'new_brand':
                    $brandName = $this->request->getPost('setting_vehicle_brand_name');
                    // Add to database here
                    session()->setFlashdata('success', "Brand '$brandName' created successfully");
                    break;
                    
                case 'edit_brand':
                    $brandId = $this->request->getPost('setting_vehicle_brand_id');
                    $brandName = $this->request->getPost('setting_vehicle_brand_name');
                    // Update in database here
                    session()->setFlashdata('success', "Brand '$brandName' updated successfully");
                    break;
                    
                case 'suspend_brand':
                    $brandId = $this->request->getPost('setting_vehicle_brand_id');
                    // Update status to 'suspended' in database
                    session()->setFlashdata('success', 'Brand suspended successfully');
                    break;
                    
                case 'reactivate_brand':
                    $brandId = $this->request->getPost('setting_vehicle_brand_id');
                    // Update status to 'active' in database
                    session()->setFlashdata('success', 'Brand reactivated successfully');
                    break;
                    
                case 'delete_brand':
                    $brandId = $this->request->getPost('setting_vehicle_brand_id');
                    // Delete from database here
                    session()->setFlashdata('success', 'Brand deleted successfully');
                    break;
                    
                default:
                    session()->setFlashdata('fail', 'Unknown action');
            }
        } catch (\Exception $e) {
            session()->setFlashdata('fail', 'Error: ' . $e->getMessage());
        }

        return redirect()->to('/branch');
    }

    private function getVehicleBrandAction()
    {
        $posts = ['new_brand', 'edit_brand', 'suspend_brand', 'reactivate_brand', 'delete_brand'];
        foreach ($posts as $action) {
            if ($this->request->getPost($action) !== null) {
                return $action;
            }
        }
        return 'unknown';
    }

   

    // public function service()
    // {
    //     $data = [
    //         'title' => 'Service - Booking',
    //         'active_menu' => 'settings'
    //     ];
    //     return view('admin/setting/service', $data);
    // }



    public function second_r()
    {
        return "Second R page - Under construction";
    }

    public function fourth_r()
    {
        return "Fourth R page - Under construction";
    }

    public function inventory_type()
    {
        return "Inventory Type page - Under construction";
    }

    public function service_role_association()
    {
        return "Service Role Association page - Under construction";
    }

    public function tax()
    {
        return "Tax page - Under construction";
    }
}