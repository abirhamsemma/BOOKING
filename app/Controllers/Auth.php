<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\admin\User_model;

class Auth extends BaseController
{
    protected $userModel;
    protected $validation;

    public function __construct()
    {
        $this->userModel = new User_model();
        $this->validation = \Config\Services::validation();
    }

    public function index()
    {
        // Check if user is already logged in
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        $data = [];
        
        // if login button is clicked
        if ($this->request->getPost('login') !== null) {
            // validation user and password
            $this->validation->setRules([
                'username' => 'required',
                'password' => 'required'
            ]);

            if (!$this->validation->withRequest($this->request)->run()) {
                $data['error'] = $this->validation->getErrors();
                session()->setFlashdata('fail', implode(', ', $this->validation->getErrors()));
            } else {
                // if remember me is checked use set cookie
                if (!empty($this->request->getPost('remember'))) {
                    setcookie("username", $this->request->getPost('username'), time() + 3600, '/');
                    setcookie("password", $this->request->getPost('password'), time() + 3600, '/');
                }

                // hashing and encrypted password (same as CI3)
                $password = hash_hmac('sha256', $this->request->getPost('password'), "");

                // check database about the input
                $check_user = $this->userModel->where([
                    'user_username' => $this->request->getPost('username'),
                    'user_password' => $password
                ])->first();

                if ($check_user) {
                    try {
                        // Get role and branch information with error handling
                        $db = \Config\Database::connect();
                        
                        $role = ['role_name' => 'Admin', 'role_id' => 1]; // Default role
                        $branch = ['branch_name' => 'Main Branch', 'branch_id' => 1]; // Default branch
                        
                        // Try to get role from database if table exists
                        if ($db->tableExists('roles')) {
                            $roleQuery = $db->table('roles')
                                          ->where('role_id', $check_user->user_role_id)  // FIXED: ->user_role_id
                                          ->get();
                            if ($roleQuery) {
                                $role = $roleQuery->getRowArray() ?? $role;
                            }
                        }
                        
                        // Try to get branch from database if table exists
                        if ($db->tableExists('branches')) {
                            $branchQuery = $db->table('branches')
                                            ->where('branch_id', $check_user->user_branch_id)  // FIXED: ->user_branch_id
                                            ->get();
                            if ($branchQuery) {
                                $branch = $branchQuery->getRowArray() ?? $branch;
                            }
                        }

                        if ($role['role_id'] == 4 || $role['role_id'] == 5) {
                            session()->setFlashdata('fail', 'Your account type is not authorized to log in. Please contact the office for more information.');
                        } else if ($check_user->user_status != 'active') {  // FIXED: ->user_status
                            session()->setFlashdata('fail', 'Your account has been suspended. Please contact the office.');
                        } else {
                            // store in session
                            $sessionData = [
                                'user_id'         => $check_user->user_id,  // FIXED: ->user_id
                                'user_full_name'  => ucwords($check_user->user_first_name . ' ' . $check_user->user_middle_name),  // FIXED
                                'user_username'   => $check_user->user_username,  // FIXED
                                'user_role'       => $role['role_name'] ?? 'Admin',
                                'user_role_id'    => $check_user->user_role_id,  // FIXED
                                'user_email'      => $check_user->user_email,  // FIXED
                                'user_phone'      => $check_user->user_phone,  // FIXED
                                'user_photo'      => $check_user->user_photo,  // FIXED
                                'user_icon_name'  => ucwords($check_user->user_first_name[0] ?? '') . '' . ucwords($check_user->user_middle_name[0] ?? ''),
                                'user_branch'     => $branch['branch_name'] ?? 'Main Branch',
                                'user_branch_id'  => $check_user->user_branch_id,  // FIXED
                                'logged_in'       => true
                            ];

                            session()->set($sessionData);
                            session()->regenerate();
                            return redirect()->to('/dashboard');
                        }
                    } catch (\Exception $e) {
                        // If there's any database error, use default values
                        $sessionData = [
                            'user_id'         => $check_user->user_id,  // FIXED
                            'user_full_name'  => ucwords($check_user->user_first_name . ' ' . $check_user->user_middle_name),  // FIXED
                            'user_username'   => $check_user->user_username,  // FIXED
                            'user_role'       => 'Admin',
                            'user_role_id'    => $check_user->user_role_id,  // FIXED
                            'user_email'      => $check_user->user_email,  // FIXED
                            'user_phone'      => $check_user->user_phone,  // FIXED
                            'user_photo'      => $check_user->user_photo,  // FIXED
                            'user_icon_name'  => ucwords($check_user->user_first_name[0] ?? '') . '' . ucwords($check_user->user_middle_name[0] ?? ''),
                            'user_branch'     => 'Main Branch',
                            'user_branch_id'  => $check_user->user_branch_id,  // FIXED
                            'logged_in'       => true
                        ];

                        session()->set($sessionData);
                        session()->regenerate();
                        return redirect()->to('/dashboard');
                    }
                } else {
                    session()->setFlashdata('fail', 'Username or password is incorrect, please try again.');
                }
            }
        }

        return view('admin/auth/index', $data);
    }

    public function login()
    {
        return $this->index();
    }

    public function sign_out()
    {
        // Simple sign out without any model dependencies
        $session = session();
        $session->destroy();
        
        // Clear cookies
        setcookie("username", "", time() - 3600, "/");
        setcookie("password", "", time() - 3600, "/");
        
        return redirect()->to('/auth');
    }
}