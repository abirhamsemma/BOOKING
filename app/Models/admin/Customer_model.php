<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class Customer_model extends Model
{
    protected $table = 'customers';
    protected $primaryKey = 'customer_id';
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
   protected $allowedFields = [
    'customer_first_name', 'customer_middle_name', 'customer_last_name', 
    'customer_phone', 'customer_gender', 'customer_driving_expired_date',
    'customer_registered_user_id', 'customer_registered_branch_id',
    'customer_suspended_info', 'customer_suspended_date', 'customer_status'
];
    protected $useTimestamps = false;

    // Validation rules
    public $rules = [
        'customer_first_name' => [
            'label' => 'Customer first name',
            'rules' => 'required'
        ],
        'customer_middle_name' => [
            'label' => 'Customer middle name',
            'rules' => 'required'
        ],
        'customer_last_name' => [
            'label' => 'Customer last name',
            'rules' => 'required'
        ],
        'customer_phone' => [
            'label' => 'Customer phone',
            'rules' => 'required|check_unique_phone_number'
        ],
        'customer_gender' => [
            'label' => 'Customer Gender',
            'rules' => 'required'
        ],
        'customer_driving_expired_date' => [
            'label' => 'Customer license expiry date',
            'rules' => 'required'
        ]
    ];

    public $edit_rules = [
        'customer_first_name' => [
            'label' => 'Customer first name',
            'rules' => 'required'
        ],
        'customer_middle_name' => [
            'label' => 'Customer middle name',
            'rules' => 'required'
        ],
        'customer_last_name' => [
            'label' => 'Customer last name',
            'rules' => 'required'
        ],
        'customer_phone' => [
            'label' => 'Customer phone',
            'rules' => 'required|edit_unique_phone_number'
        ],
        'customer_gender' => [
            'label' => 'Customer Gender',
            'rules' => 'required'
        ],
        'customer_driving_expired_date' => [
            'label' => 'Customer license expiry date',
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
}