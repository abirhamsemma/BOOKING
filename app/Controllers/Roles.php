<?php
defined('BASEPATH') or exit('No direct script access allowed');
    class Roles extends MY_Controller
    {
        public function __construct()
        {
            parent::__construct();
            $this->load->database();
            $this->load->helper('array');
            $this->load->library('form_validation', 'session');
            $this->load->model('admin/roles_model');
        }

        /**
         * function index
         * view role of backend users
         * 
         *
         * @return view
         */
        public function index()
        {
            if ($this->input->post('inactive_role') !== null) {
                $this->roles_model->where(['role_id' => $this->input->post('role_id')])->update([
                    'role_suspend_reason' => $this->input->post('reason'), 
                    'role_status' => 'suspended', 
                ]);
                $this->session->set_flashdata('success', 'Role had been suspended.');
            }

            if ($this->input->post('reactivate_role') !== null) {
                $this->roles_model->where(['role_id' => $this->input->post('role_id')])->update([
                    'role_status' => 'active', 
                ]);
                $this->session->set_flashdata('success', 'Role had been reactivated.');
            }
            $data['roles'] = $this->roles_model->with_user()->get_all();
            $this->load->view('admin/role/index', $data);
        }

        /**
         * function new_role
         * create new roles
         * 
         * @param string from post $_POST data
         * @return bool with flash data and in view
         */
        public function new_role()
        {
            if ($this->input->post('create_role') !== null) {
                $add_role = $this->roles_model->from_form($this->roles_model->rules);
                if (!$add_role) {
                    $data['error'] = $this->form_validation->error_array();
				} else {
                    $this->roles_model->insert(array(
                        'role_created_by'   => $this->session->userdata('user_id'),
                        'role_permissions'  => $this->to_pg_array($this->input->post('permissions'))
                    ));
                    $this->session->set_flashdata('success', 'New Role had been registered successfully.');
                    redirect('roles');
                }
            }
            $this->load->model([
                'admin/actions_model', 'admin/permissions_model', 
                'admin/users_model', 'admin/headers_model'
            ]);
            $data['actions'] = $this->actions_model->fields('action_id, action_name')->
                with_headers(array('fields' => 'header_id, header_name',
                'with' => array('relation' => 'permissions', 'fields' => 'permission_id, 
                permission_name, permission_child_id, permission_parent_id')))->order_by('action_id','asc')->get_all();
            $this->load->view('admin/role/new_role', $data);
        }

        public function edit_role($id)
        {
            if ($this->input->post('edit_role') !== null) {
                $add_role = $this->roles_model->from_form($this->roles_model->rules);
                if (!$add_role) {
                    $data['error'] = $this->form_validation->error_array();
				} else {
                    $this->roles_model->where('role_id', $this->input->post('role_id'))->update(array(
                        'role_created_by'   => $this->session->userdata('user_id'),
                        'role_permissions'  => $this->to_pg_array($this->input->post('permissions'))
                    ));
                    $this->session->set_flashdata('success', 'Role had been updated successfully.');
                    redirect('roles');
                }
            }
            $this->load->model([
                'admin/actions_model', 'admin/permissions_model', 
                'admin/users_model', 'admin/headers_model'
            ]);

            $data['actions'] = $this->actions_model->fields('action_id, action_name')->with_headers(array('fields' => 'header_id, header_name',
                'with' => array('relation' => 'permissions', 'fields' => 'permission_id, permission_name, permission_child_id, permission_parent_id')))->order_by('action_id','asc')->get_all();

            $data['permissions'] = $this->roles_model->sql("select unnest(role_permissions) as permission from roles  where role_id::text = '$id'");
            $data['role'] = $this->roles_model->fields('role_id, role_name, role_description, role_permissions')->where('role_id', $id)->get();
            $this->load->view('admin/role/edit_role', $data);
        }

        /**
         * function to_pg_array
         * change to array
         * 
         * @param string from post $_POST data
         * @return array
         */
        public function to_pg_array($set) {
            settype($set, 'array');
            $result = array();
            foreach ($set as $t) {
              if (is_array($t)) {
                $result[] = to_pg_array($t);
              } else {
                $t = str_replace('"', '\\"', $t);
                if (!is_numeric($t)) {
                  $t = '"' . $t . '"';
                }
                $result[] = $t;
              }
            }
            return '{' . implode(",", $result) . '}'; // format
          }
        
    }

?>