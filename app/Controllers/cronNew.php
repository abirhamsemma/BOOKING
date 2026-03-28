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
                order by order_status = 'pending' desc, order_status = 'active' desc, order_repair_date asc
            ");
            // print_r($data['all_orders']);die;
            $this->load->view('admin/dispatch/index', $data);
        }

        public function cron_new_v1() {
            // $all_orders =  $this->order_model->sql("
            //     select * from order_info
            //     where order_status = 'pending' or order_status = 'dispatching'
            //     order by order_repair_date asc
            // ");
            $all_orders =  $this->order_model->sql("
                select * from order_info
                where (order_repair_date::date = now()::date) or
                (order_status != 'completed')
                order by order_status = 'dispatching', order_status = 'pending' desc, order_repair_date asc
            ");
            // print_r($all_orders);die;
            // check dispatching to dispatching
            // check others than dispatching
            $response_status = 0;
            $response_customer_user = '';
            $dispatch_order_information = [];
            foreach ($all_orders as $all_order) {


                if($all_order->order_status = 'dispatching' || $all_order->order_status = 'pending') {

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
                    ])->with_role()->with_attendance()->get_all();
                    // print_r($users);die;
                    if ($users) {
                        // foreach($users->attendance as $attendance_morning) {
                        foreach ($users as $key => $user) {
                            // print_r($user->attendance);die;
                            $attendance_count = count($user->attendance);
                            if(!empty($user->attendance)) {
                                $user_info = $user->attendance[$attendance_count-1];
                                $today = date('d-m-Y'); 
                                $morning_attendance_date = date('d-m-Y', strtotime($user_info->employer_attendance_morning_attendance_datetime));
                                if($today == $morning_attendance_date && $user_info->employer_attendance_morning_attendance_status = '1') {
                                    //order number check between users
                                    
                                    $this->order_model->where([
                                        'order_id' => $all_order->order_id
                                    ])->update([
                                        'order_status' => 'dispatching',
                                        'order_technician_id' => $users[0]->user_id
                                    ]);
        
                                    $this->user_model->where([
                                        'user_id' => $users[0]->user_id
                                    ])->update([
                                        'user_activity_status' => 'dispatching'
                                    ]);
                                    $response_status = 1;
                                    $response_customer_user = $user->user_company_id_no;
                                    $dispatching_order_info = $this->order_information($key);
                                    $dispatch_order_information = array_merge($dispatch_order_information, $dispatching_order_info);

                                } else {
                                    $all_order_info = $this->order_information($key);
                                    $all_order_information = array_merge($all_order_information, $all_order_info);
                                }
                            }
                        }
                    }

                } else {
                    $all_order_info = $this->order_information($key);
                    // print_r($all_order_info);die;
                    $all_order_information = array_merge($all_order_information, $all_order_info);
                }
            }
            echo json_encode([
                'status' => $response_status,
                'customer_name' => $response_customer_user,
                'all_order_info' => $all_order_information,
                'dispatch_order_info' => $dispatch_order_information
            ]);
        }
        public function cron() {
            // $all_orders =  $this->order_model->sql("
            //     select * from order_info
            //     where order_status = 'pending' or order_status = 'dispatching'
            //     order by order_repair_date asc
            // ");
            $all_orders =  $this->order_model->sql("
                select * from order_info
                where (order_repair_date::date = now()::date) or
                (order_status != 'completed')
                order by order_status = 'dispatching', order_status = 'pending' desc, order_repair_date asc
            ");

            // print_r($all_orders);die;
            // check dispatching to dispatching
            // check others than dispatching
            foreach ($all_orders as $all_order) {
                $response_status = 0;
                $response_customer_user = '';
                $order_info = [];
                if($all_order->order_status = 'dispatching') {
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
                    ])->with_role()->with_attendance()->get_all();
                    print_r($users);die;
                    if ($users[0]->attendance) {
                        foreach($users[0]->attendance as $attendance_morning) {
                            $today = date('d-m-Y'); 
                            $morning_attendance_date = date('d-m-Y', strtotime($attendance_morning->employer_attendance_date));
                            if($today == $morning_attendance_date) {
                                //order number check between users
                                
                                $this->order_model->where([
                                    'order_id' => $all_order->order_id
                                ])->update([
                                    'order_status' => 'dispatching',
                                    'order_technician_id' => $users[0]->user_id
                                ]);
    
                                $this->user_model->where([
                                    'user_id' => $users[0]->user_id
                                ])->update([
                                    'user_activity_status' => 'dispatching'
                                ]);

                                $response_status = 1;
                                $response_customer_user = $users[0]->user_company_id_no;
    
                            }
                        }
                    }

                }

                
            }
            echo json_encode([
                'status' => $response_status,
                'customer_name' => $response_customer_user
            ]);

            //dispatch to mechanics
        }

        public function new_cron() {
            // $all_orders =  $this->order_model->sql("
            //     select * from order_info
            //     where order_status = 'pending' or order_status = 'dispatching'
            //     order by order_repair_date asc
            // ");
            $all_orders =  $this->order_model->sql("
                select * from order_info
                where (order_repair_date::date = now()::date) or
                (order_status != 'completed')
                order by order_status = 'dispatching', order_status = 'pending' desc, order_repair_date asc
            ");
            // print_r($all_orders);die;
            // check dispatching to dispatching
            // check others than dispatching
            $response_status = 0;
            $response_customer_user = '';
            $all_order_information = [];
            $dispatch_order_information = [];


            $all_order_information = [];
            // foreach ($all_order_information as $order_informations) {
                
            // }
            foreach ($all_orders as $key => $all_order) {


                if($all_order->order_status = 'dispatching' || $all_order->order_status = 'pending') {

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
                    ])->with_role()->with_attendance()->get_all();
                    if ($users) {
                        // foreach($users->attendance as $attendance_morning) {
                        foreach ($users as $key => $user) {
                            print_r($user);die;
                            $attendance_count = count($user->attendance);
                            if(!empty($user->attendance)) {
                                $user_info = $user->attendance[$attendance_count-1];
                                $today = date('d-m-Y'); 
                                $morning_attendance_date = date('d-m-Y', strtotime($user_info->employer_attendance_morning_attendance_datetime));
                                if($today == $morning_attendance_date && $user_info->employer_attendance_morning_attendance_status = '1') {
                                    //order number check between users
                                    
                                    // $this->order_model->where([
                                    //     'order_id' => $all_order->order_id
                                    // ])->update([
                                    //     'order_status' => 'dispatching',
                                    //     'order_technician_id' => $users[0]->user_id
                                    // ]);
        
                                    // $this->user_model->where([
                                    //     'user_id' => $users[0]->user_id
                                    // ])->update([
                                    //     'user_activity_status' => 'dispatching'
                                    // ]);
                                    $response_status = 1;
                                    $response_customer_user = $user->user_company_id_no;
                                    $dispatching_order_info = $this->order_information($key);
                                    $dispatch_order_information = array_merge($dispatch_order_information, $dispatching_order_info);

                                } else {
                                    $all_order_info = $this->order_information($key);
                                    $all_order_information = array_merge($all_order_information, $all_order_info);
                                }
                            }
                        }
                    }

                } else {
                    $all_order_info = $this->order_information($key);
                    // print_r($all_order_info);die;
                    $all_order_information = array_merge($all_order_information, $all_order_info);
                }
            }
            echo json_encode([
                'status' => $response_status,
                'customer_name' => $response_customer_user,
                'all_order_info' => $all_order_information,
                'dispatch_order_info' => $dispatch_order_information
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
                        'order_end_time' => $order_end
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
                
                $check_password = $this->user_model->where([
                    'user_id' => $this->input->post('order_technician_id'),
                    'user_password' => $password
                ])->get();
                if($check_password) {
                    $today_date = date('d-m-Y h:i:s');
                    $order_service_info_all = $this->order_model->fields('order_services, order_branch_id')->where([
                        'order_id' => $this->input->post('order_job_id')
                    ])->get();
                    
                    $order_service_info = str_replace(array('{','}','"'), array('','',''), $order_service_info_all->order_services);
                    $change_to_array = explode(',',$order_service_info);
                    $change_to_array = array_unique($change_to_array);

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

                        // insert to history => type = 1(purchase), type = 2(transfer), type = 2(used)
                        $this->inventory_history_model->insert([
                            'inventory_history_type_id' => 3, //purchase
                            'inventory_history_used_id' => $this->input->post('order_technician_id'),
                            'inventory_history_product_id' => $value,
                            'inventory_history_branch_id' => $order_service_info_all->order_branch_id,
                            'inventory_history_quantity' => 1,
                        ]);

                        // // inventory history update
                        // $check_reciever_existing_purchase = $this->inventory_model->where([
                        //     'inventory_product_id' => $this->input->post('inventory_history_product_id'),
                        //     'inventory_branch_id' => $this->input->post('inventory_history_reciever_branch_id')
                        // ])->get();
                    }
                    $this->order_model->where([
                        'order_id' => $this->input->post('order_job_id')
                    ])->update([
                        'order_status' => 'on_payment',
                        'order_actual_end_date' => $today_date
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