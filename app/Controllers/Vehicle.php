<?php

namespace App\Controllers;

use App\Models\Admin\Setting_brand_model;
use App\Models\Admin\Vehicle_model;
use App\Models\Admin\Customer_model;
use App\Models\Admin\Assignment_model;
use App\Models\Admin\Service_model;

class Vehicle extends BaseController
{
    protected $setting_brand_model;
    protected $vehicle_model;
    protected $customer_model;
    protected $assignment_model;
    protected $service_model;

    public function __construct()
    {
        // Initialize session first
        $this->session = \Config\Services::session();
        
        // Then initialize models
        $this->setting_brand_model = new Setting_brand_model();
        $this->vehicle_model = new Vehicle_model();
        $this->customer_model = new Customer_model();
        $this->assignment_model = new Assignment_model();
        $this->service_model = new Service_model();
    }

    /**
     * Main vehicle listing page
     */
    public function index()
    {
        $data = [];
        
        // Handle POST requests (suspend/reactivate)
        if ($this->request->getMethod() === 'post') {
            if ($this->request->getPost('suspend_vehicle') !== null) {
                $this->customer_model->where(['customer_id' => $this->request->getPost('customer_id')])
                                  ->set([
                                      'customer_suspended_info' => $this->request->getPost('reason'),
                                      'customer_suspended_date' => date('d-m-Y H:i'),
                                      'customer_status' => 'suspended',
                                  ])
                                  ->update();
                
                $this->session->setFlashdata('success', 'Vehicle had been suspended.');
                return redirect()->to('customers');
            }

            if ($this->request->getPost('reactivate_vehicle') !== null) {
                $this->customer_model->where(['customer_id' => $this->request->getPost('customer_id')])
                                  ->set(['customer_status' => 'active'])
                                  ->update();
                
                $this->session->setFlashdata('success', 'Vehicle had been reactivated.');
                return redirect()->to('customers');
            }
        }

        // Get all customers with vehicle info
        $data['customers_all'] = $this->customer_model->sql(
            "WITH vehicle_info AS (
                SELECT * FROM vehicles v
                LEFT JOIN customer_vehicle_assignments cva ON 
                    cva.customer_car_assignment_vehicle_id = v.vehicle_id
            ) 
            SELECT *, (SELECT setting_vehicle_brand_name FROM setting_vehicle_brands WHERE setting_vehicle_brand_id = vehicle_brand_id) 
            AS brand FROM vehicle_info vi
            LEFT JOIN customers c ON 
                c.customer_id = vi.customer_car_assignment_customer_id
            ORDER BY vi.vehicle_id DESC"
        );

        // Count customers by status
        $count_customers_all = 0;
        $count_customers_active = 0;
        $count_customers_inactive = 0;
        $count_customers_suspend = 0;

        if (!empty($data['customers_all'])) {
            $all_customers = $data['customers_all'];
            foreach ($all_customers as $customer) {
                $count_customers_all += 1;
                if ($customer->customer_status == 'active') {
                    $count_customers_active += 1;
                } else if ($customer->customer_status == 'inactive') {
                    $count_customers_inactive += 1;
                } else if ($customer->customer_status == 'suspend') {
                    $count_customers_suspend += 1;
                }
            }
        }
        
        // ADD THESE TO DATA ARRAY
        $data['count_customers_all'] = $count_customers_all;
        $data['count_customers_active'] = $count_customers_active;
        $data['count_customers_inactive'] = $count_customers_inactive;
        $data['count_customers_suspend'] = $count_customers_suspend;

        return view('admin/vehicle/index', $data);
    }

    /**
     * Register new vehicle
     */
    public function register()
    {
        $data = [];
        
        if($this->request->getMethod() === 'post') {
            // Get form validation rules from models
            $customerRules = $this->customer_model->rules;
            $vehicleRules = $this->vehicle_model->rules;
            
            // Validate forms
            $validCustomer = $this->validate($customerRules);
            $validVehicle = $this->validate($vehicleRules);
            
            if (!$validCustomer || !$validVehicle) {
                $data['error'] = $this->validator->getErrors();
                $this->session->setFlashdata('fail', implode(' ', $this->validator->getErrors()));
                return redirect()->to('new_vehicle');
            } else {
                // Insert vehicle
                $vehicleData = [
                    'vehicle_registered_user_id' => $this->session->get('user_id'),
                    'vehicle_registered_branch_id' => $this->session->get('user_branch_id'),
                    'vehicle_vin' => $this->request->getPost('vehicle_vin'),
                    'vehicle_brand_id' => $this->request->getPost('vehicle_brand_id'),
                    'vehicle_plate_no' => $this->request->getPost('vehicle_plate_no'),
                ];
                $insertVehicle = $this->vehicle_model->insert($vehicleData);
                
                // Insert customer
                $customerData = [
                    'customer_registered_user_id' => $this->session->get('user_id'),
                    'customer_registered_branch_id' => $this->session->get('user_branch_id'),
                    'customer_phone' => $this->request->getPost('customer_phone'),
                    'customer_name' => $this->request->getPost('customer_name'),
                ];
                $insertCustomer = $this->customer_model->insert($customerData);

                // Get inserted IDs for association
                $customerInfo = $this->customer_model->where(['customer_phone' => $this->request->getPost('customer_phone')])->orderBy('customer_id', 'DESC')->first();
                $vehicleInfo = $this->vehicle_model->where(['vehicle_vin' => $this->request->getPost('vehicle_vin')])->first();
                
                if ($customerInfo && $vehicleInfo) {
                    // Create assignment
                    $assignmentData = [
                        'customer_car_assignment_vehicle_id' => $vehicleInfo->vehicle_id,
                        'customer_car_assignment_customer_id' => $customerInfo->customer_id,
                        'customer_car_assignment_registered_user_id' => $this->session->get('user_id'),
                        'customer_car_assignment_registered_branch_id' => $this->session->get('user_branch_id'),
                    ];
                    $this->assignment_model->insert($assignmentData);

                    if($insertCustomer && $insertVehicle) {
                        $this->session->setFlashdata('success', 'New Vehicle & customer has been registered successfully.');
                    } else {
                        $this->session->setFlashdata('fail', 'Something went wrong, please try again.');
                    }
                } else {
                    $this->session->setFlashdata('fail', 'Failed to retrieve customer or vehicle information.');
                }
                
                return redirect()->to('customers');
            }
        }
        
        $data['brands'] = $this->setting_brand_model->select('setting_vehicle_brand_id, setting_vehicle_brand_name')
            ->where(['settings_vehicle_brand_status' => 'active'])->findAll();
            
        return view('admin/vehicle/register', $data);
    }

    /**
     * Edit vehicle
     */
    public function edit($id)
    {
        $data = [];
        
        if($this->request->getMethod() === 'post') {
            $customerRules = $this->customer_model->edit_rules;
            $vehicleRules = $this->vehicle_model->edit_rules;
            
            $validCustomer = $this->validate($customerRules);
            $validVehicle = $this->validate($vehicleRules);
            
            if (!$validCustomer || !$validVehicle) {
                $this->session->setFlashdata('fail', implode(' ', $this->validator->getErrors()));
                return redirect()->to('edit_vehicle/'.$id);
            } else {
                // Update vehicle
                $vehicleData = [
                    'vehicle_vin' => $this->request->getPost('vehicle_vin'),
                    'vehicle_brand_id' => $this->request->getPost('vehicle_brand_id'),
                    'vehicle_plate_no' => $this->request->getPost('vehicle_plate_no'),
                ];
                $updateVehicle = $this->vehicle_model->update($this->request->getPost('vehicle_id'), $vehicleData);
                
                // Update customer
                $customerData = [
                    'customer_phone' => $this->request->getPost('customer_phone'),
                    'customer_name' => $this->request->getPost('customer_name'),
                ];
                $updateCustomer = $this->customer_model->update($this->request->getPost('customer_id'), $customerData);

                if($updateCustomer && $updateVehicle) {
                    $this->session->setFlashdata('success', 'Vehicle & customer information has been updated successfully.');
                } else {
                    $this->session->setFlashdata('fail', 'Something went wrong, please try again.');
                }
                return redirect()->to('customers');
            }
        }
        
        // Get vehicle info
        $data['vehicle_info'] = $this->customer_model->sql(
            "with vehicle_info as (
                select * from vehicles v
                left join customer_vehicle_assignments cva on 
                    cva.customer_car_assignment_vehicle_id = v.vehicle_id
                ) 
            select *, (select setting_vehicle_brand_name from setting_vehicle_brands where setting_vehicle_brand_id = vehicle_brand_id) 
            as brand from vehicle_info vi
            left join customers c on 
                c.customer_id = vi.customer_car_assignment_customer_id
            where vehicle_id = $id
            order by vi.vehicle_id desc"
        );
        $data['vehicle_info'] = $data['vehicle_info'][0] ?? null;
        
        $data['brands'] = $this->setting_brand_model->select('setting_vehicle_brand_id, setting_vehicle_brand_name')
            ->where(['settings_vehicle_brand_status' => 'active'])->findAll();
            
        return view('admin/vehicle/edit', $data);
    }

    /**
     * Vehicle profile
     */
    public function profile($id)
    {
        // Handle POST requests for editing customer/vehicle
        if ($this->request->getMethod() === 'post') {
            try {
                if ($this->request->getPost('edit_customer') !== null) {
                    return $this->updateCustomer($id);
                } 
                else if ($this->request->getPost('edit_vehicle') !== null) {
                    return $this->updateVehicle($id);
                }
                
                $this->session->setFlashdata('fail', 'Invalid action.');
                return redirect()->to('view_vehicle/' . $id);
                
            } catch (\Exception $e) {
                log_message('error', 'Profile POST error: ' . $e->getMessage());
                $this->session->setFlashdata('fail', 'Error processing request.');
                return redirect()->to('view_vehicle/' . $id);
            }
        }

        // Handle GET request - show customer profile
        return $this->showProfile($id);
    }

    /**
     * Show customer profile (GET request)
     */
    private function showProfile($id)
    {
        $data = [];
        
        try {
            // Get customer info
            $data['customer_info'] = $this->customer_model->find($id);
            
            if (!$data['customer_info']) {
                $this->session->setFlashdata('fail', 'Customer not found.');
                return redirect()->to('customers');
            }

            // Get total vehicles for this customer
            $data['total_vehicles'] = $this->assignment_model
                ->where(['customer_car_assignment_customer_id' => $id])
                ->countAllResults();

            // Get vehicle info with brand
            $data['vehicle_info'] = $this->customer_model->sql(
                "SELECT v.*, c.*, svb.setting_vehicle_brand_name as brand
                 FROM vehicles v
                 LEFT JOIN customer_vehicle_assignments cva ON v.vehicle_id = cva.customer_car_assignment_vehicle_id
                 LEFT JOIN customers c ON c.customer_id = cva.customer_car_assignment_customer_id
                 LEFT JOIN setting_vehicle_brands svb ON v.vehicle_brand_id = svb.setting_vehicle_brand_id
                 WHERE c.customer_id = $id
                 ORDER BY v.vehicle_id DESC"
            );

            // Get brands for dropdown
            $data['brands'] = $this->setting_brand_model
                ->where(['settings_vehicle_brand_status' => 'active'])
                ->findAll();

        } catch (\Exception $e) {
            log_message('error', 'Vehicle profile error: ' . $e->getMessage());
            $this->session->setFlashdata('fail', 'Error loading customer profile.');
            return redirect()->to('customers');
        }

        return view('admin/vehicle/profile', $data);
    }

    /**
     * Update customer information
     */
    private function updateCustomer($id)
    {
        try {
            $customerId = $this->request->getPost('customer_id');
            
            if (!$customerId) {
                $this->session->setFlashdata('fail', 'Customer ID is required.');
                return redirect()->to('view_vehicle/' . $id);
            }

            $customerData = [
                'customer_first_name' => $this->request->getPost('customer_first_name'),
                'customer_middle_name' => $this->request->getPost('customer_middle_name'),
                'customer_last_name' => $this->request->getPost('customer_last_name'),
                'customer_gender' => $this->request->getPost('customer_gender'),
                'customer_phone' => $this->request->getPost('customer_phone'),
                'customer_driving_expired_date' => $this->request->getPost('customer_driving_expired_date')
            ];

            // Use direct database update for reliability
            $db = \Config\Database::connect();
            $builder = $db->table('customers');
            $builder->where('customer_id', $customerId);
            $updated = $builder->update($customerData);

            if ($updated) {
                $this->session->setFlashdata('success', 'Customer information updated successfully.');
            } else {
                $this->session->setFlashdata('fail', 'Failed to update customer information.');
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Customer update error: ' . $e->getMessage());
            $this->session->setFlashdata('fail', 'Error updating customer information.');
        }
        
        return redirect()->to('view_vehicle/' . $id);
    }

    /**
     * Update vehicle information
     */
    private function updateVehicle($id)
    {
        try {
            $vehicleId = $this->request->getPost('vehicle_id');
            
            if (!$vehicleId) {
                $this->session->setFlashdata('fail', 'Vehicle ID is required.');
                return redirect()->to('view_vehicle/' . $id);
            }

            $vehicleData = [
                'vehicle_vin' => $this->request->getPost('vehicle_vin'),
                'vehicle_manufactured_year' => $this->request->getPost('vehicle_manufactured_year'),
                'vehicle_brand_id' => $this->request->getPost('vehicle_brand_id'),
                'vehicle_engine_no' => $this->request->getPost('vehicle_engine_no'),
                'vehicle_plate_no' => $this->request->getPost('vehicle_plate_no'),
                'vehicle_third_party_expred_date' => $this->request->getPost('vehicle_third_party_expred_date'),
                'vehicle_insurance_expred_date' => $this->request->getPost('vehicle_insurance_expred_date'),
                'vehicle_bolo_expired_date' => $this->request->getPost('vehicle_bolo_expired_date')
            ];

            // Use direct database update for reliability
            $db = \Config\Database::connect();
            $builder = $db->table('vehicles');
            $builder->where('vehicle_id', $vehicleId);
            $updated = $builder->update($vehicleData);

            if ($updated) {
                $this->session->setFlashdata('success', 'Vehicle information updated successfully.');
            } else {
                $this->session->setFlashdata('fail', 'Failed to update vehicle information.');
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Vehicle update error: ' . $e->getMessage());
            $this->session->setFlashdata('fail', 'Error updating vehicle information.');
        }
        
        return redirect()->to('view_vehicle/' . $id);
    }

    /**
     * Vehicle history
     */
    public function history($id)
    {
        $data = [];
        
        // Handle form submissions
        if ($this->request->getPost('edit_customer') !== null) {
            $customerRules = $this->customer_model->edit_rules;
            $validCustomer = $this->validate($customerRules);
            
            if (!$validCustomer) {
                $this->session->setFlashdata('fail', implode(' ', $this->validator->getErrors()));
            } else {
                $customerData = [
                    'customer_phone' => $this->request->getPost('customer_phone'),
                    'customer_name' => $this->request->getPost('customer_name'),
                ];
                $updateCustomer = $this->customer_model->update($this->request->getPost('customer_id'), $customerData);
                
                if($updateCustomer) {
                    $this->session->setFlashdata('success', 'Customer info has been updated successfully.');
                } else {
                    $this->session->setFlashdata('fail', 'Something went wrong, please try again.');
                }
            }
            return redirect()->to('vehicle_history/'.$id);
            
        } else if ($this->request->getPost('edit_vehicle') !== null) {
            $vehicleRules = $this->vehicle_model->edit_rules;
            $validVehicle = $this->validate($vehicleRules);
            
            if (!$validVehicle) {
                $this->session->setFlashdata('fail', implode(' ', $this->validator->getErrors()));
            } else {
                $vehicleData = [
                    'vehicle_vin' => $this->request->getPost('vehicle_vin'),
                    'vehicle_brand_id' => $this->request->getPost('vehicle_brand_id'),
                    'vehicle_plate_no' => $this->request->getPost('vehicle_plate_no'),
                ];
                $updateVehicle = $this->vehicle_model->update($this->request->getPost('vehicle_id'), $vehicleData);
                
                if($updateVehicle) {
                    $this->session->setFlashdata('success', 'Vehicle info has been updated successfully.');
                } else {
                    $this->session->setFlashdata('fail', 'Something went wrong, please try again.');
                }
            }
            return redirect()->to('vehicle_history/'.$id);
        }

        $data['customer_info'] = $this->customer_model->where(['customer_id' => $id])->first();
        $data['total_vehicles'] = $this->assignment_model->where(['customer_car_assignment_customer_id' => $id])->countAllResults();
        
        $data['vehicle_info'] = $this->customer_model->sql(
            "with vehicle_info as (
                select * from vehicles v
                left join customer_vehicle_assignments cva on 
                    cva.customer_car_assignment_vehicle_id = v.vehicle_id
                ) 
            select *, (select setting_vehicle_brand_name from setting_vehicle_brands where setting_vehicle_brand_id = vehicle_brand_id) 
            as brand from vehicle_info vi
            left join customers c on 
                c.customer_id = vi.customer_car_assignment_customer_id
            where vi.vehicle_id = $id
            order by vi.vehicle_id desc"
        );
        
        $data['all_orders'] = $this->customer_model->sql("select * from order_info where order_vehicle_assignment_id = $id");
        $data['vehicle_info'] = $data['vehicle_info'][0] ?? null;
        $data['brands'] = $this->setting_brand_model->select('setting_vehicle_brand_id, setting_vehicle_brand_name')
            ->where(['settings_vehicle_brand_status' => 'active'])->findAll();

        return view('admin/vehicle/history', $data);
    }
}