<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class Vehicle_model extends Model
{
    protected $table = 'vehicles';
    protected $primaryKey = 'vehicle_id';
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
   protected $allowedFields = [
    'vehicle_vin', 'vehicle_manufactured_year', 'vehicle_brand_id',
    'vehicle_engine_no', 'vehicle_plate_no', 'vehicle_third_party_expred_date',
    'vehicle_insurance_expred_date', 'vehicle_bolo_expired_date',
    'vehicle_registered_user_id', 'vehicle_registered_branch_id',
    'vehicle_status', 'vehicle_school_finished_date'
];
    protected $useTimestamps = false;

    // Remove the hasOne relationships from constructor - they don't work in CI4
    // If you need relationships, use manual JOINs or separate methods

    // Validation rules
    public $rules = [
        'vehicle_vin' => [
            'label' => 'Vehicle Identification Number',
            'rules' => 'required|check_unique_vin'
        ],
        'vehicle_manufactured_year' => [
            'label' => 'Vehicle Manufactured Year',
            'rules' => 'required'
        ],
        'vehicle_brand_id' => [
            'label' => 'Vehicle Brand',
            'rules' => 'required'
        ],
        'vehicle_engine_no' => [
            'label' => 'Vehicle Engine number',
            'rules' => 'required'
        ],
        'vehicle_plate_no' => [
            'label' => 'Vehicle Plate number',
            'rules' => 'required'
        ],
        'vehicle_third_party_expred_date' => [
            'label' => 'Vehicle Third Party Expiry Date',
            'rules' => 'required'
        ],
        'vehicle_insurance_expred_date' => [
            'label' => 'Vehicle insurance expiry date',
            'rules' => 'required'
        ],
        'vehicle_bolo_expired_date' => [
            'label' => 'Vehicle Bolo Expire Date',
            'rules' => 'required'
        ]
    ];

    public $edit_rules = [
        'vehicle_vin' => [
            'label' => 'Vehicle Identification Number',
            'rules' => 'required|edit_vin_number'
        ],
        'vehicle_manufactured_year' => [
            'label' => 'Vehicle Manufactured Year',
            'rules' => 'required'
        ],
        'vehicle_brand_id' => [
            'label' => 'Vehicle Brand',
            'rules' => 'required'
        ],
        'vehicle_engine_no' => [
            'label' => 'Vehicle Engine number',
            'rules' => 'required'
        ],
        'vehicle_plate_no' => [
            'label' => 'Vehicle Plate number',
            'rules' => 'required'
        ],
        'vehicle_third_party_expred_date' => [
            'label' => 'Vehicle Third Party Expiry Date',
            'rules' => 'required'
        ],
        'vehicle_insurance_expred_date' => [
            'label' => 'Vehicle insurance expiry date',
            'rules' => 'required'
        ],
        'vehicle_bolo_expired_date' => [
            'label' => 'Vehicle Bolo Expire Date',
            'rules' => 'required'
        ]
    ];

    /**
     * Custom SQL query method
     */
    public function sql($query)
    {
        return $this->db->query($query)->getResult();
    }

    /**
     * Get vehicle with brand information
     */
    public function withBrand($id = null)
    {
        $this->select('vehicles.*, setting_vehicle_brands.setting_vehicle_brand_name as brand');
        $this->join('setting_vehicle_brands', 'setting_vehicle_brands.setting_vehicle_brand_id = vehicles.vehicle_brand_id', 'left');
        
        if ($id) {
            return $this->find($id);
        }
        
        return $this->findAll();
    }

    /**
     * Get vehicle with finance information
     */
    public function withFinance($id = null)
    {
        $this->select('vehicles.*, finances.*');
        $this->join('finances', 'finances.finance_vehicle_id = vehicles.vehicle_id', 'left');
        
        if ($id) {
            return $this->find($id);
        }
        
        return $this->findAll();
    }
}