<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class Setting_brand_model extends Model
{
    protected $table            = 'setting_vehicle_brands';
    protected $primaryKey       = 'setting_vehicle_brand_id';
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = [
        'setting_vehicle_brand_name', 'settings_vehicle_brand_status'
    ];
    protected $useTimestamps    = false;

    public $rules = [
        'user_first_name' => [
            'field' => 'first_name',
            'label' => 'First Name',
            'rules' => 'required|max_length[32]',
        ],
        'user_middle_name' => [
            'field' => 'middle_name',
            'label' => 'Middle Name',
            'rules' => 'required|max_length[32]',
        ],
        'user_last_name' => [
            'field' => 'last_name',
            'label' => 'Last Name',
            'rules' => 'required|max_length[32]',
        ],
        'user_username' => [
            'field' => 'username',
            'label' => 'Username',
            'rules' => 'max_length[32]',
        ],
        'user_email' => [
            'field' => 'email',
            'label' => 'Email',
            'rules' => 'max_length[32]',
        ],
        'user_phone' => [
            'field' => 'phone',
            'label' => 'Phone',
            'rules' => 'max_length[12]',
        ],
        'user_role_id' => [
            'field' => 'role',
            'label' => 'Role',
            'rules' => 'required',
        ],
        'user_password' => [
            'field' => 'password',
            'label' => 'Password',
            'rules' => 'required|callback_check_password',
        ],
    ];

    public function __construct()
    {
        parent::__construct();
    }
}