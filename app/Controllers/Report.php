<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Report extends BaseController
{
    protected $userModel;
    protected $employeeModel;
    protected $donationModel;
    protected $volunteerModel;
    protected $screenshootModel;
    protected $studentModel;

    public function __construct()
    {
        helper(['form', 'session']);
        // Load your models here
        // $this->userModel = new \App\Models\UserModel();
        // $this->employeeModel = new \App\Models\EmployeeModel();
        // $this->donationModel = new \App\Models\DonationModel();
        // $this->volunteerModel = new \App\Models\VolunteerModel();
        // $this->screenshootModel = new \App\Models\ScreenshootModel();
        // $this->studentModel = new \App\Models\StudentModel();
    }

    public function tests()
    {
        $data['report'] = [
            'column'      => '$column',
            'row'         => '$row',
            'title'       => '$title',
            'exports'     => '$exports',
            'date_picker' => '$date_picker',
            'form'        => '$form_name'
        ];
        
        return view('admin/report/check', $data);
    }

    public function index()
    {
        return view('admin/report/main');
    }

    public function finance()
    {
        $title        = "Finance";
        $column       = ['No','Name', 'Phone', 'Category', 'ID card', 'Registered Date', 'Action'];
        $export       = ["'copy'", "'csv'", "'excel'", "'print'", "'pdf'"];
        $exports      = $this->export_type($export);
        $form_name    = 'report/finance';
        $date_picker  = 1;

        // Fetch data - you'll need to adapt this to your CI4 models
        // $data = $this->studentModel->withCategory()->withFinance()->findAll();
        $data = []; // Placeholder - replace with actual data

        $count = 0;
        $row = [];
        
        foreach ($data as $key => $all_data) {
            if('pending' == 'pending') {
                $student_status_info = "<b class='text-warning'>".ucwords($all_data->student_status)."</b>";
                $button_student = '<button class="btn btn-icon btn-success basicModal"
                data-toggle="tooltip" data-placement="bottom"
                data-original-title="Suspend" role="button" type="button"
                style="color: white"
                data-idv="'.$all_data->student_id.'"
                data-namev="'.$all_data->student_first_name.'"
                >2nd Payment</button>';
            } else {
                $student_status_info = "<b class='text-success'>".ucwords($all_data->student_status)."</b>";
                $button_student = '<button class="btn btn-icon btn-success addVolunteerModal" disabled
                data-toggle="tooltip" data-placement="bottom"
                data-original-title="Suspend" role="button" type="button"
                style="color: white"
                data-idv="'.$all_data->student_id.'"
                data-namev="'.$all_data->student_first_name.'"
                >Exam Schedule</button>';
            }
            
            $row[$key] = [
                ++$count,
                ucwords($all_data->student_first_name.' '.$all_data->student_middle_name.' '.$all_data->student_last_name),
                $all_data->student_phone_number,
                (!empty($all_data->category->category_name)) ? $all_data->category->category_name : '',
                $all_data->student_unique_number,
                date('d-m-Y H:i', strtotime($all_data->student_registered_date)),
                $button_student
            ];
        }

        return $this->home($column, $row, $title, $exports, $date_picker, $form_name, 0);
    }

    public function home($column, $row, $title, $exports, $date_picker, $form_name, $dropdown_allowed)
    {
        $data['report'] = [
            'column'      => $column,
            'row'         => $row,
            'title'       => $title,
            'exports'     => $exports,
            'date_picker' => $date_picker,
            'form'        => $form_name,
            'from'        => '2022-10-10',
            'to'          => '2022-10-12',
            'dropdown'    => $dropdown_allowed  
        ];

        return view('admin/report/index', $data);
    }

    public function export_type($export)
    {
        $last  = array_slice($export, -1);
        $first = join(', ', array_slice($export, 0, -1));
        $both  = array_filter(array_merge([$first], $last), 'strlen');
        return join(' , ', $both);
    }

    public function form_dropdown($dropdown_name)
    {
        $dropdown_list = [];
        foreach($dropdown_name as $key => $drop_down_lists) {
            $dropdown_list[$key] = [
                'id'    => $drop_down_lists->id,
                'name'  => $drop_down_lists->name,
                'group' => $dropdown_name
            ];
        }
        return $dropdown_list;
    }

    public function all_order_info()
    {
        $title        = "All Order Info";
        $column       = ['No','Order Date','Order id', 'Customer Name', 'Customer Phone', 'Vehicle', 'VIN ','Service', 'Inventory', 'Amount', 'Started Date', 'Ended Date', 'Technician Name', 'Finance Name', 'Order Status'];
        $export       = ["'copy'", "'csv'", "'excel'", "'print'", "'pdf'"];
        $exports      = $this->export_type($export);
        $form_name    = 'report/all_order_info';
        $date_picker  = 1;

        // Get date filters from POST
        $from_date = $this->request->getPost('from') ?? '2024-01-01';
        $to_date = $this->request->getPost('to') ?? '2024-12-31';

        // Convert dates if needed (MM/DD/YYYY to YYYY-MM-DD)
        $from_date = $this->convertDate($from_date);
        $to_date = $this->convertDate($to_date);

        // Fetch data with date filtering
        $db = \Config\Database::connect();
        
        try {
            $sql = "SELECT * FROM order_info 
                    WHERE DATE(order_repair_date) >= ? 
                    AND DATE(order_repair_date) <= ?
                    ORDER BY order_id DESC";
            
            $data = $db->query($sql, [$from_date, $to_date])->getResult();
        } catch (\Exception $e) {
            // Fallback query without date filtering
            $sql = "SELECT * FROM order_info ORDER BY order_id DESC LIMIT 50";
            $data = $db->query($sql)->getResult();
        }

        $count = 0;
        $row = [];
        
        foreach ($data as $key => $all_data) {
            $row[$key] = [
                ++$count,
                date('d-m-Y H:i', strtotime($all_data->order_repair_date)),
                $all_data->order_id,
                ucwords($all_data->customer_first_name.' '.$all_data->customer_middle_name),
                $all_data->customer_phone,
                ucwords($all_data->setting_vehicle_brand_name.' ('.$all_data->vehicle_plate_no.')'),
                $all_data->vehicle_vin,
                ucwords(str_replace(['{','}','"'], ['','',''], $all_data->all_service_names)),
                ucwords(str_replace(['{','}','"'], ['','',''], $all_data->all_inventory_product_names)),
                number_format($all_data->order_amount, 2),
                (!empty($all_data->order_start_time)) ? date('d-m-Y H:i', strtotime($all_data->order_start_time)) : '-',
                (!empty($all_data->order_end_time)) ? date('d-m-Y H:i', strtotime($all_data->order_end_time)) : '-',
                $all_data->technician_name,
                $all_data->finance_name,
                '<span class="badge bg-'.$this->getStatusBadge($all_data->order_status).'">' . 
                ucwords($all_data->order_status) . '</span>'
            ];
        }

        return $this->home($column, $row, $title, $exports, $date_picker, $form_name, 0);
    }

    private function convertDate($date)
    {
        if (empty($date)) {
            return null;
        }

        // If date is already in YYYY-MM-DD format, return as is
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return $date;
        }

        // If date is in MM/DD/YYYY format, convert to YYYY-MM-DD
        if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $date)) {
            $parts = explode('/', $date);
            return $parts[2] . '-' . $parts[0] . '-' . $parts[1];
        }

        return $date;
    }

    private function getStatusBadge($status)
    {
        $status = strtolower($status ?? '');
        switch ($status) {
            case 'completed': return 'success';
            case 'pending': return 'warning';
            case 'cancelled': return 'danger';
            case 'in progress': return 'info';
            case 'active': return 'primary';
            case 'on_payment': return 'info';
            default: return 'secondary';
        }
    }

    public function expiration_reminder()
    {
        $title        = "Expiration Reminder";
        $column       = ['No','Customer', 'Phone', 'Next Service / Oil Change', 'Driving Licence Expired', 'Third Party ','Insurance', 'Bolo'];
        $export       = ["'copy'", "'csv'", "'excel'", "'print'", "'pdf'"];
        $exports      = $this->export_type($export);
        $form_name    = 'report/expiration_reminder';
        $date_picker  = 1;

        $db = \Config\Database::connect();
        
        $sql = "WITH vehicle_info AS (
                SELECT * FROM vehicles v
                LEFT JOIN customer_vehicle_assignments cva ON 
                    cva.customer_car_assignment_vehicle_id = v.vehicle_id
                ) 
            SELECT *, (SELECT setting_vehicle_brand_name FROM setting_vehicle_brands WHERE setting_vehicle_brand_id = vehicle_brand_id) as brand,
                (SELECT order_repair_date FROM orders WHERE order_vehicle_assignment_id = customer_car_assignment_vehicle_id ORDER BY order_id DESC LIMIT 1) as last_order_date 
            FROM vehicle_info vi
            LEFT JOIN customers c ON 
                c.customer_id = vi.customer_car_assignment_customer_id
            ORDER BY last_order_date ASC, c.customer_driving_expired_date ASC, vehicle_third_party_expred_date ASC, vehicle_bolo_expired_date ASC, vehicle_insurance_expred_date ASC";

        $view_all_data = $db->query($sql)->getResult();

        $count = 0;
        $row = [];
        $today_date = new \DateTime(date('Y-m-d'));
        
        foreach ($view_all_data as $key => $all_data) {
            // Customer driving expired date
            $customer_driving_expired_date = new \DateTime(date('Y-m-d', strtotime($all_data->customer_driving_expired_date)));
            $customer_driving_expired_date_remaining = $today_date->diff($customer_driving_expired_date)->format("%r%a"); 
            $customer_driving_expired_date_remaining_date = $customer_driving_expired_date->diff($today_date);

            // Vehicle third party expired date
            $vehicle_third_party_expred_date = new \DateTime(date('Y-m-d', strtotime($all_data->vehicle_third_party_expred_date)));
            $vehicle_third_party_expred_date_remaining = $today_date->diff($vehicle_third_party_expred_date)->format("%r%a"); 
            $vehicle_third_party_expred_date_remaining_date = $vehicle_third_party_expred_date->diff($today_date);

            // Vehicle insurance expired date
            $vehicle_insurance_expred_date = new \DateTime(date('Y-m-d', strtotime($all_data->vehicle_insurance_expred_date)));
            $vehicle_insurance_expred_date_remaining = $today_date->diff($vehicle_insurance_expred_date)->format("%r%a"); 
            $vehicle_insurance_expred_date_remaining_date = $vehicle_insurance_expred_date->diff($today_date); 
            
            // Vehicle bolo expired date
            $vehicle_bolo_expired_date = new \DateTime(date('Y-m-d', strtotime($all_data->vehicle_bolo_expired_date)));
            $vehicle_bolo_expired_date_remaining = $today_date->diff($vehicle_bolo_expired_date)->format("%r%a"); 
            $vehicle_bolo_expired_date_remaining_date = $vehicle_bolo_expired_date->diff($today_date);
            
            // Oil change
            $next_order_date = date('d-m-Y', strtotime('+6 months', strtotime($all_data->last_order_date)));
            $last_order_date = new \DateTime($next_order_date);
            $last_order_date_remaining = $today_date->diff($last_order_date)->format("%r%a"); 
            $last_order_date_remaining_date = $last_order_date->diff($today_date);

            $row[$key] = [
                ++$count,
                ucwords($all_data->customer_first_name.' '.$all_data->customer_middle_name) .'<br>'.ucwords($all_data->brand.' ('.$all_data->vehicle_plate_no.')'),
                (!empty($all_data->customer_phone)) ? '0'.$this->_sanitize_phone($all_data->customer_phone) : '-',
                (!empty($all_data->last_order_date)) ? $next_order_date.'&nbsp;&nbsp;'.$this->_reminder_status($last_order_date_remaining).'<br>'.((!empty($last_order_date_remaining_date->y)) ? $last_order_date_remaining_date->y . ' Years, ' : '') . $last_order_date_remaining_date->m.' Months, '.$last_order_date_remaining_date->d.' Days' : '-',
                (!empty($all_data->customer_driving_expired_date)) ? date('d-m-Y', strtotime($all_data->customer_driving_expired_date)).'&nbsp;&nbsp;'.$this->_reminder_status($customer_driving_expired_date_remaining).'<br>'.((!empty($customer_driving_expired_date_remaining_date->y)) ? $customer_driving_expired_date_remaining_date->y . ' Years, ' : '') . $customer_driving_expired_date_remaining_date->m.' Months, '.$customer_driving_expired_date_remaining_date->d.' Days' : '-',
                (!empty($all_data->vehicle_third_party_expred_date)) ? date('d-m-Y', strtotime($all_data->vehicle_third_party_expred_date)).'&nbsp;&nbsp;'.$this->_reminder_status($vehicle_third_party_expred_date_remaining).'<br>'.((!empty($vehicle_third_party_expred_date_remaining_date->y)) ? $vehicle_third_party_expred_date_remaining_date->y . ' Years, ' : '') . $vehicle_third_party_expred_date_remaining_date->m.' Months, '.$vehicle_third_party_expred_date_remaining_date->d.' Days' : '-',
                (!empty($all_data->vehicle_insurance_expred_date)) ? date('d-m-Y', strtotime($all_data->vehicle_insurance_expred_date)).'&nbsp;&nbsp;'.$this->_reminder_status($vehicle_insurance_expred_date_remaining).'<br>'.((!empty($vehicle_insurance_expred_date_remaining_date->y)) ? $vehicle_insurance_expred_date_remaining_date->y . ' Years, ' : '') . $vehicle_insurance_expred_date_remaining_date->m.' Months, '.$vehicle_insurance_expred_date_remaining_date->d.' Days' : '-',
                (!empty($all_data->vehicle_bolo_expired_date)) ? date('d-m-Y', strtotime($all_data->vehicle_bolo_expired_date)).'&nbsp;&nbsp;'.$this->_reminder_status($vehicle_bolo_expired_date_remaining).'<br>'.((!empty($vehicle_bolo_expired_date_remaining_date->y)) ? $vehicle_bolo_expired_date_remaining_date->y . ' Years, ' : '') . $vehicle_bolo_expired_date_remaining_date->m.' Months, '.$vehicle_bolo_expired_date_remaining_date->d.' Days' : '-',
            ];
        }

        return $this->home($column, $row, $title, $exports, $date_picker, $form_name, 0);
    }

    private function _reminder_status($date) 
    {
        if($date <= 10) {
            $status = '<b class="text-danger">Danger</b>';
        } else if($date <= 30) {
            $status = '<b class="text-warning">Warning</b>'; 
        } else {
            $status = '<b class="text-success">Good</b>';  
        }
        return $status;
    }

    // Add other methods (report_one, donation, volunteer, donation_screenshoots, service) 
    // following the same pattern...

    private function _sanitize_phone($phone)
    {
        return preg_replace(['/\D/', '/^(251)|^(0)|/'], '', $phone);
    }
}