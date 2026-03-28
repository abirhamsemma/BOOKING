<?php
namespace App\Controllers;

use CodeIgniter\Controller;

class Sales extends Controller
{
    private $tempData = [];
    
    public function __construct()
    {
        helper(['form', 'url']);
        $this->initializeTempData();
    }
    
    private function initializeTempData()
    {
        // Temporary data storage (in real app, this would be from database)
        $this->tempData = [
            'leads' => [
                [
                    'lead_id' => 1,
                    'full_name' => 'John Smith',
                    'title' => 'Procurement Manager',
                    'company' => 'Ethio Telecom',
                    'phone' => '+251911223344',
                    'email' => 'john.smith@ethiotelecom.et',
                    'lead_source' => 'website',
                    'status' => 'qualified',
                    'estimated_value' => 150000.00,
                    'assigned_to_name' => 'Alice Johnson',
                    'notes' => 'Interested in bulk purchase of networking equipment',
                    'created_at' => '2024-01-15'
                ],
                [
                    'lead_id' => 2,
                    'full_name' => 'Maria Garcia',
                    'title' => 'IT Director',
                    'company' => 'Commercial Bank of Ethiopia',
                    'phone' => '+251922334455',
                    'email' => 'maria.garcia@cbe.com.et',
                    'lead_source' => 'referral',
                    'status' => 'contacted',
                    'estimated_value' => 75000.00,
                    'assigned_to_name' => 'Bob Wilson',
                    'notes' => 'Looking for software solutions',
                    'created_at' => '2024-01-18'
                ],
                [
                    'lead_id' => 3,
                    'full_name' => 'Ahmed Mohammed',
                    'title' => 'Operations Manager',
                    'company' => 'Awash Bank',
                    'phone' => '+251933445566',
                    'email' => 'ahmed.m@awashbank.com',
                    'lead_source' => 'cold_call',
                    'status' => 'new',
                    'estimated_value' => 50000.00,
                    'assigned_to_name' => 'Unassigned',
                    'notes' => 'Potential client for our ERP system',
                    'created_at' => '2024-01-20'
                ]
            ],
            
            'quotations' => [
                [
                    'quotation_id' => 1,
                    'quotation_number' => 'QT-2024-001',
                    'customer_name' => 'John Smith - Ethio Telecom',
                    'quotation_date' => '2024-01-10',
                    'expiry_date' => '2024-02-10',
                    'total_amount' => 145000.00,
                    'status' => 'sent'
                ],
                [
                    'quotation_id' => 2,
                    'quotation_number' => 'QT-2024-002',
                    'customer_name' => 'Maria Garcia - CBE',
                    'quotation_date' => '2024-01-12',
                    'expiry_date' => '2024-02-12',
                    'total_amount' => 72000.00,
                    'status' => 'accepted'
                ]
            ],
            
            'orders' => [
                [
                    'order_id' => 1,
                    'order_number' => 'SO-2024-001',
                    'customer_name' => 'Maria Garcia - CBE',
                    'order_date' => '2024-01-15',
                    'delivery_date' => '2024-01-25',
                    'total_amount' => 72000.00,
                    'status' => 'confirmed'
                ],
                [
                    'order_id' => 2,
                    'order_number' => 'SO-2024-002',
                    'customer_name' => 'Ethio Supermarket',
                    'order_date' => '2024-01-16',
                    'delivery_date' => '2024-01-26',
                    'total_amount' => 35000.00,
                    'status' => 'processing'
                ]
            ],
            
            'products' => [
                [
                    'product_id' => 1,
                    'product_name' => 'Booking Enterprise License',
                    'description' => 'Complete ERP solution for large enterprises',
                    'sku' => 'ERP-ENT-001',
                    'category_name' => 'Software',
                    'cost_price' => 50000.00,
                    'selling_price' => 120000.00,
                    'current_stock' => 999,
                    'reorder_level' => 10,
                    'is_active' => true
                ],
                [
                    'product_id' => 2,
                    'product_name' => 'POS Terminal System',
                    'description' => 'Complete POS system with hardware',
                    'sku' => 'POS-SYS-001',
                    'category_name' => 'Hardware',
                    'cost_price' => 15000.00,
                    'selling_price' => 25000.00,
                    'current_stock' => 25,
                    'reorder_level' => 5,
                    'is_active' => true
                ],
                [
                    'product_id' => 3,
                    'product_name' => 'Inventory Management Module',
                    'description' => 'Standalone inventory management system',
                    'sku' => 'SW-INV-001',
                    'category_name' => 'Software',
                    'cost_price' => 8000.00,
                    'selling_price' => 15000.00,
                    'current_stock' => 999,
                    'reorder_level' => 10,
                    'is_active' => true
                ]
            ],
            
            'customers' => [
                [
                    'customer_id' => 1,
                    'full_name' => 'John Smith',
                    'company' => 'Ethio Telecom'
                ],
                [
                    'customer_id' => 2,
                    'full_name' => 'Maria Garcia',
                    'company' => 'Commercial Bank of Ethiopia'
                ],
                [
                    'customer_id' => 3,
                    'full_name' => 'Ahmed Mohammed',
                    'company' => 'Awash Bank'
                ]
            ],
            
            'categories' => [
                [
                    'category_id' => 1,
                    'category_name' => 'Software'
                ],
                [
                    'category_id' => 2,
                    'category_name' => 'Hardware'
                ],
                [
                    'category_id' => 3,
                    'category_name' => 'Services'
                ]
            ]
        ];
    }
    
    // Sales Dashboard
    public function dashboard()
    {
        $data = [
            'title' => 'Sales Dashboard',
            'page_title' => 'Sales Dashboard',
            'todaySales' => 125000.00,
            'monthlySales' => 845000.00,
            'activeLeads' => 15,
            'pendingOrders' => 8,
            'pipeline' => [
                'leads' => 25,
                'qualified' => 15,
                'proposal' => 8,
                'negotiation' => 5,
                'closed_won' => 12
            ],
            'chartData' => [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                'sales' => [65000, 59000, 80000, 81000, 56000, 55000, 40000, 85000, 90000, 75000, 92000, 125000]
            ],
            'recentOrders' => [
                [
                    'order_id' => 1,
                    'order_number' => 'SO-2024-001',
                    'customer_name' => 'Maria Garcia - CBE',
                    'order_date' => '2024-01-15',
                    'total_amount' => 72000.00,
                    'status' => 'completed'
                ],
                [
                    'order_id' => 2,
                    'order_number' => 'SO-2024-002',
                    'customer_name' => 'Ethio Supermarket',
                    'order_date' => '2024-01-16',
                    'total_amount' => 35000.00,
                    'status' => 'processing'
                ],
                [
                    'order_id' => 3,
                    'order_number' => 'SO-2024-003',
                    'customer_name' => 'Addis Ababa University',
                    'order_date' => '2024-01-17',
                    'total_amount' => 120000.00,
                    'status' => 'pending'
                ]
            ]
        ];
        
        return view('admin/sales/dashboard', $data);
    }
    
    // Leads & Opportunities
    public function leads()
    {
        $data = [
            'title' => 'Leads & Opportunities',
            'page_title' => 'Leads & Opportunities',
            'leads' => $this->tempData['leads']
        ];
        
        return view('admin/sales/leads', $data);
    }
    
    public function viewLead($id)
    {
        $lead = array_filter($this->tempData['leads'], function($item) use ($id) {
            return $item['lead_id'] == $id;
        });
        
        $lead = !empty($lead) ? array_values($lead)[0] : null;
        
        $data = [
            'title' => 'View Lead',
            'page_title' => 'Lead Details',
            'lead' => $lead
        ];
        
        return view('admin/sales/view_lead', $data);
    }
    
    public function storeLead()
    {
        // Simulate storing lead
        $newLead = [
            'lead_id' => count($this->tempData['leads']) + 1,
            'full_name' => $this->request->getPost('full_name'),
            'title' => $this->request->getPost('title'),
            'company' => $this->request->getPost('company'),
            'phone' => $this->request->getPost('phone'),
            'email' => $this->request->getPost('email'),
            'lead_source' => $this->request->getPost('lead_source'),
            'status' => $this->request->getPost('status'),
            'estimated_value' => $this->request->getPost('estimated_value'),
            'assigned_to_name' => 'Unassigned',
            'notes' => $this->request->getPost('notes'),
            'created_at' => date('Y-m-d')
        ];
        
        // In real app, you would save to database
        // $this->tempData['leads'][] = $newLead;
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Lead created successfully!',
            'data' => $newLead
        ]);
    }
    
    public function updateLead($id)
    {
        // Simulate updating lead
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Lead updated successfully!'
        ]);
    }
    
    public function deleteLead($id)
    {
        // Simulate deleting lead
        return redirect()->to('/sales/leads')->with('success', 'Lead deleted successfully!');
    }
    
    // Quotations & Orders
    public function quotations()
    {
        $data = [
            'title' => 'Quotations & Orders',
            'page_title' => 'Quotations & Sales Orders',
            'quotations' => $this->tempData['quotations'],
            'orders' => $this->tempData['orders'],
            'customers' => $this->tempData['customers']
        ];
        
        return view('admin/sales/quotations', $data);
    }
    
    public function viewQuotation($id)
    {
        $quotation = array_filter($this->tempData['quotations'], function($item) use ($id) {
            return $item['quotation_id'] == $id;
        });
        
        $quotation = !empty($quotation) ? array_values($quotation)[0] : null;
        
        $data = [
            'title' => 'View Quotation',
            'page_title' => 'Quotation Details',
            'quotation' => $quotation
        ];
        
        return view('admin/sales/view_quotation', $data);
    }
    
    public function storeQuotation()
    {
        // Simulate storing quotation
        $newQuotation = [
            'quotation_id' => count($this->tempData['quotations']) + 1,
            'quotation_number' => 'QT-2024-' . str_pad(count($this->tempData['quotations']) + 1, 3, '0', STR_PAD_LEFT),
            'customer_name' => 'New Customer',
            'quotation_date' => $this->request->getPost('quotation_date'),
            'expiry_date' => $this->request->getPost('expiry_date'),
            'total_amount' => 0.00,
            'status' => 'draft'
        ];
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Quotation created successfully!',
            'data' => $newQuotation
        ]);
    }
    
    public function convertQuotation($id)
    {
        // Simulate converting quotation to order
        return redirect()->to('/sales/quotations')->with('success', 'Quotation converted to sales order successfully!');
    }
    
    // Orders
    public function orders()
    {
        $data = [
            'title' => 'Sales Orders',
            'page_title' => 'Sales Orders',
            'orders' => $this->tempData['orders']
        ];
        
        return view('admin/sales/orders', $data);
    }
    
    public function viewOrder($id)
    {
        $order = array_filter($this->tempData['orders'], function($item) use ($id) {
            return $item['order_id'] == $id;
        });
        
        $order = !empty($order) ? array_values($order)[0] : null;
        
        $data = [
            'title' => 'View Order',
            'page_title' => 'Order Details',
            'order' => $order
        ];
        
        return view('admin/sales/view_order', $data);
    }
    
    public function storeOrder()
    {
        // Simulate storing order
        $newOrder = [
            'order_id' => count($this->tempData['orders']) + 1,
            'order_number' => 'SO-2024-' . str_pad(count($this->tempData['orders']) + 1, 3, '0', STR_PAD_LEFT),
            'customer_name' => 'New Customer',
            'order_date' => date('Y-m-d'),
            'delivery_date' => date('Y-m-d', strtotime('+10 days')),
            'total_amount' => 0.00,
            'status' => 'draft'
        ];
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Order created successfully!',
            'data' => $newOrder
        ]);
    }
    
    // Pricing & Catalog
    public function pricing()
    {
        $data = [
            'title' => 'Pricing & Catalog',
            'page_title' => 'Product Pricing & Catalog',
            'products' => $this->tempData['products'],
            'categories' => $this->tempData['categories']
        ];
        
        return view('admin/sales/pricing', $data);
    }
    
    public function storeProduct()
    {
        // Simulate storing product
        $newProduct = [
            'product_id' => count($this->tempData['products']) + 1,
            'product_name' => $this->request->getPost('product_name'),
            'description' => $this->request->getPost('description'),
            'sku' => $this->request->getPost('sku'),
            'category_name' => 'New Category',
            'cost_price' => $this->request->getPost('cost_price'),
            'selling_price' => $this->request->getPost('selling_price'),
            'current_stock' => 0,
            'reorder_level' => $this->request->getPost('reorder_level'),
            'is_active' => true
        ];
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Product created successfully!',
            'data' => $newProduct
        ]);
    }
    
    public function updateProduct($id)
    {
        // Simulate updating product
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Product updated successfully!'
        ]);
    }
    
    // Sales Analytics
    public function analytics()
    {
        $data = [
            'title' => 'Sales Analytics',
            'page_title' => 'Sales Analytics Dashboard',
            'analytics' => [
                'total_revenue' => 845000.00,
                'total_orders' => 42,
                'average_order_value' => 20119.05,
                'conversion_rate' => 35.7
            ],
            'chartData' => [
                'labels' => ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                'revenue' => [185000, 210000, 195000, 255000]
            ],
            'topProducts' => [
                [
                    'product_name' => 'Booking Enterprise License',
                    'quantity_sold' => 8,
                    'revenue' => 960000.00
                ],
                [
                    'product_name' => 'POS Terminal System',
                    'quantity_sold' => 15,
                    'revenue' => 375000.00
                ],
                [
                    'product_name' => 'Inventory Management Module',
                    'quantity_sold' => 12,
                    'revenue' => 180000.00
                ]
            ],
            'categoryData' => [
                'labels' => ['Software', 'Hardware', 'Services'],
                'values' => [65, 25, 10]
            ],
            'salesPerformance' => [
                [
                    'salesperson_name' => 'Alice Johnson',
                    'order_count' => 15,
                    'revenue' => 450000.00,
                    'achievement_rate' => 112.5
                ],
                [
                    'salesperson_name' => 'Bob Wilson',
                    'order_count' => 12,
                    'revenue' => 285000.00,
                    'achievement_rate' => 85.0
                ],
                [
                    'salesperson_name' => 'Carol Davis',
                    'order_count' => 8,
                    'revenue' => 110000.00,
                    'achievement_rate' => 68.8
                ]
            ],
            'detailedReport' => [
                [
                    'order_date' => '2024-01-15',
                    'order_number' => 'SO-2024-001',
                    'customer_name' => 'Maria Garcia - CBE',
                    'product_name' => 'Booking Enterprise License',
                    'quantity' => 1,
                    'unit_price' => 72000.00,
                    'total_amount' => 72000.00,
                    'status' => 'completed'
                ],
                [
                    'order_date' => '2024-01-16',
                    'order_number' => 'SO-2024-002',
                    'customer_name' => 'Ethio Supermarket',
                    'product_name' => 'POS Terminal System',
                    'quantity' => 2,
                    'unit_price' => 17500.00,
                    'total_amount' => 35000.00,
                    'status' => 'processing'
                ]
            ]
        ];
        
        return view('admin/sales/analytics', $data);
    }
}