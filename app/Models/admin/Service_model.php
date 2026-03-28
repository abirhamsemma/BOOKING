<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class Service_model extends Model
{
    protected $table = 'setting_services';
    protected $primaryKey = 'setting_service_id';
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'setting_service_name', 'setting_service_service_type_id',
        'setting_service_low_estimation_time', 'setting_service_low_estimation_price',
        'setting_service_medium_estimation_time', 'setting_service_medium_estimation_price',
        'setting_service_high_estimation_time', 'setting_service_high_estimation_price',
        'setting_service_description', 'setting_service_status'
    ];
    protected $useTimestamps = false;

    // Validation rules
    public $rules = [
        'setting_service_name' => [
            'label' => 'Setting service name',
            'rules' => 'required|check_service_name'
        ],
        'setting_service_service_type_id' => [
            'label' => 'Setting service service type',
            'rules' => 'required'
        ],
        'setting_service_low_estimation_time' => [
            'label' => 'Service low estimation time',
            'rules' => 'required'
        ],
        'setting_service_low_estimation_price' => [
            'label' => 'Service low estimation price',
            'rules' => 'required'
        ],
        'setting_service_medium_estimation_time' => [
            'label' => 'Service medium estimation time',
            'rules' => 'required'
        ],
        'setting_service_medium_estimation_price' => [
            'label' => 'Service medium estimation price',
            'rules' => 'required'
        ],
        'setting_service_description' => [
            'label' => 'Service description',
            'rules' => 'trim'
        ],
        'setting_service_high_estimation_time' => [
            'label' => 'Service high estimation time',
            'rules' => 'required'
        ],
        'setting_service_high_estimation_price' => [
            'label' => 'Service high estimation price',
            'rules' => 'required'
        ]
    ];

    public $edit_rules = [
        'setting_service_name' => [
            'label' => 'Setting service name',
            'rules' => 'required|edit_service_name'
        ],
        'setting_service_service_type_id' => [
            'label' => 'Setting service service type',
            'rules' => 'required'
        ],
        'setting_service_low_estimation_time' => [
            'label' => 'Service low estimation time',
            'rules' => 'required'
        ],
        'setting_service_low_estimation_price' => [
            'label' => 'Service low estimation price',
            'rules' => 'required'
        ],
        'setting_service_medium_estimation_time' => [
            'label' => 'Service medium estimation time',
            'rules' => 'required'
        ],
        'setting_service_medium_estimation_price' => [
            'label' => 'Service medium estimation price',
            'rules' => 'required'
        ],
        'setting_service_description' => [
            'label' => 'Service description',
            'rules' => 'trim'
        ],
        'setting_service_high_estimation_time' => [
            'label' => 'Service high estimation time',
            'rules' => 'required'
        ],
        'setting_service_high_estimation_price' => [
            'label' => 'Service high estimation price',
            'rules' => 'required'
        ]
    ];

    protected bool $allowEmptyInserts = false;

    // Dates
    // protected $dateFormat    = 'datetime';
    // protected $createdField  = 'created_at';
    // protected $updatedField  = 'updated_at';
    // protected $deletedField  = 'deleted_at';
     public function withServiceType($id = null)
    {
        $this->select('setting_services.*, setting_service_types.setting_service_type_name as service_type_name');
        $this->join('setting_service_types', 'setting_service_types.setting_service_type_id = setting_services.setting_service_service_type_id', 'left');
        
        if ($id) {
            return $this->find($id);
        }
        
        return $this->findAll();
    }

}