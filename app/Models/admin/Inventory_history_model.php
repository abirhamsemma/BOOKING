<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class Inventory_history_model extends Model
{
    protected $table            = 'inventory_histories';
    protected $primaryKey       = 'inventory_history_id';
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'inventory_history_product_id',
        'inventory_history_mechanic_id',
        'inventory_history_technician_id',
        'inventory_history_reception_id',
        'inventory_history_used_id',
        'inventory_history_branch_id',
        'inventory_history_type_id',
        'inventory_history_quantity',
        'inventory_history_reciever_branch_id',
        'inventory_history_description',
        'inventory_history_order_id'
    ];
protected $validationRules  = [
        'inventory_history_product_id' => 'required|numeric',
        'inventory_history_branch_id'  => 'required|numeric',
        'inventory_history_quantity'   => 'required|numeric'
    ];

    protected $validationMessages = [];
    protected $skipValidation     = false;
    public function getRules()
    {
        return [
            'inventory_history_product_id' => [
                'label' => 'Inventory Product',
                'rules' => 'required'
            ],
            'inventory_history_branch_id' => [
                'label' => 'Inventory Branch',
                'rules' => 'required'
            ],
            'inventory_history_quantity' => [
                'label' => 'Inventory Quantity',
                'rules' => 'required'
            ],
            'inventory_history_description' => [
                'label' => 'Inventory Description',
                'rules' => 'permit_empty'
            ],
            'inventory_history_reciever_branch_id' => [
                'label' => 'Receiver Branch',
                'rules' => 'permit_empty'
            ]
        ];
    }
}