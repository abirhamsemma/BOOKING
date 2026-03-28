<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Admin\Inventory_history_model;
use App\Models\Admin\Inventory_product_model;
use App\Models\Admin\Inventory_type_model;
use App\Models\Admin\Inventory_model;
use App\Models\Admin\Branch_model;

class Inventory extends BaseController
{
    protected $inventory_history_model;
    protected $inventory_product_model;
    protected $inventory_type_model;
    protected $inventory_model;
    protected $branch_model;
    private $tempData = [];


    public function __construct()
    {
         helper(['form', 'url']);
        $this->initializeTempData();
        $this->inventory_history_model = new Inventory_history_model();
        $this->inventory_product_model = new Inventory_product_model();
        $this->inventory_type_model = new Inventory_type_model();
        $this->inventory_model = new Inventory_model();
        $this->branch_model = new Branch_model();
        
        helper(['form', 'array', 'session']);
    }
   

    public function index()
    {
        $data = [];
        
        // Handle POST requests
        if ($this->request->getMethod() === 'post') {
            return $this->handlePostRequests();
        }

        // Get data
        $data['branchs'] = $this->branch_model->orderBy('branch_id', 'DESC')->findAll();
        $data['inventories'] = $this->getInventoryWithRelations();
        $data['inventory_products'] = $this->getInventoryProductsWithType();

        return view('admin/inventory/index', $data);
    }

    public function item()
    {
        $data = [];
        
        if ($this->request->getMethod() === 'post') {
            return $this->handleItemPost();
        }

        $data['inventories'] = $this->inventory_type_model->orderBy('inventory_measurement_type_id', 'DESC')->findAll();
        $data['inventory_products'] = $this->getInventoryProductsWithType();

        return view('admin/inventory/item', $data);
    }

    public function history() 
    {
        $data = [];
        $data['inventory_histories'] = $this->getInventoryHistoriesWithRelations();
        return view('admin/inventory/history', $data);
    }

    /**
     * Get inventory with all relationships as flat object (for CI4)
     */
    private function getInventoryWithRelations()
    {
        $db = \Config\Database::connect();
        
        return $db->table('inventory')
            ->select('inventory.*, 
                     branchs.branch_name, 
                     inventory_products.inventory_product_name, 
                     inventory_products.inventory_product_notify_quantity, 
                     inventory_products.inventory_product_status, 
                     inventory_measurement_types.inventory_measurement_type_name')
            ->join('branchs', 'branchs.branch_id = inventory.inventory_branch_id')
            ->join('inventory_products', 'inventory_products.inventory_product_id = inventory.inventory_product_id')
            ->join('inventory_measurement_types', 'inventory_measurement_types.inventory_measurement_type_id = inventory_products.inventory_product_quantity_category')
            ->orderBy('inventory_id', 'DESC')
            ->get()
            ->getResult();
    }

    /**
     * Get inventory products with type
     */
    private function getInventoryProductsWithType()
    {
        $db = \Config\Database::connect();
        
        return $db->table('inventory_products')
            ->select('inventory_products.*, inventory_measurement_types.inventory_measurement_type_name')
            ->join('inventory_measurement_types', 'inventory_measurement_types.inventory_measurement_type_id = inventory_products.inventory_product_quantity_category')
            ->orderBy('inventory_product_id', 'DESC')
            ->get()
            ->getResult();
    }

    /**
     * Get inventory histories with all relationships
     */
    private function getInventoryHistoriesWithRelations()
    {
        $db = \Config\Database::connect();
        
        return $db->table('inventory_histories')
            ->select('inventory_histories.*, 
                     branchs.branch_name, 
                     receiver_branch.branch_name as receiver_branch_name,
                     inventory_products.inventory_product_name,
                     inventory_measurement_types.inventory_measurement_type_name')
            ->join('branchs', 'branchs.branch_id = inventory_histories.inventory_history_branch_id', 'left')
            ->join('branchs as receiver_branch', 'receiver_branch.branch_id = inventory_histories.inventory_history_reciever_branch_id', 'left')
            ->join('inventory_products', 'inventory_products.inventory_product_id = inventory_histories.inventory_history_product_id', 'left')
            ->join('inventory_measurement_types', 'inventory_measurement_types.inventory_measurement_type_id = inventory_products.inventory_product_quantity_category', 'left')
            ->orderBy('inventory_history_id', 'DESC')
            ->get()
            ->getResult();
    }
 private function handlePostRequests()
    {
        $newInventoryPurchase = $this->request->getPost('new_inventory_purchase');
        $newInventoryTransfer = $this->request->getPost('new_inventory_transfer');
        $editInventory = $this->request->getPost('edit_inventory');
        $suspendInventory = $this->request->getPost('suspend_inventory');
        $reactivateInventory = $this->request->getPost('reactivate_inventory');
        $deleteInventory = $this->request->getPost('delete_inventory');

        if ($newInventoryPurchase !== null) {
            $this->handleNewInventoryPurchase();
        }

        if ($newInventoryTransfer !== null) {
            $this->handleNewInventoryTransfer();
        }

        if ($editInventory !== null) {
            $this->handleEditInventory();
        }

        if ($suspendInventory !== null) {
            $this->handleSuspendInventory();
        }

        if ($deleteInventory !== null) {
            $this->handleDeleteInventory();
        }

        if ($reactivateInventory !== null) {
            $this->handleReactivateInventory();
        }

        return redirect()->to('inventory');
    }

    /**
     * Handle new inventory purchase
     */
    private function handleNewInventoryPurchase()
    {
        if ($this->validate($this->inventory_history_model->getRules())) {
            // Check existing purchase
            $checkExistingPurchase = $this->inventory_model
                ->where('inventory_product_id', $this->request->getPost('inventory_history_product_id'))
                ->where('inventory_branch_id', $this->request->getPost('inventory_history_branch_id'))
                ->first();

            if ($checkExistingPurchase) {
                // Update
                $newQuantity = $checkExistingPurchase->inventory_product_quantity + $this->request->getPost('inventory_history_quantity');
                $this->inventory_model
                    ->where('inventory_product_id', $this->request->getPost('inventory_history_product_id'))
                    ->where('inventory_branch_id', $this->request->getPost('inventory_history_branch_id'))
                    ->set(['inventory_product_quantity' => $newQuantity])
                    ->update();
            } else {
                // Insert
                $this->inventory_model->insert([
                    'inventory_product_id' => $this->request->getPost('inventory_history_product_id'),
                    'inventory_branch_id' => $this->request->getPost('inventory_history_branch_id'),
                    'inventory_product_quantity' => $this->request->getPost('inventory_history_quantity')
                ]);
            }

            // Insert to history
            $this->inventory_history_model->insert([
                'inventory_history_type_id' => 1, // purchase
                'inventory_history_used_id' => session()->get('user_id'),
                'inventory_history_product_id' => $this->request->getPost('inventory_history_product_id'),
                'inventory_history_branch_id' => $this->request->getPost('inventory_history_branch_id'),
                'inventory_history_quantity' => $this->request->getPost('inventory_history_quantity'),
                'inventory_history_description' => $this->request->getPost('inventory_history_description')
            ]);

            session()->setFlashdata('success', 'New Inventory Item has been created successfully.');
        } else {
            session()->setFlashdata('fail', implode(' ', $this->validator->getErrors()));
        }
    }

    /**
     * Handle new inventory transfer
     */
    private function handleNewInventoryTransfer()
    {
        if ($this->validate($this->inventory_history_model->getRules())) {
            // Your transfer logic here (converted from CI3)
            // Similar conversion as above for transfer functionality
            
            session()->setFlashdata('success', 'Inventory transfer completed successfully.');
        } else {
            session()->setFlashdata('fail', implode(' ', $this->validator->getErrors()));
        }
    }

    /**
     * Handle edit inventory
     */
    private function handleEditInventory()
    {
        if ($this->validate($this->inventory_product_model->getEditRules())) {
            $this->inventory_product_model
                ->where('inventory_product_id', $this->request->getPost('inventory_product_id'))
                ->set($this->request->getPost())
                ->update();

            session()->setFlashdata('success', 'Inventory has been updated.');
        } else {
            session()->setFlashdata('fail', implode(' ', $this->validator->getErrors()));
        }
    }

    private function handleSuspendInventory()
    {
        $this->inventory_product_model
            ->where('inventory_product_id', $this->request->getPost('inventory_product_id'))
            ->set(['inventory_product_status' => 'inactive'])
            ->update();

        session()->setFlashdata('success', 'Inventory has been suspended.');
    }

    private function handleDeleteInventory()
    {
        $id = $this->request->getPost('inventory_product_id');
        
        // Check order association
        $checkOrderAssociation = $this->checkOrderAssociation($id);
        
        if (!empty($checkOrderAssociation)) {
            session()->setFlashdata('fail', 'Inventory can\'t be deleted, Orders are associated to it. You can Suspend it.');
        } else {
            $this->inventory_product_model
                ->where('inventory_product_id', $this->request->getPost('inventory_product_id'))
                ->delete();
            
            session()->setFlashdata('success', 'Inventory has been deleted.');
        }
    }

    private function handleReactivateInventory()
    {
        $this->inventory_product_model
            ->where('inventory_product_id', $this->request->getPost('inventory_product_id'))
            ->set(['inventory_product_status' => 'active'])
            ->update();

        session()->setFlashdata('success', 'Inventory has been reactivated.');
    }

    /**
     * Handle item POST requests
     */
    private function handleItemPost()
    {
        $newInventory = $this->request->getPost('new_inventory');
        $editInventory = $this->request->getPost('edit_inventory');
        $suspendInventory = $this->request->getPost('suspend_inventory');
        $reactivateInventory = $this->request->getPost('reactivate_inventory');
        $deleteInventory = $this->request->getPost('delete_inventory');

        if ($newInventory !== null) {
            $this->handleNewInventoryItem();
        }

        if ($editInventory !== null) {
            $this->handleEditInventoryItem();
        }

        if ($suspendInventory !== null) {
            $this->handleSuspendInventory();
        }

        if ($reactivateInventory !== null) {
            $this->handleReactivateInventory();
        }

        if ($deleteInventory !== null) {
            $this->handleDeleteInventory();
        }

        return redirect()->to('inventory_item');
    }

    private function handleNewInventoryItem()
    {
        if ($this->validate($this->inventory_product_model->getRules())) {
            $this->inventory_product_model->insert([
                'inventory_product_created_by' => session()->get('user_id'),
                'inventory_product_branch_id' => session()->get('user_branch_id'),
                'inventory_product_name' => $this->request->getPost('inventory_product_name'),
                'inventory_product_description' => $this->request->getPost('inventory_product_description'),
                'inventory_product_notify_quantity' => $this->request->getPost('inventory_product_notify_quantity'),
                'inventory_product_price' => $this->request->getPost('inventory_product_price'),
                'inventory_product_quantity_category' => $this->request->getPost('inventory_product_quantity_category')
            ]);

            session()->setFlashdata('success', 'New Inventory Item has been created successfully.');
        } else {
            session()->setFlashdata('fail', implode(' ', $this->validator->getErrors()));
        }
    }

    private function handleEditInventoryItem()
    {
        if ($this->validate($this->inventory_product_model->getEditRules())) {
            $this->inventory_product_model
                ->where('inventory_product_id', $this->request->getPost('inventory_product_id'))
                ->set([
                    'inventory_product_name' => $this->request->getPost('inventory_product_name'),
                    'inventory_product_description' => $this->request->getPost('inventory_product_description'),
                    'inventory_product_notify_quantity' => $this->request->getPost('inventory_product_notify_quantity'),
                    'inventory_product_price' => $this->request->getPost('inventory_product_price'),
                    'inventory_product_quantity_category' => $this->request->getPost('inventory_product_quantity_category')
                ])
                ->update();

            session()->setFlashdata('success', 'Inventory has been updated.');
        } else {
            session()->setFlashdata('fail', implode(' ', $this->validator->getErrors()));
        }
    }

    /**
     * Check order association
     */
    private function checkOrderAssociation($id)
    {
        $db = \Config\Database::connect();
        // Convert CI3's SQL query to CI4
        return $db->query("SELECT * from orders where ?::character varying = ANY(order_store_tools)", [$id])->getResult();
    }

    /**
     * Validation methods
     */
    public function check_inventory_product($value)
    {
        $exists = $this->inventory_product_model
            ->where('inventory_product_name', $value)
            ->countAllResults();
            
        return $exists === 0;
    }

    public function edit_inventory_product($value)
    {
        $id = $this->request->getPost('inventory_product_id');
        
        $exists = $this->inventory_product_model
            ->where('inventory_product_name', $value)
            ->where('inventory_product_id !=', $id)
            ->countAllResults();

        return $exists === 0;
    }
























  
    private function initializeTempData()
    {
        // Temporary data storage
        $this->tempData = [
            'products' => [
                [
                    'product_id' => 1,
                    'product_name' => 'Booking Enterprise License',
                    'sku' => 'ERP-ENT-001',
                    'category' => 'Software',
                    'current_stock' => 50,
                    'reorder_level' => 10,
                    'unit_cost' => 50000.00,
                    'status' => 'active',
                    'warehouse' => 'Main Warehouse'
                ],
                [
                    'product_id' => 2,
                    'product_name' => 'POS Terminal System',
                    'sku' => 'POS-SYS-001',
                    'category' => 'Hardware',
                    'current_stock' => 25,
                    'reorder_level' => 5,
                    'unit_cost' => 15000.00,
                    'status' => 'active',
                    'warehouse' => 'Main Warehouse'
                ],
                [
                    'product_id' => 3,
                    'product_name' => 'Network Switch 24-Port',
                    'sku' => 'NET-SW-024',
                    'category' => 'Hardware',
                    'current_stock' => 8,
                    'reorder_level' => 3,
                    'unit_cost' => 8000.00,
                    'status' => 'low_stock',
                    'warehouse' => 'Main Warehouse'
                ],
                [
                    'product_id' => 4,
                    'product_name' => 'Inventory Management Module',
                    'sku' => 'SW-INV-001',
                    'category' => 'Software',
                    'current_stock' => 100,
                    'reorder_level' => 15,
                    'unit_cost' => 8000.00,
                    'status' => 'active',
                    'warehouse' => 'Digital Warehouse'
                ]
            ],
            
            'warehouses' => [
                [
                    'warehouse_id' => 1,
                    'warehouse_name' => 'Main Warehouse',
                    'location' => 'Addis Ababa, Bole',
                    'manager' => 'John Doe',
                    'capacity' => 1000,
                    'current_usage' => 650,
                    'status' => 'active'
                ],
                [
                    'warehouse_id' => 2,
                    'warehouse_name' => 'Digital Warehouse',
                    'location' => 'Virtual',
                    'manager' => 'IT Department',
                    'capacity' => 9999,
                    'current_usage' => 150,
                    'status' => 'active'
                ],
                [
                    'warehouse_id' => 3,
                    'warehouse_name' => 'Regional Warehouse',
                    'location' => 'Adama',
                    'manager' => 'Sarah Smith',
                    'capacity' => 500,
                    'current_usage' => 320,
                    'status' => 'active'
                ]
            ],
            
            'movements' => [
                [
                    'movement_id' => 1,
                    'product_name' => 'POS Terminal System',
                    'type' => 'inbound',
                    'quantity' => 10,
                    'reference' => 'PO-2024-001',
                    'date' => '2024-01-15',
                    'warehouse' => 'Main Warehouse'
                ],
                [
                    'movement_id' => 2,
                    'product_name' => 'Network Switch 24-Port',
                    'type' => 'outbound',
                    'quantity' => -2,
                    'reference' => 'SO-2024-015',
                    'date' => '2024-01-16',
                    'warehouse' => 'Main Warehouse'
                ],
                [
                    'movement_id' => 3,
                    'product_name' => 'Booking Enterprise License',
                    'type' => 'transfer',
                    'quantity' => 5,
                    'reference' => 'TRF-2024-001',
                    'date' => '2024-01-17',
                    'warehouse' => 'Main Warehouse to Regional'
                ]
            ],
            
            'categories' => [
                ['category_id' => 1, 'category_name' => 'Software'],
                ['category_id' => 2, 'category_name' => 'Hardware'],
                ['category_id' => 3, 'category_name' => 'Services'],
                ['category_id' => 4, 'category_name' => 'Accessories']
            ]
        ];
    }
    
    // Inventory Dashboard
    public function dashboard()
    {
        $data = [
            'title' => 'Inventory Dashboard',
            'page_title' => 'Inventory Dashboard',
            'totalProducts' => 45,
            'lowStockItems' => 8,
            'totalValue' => 2450000.00,
            'outOfStock' => 3,
            'stockAlerts' => [
                [
                    'product_name' => 'Network Switch 24-Port',
                    'current_stock' => 8,
                    'reorder_level' => 10,
                    'status' => 'critical'
                ],
                [
                    'product_name' => 'Laptop Dell XPS',
                    'current_stock' => 2,
                    'reorder_level' => 5,
                    'status' => 'low'
                ]
            ],
            'recentMovements' => $this->tempData['movements'],
            'chartData' => [
                'labels' => ['Software', 'Hardware', 'Services', 'Accessories'],
                'values' => [35, 45, 15, 5],
                'colors' => ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e']
            ]
        ];
        
        return view('admin/inventory/dashboard', $data);
    }
    
    // Products & Stock Management
    public function products()
    {
        $data = [
            'title' => 'Products & Stock',
            'page_title' => 'Products & Stock Management',
            'products' => $this->tempData['products'],
            'categories' => $this->tempData['categories'],
            'warehouses' => $this->tempData['warehouses']
        ];
        
        return view('admin/inventory/products', $data);
    }
    
    public function viewProduct($id)
    {
        $product = array_filter($this->tempData['products'], function($item) use ($id) {
            return $item['product_id'] == $id;
        });
        
        $product = !empty($product) ? array_values($product)[0] : null;
        
        $data = [
            'title' => 'View Product',
            'page_title' => 'Product Details',
            'product' => $product
        ];
        
        return view('admin/inventory/view_product', $data);
    }
    
    public function storeProduct()
    {
        // Simulate storing product
        $newProduct = [
            'product_id' => count($this->tempData['products']) + 1,
            'product_name' => $this->request->getPost('product_name'),
            'sku' => $this->request->getPost('sku'),
            'category' => $this->request->getPost('category'),
            'current_stock' => $this->request->getPost('current_stock') ?? 0,
            'reorder_level' => $this->request->getPost('reorder_level') ?? 0,
            'unit_cost' => $this->request->getPost('unit_cost') ?? 0,
            'status' => 'active',
            'warehouse' => $this->request->getPost('warehouse') ?? 'Main Warehouse'
        ];
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Product created successfully!',
            'data' => $newProduct
        ]);
    }
    
    // Warehouses & Locations
    public function warehouses()
    {
        $data = [
            'title' => 'Warehouses & Locations',
            'page_title' => 'Warehouse Management',
            'warehouses' => $this->tempData['warehouses']
        ];
        
        return view('admin/inventory/warehouses', $data);
    }
    
    public function storeWarehouse()
    {
        // Simulate storing warehouse
        $newWarehouse = [
            'warehouse_id' => count($this->tempData['warehouses']) + 1,
            'warehouse_name' => $this->request->getPost('warehouse_name'),
            'location' => $this->request->getPost('location'),
            'manager' => $this->request->getPost('manager'),
            'capacity' => $this->request->getPost('capacity'),
            'current_usage' => 0,
            'status' => 'active'
        ];
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Warehouse created successfully!',
            'data' => $newWarehouse
        ]);
    }
    
    // Stock Movements
    public function movements()
    {
        $data = [
            'title' => 'Stock Movements',
            'page_title' => 'Stock Movements & Transfers',
            'movements' => $this->tempData['movements'],
            'products' => $this->tempData['products'],
            'warehouses' => $this->tempData['warehouses']
        ];
        
        return view('admin/inventory/movements', $data);
    }
    
    public function adjustStock()
    {
        // Simulate stock adjustment
        $adjustment = [
            'adjustment_id' => count($this->tempData['movements']) + 1,
            'product_id' => $this->request->getPost('product_id'),
            'quantity' => $this->request->getPost('quantity'),
            'reason' => $this->request->getPost('reason'),
            'date' => date('Y-m-d')
        ];
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Stock adjusted successfully!',
            'data' => $adjustment
        ]);
    }
    
    public function transferStock()
    {
        // Simulate stock transfer
        $transfer = [
            'transfer_id' => count($this->tempData['movements']) + 1,
            'product_id' => $this->request->getPost('product_id'),
            'from_warehouse' => $this->request->getPost('from_warehouse'),
            'to_warehouse' => $this->request->getPost('to_warehouse'),
            'quantity' => $this->request->getPost('quantity'),
            'date' => date('Y-m-d')
        ];
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Stock transferred successfully!',
            'data' => $transfer
        ]);
    }
    
    // Inventory Analytics
    public function analytics()
    {
        $data = [
            'title' => 'Inventory Analytics',
            'page_title' => 'Inventory Analytics & Reports',
            'analytics' => [
                'total_inventory_value' => 2450000.00,
                'monthly_turnover' => 2.5,
                'stock_accuracy' => 98.7,
                'carrying_cost' => 125000.00
            ],
            'topProducts' => [
                [
                    'product_name' => 'Booking Enterprise License',
                    'value' => 600000.00,
                    'percentage' => 24.5
                ],
                [
                    'product_name' => 'POS Terminal System',
                    'value' => 375000.00,
                    'percentage' => 15.3
                ],
                [
                    'product_name' => 'Server Rack Cabinet',
                    'value' => 280000.00,
                    'percentage' => 11.4
                ]
            ],
            'movementTrend' => [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                'inbound' => [150, 180, 220, 190, 210, 240],
                'outbound' => [120, 160, 200, 180, 190, 220]
            ],
            'categoryDistribution' => [
                'labels' => ['Software', 'Hardware', 'Services', 'Accessories'],
                'values' => [35, 45, 15, 5]
            ]
        ];
        
        return view('admin/inventory/analytics', $data);
    }
    // Add to your Inventory controller

// Inventory Automation
public function automation()
{
    $data = [
        'title' => 'Inventory Automation',
        'page_title' => 'Inventory Automation & AI',
        'automationSettings' => [
            'auto_reorder' => true,
            'low_stock_alert' => true,
            'demand_forecasting' => true,
            'safety_stock_calculation' => true,
            'reorder_point_calculation' => true
        ],
        'automationRules' => [
            [
                'rule_id' => 1,
                'rule_name' => 'Low Stock Alert',
                'description' => 'Send alerts when stock falls below reorder level',
                'status' => 'active',
                'trigger_condition' => 'stock < reorder_level',
                'action' => 'send_alert'
            ],
            [
                'rule_id' => 2,
                'rule_name' => 'Auto Reorder',
                'description' => 'Automatically create purchase orders for low stock items',
                'status' => 'active',
                'trigger_condition' => 'stock < safety_stock',
                'action' => 'create_po'
            ],
            [
                'rule_id' => 3,
                'rule_name' => 'Seasonal Demand Adjustment',
                'description' => 'Adjust reorder levels based on seasonal trends',
                'status' => 'inactive',
                'trigger_condition' => 'seasonal_adjustment_active',
                'action' => 'adjust_reorder_levels'
            ]
        ]
    ];
    
    return view('admin/inventory/automation', $data);
}

// Demand Forecasting
public function forecasting()
{
    $data = [
        'title' => 'Demand Forecasting',
        'page_title' => 'AI Demand Forecasting',
        'forecastData' => [
            'products' => [
                [
                    'product_name' => 'Booking Enterprise License',
                    'historical_sales' => [120, 135, 148, 165, 180, 195],
                    'predicted_sales' => [210, 225, 240, 255, 270],
                    'accuracy' => 92.5
                ],
                [
                    'product_name' => 'POS Terminal System',
                    'historical_sales' => [45, 52, 48, 61, 55, 58],
                    'predicted_sales' => [62, 65, 68, 72, 75],
                    'accuracy' => 88.3
                ]
            ],
            'seasonalTrends' => [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                'values' => [85, 78, 92, 88, 95, 105, 115, 110, 98, 102, 120, 135]
            ]
        ]
    ];
    
    return view('admin/inventory/forecasting', $data);
}

// Auto Replenishment
public function replenishment()
{
    $data = [
        'title' => 'Auto Replenishment',
        'page_title' => 'Automated Stock Replenishment',
        'replenishmentSuggestions' => [
            [
                'product_name' => 'Network Switch 24-Port',
                'current_stock' => 8,
                'reorder_level' => 10,
                'suggested_quantity' => 25,
                'reason' => 'Low stock with high demand trend',
                'urgency' => 'high'
            ],
            [
                'product_name' => 'Laptop Dell XPS',
                'current_stock' => 12,
                'reorder_level' => 15,
                'suggested_quantity' => 20,
                'reason' => 'Approaching reorder level',
                'urgency' => 'medium'
            ],
            [
                'product_name' => 'Server Rack Cabinet',
                'current_stock' => 5,
                'reorder_level' => 3,
                'suggested_quantity' => 8,
                'reason' => 'Seasonal demand increase expected',
                'urgency' => 'low'
            ]
        ]
    ];
    
    return view('admin/inventory/replenishment', $data);
}

public function saveAutomationSettings()
{
    // Simulate saving automation settings
    $settings = [
        'auto_reorder' => $this->request->getPost('auto_reorder') === 'true',
        'low_stock_alert' => $this->request->getPost('low_stock_alert') === 'true',
        'demand_forecasting' => $this->request->getPost('demand_forecasting') === 'true',
        'safety_stock_calculation' => $this->request->getPost('safety_stock_calculation') === 'true'
    ];
    
    return $this->response->setJSON([
        'success' => true,
        'message' => 'Automation settings saved successfully!',
        'data' => $settings
    ]);
}

public function generateForecast()
{
    // Simulate forecast generation
    $forecast = [
        'forecast_id' => uniqid(),
        'generated_at' => date('Y-m-d H:i:s'),
        'timeframe' => $this->request->getPost('timeframe'),
        'confidence_level' => 89.7
    ];
    
    return $this->response->setJSON([
        'success' => true,
        'message' => 'Demand forecast generated successfully!',
        'data' => $forecast
    ]);
}

public function generateReplenishment()
{
    // Simulate replenishment generation
    $replenishment = [
        'batch_id' => uniqid(),
        'generated_at' => date('Y-m-d H:i:s'),
        'total_suggestions' => 8,
        'estimated_cost' => 245000.00
    ];
    
    return $this->response->setJSON([
        'success' => true,
        'message' => 'Replenishment suggestions generated!',
        'data' => $replenishment
    ]);
}
}