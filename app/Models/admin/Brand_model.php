<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class Brand_model extends Model
{
    protected $table            = 'setting_vehicle_brands';
    protected $primaryKey       = 'setting_vehicle_brand_id';
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'setting_vehicle_brand_name',
        'settings_vehicle_brand_created_by',
        'settings_vehicle_brand_status',
        'settings_vehicle_brand_created_date'
    ];
    protected $useTimestamps    = false;
    
    protected $validationRules = [
        'setting_vehicle_brand_name' => 'required|max_length[255]|is_unique[setting_vehicle_brands.setting_vehicle_brand_name]'
    ];

    protected $validationMessages = [
        'setting_vehicle_brand_name' => [
            'required' => 'Brand name is required',
            'max_length' => 'Brand name cannot exceed 255 characters',
            'is_unique' => 'This brand name already exists'
        ]
    ];

    // Validation rules
    public function getRules()
    {
        return [
            'setting_vehicle_brand_name' => [
                'label' => 'Brand Name',
                'rules' => 'required|check_brand_name'
            ]
        ];
    }

    public function getEditRules()
    {
        return [
            'setting_vehicle_brand_name' => [
                'label' => 'Brand Name',
                'rules' => 'required|edit_brand_name'
            ]
        ];
    }
}