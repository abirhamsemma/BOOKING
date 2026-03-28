<?php
defined('BASEPATH') or exit('No direct script access allowed');
    class Dispatch extends MY_Controller
    {
        public function __construct()
        {
            parent::__construct($auth=true);
            $this->load->database();
            $this->load->helper('array');
            $this->load->library('form_validation', 'session');
            $this->load->model([
                'admin/order_model', 
                'admin/user_model',
                'admin/inventory_model',
                'admin/inventory_history_model',
                'admin/employee_attendance_model'
            ]);
        }


        /**
         * Authuntication function for logout
         * preview dashboard with
         * - total agents
         * - total client transacting with agents
         * - total revenue transacting with agents and client
         *
         * @return  
         */
        public function index()
        {
            $data = [];
            $data['all_orders'] =  $this->order_model->sql("
                select * from order_info
                where (order_repair_date::date = now()::date) or
                (order_status != 'completed')
                order by order_repair_date desc
            ");
            // print_r($data['all_orders']);die;
            $this->load->view('admin/dispatch/index', $data);
        }

        public function cron() {
            
            // $all_orders =  $this->order_model->sql("
            //     select * from ordaer_info
            //     where order_status = 'pending' or order_status = 'dispatching'
            //     order by order_repair_date asc
            // ");
            $all_orders =  $this->order_model->sql("
                select * from order_info
                where (order_repair_date::date = now()::date) or
                (order_status != 'on_payment' or order_status != 'completed')
                order by order_status = 'dispatching', order_status = 'pending' desc, order_repair_date asc
            ");
            
            // check dispatching to dispatching
            // check others than dispatching
            foreach ($all_orders as $all_order) {
                $order_info = $this->order_information($all_order->order_id);
                $new_order_status = $order_info['eorderstatus'];
                
                if($all_order->order_status == 'dispatching' || $all_order->order_status == 'pending') {
                    // if($new_order_status == 'pending' || $new_order_status == 'dispatching') {
                    // print_r($new_order_status);
                    // print_r($all_orders);die;
                    $role = str_replace(array('{','}','"'), array('','',''), $all_order->setting_service_type_id); 
                    $role = ($role == 1) ? '5' : '4'; 
                    // 1 = 5 // Electrical
                    // 2 = 4 // Mechanical
                    // print_r($role);die;
                    // $check attendance model
                    $users = $this->user_model->where([
                        'user_role_id' => $role, 
                        'user_activity_status' => 'online', 
                        'user_status' => 'active', 
                        'user_branch_id' => $all_order->order_branch_id 
                    ])
                    ->or_where(['user_activity_status' => 'dispatching'])
                    ->with_role()->with_attendance()->get_all();

                    // print_r($users);die;

                    if (!empty($users)) {
                        
                        $key = 0;
                        foreach ($users as $key => $user) {
                           // get last attendance date
                            $last_attendance = $this->employee_attendance_model->where(['employer_attendance_user_id' => $user->user_id])->order_by(['employer_attendance_id'=>'desc'])->get();
                            // print_r($last_attendance);die;
                            // $user_data = $user->attendance;
                            
                            // $counted_users = count($user->attendance)-1;
                            
                            // print_r($user_data[$counted_users]);
                            // print_r($user->user_id);die;
                            $today = date('d-m-Y'); 
                            // $count_last = count($user->attendance) - 1; 
                            $attendance_date = $last_attendance->employer_attendance_date;
                            $attendance_morning_date = $last_attendance->employer_attendance_morning_attendance_datetime;
                            $attendance_morning_status = $last_attendance->employer_attendance_morning_attendance_status;
                            $attendance_afternoon_date = $last_attendance->employer_attendance_afternoon_attendance_datetime;
                            $attendance_afternoon_status = $last_attendance->employer_attendance_afternoon_attendance_status;
                            $attendance_date = date('d-m-Y', strtotime($attendance_date));
                           
                            // print_r($today.'<br>');
                            // print_r($attendance_date);
                            // die;// die;
                            if($today == $attendance_date) {
                                // print_r('yes');
                                // $check_user = $this->user_model->where([
                                //     'user_id' => $user->user_id,
                                //     'user_role_id' => $role, 
                                //     'user_activity_status' => 'online', 
                                //     'user_status' => 'active', 
                                //     'user_branch_id' => $all_order->order_branch_id 
                                // ])->or_where(['user_activity_status' => 'dispatching'])->get();
                                $check_user = $this->order_model->where([
                                    'order_status' => 'dispatching',
                                    'order_technician_id' => $user->user_id
                                ])->get();
                                
                                // print_r($check_user);die;
                                if(empty($check_user)) {
                                    // print_r($attendance_morning_status);
                                    // print_r($attendance_afternoon_status);
                                    // die;
                                    if(($attendance_morning_status == 1 && $attendance_afternoon_status == 1) || 
                                    ($attendance_morning_status == 1 && $attendance_afternoon_status == '') || 
                                    ($attendance_afternoon_status == '' && $attendance_morning_status == 1)) {
                                        // echo $user->user_id;die;
                                        // check afternoon if() {
                                        //order number check between users
                                        if($all_order->order_status == 'dispatching' || $all_order->order_status == 'pending') {
                                            $update_order = $this->order_model->where([
                                                'order_id' => $all_order->order_id
                                            ])->update([
                                                'order_status' => 'dispatching',
                                                'order_technician_id' => $user->user_id
                                            ]);
                                            
                                            $update_user = $this->user_model->where([
                                                'user_id' => $user->user_id
                                            ])->update([
                                                'user_activity_status' => 'dispatching'
                                            ]);
                                        }
                                        // if($update_user == 1 && $update_order == 1) {
                                        //     break; 
                                        // }
                                        // print_r($update_order);
                                        // print_r($update_user);
                                        // die;
                                        
                                        // return true;
                                        
                                        }
                                        
                                } 
                                
                                // break;
                            } else {
                                // print_r($all_order->order_status.'<br>');
                                // print_r($new_order_status.'<br><br>');
                                // die;
                                if($all_order->order_status == 'dispatching') {
                                    $this->order_model->where([
                                        'order_id' => $all_order->order_id
                                    ])->update([
                                        'order_status' => 'pending',
                                        'order_technician_id' => null
                                    ]);
                                }
                                if($user->user_activity_status == 'dispatching') {
                                    $this->user_model->where([
                                        'user_id' => $user->user_id
                                    ])->update([
                                        'user_activity_status' => 'online'
                                    ]);
                                }
                            }
                        }
                    } else {
                        // print_r();die;
                        if($all_order->order_status == 'dispatching') {
                            $this->order_model->where([
                                'order_id' => $all_order->order_id
                            ])->update([
                                'order_status' => 'pending',
                                'order_technician_id' => null
                            ]);
                        }
                    }

                }
            }
            // technician_company_id_no
            $company_names = '';
            
            // print_r($users_dispatching);die; 
            foreach ($all_orders as $all_order) {
                $users_dispatching = $this->user_model->where([
                    'user_id' => $all_order->order_technician_id, 
                ])->get();
                
                if($all_order->order_status == 'dispatching') {
                    $company_names .= ', '.$all_order->technician_company_id_no;
                    $company_names = implode(' ', str_split($company_names));
                    $company_names = substr($company_names,1);
                    // if($users_dispatching->user_activity_status == 'online') {
                    //     $this->user_model->where([
                    //         'user_id' => $all_order->order_technician_id, 
                    //     ])->update([
                    //         'user_status' => 'dispatching', 
                    //     ]);
                    // }
                    //if user isn't excused or absent update the user status 
                } 
                // echo $all_order->order_status;
            }
            // check users
            // $users_dispatching = $this->user_model->get_all();    
            // foreach($users_dispatching as $user) {
            //     if($user->user_activity_status == 'dispatching' || $user->user_activity_status == 'active' || $user->user_activity_status == 'working') {
            //         $user_date = $this->order_model->fields('order_status')
            //         ->where([
            //             'order_technician_id' => $users_dispatching->user_id    
            //         ])->order_by([
            //             'order_technician_id' => 'desc'
            //         ])->get();
            //         // if($user_date->order_status !== 'pending' || $user_date->order_status !== 'active') {
            //         if($user_date->order_status == 'pending') {
            //             $this->user_model->where([
            //                 'user_id' => $user->user_id
            //             ])->update([ 
            //                 'user_activity_status' => 'online'
            //             ]); 
            //         }
            //         // print_r($user_date);die;
            //     }
            // }  
            echo json_encode([
                'status' => (!empty($all_orders)) ? 1 : 0,
                'customer_name' => (!empty($all_orders)) ? $company_names : ''
            ]);

            //dispatch to mechanics
        } 

        public function order_information($order_id) {
            $all_order =  $this->order_model->sql("
                select * from order_info
                where (order_repair_date::date = now()::date) or
                (order_status != 'completed') and order_id = $order_id
                order by order_status = 'dispatching', order_status = 'pending' desc, order_repair_date asc
            ");
            $all_order_info = [
                'eorderid' => $all_order[0]->order_id,
                'eorderstatus' => $all_order[0]->order_status,
                'eorderduration' => $all_order[0]->order_duration,
                'evehiclekm' => number_format($all_order[0]->order_vehicle_kilometer).' KM',
                'evehicleforthshift' => $all_order[0]->order_vehicle_fourth_r_shift_alignment,
                'evehiclesecondshift' => $all_order[0]->order_vehicle_second_r_shift_alignment,
                'evehiclestatusname' => ucwords($all_order[0]->order_vehicle_status_name),
                'evehiclevehiclenote' => ucwords($all_order[0]->order_vehicle_note),
                'eallinventoryproduct' => ucwords(str_replace(array('{','}','"'), array('','',''), $all_order[0]->all_inventory_product_names)),
                'eavailableinventoryproduct' => ucwords(str_replace(array('{','}','"'), array('','',''), $all_order[0]->available_inventory_product_names)),
                'eunavailableinventoryproduct' => ucwords(str_replace(array('{','}','"'), array('','',''), $all_order[0]->unavailable_inventory_product_names)),
                'etechnicianid' => $all_order[0]->order_technician_id,
                'etechniciancompanyid' => $all_order[0]->technician_company_id_no,
                'etechnicianname' => ucwords($all_order[0]->technician_name),
                'eservicename' => ucwords(str_replace(array('{','}','"'), array('','',''), $all_order[0]->all_service_names)),
                'evehicleplate' => $all_order[0]->vehicle_plate_no,
                'eduration' => str_replace('.',' Hours ',$all_order[0]->formatted_order_duration). ' Minutes',
                'evehiclebrand' => ucwords($all_order[0]->setting_vehicle_name),
                'ecustomername' => ucwords($all_order[0]->customer_first_name.' '.$all_order->customer_middle_name)
            ];
            return $all_order_info;
        }

        public function accept_job() {
            // authunticate password 
            // print_r($this->input->post());die;
            if ($this->input->post('accept_job') !== null) {
                $password = hash_hmac('sha256', $this->input->post('password'), "");
                if(empty($this->input->post('order_technician_id'))) {
                    $this->session->set_flashdata('fail', 'Please try again.');
                    redirect('dispatch');
                }
                $check_password = $this->user_model->where([
                    'user_id' => $this->input->post('order_technician_id'),
                    'user_password' => $password
                ])->get();
                if($check_password) {
                    $today_date = date('d-m-Y h:i:s');
                    $time = new DateTime($today_date);
                    $time->add(new DateInterval('PT' . $this->input->post('order_duration') . 'M'));
                    $order_end = $time->format('Y-m-d H:i:s');
                    $this->order_model->where([
                        'order_id' => $this->input->post('order_job_id')
                    ])->update([
                        'order_status' => 'active',
                        'order_start_time' => $today_date,
                        'order_end_time' => $order_end,
                        'order_technician_id' => $this->input->post('order_technician_id'),
                    ]);

                    $this->user_model->where([
                        'user_id' => $this->input->post('order_technician_id')
                    ])->update([
                        'user_activity_status' => 'working'
                    ]);

                    // flash data and 
                    $this->session->set_flashdata('success', 'Order has been succesfully accepted.');
                    redirect('dispatch');
                } else {
                    $this->session->set_flashdata('fail', 'Password is error. Please try again.');
                    redirect('dispatch');
                }

            }

            if ($this->input->post('finish_job') !== null) {
                $password = hash_hmac('sha256', $this->input->post('password'), "");
                if(empty($this->input->post('order_technician_id'))) {
                    $this->session->set_flashdata('fail', 'Please try again.');
                    redirect('dispatch');
                }
                $check_password = $this->user_model->where([
                    'user_id' => $this->input->post('order_technician_id'),
                    'user_password' => $password
                ])->get();
                // print_r($check_password);die;
                if($check_password) {
                    $today_date = date('d-m-Y h:i:s');
                    $order_service_info_all = $this->order_model->fields('order_all_store_material, order_branch_id')->where([
                        'order_id' => $this->input->post('order_job_id')
                    ])->get();

                    
                    $order_service_info = str_replace(array('{','}','"'), array('','',''), $order_service_info_all->order_all_store_material);
                    $change_to_array = explode(',',$order_service_info);
                    $change_to_array = array_unique($change_to_array);
                    // print_r($change_to_array);die;
                    // 1. NEW CONDITION: Inventory from user
                    // 2. FROM STOCK
                    if(!empty($change_to_array[0])) {
                    // 1. check all tools without one missing
                        foreach ($change_to_array as $value) {
                            $check_reciever_existing = $this->inventory_model->where([
                                'inventory_product_id' => $value,
                                'inventory_branch_id' => $order_service_info_all->order_branch_id,
                                'inventory_product_quantity>' => 0
                            ])->get();
                            
                            if(empty($check_reciever_existing)) {
                                $this->session->set_flashdata('fail', 'Stock item is unavailable, please make purchase or transfer from other branch.');
                                redirect('dispatch');
                                exit();
                            }
                            // flash data and 
                        }
                        
                        // check all tools without one missing
                        // update all tools
                        foreach ($change_to_array as $value) {

                            $check_reciever_existing = $this->inventory_model->where([
                                'inventory_product_id' => $value,
                                'inventory_branch_id' => $order_service_info_all->order_branch_id
                            ])->get();

                            // inventory update
                            $this->inventory_model->where([
                                'inventory_product_id' => $value,
                                'inventory_branch_id' => $order_service_info_all->order_branch_id
                            ])->update([
                                'inventory_product_quantity' => $check_reciever_existing->inventory_product_quantity - 1
                            ]);

                            // insert to history => type = 1(purchase), type = 2(transfer), type = 3(used)
                            $this->inventory_history_model->insert([
                                'inventory_history_type_id' => 3, //used
                                'inventory_history_used_id' => $this->input->post('order_technician_id'),
                                'inventory_history_product_id' => $value,
                                'inventory_history_description' => 'order: #'.$this->input->post('order_job_id'),
                                'inventory_history_order_id' => $this->input->post('order_job_id'),
                                'inventory_history_branch_id' => $order_service_info_all->order_branch_id,
                                'inventory_history_quantity' => 1,
                            ]);

                        }
                    }

                    // update job and update 

                    $this->order_model->where([
                        'order_id' => $this->input->post('order_job_id')
                    ])->update([
                        'order_status' => 'on_payment',
                        'order_actual_end_date' => date('d-m-Y h:i:s')
                    ]);
                    // order actual duration

                    $this->user_model->where([
                        'user_id' => $this->input->post('order_technician_id')
                    ])->update([
                        'user_activity_status' => 'online'
                    ]);

                    //update inventory table

                    // flash data and 
                    $this->session->set_flashdata('success', 'Order has been succesfully finished.');
                    redirect('dispatch');
                } else {
                    $this->session->set_flashdata('fail', 'Password is error. Please try again.');
                    redirect('dispatch');
                }
            }

            // activate job finish
            $data = [];
            $data['all_orders'] =  $this->order_model->sql("
                select * from order_info
                where (order_repair_date::date = now()::date) or
                (order_status != 'completed')
                order by order_status = 'pending' desc, order_repair_date asc
            ");
            // print_r($data['all_orders']);die;
            $this->load->view('admin/dispatch/index', $data);
        }

        public function invoice()
        {
            $data = [];
            $this->load->view('admin/dispatch/invoice', $data);
        }

        
    }

?>