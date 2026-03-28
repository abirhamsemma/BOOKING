<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class Inventory_product_model extends Model
{
    protected $table            = 'inventory_products';
    protected $primaryKey       = 'inventory_product_id';
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'inventory_product_name',
        'inventory_product_description',
        'inventory_product_branch_id',
        'inventory_product_expired_date',
        'inventory_product_quantity_category',
        'inventory_product_created_date',
        'inventory_product_created_by',
        'inventory_product_notify_quantity',
        'inventory_product_status',
        'inventory_product_price'
    ];
    protected $useTimestamps    = false;

    public function getRules()
    {
        return [
            'inventory_product_name' => [
                'label' => 'Inventory Product Name',
                'rules' => 'required'
            ],
            'inventory_product_description' => [
                'label' => 'Inventory Product Description',
                'rules' => 'required'
            ],
            'inventory_product_notify_quantity' => [
                'label' => 'Inventory Notify Quantity',
                'rules' => 'required|numeric'
            ],
            'inventory_product_price' => [
                'label' => 'Inventory Product Price',
                'rules' => 'required|numeric'
            ],
            'inventory_product_quantity_category' => [
                'label' => 'Inventory Measurement Category',
                'rules' => 'required'
            ]
        ];
    }

    public function getEditRules()
    {
        return [
            'inventory_product_name' => [
                'label' => 'Inventory Product Name',
                'rules' => 'required'
            ],
            'inventory_product_description' => [
                'label' => 'Inventory Product Description',
                'rules' => 'required'
            ],
            'inventory_product_notify_quantity' => [
                'label' => 'Inventory Notify Quantity',
                'rules' => 'required|numeric'
            ],
            'inventory_product_price' => [
                'label' => 'Inventory Product Price',
                'rules' => 'required|numeric'
            ],
            'inventory_product_quantity_category' => [
                'label' => 'Inventory Product Category',
                'rules' => 'required'
            ]
        ];
    }

    public function checkOrderAssociation($id)
    {
        // Simple implementation - return empty for now
        return [];
    }
}