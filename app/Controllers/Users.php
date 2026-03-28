<?php
namespace App\Controllers;

use App\Controllers\BaseController;

class Users extends BaseController
{
    protected $userModel;
    protected $branchModel;
    protected $roleModel;

    public function __construct()
    {
        $this->userModel = new \App\Models\admin\User_model();
        $this->branchModel = new \App\Models\admin\Branch_model();
        $this->roleModel = new \App\Models\admin\Role_model();
        helper(['form', 'url', 'session']);
    }

   public function index()
{
    try {
        log_message('debug', '=== INDEX METHOD START ===');
        
        // Use the safe method that always works
        $users = $this->userModel->getUsersSafe();
        
        log_message('debug', 'Users loaded: ' . count($users));
        
        // Verify the data structure
        if (!empty($users)) {
            $firstUser = $users[0];
            log_message('debug', 'Sample user structure:');
            log_message('debug', ' - user_id: ' . ($firstUser['user_id'] ?? 'MISSING'));
            log_message('debug', ' - role_name: ' . ($firstUser['role_name'] ?? 'MISSING'));
            log_message('debug', ' - branch_name: ' . ($firstUser['branch_name'] ?? 'MISSING'));
        }

        $data = [
            'users' => $users,
            'branches' => $this->branchModel->getAllBranches(),
            'roles' => $this->roleModel->findAll(),
            'rand_pass' => $this->generateRandomPassword()
        ];

        log_message('debug', '=== INDEX METHOD END ===');

        return view('admin/user/index', $data);
        
    } catch (\Exception $e) {
        log_message('error', 'Index method error: ' . $e->getMessage());
        
        // Ultimate fallback - empty but safe
        $data = [
            'users' => [],
            'branches' => [],
            'roles' => [],
            'rand_pass' => 'temp123'
        ];
        
        session()->setFlashdata('fail', 'Error loading users: ' . $e->getMessage());
        return view('admin/user/index', $data);
    }
}

public function create_user()
{
    log_message('debug', '=== CREATE_USER START ===');
    log_message('debug', 'Request Method: ' . $this->request->getMethod());
    
    // Check CSRF
    $csrfValue = $this->request->getPost(csrf_token());
    log_message('debug', 'CSRF Token Received: ' . ($csrfValue ? 'YES' : 'NO'));
    log_message('debug', 'CSRF Valid: ' . ($csrfValue === csrf_hash() ? 'YES' : 'NO'));
    
    if ($this->request->getMethod() === 'post') {
        log_message('debug', '✅ POST request processing...');
        
        try {
            $postData = $this->request->getPost();
            log_message('debug', 'POST Data: ' . print_r($postData, true));
            
            $data = [
                'user_first_name' => $this->request->getPost('first_name'),
                'user_middle_name' => $this->request->getPost('middle_name'),
                'user_last_name' => $this->request->getPost('last_name'),
                'user_email' => $this->request->getPost('email'),
                'user_phone' => $this->request->getPost('phone'),
                'user_username' => $this->request->getPost('username'),
                'user_password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'user_role_id' => $this->request->getPost('role'),
                'user_branch_id' => $this->request->getPost('user_branch_id'),
                'user_company_id_no' => $this->request->getPost('user_company_id_no'),
                'user_status' => 'active',
                'user_registered_date' => date('Y-m-d H:i:s')
            ];

            $result = $this->userModel->insert($data);
            $insertID = $this->userModel->getInsertID();
            
            if ($result) {
                log_message('debug', '✅ SUCCESS: User created with ID: ' . $insertID);
                session()->setFlashdata('success', '🎉 User created successfully!');
            } else {
                log_message('debug', '❌ FAILED: User not created');
                session()->setFlashdata('fail', '❌ Failed to create user!');
            }
            
        } catch (\Exception $e) {
            log_message('error', '🚨 EXCEPTION: ' . $e->getMessage());
            session()->setFlashdata('fail', '❌ Error: ' . $e->getMessage());
        }
    } else {
        log_message('debug', '❌ Non-POST request - CSRF likely failed');
        session()->setFlashdata('fail', '❌ Form submission failed. Please try again.');
    }
    
    log_message('debug', '=== CREATE_USER END ===');
    return redirect()->to('/users');
}

    public function update_user()
    {
        if ($this->request->getMethod() === 'post') {
            try {
                $user_id = $this->request->getPost('user_id');
                $data = [
                    'user_first_name' => $this->request->getPost('first_name'),
                    'user_middle_name' => $this->request->getPost('middle_name'),
                    'user_last_name' => $this->request->getPost('last_name'),
                    'user_email' => $this->request->getPost('email'),
                    'user_phone' => $this->request->getPost('phone'),
                    'user_role_id' => $this->request->getPost('role'),
                    'user_branch_id' => $this->request->getPost('user_branch_id'),
                    'user_company_id_no' => $this->request->getPost('user_company_id_no')
                ];

                if ($this->userModel->update($user_id, $data)) {
                    session()->setFlashdata('success', '✅ User updated successfully!');
                } else {
                    session()->setFlashdata('fail', '❌ Failed to update user!');
                }
            } catch (\Exception $e) {
                session()->setFlashdata('fail', '❌ Error updating user: ' . $e->getMessage());
            }
        }
        
        return redirect()->to('/users');
    }

    public function suspend_user()
    {
        if ($this->request->getMethod() === 'post') {
            try {
                $user_id = $this->request->getPost('user_id');
                $data = [
                    'user_status' => 'suspended',
                    'user_suspend_reason' => $this->request->getPost('reason')
                ];

                if ($this->userModel->update($user_id, $data)) {
                    session()->setFlashdata('success', '⏸️ User suspended successfully!');
                } else {
                    session()->setFlashdata('fail', '❌ Failed to suspend user!');
                }
            } catch (\Exception $e) {
                session()->setFlashdata('fail', '❌ Error suspending user: ' . $e->getMessage());
            }
        }
        
        return redirect()->to('/users');
    }

    public function reactivate_user()
    {
        if ($this->request->getMethod() === 'post') {
            try {
                $user_id = $this->request->getPost('user_id');
                $data = [
                    'user_status' => 'active',
                    'user_suspend_reason' => null
                ];

                if ($this->userModel->update($user_id, $data)) {
                    session()->setFlashdata('success', '🔄 User reactivated successfully!');
                } else {
                    session()->setFlashdata('fail', '❌ Failed to reactivate user!');
                }
            } catch (\Exception $e) {
                session()->setFlashdata('fail', '❌ Error reactivating user: ' . $e->getMessage());
            }
        }
        
        return redirect()->to('/users');
    }

    public function change_user_password()
    {
        if ($this->request->getMethod() === 'post') {
            try {
                $user_id = $this->request->getPost('user_id');
                $new_password = $this->request->getPost('password');
                
                $data = [
                    'user_password' => password_hash($new_password, PASSWORD_DEFAULT)
                ];

                if ($this->userModel->update($user_id, $data)) {
                    session()->setFlashdata('success', '🔑 Password changed successfully!');
                } else {
                    session()->setFlashdata('fail', '❌ Failed to change password!');
                }
            } catch (\Exception $e) {
                session()->setFlashdata('fail', '❌ Error changing password: ' . $e->getMessage());
            }
        }
        
        return redirect()->to('/users');
    }

    private function generateRandomPassword($length = 8)
    {
        $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
        return substr(str_shuffle($chars), 0, $length);
    }
}