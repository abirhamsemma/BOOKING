<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class Employee_Model extends Model
{
    protected $table = 'employees';
    protected $primaryKey = 'employee_id';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'employee_registered_user_id',
        'employee_first_name',
        'employee_middle_name',
        'employee_last_name',
        'employee_mother_full_name',
        'employee_gender',
        'employee_phone_number',
        'employee_email',
        'employee_age',
        'employee_branch_id',
        'employee_role_id',
        'employee_salary_id',
        'employee_staff_id',
        'employee_government_id_photo_front',
        'employee_government_id_photo_back',
        'employee_higher_certificate',
        'employee_tvet_certificate',
        'employee_twelve_matric_certificate',
        'employee_preparatory_eleven_twelve_certificate',
        'employee_ten_matric_certificate',
        'employee_highschool_nine_ten_certificate',
        'employee_ministry_eight_certificate',
        'employee_eight_certificate',
        'employee_agreement',
        'employee_surety_full_name',
        'employee_surety_document',
        'employee_surety_govenment_id_photo_front',
        'employee_surety_govenment_id_photo_back',
        'employee_photo',
        'employee_status',
        'employee_suspended_info',
        'employee_suspended_date',
        'employee_registered_date'
    ];

    protected $useTimestamps = false;

    // Validation rules
    public $rules = [
        'employee_first_name' => [
            'label' => 'Employee first name',
            'rules' => 'required'
        ],
        'employee_middle_name' => [
            'label' => 'Employee middle name',
            'rules' => 'required'
        ],
        'employee_last_name' => [
            'label' => 'Employee last name',
            'rules' => 'required'
        ],
        'employee_mother_full_name' => [
            'label' => 'Employee mother full name',
            'rules' => 'required'
        ],
        'employee_gender' => [
            'label' => 'Employee gender',
            'rules' => 'required'
        ],
        'employee_phone_number' => [
            'label' => 'Employee phone number',
            'rules' => 'required'
        ],
        'employee_email' => [
            'label' => 'Employee email',
            'rules' => 'required|valid_email'
        ],
        'employee_age' => [
            'label' => 'Employee age',
            'rules' => 'required|numeric'
        ],
        'employee_branch_id' => [
            'label' => 'Employee branch',
            'rules' => 'required'
        ],
        'employee_role_id' => [
            'label' => 'Employee role',
            'rules' => 'required'
        ],
        'employee_salary_id' => [
            'label' => 'Employee salary',
            'rules' => 'required'
        ]
    ];

    public $edit_rules = [
        'employee_first_name' => [
            'label' => 'Employee first name',
            'rules' => 'required'
        ],
        'employee_middle_name' => [
            'label' => 'Employee middle name',
            'rules' => 'required'
        ],
        'employee_last_name' => [
            'label' => 'Employee last name',
            'rules' => 'required'
        ],
        'employee_mother_full_name' => [
            'label' => 'Employee mother full name',
            'rules' => 'required'
        ],
        'employee_gender' => [
            'label' => 'Employee gender',
            'rules' => 'required'
        ],
        'employee_phone_number' => [
            'label' => 'Employee phone number',
            'rules' => 'required'
        ],
        'employee_age' => [
            'label' => 'Employee age',
            'rules' => 'required|numeric'
        ],
        'employee_branch_id' => [
            'label' => 'Employee branch',
            'rules' => 'required'
        ],
        'employee_role_id' => [
            'label' => 'Employee role',
            'rules' => 'required'
        ],
        'employee_salary_id' => [
            'label' => 'Employee salary',
            'rules' => 'required'
        ]
    ];

    // Relationships
    public function getBranch()
    {
        return $this->belongsTo(Branch_Model::class, 'employee_branch_id', 'branch_id');
    }

    public function getRole()
    {
        return $this->belongsTo(Role_Model::class, 'employee_role_id', 'role_id');
    }
}