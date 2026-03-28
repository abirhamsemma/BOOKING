<?php
namespace App\Models\Admin;

use CodeIgniter\Model;

class User_model extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'user_id';
    protected $returnType = 'object';

    protected $allowedFields = [
        'user_first_name', 'user_middle_name', 'user_last_name', 
        'user_username', 'user_email', 'user_phone', 'user_role_id',
        'user_branch_id', 'user_password', 'user_company_id_no', 
        'user_status', 'user_suspend_reason', 'user_registered_date'
    ];
    // protected $returnType = 'array';
    protected $useTimestamps = false;



     // Validation rules
    public $rules = [
        'user_first_name' => [
            'label' => 'First Name',
            'rules' => 'required|max_length[32]'
        ],
        'user_middle_name' => [
            'label' => 'Middle Name',
            'rules' => 'required|max_length[32]'
        ],
        'user_last_name' => [
            'label' => 'Last Name',
            'rules' => 'required|max_length[32]'
        ],
        'user_username' => [
            'label' => 'Username',
            'rules' => 'max_length[32]'
        ],
        'user_email' => [
            'label' => 'Email',
            'rules' => 'max_length[32]|valid_email'
        ],
        'user_phone' => [
            'label' => 'Phone',
            'rules' => 'max_length[12]'
        ],
        'user_role_id' => [
            'label' => 'Role',
            'rules' => 'required'
        ],
        'user_branch_id' => [
            'label' => 'Branch',
            'rules' => 'required'
        ],
        'user_password' => [
            'label' => 'Password',
            'rules' => 'required'
        ],
        'user_company_id_no' => [
            'label' => 'Company ID No',
            'rules' => 'required'
        ]
    ];

    public $edit_rules = [
        'user_first_name' => [
            'label' => 'First Name',
            'rules' => 'required|max_length[32]'
        ],
        'user_middle_name' => [
            'label' => 'Middle Name',
            'rules' => 'required|max_length[32]'
        ],
        'user_last_name' => [
            'label' => 'Last Name',
            'rules' => 'required|max_length[32]'
        ],
        'user_email' => [
            'label' => 'Email',
            'rules' => 'max_length[32]|valid_email'
        ],
        'user_phone' => [
            'label' => 'Phone',
            'rules' => 'max_length[12]'
        ],
        'user_role_id' => [
            'label' => 'Role',
            'rules' => 'required'
        ],
        'user_company_id_no' => [
            'label' => 'Company ID No',
            'rules' => 'required'
        ]
    ];

    public $password_reset_rules = [
        'user_password' => [
            'label' => 'Password',
            'rules' => 'required'
        ]
    ];

    public $edit_password_rules = [
        'new_password' => [
            'label' => 'New Password',
            'rules' => 'required'
        ],
        'user_password' => [
            'label' => 'Confirm Password',
            'rules' => 'required|matches[new_password]'
        ]
    ];

    public $login_rules = [
        'user_username' => [
            'label' => 'Username',
            'rules' => 'required'
        ],
        'user_password' => [
            'label' => 'Password',
            'rules' => 'required'
        ]
    ];

    // Relationships
    public function getRole()
    {
        return $this->belongsTo(Role_Model::class, 'user_role_id', 'role_id');
    }

    public function getBranch()
    {
        return $this->belongsTo(Branch_Model::class, 'user_branch_id', 'branch_id');
    }

    public function getAttendance()
    {
        return $this->hasMany(Employee_Attendance_Model::class, 'employer_attendance_user_id', 'user_id');
    }

    /**
     * Get users with role and branch names - SAFE VERSION
     */
    public function getUsersWithDetails()
    {
        try {
            $db = \Config\Database::connect();
            $builder = $db->table('users');
            
            $result = $builder->select('users.*, roles.role_name, branchs.branch_name')
                             ->join('roles', 'roles.role_id = users.user_role_id', 'left')
                             ->join('branchs', 'branchs.branch_id = users.user_branch_id', 'left')
                             ->orderBy('users.user_id', 'DESC')
                             ->get();
            
            return $result->getResultArray();
            
        } catch (\Exception $e) {
            log_message('error', 'User_model join failed: ' . $e->getMessage());
            // Return empty array to trigger fallback
            return [];
        }
    }

    /**
     * Simple method to get all users without joins
     */
    public function getAllUsers()
    {
        return $this->orderBy('user_id', 'DESC')->findAll();
    }

    /**
     * Get users with safe fallback - ALWAYS works
     */
    public function getUsersSafe()
    {
        // First try the detailed method
        $users = $this->getUsersWithDetails();
        
        // If it failed or returned empty, use simple method
        if (empty($users)) {
            $users = $this->getAllUsers();
            // Add placeholder data
            foreach ($users as &$user) {
                $user['role_name'] = 'Role #' . ($user['user_role_id'] ?? 'Unknown');
                $user['branch_name'] = 'Branch #' . ($user['user_branch_id'] ?? 'Unknown');
            }
        }
        
        return $users;
    }
}