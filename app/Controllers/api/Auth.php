<?php
defined('BASEPATH') || exit('No direct script access allowed');

require_once APPPATH . 'core/MY_API.php';

/**
 * Authentication Controller
 * Authenticate API users.
 *
 * @category   Controller
 * @package    CodeIgniter
 * @subpackage Controller
 */
class Auth extends MY_API
{

    /**
     * Constructor for Auth Controller
     *
     * @access public
     * @return void
     */
    public function __construct()
    {
        // Construct parent class and pass FALSE to
        // tell parent class not to authenticate use.
        //
        // CAUTION: Passing FALSE will force parent class to skip token verification
        //
        parent::__construct(false);

        // Load model
        $this->load->model('admin/student_model');

        $this->load->library('restclient');

    }

    /**
     * Verify agent credential and responed
     * with a JWT(JSON WEB TOKEN)
     *
     * @access public
     * @link https://jwt.io/
     *
     * @return void
     */
    public function index()
    {
        // Initialize response data
        $data = [
            'request' => 'success',
            'response' => 'false',
            'message' => 'Incorrect phone',
        ];

        $phone    = $this->input->post('phone');
        $phone = '0'.preg_replace(['/\D/', '/^(251)|^(0)|/'], '', $phone);
        // print_r($phone);die;
        // $password = $this->input->post('password');
        if ($phone) {
            $student = $this->student_model->fields("student_id as id,
                                student_first_name as name,
                                student_password as password,
                                student_status as status,
                                student_training_end_date as registered_date
                        ")->where([
                            'student_phone_number' => $phone
                        ])->get();

            // Check if student info is not empty and
            // verify password
            if (!empty($student)) {

                // Check user account
                $this->_check_user($student->status, $student->name, $student->registered_date);
                $sms_response = $this->sendSMS($phone);
                $sms_response = json_decode($sms_response);
                
                $date = new DateTime();
                // Token payload
                $token['iat'] = $date->getTimestamp();
                $token['id']  = $student->id; // User ID
                
                // Response body
                $output['token']     = parent::_generate_token($token);
                $output['issued_at'] = $token['iat'];
                $output['sms_status'] = $sms_response->status;
                $output['sms_response'] = $sms_response->message;
                $output['request'] = 'success';
                $output['response'] = 'true';
                // print_r($token['id']);die;

                $token = $output['token'];
                $this->student_model->where([
                    'student_id' => $student->id
                ])->update([
                    'student_token' => $token
                ]);

                $this->response($output, MY_API::HTTP_OK); // OK (200) - being the response
            }
        }

        // Set response
        $this->response($data, MY_API::HTTP_UNAUTHORIZED); // UNAUTHORIZED (401) - being the response
    }

    public function otp_check()
    {
        $otp     = $this->input->post('otp');
        $token   = $this->input->post('token');
        $user_data = [];
        if(empty($otp || $token)) {
            $this->response([
            [
                'request' => 'success',
                'response' => 'false',
                'message' => 'otp or token missing',
                'data' => $user_data
            ]
        ], MY_API::HTTP_FORBIDDEN);
        }
        
        $check_info = $this->student_model->where([
                                'student_otp' => $otp,
                                'student_token' => $token,
                                'student_status' => 'active'
                            ])->with_category()->with_finance()->get();
        if (!empty($check_info)) {
            $finance_first_date = ($check_info->finance->finance_first_status == 'active') ? $check_info->finance->finance_first_sleep : '';
            if($finance_first_date) {
                $finance_first_date = explode('*', $finance_first_date);
                $finance_first_date = date('d-m-Y H:i', strtotime($finance_first_date[1]));
            }

            $finance_second_date = ($check_info->finance->finance_second_status == 'active') ? $check_info->finance->finance_second_sleep : '';
            if($finance_second_date) {
                $finance_second_date = explode('*', $finance_second_date);
                $finance_second_date = date('d-m-Y H:i', strtotime($finance_second_date[1]));
            }
            $user_data = [
                'name' => ucwords($check_info->student_first_name.' '.$check_info->student_middle_name),
                'phone' => $check_info->student_phone_number,
                'id_number' => $check_info->student_unique_number,
                'category' => $check_info->category->category_name,
                'birth_date' => date('d-m-Y', strtotime($check_info->student_date_of_birth)),
                'blood_type' => $check_info->student_blood_type,
                'registered_start_date' => date('d-m-Y H:i', strtotime($check_info->student_registered_date)),
                'location' => $check_info->student_blood_type,
                'photo' => 'https://wedeni.dalloltech.com/assets/website/images/logo.png',
                // 'photo' => $check_info->student_photo,
                'first_finance' => [
                    'first_payment_status' => ($check_info->finance->finance_first_status == 'active') ? 'Paid' : 'Unpaid',
                    'first_payment_amount' => ($check_info->finance->finance_first_status == 'active') ? $check_info->finance->finance_first_amount : '',
                    'first_payment_date' => ($check_info->finance->finance_first_status == 'active') ? $finance_first_date : '',
                ],
                'second_finance' => [
                    'second_payment_status' => ($check_info->finance->finance_second_status == 'active') ? 'Paid' : 'Unpaid',
                    'second_payment_amount' => ($check_info->finance->finance_second_status == 'active') ? $check_info->finance->finance_second_amount : '',
                    'second_payment_date' => ($check_info->finance->finance_second_status == 'active') ? $finance_second_date : '',
                ],
            ];
        } else {
            $this->response([
                [
                    'request' => 'success',
                    'response' => 'false',
                    'data' => []
                ]
            ], MY_API::HTTP_FORBIDDEN);
        }
        $this->response([
            [
                'request' => 'success',
                'response' => 'true',
                'data' => $user_data
            ]
        ], MY_API::HTTP_OK);
        

    }

    private function sendSMS($to, $template_id = 'otp')
    {
        // $message = generateNumericOTP(6);
        $message = "";
        $generator = "1357902468";
        for ($i = 1; $i <= 6; $i++) {
            $message .= substr($generator, (rand()%(strlen($generator))), 1);
        }

        if($template_id = 'otp') {
            $this->load->model('admin/student_model');
            $phone = '0'.preg_replace(['/\D/', '/^(251)|^(0)|/'], '', $to);
            $check_phone = $this->student_model->where([
                'student_phone_number' => $phone
            ])->get();
            if($check_phone) {
                $this->student_model->where([
                    'student_phone_number' => $phone
                ])->update([
                    'student_otp' => $message 
                ]);
                $response = [
                    'message'   => 'Welcome '.$check_phone->student_first_name,
                    'response'  => '1'
                ];
            } else {
                $response = [
                    'message'   => 'student not found',
                    'response'  => '0'
                ];
                return $response;
            }
        }

        $postData = array('to' => $to, 'message' => $message,  'template_id' =>$template_id,  'token' => TOKEN);
        // $phone = sanitize_phone($to);
        
        $url = SERVER . "/send";    
        $content = json_encode($postData);
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_HEADER, false);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER,
                array("Content-type: application/json"));
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $content);
        $json_response = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        
        return $json_response; 
    }
    /**
     * Check the account of the user
     *
     * @access private
     * @param  string $status user status
     * @param  string $end_date user end date
     * @return void
     */
    private function _check_user($status, $name, $end_date)
    {
        $end_date = date('d F Y');

        // Initialize error message
        $error_message = '';
        if ($status == 'pending') {
            $error_message = "Dear $name, Your account is $status. Contact the Booking.";
            $status_code = "pending";
        } else if($status == 'completed') {
            $end_date = date('d F Y');
            $error_message = "Dear $name, your are graduated at {$end_date}.";
            $status_code = "completed";
        }

        // Check if there's an error on the user account
        if ($error_message) {
            // Set response
            $this->response([
                'message' => $error_message,
                'code' => $status_code,
            ], MY_API::HTTP_FORBIDDEN); // FORBIDDEN (403) - being the response
        }
    }
}

