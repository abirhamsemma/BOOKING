<?php
defined('BASEPATH') or exit('No direct script access allowed');
    class Sms extends MY_Controller
    {
        public function __construct()
        {
            parent::__construct();
            $this->load->database();
            $this->load->helper('array');
            $this->load->library('form_validation', 'session');
            // $this->load->model([
            //     'admin/sms_model', 
            //     'admin/agents_model', 
            //     'admin/agents_model',
            //     'admin/transaction_types_model'
            // ]);
        }

        public $stored_csv_data = [];
        public function csv_import()
        {
            // print_r('here');die;
            // $courses = $this->input->post('bulk_info');
            $this->load->model('admin/vehicle_model');
            $this->load->model('admin/customer_model');

            $all_data    = [];
            //c_name, veh_brand, vin 

            $file = $_FILES["bulk_info"]["tmp_name"];

            
            $this->stored_csv_data = $file;

            $file_open = fopen($file,"r");

            // print_r($this->stored_csv_vehicle);die;
            // $check_csv_rules = $this->check_csv_rules();
            // print_r($check_csv_rules);die;

            while(($csv = fgetcsv($file_open, 1000, ",")) !== false)
            {
                $vehicle = [
                    "vehicle_vin" => $csv[0],
                    "vehicle_date" => $csv[1],
                ];
                // print_r(vehicle);die;
                array_push($all_data, $vehicle);
                
            }

            // print_r(vehicle);

            array_shift($all_data);
            foreach($all_data as $vehicle) {
                if(!empty($vehicle['vehicle_date'])) {
                    $this->vehicle_model
                        ->where([
                            "vehicle_vin" => $vehicle['vehicle_vin']])
                        ->update([
                            "vehicle_registered_date" => $vehicle['vehicle_date']]);
    
                    $this->customer_model
                        ->where([
                            "customer_vin" => $vehicle['vehicle_vin']])
                        ->update([
                            "customer_registered_date" => $vehicle['vehicle_date']]);
                }
                //explode into first and middle name
                //check not to insert it again using VIN
                // $name = explode(' ', $vehicle['customer_name']);
                // $vehicle_vin = $this->vehicle_model->where([
                //     'vehicle_vin' => $vehicle['vehicle_vin'],
                // ])->count_rows();
                // $brand = $this->convert_id($vehicle['vehicle_brand_id']);
                // if($vehicle_vin == 0) {

                //     $this->vehicle_model->insert([
                //         "vehicle_vin" => $vehicle['vehicle_vin'],
                //         "vehicle_brand_id" => $brand,
                //         "vehicle_plate_no" => $vehicle['vehicle_plate_no'],
                //         'vehicle_registered_user_id' => $this->session->userdata('user_id'),
                //         'vehicle_registered_branch_id' => 1
                //     ]);
                // }
            }
            echo 'success';  // code...
        }

        public function convert_id($brand_name) {
            $brands = [
                "Suzuki Dzire" => 1,
                "Suzuki Swift" => 2,
                "Suzuki" => 3,
                "Bistons" => 4, 
                "BESTUNE" => 4, 
                "Bestine" => 4,
                "Celerio" => 5,
                "Jac" => 6,
                "Attrage" => 7,
                "Raize" => 8, 
                "Toyota Raize" => 8, 
                "Feugeal" => 9,
                "GrandIPOHyuds" => 10,
                "Hyundai Grand IPO" => 10,
                "jetour" => 11, 
                "Jetour" => 11,
                "Hyundai Creta" => 12,
                "Atos" => 13,
                "CHR-Toyota" => 14,
                "Toyata chr" => 14,
                "Toyata CHR" => 14,
                "Changen" => 15,
                "Changan" => 15,
                "Hyundi Aios" => 16,
                "Hyundai Nios" => 16,
                "Peugoet" => 17,
                "Peugeot" => 17,
                "AYUNDI TUCSON" => 18,
                "Hyudi Tunson" => 18,
                "Hyundai Tucson" => 18,
                "Kia Stonic" => 19,
                "Hyundi" => 20,
                "Urban cruiser" => 21,
                "s-press" => 22,
                "Spresso" => 22,
                "Suzuki S-presso" => 22,
                "S-presso" => 22,
                "Hyundai Grand i10" => 23,
                "Tigo" => 24,
                "Tiago" => 24,
                "Rav4" => 25,
                "Toyota Rav4" => 25,
                "Other" => 26
            ];
            
            return ($brands[$brand_name]) ? $brands[$brand_name] : '26';
        }
        public function check_csv_rules()
        {   
            $csv_file = $this->stored_csv_data;


            $file_open = fopen($csv_file,"r");

            $vehicle_info_format = [];

            $sample_data = [
                "veh_brand" => '',
                "VIN" => '',
                "plate_num" => ''
            ];

            while(($csv = fgetcsv($file_open, 1000, ",")) !== false)
            {
                $from_csv = [
                    $csv[0] => $csv[0],
                    $csv[1] => $csv[1],
                    $csv[2] => $csv[2]
                ];
                
                array_push($vehicle_info_format, $from_csv);
                
            }
            
            $check = $this->keys_are_equal($sample_data, $vehicle_info_format[0]);


            // print_r($check);die;
            if($check == '1') {
                // check the order
                $check_position = (array_keys($vehicle_info_format[0]) == array_keys($sample_data));

                if($check_position) {
                    return true;
                } else { 
                    $this->session->set_flashdata('fail', 'CSV Vvehicle import is not succecsful. The required data is fulfilled but please rearrange the fields position.');
                    redirect('admin_vehicle');
                }
            } else {
                $this->session->set_flashdata('fail', 'CSV vehicle import is not succecsful. Please fulfill the requirment and required field first.');
                redirect('admin_vehicles');
            }

        }

        private function keys_are_equal($array1, $array2) {
            return !array_diff_key($array1, $array2) && !array_diff_key($array2, $array1);
        }

        public function update_assign() {
            $this->load->model('admin/assignment_model');

            $vehicle_infos = $this->assignment_model->sql('
                select customer_id, vehicle_id from vehicles 
                left join customers on customers.customer_vin = vehicles.vehicle_vin
            ');
            foreach($vehicle_infos as $vehicle_info) {
                $this->assignment_model->insert([
                    "customer_car_assignment_vehicle_id" => $vehicle_info->vehicle_id,
                    "customer_car_assignment_customer_id" => $vehicle_info->customer_id,
                    'customer_car_assignment_registered_user_id' => $this->session->userdata('user_id'),
                    'customer_car_assignment_registered_branch_id' => 1
                ]);
            }
            // print_r($vehicle_vin);die;
        }

    }
