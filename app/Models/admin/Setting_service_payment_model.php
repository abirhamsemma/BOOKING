<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class Setting_service_payment_model extends Model
{
    protected $table            = 'setting_service_payments';
    protected $primaryKey       = 'setting_service_payment_id';
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'setting_service_payment_name',
        'setting_service_payment_product_type',
        'setting_service_payment_price',
        'setting_service_payment_time',
        'setting_service_payment_service_type',
        'setting_service_payment_description',
        'setting_service_payment_inventory_products',
        'setting_service_payment_status'
    ];
    protected $useTimestamps    = false;

    // Add this missing method that your controller needs
    public function getActiveServicesWithProducts()
    {
        return $this->where('setting_service_payment_status', 'active')->findAll();
    }

    // Add this method for estimation API
    public function calculateEstimation($services)
    {
        // Simple implementation - adjust based on your needs
        $estimated_time = 0;
        $estimated_price = 0;
        
        if (!empty($services)) {
            foreach ($services as $service_id) {
                $service = $this->find($service_id);
                if ($service) {
                    $estimated_time += $service->setting_service_payment_time ?? 0;
                    $estimated_price += $service->setting_service_payment_price ?? 0;
                }
            }
        }
        
        return [
            "estimated_time" => $estimated_time,
            "estimated_price" => $estimated_price,
            "services" => $services,
            "all_needed_materials_id" => [],
            "all_needed_materials_name" => "",
            "active_materials_id" => [],
            "active_materials_name" => "",
            "inactive_materials_name" => "",
            "inactive_materials_id" => []
        ];
    }

    // Remove CI3-style relationships and use CI4 relationships instead
    public function service_types()
    {
        return $this->hasMany('App\Models\Admin\Setting_service_types_model', 'setting_service_type_id', 'setting_service_payment_inventory_products');
    }

    public $rules = [
        'setting_service_payment_name' => [
            'field' => 'setting_service_payment_name',
            'label' => 'Service Payment Name',
            'rules' => 'required'
        ],
        'setting_service_payment_product_type' => [
            'field' => 'setting_service_payment_product_type',
            'label' => 'Service Product type',
            'rules' => 'required'
        ],
        'setting_service_payment_price' => [
            'field' => 'setting_service_payment_price',
            'label' => 'Service payment price',
            'rules' => 'required'
        ],
        'setting_service_payment_time' => [
            'field' => 'setting_service_payment_time',
            'label' => 'Service payment time',
            'rules' => 'required'
        ], 
        'setting_service_payment_service_type' => [
            'field' => 'setting_service_payment_service_type',
            'label' => 'Service service type',
            'rules' => 'required'
        ],
        'setting_service_payment_description' => [
            'field' => 'setting_service_payment_description',
            'label' => 'Service description',
            'rules' => 'required'
        ]
    ];

    public $edit_rules = [
        'setting_service_payment_name' => [
            'field' => 'setting_service_payment_name',
            'label' => 'Setting service name',
            'rules' => 'required'
        ],
        'setting_service_payment_product_type' => [
            'field' => 'setting_service_payment_product_type',
            'label' => 'Service Product type',
            'rules' => 'required'
        ],
        'setting_service_payment_price' => [
            'field' => 'setting_service_payment_price',
            'label' => 'Service payment price',
            'rules' => 'required'
        ],
        'setting_service_payment_time' => [
            'field' => 'setting_service_payment_time',
            'label' => 'Service payment time',
            'rules' => 'required'
        ], 
        'setting_service_payment_service_type' => [
            'field' => 'setting_service_payment_service_type',
            'label' => 'Service service type',
            'rules' => 'required'
        ],
        'setting_service_payment_description' => [
            'field' => 'setting_service_payment_description',
            'label' => 'Service description',
            'rules' => 'required'
        ]
    ];
}