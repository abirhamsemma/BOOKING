<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Admin\Inventory_history_model;
use App\Models\Admin\Inventory_product_model;
use App\Models\Admin\Inventory_model;
use App\Models\Admin\Branch_model;

class Purchase extends BaseController
{
    protected $inventory_history_model;
    protected $inventory_product_model;
    protected $inventory_model;
    protected $branch_model;

    public function __construct()
    {
        $this->inventory_history_model = new Inventory_history_model();
        $this->inventory_product_model = new Inventory_product_model();
        $this->inventory_model = new Inventory_model();
        $this->branch_model = new Branch_model();
    }

    public function index()
    {
        $data = [];
        
        // Handle form submission
        if ($this->request->getPost('new_inventory_purchase') !== null) {
            return $this->handlePurchaseForm();
        }

        // Load data for view
        try {
            $data['branches'] = $this->branch_model->orderBy('branch_id', 'DESC')->findAll() ?? [];
            $data['inventory_products'] = $this->inventory_product_model->orderBy('inventory_product_id', 'DESC')->findAll() ?? [];
            $data['inventory_histories'] = $this->loadPurchaseHistories();
            
        } catch (\Exception $e) {
            log_message('error', 'Purchase controller error: ' . $e->getMessage());
            $data['branches'] = [];
            $data['inventory_products'] = [];
            $data['inventory_histories'] = [];
        }

        return view('admin/purchase/index', $data);
    }

  private function loadPurchaseHistories()
{
    try {
        $db = \Config\Database::connect();
        
        $builder = $db->table('inventory_histories');
        $builder->select('inventory_histories.*, branchs.branch_name, inventory_products.inventory_product_name');
        $builder->join('branchs', 'branchs.branch_id = inventory_histories.inventory_history_branch_id', 'left');
        $builder->join('inventory_products', 'inventory_products.inventory_product_id = inventory_histories.inventory_history_product_id', 'left');
        $builder->where('inventory_history_type_id', '1');
        $builder->orderBy('inventory_history_id', 'DESC');
        
        // Return as objects instead of arrays
        return $builder->get()->getResult();
        
    } catch (\Exception $e) {
        // Return as objects
        return $this->inventory_history_model
            ->where('inventory_history_type_id', '1')
            ->orderBy('inventory_history_id', 'DESC')
            ->findAll() ?? [];
    }
}

    private function handlePurchaseForm()
    {
        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'inventory_history_product_id' => 'required|numeric',
            'inventory_history_branch_id'  => 'required|numeric',
            'inventory_history_quantity'   => 'required|numeric',
            'inventory_history_description' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            session()->setFlashdata('fail', implode(' ', $validation->getErrors()));
            return redirect()->to('/purchase');
        }

        $purchase_data = [
            'inventory_history_product_id' => $this->request->getPost('inventory_history_product_id'),
            'inventory_history_branch_id'  => $this->request->getPost('inventory_history_branch_id'),
            'inventory_history_quantity'   => $this->request->getPost('inventory_history_quantity'),
            'inventory_history_description' => $this->request->getPost('inventory_history_description'),
            'inventory_history_type_id'    => '1',
            'inventory_history_used_id'    => session()->get('user_id') ?? 1
        ];

        $history_id = $this->inventory_history_model->insert($purchase_data);
        
        if ($history_id) {
            $this->updateInventory();
            session()->setFlashdata('success', 'New Purchase has been created successfully.');
        } else {
            session()->setFlashdata('fail', 'Failed to create purchase.');
        }

        return redirect()->to('/purchase');
    }

    private function updateInventory()
    {
        $product_id = $this->request->getPost('inventory_history_product_id');
        $branch_id = $this->request->getPost('inventory_history_branch_id');
        $quantity = $this->request->getPost('inventory_history_quantity');

        $check_existing_purchase = $this->inventory_model
            ->where('inventory_product_id', $product_id)
            ->where('inventory_branch_id', $branch_id)
            ->first();

        if ($check_existing_purchase) {
            $new_quantity = $check_existing_purchase['inventory_product_quantity'] + $quantity;
            $this->inventory_model
                ->where('inventory_product_id', $product_id)
                ->where('inventory_branch_id', $branch_id)
                ->set('inventory_product_quantity', $new_quantity)
                ->update();
        } else {
            $this->inventory_model->insert([
                'inventory_product_id'     => $product_id,
                'inventory_branch_id'      => $branch_id,
                'inventory_product_quantity' => $quantity
            ]);
        }
    }
}