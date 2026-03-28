<?php
defined('BASEPATH') or exit('No direct script access allowed');
    class Resource extends CI_Controller
    {
        public function __construct()
        {
            parent::__construct();
            $this->load->database();
            $this->load->helper('array');
            $this->load->library('form_validation', 'session');
            $this->load->model(['admin/material_model', 'admin/student_model', 'admin/question_model']);

        }

        /**
         * function index
         * view the overall process of the transaction through agent
         * and client
         * 
         *
         * @return view with the above requests
         */
        public function index()
        {
            $data = [
                'request'       => true,
                'status_code'   => 401,
                'message'       => 'Unauthorized request',
            ];
            $course_material = [];
            // $token = $this->input->post('token');
            $token = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpYXQiOjE2Nzg1MzgwNTAsImlkIjoiMiJ9.xghbmdlLbzkUZHhNrXXmL4JDp3p53I0spvcu2ca3a8U';
            // $token = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpYXQiOjE2ODYwNTY3MTMsImlkIjoiNCJ9.tb8jhSEWQF5joZPgUF6ozbeFV2yO26nq672hQTubmPk';
            // print_r($token);die;
            if (!empty($token)) {
                $check_token = $this->_check_token($token);
                // print_r($check_token);die;
                
                if(!empty($check_token)) {
                    $student_courses = explode(',', $check_token['courses']);
                    $student_language = explode(',', $check_token['language']);
                    // print_r($student_language);die;
                    $material_data = $this->material_model->
                        where([
                            // 'material_course_id' => $check_token['category'],
                            // 'material_languages' => $check_token['language'],
                            'material_status' => 'active',
                        ])->
                        get_all();
                    

                    // print_r($material_data);die;
                    if(!empty($material_data)) {
                        foreach($material_data as $data) {
                            $user_resource = explode(',',$data->material_languages);
                            // print_r($user_resource);die;
                            // if (in_array($data->material_course_id, $student_courses)) {
                            if ((in_array($data->material_course_id, $student_courses) && (in_array($check_token['language'], $student_language)))) {
                                $materials = [
                                    'material_title' => $data->material_title,
                                    'material_description' => $data->material_description,
                                    'material' => $data->material,
                                    'material_type' => $data->material_type,
                                ];
                                array_push($course_material, $materials);
                            } 
                        }
                    } else {
                        $data = [
                            'request'       => true,
                            'status_code'   => 200,
                            'message'       => 'Empty Resource',
                        ];
                    }

                }
            }
            $responce = ($course_material) ? $course_material : $data; 
            echo json_encode($responce);
        }

        public function questions()
        {
            $data = [
                'request'       => true,
                'status_code'   => 401,
                'message'       => 'Unauthorized request',
            ];
            $questions = [];
            $token = $this->input->post('token');
            // $token = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpYXQiOjE2ODY1NzAxODUsImlkIjoiMiJ9.9I8S-PuZ9Syqo9bQSAGssL0ZzGUeTvGD-efQWkd1d48';
            // $token = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpYXQiOjE2ODYwNTY3MTMsImlkIjoiNCJ9.tb8jhSEWQF5joZPgUF6ozbeFV2yO26nq672hQTubmPk';
            // print_r($token);die;
            if (!empty($token)) {
                $check_token = $this->_check_token($token);
                // print_r($check_token);die;
                
                if(!empty($check_token)) {
                    $student_courses = explode(',', $check_token['courses']);
                    $student_language = explode(',', $check_token['language']);
                    // print_r($check_token);die;
                    $question_date = $this->question_model->
                        fields([
                            'question', 'question_choose_one', 'question_choose_two', 'question_choose_three', 'question_choose_four', 
                            'question_choose_five', 'question_answer', 'question_image'
                        ])->
                        where([
                            'question_status' => 'active',
                            'question_language_id' => $check_token['language'],
                        ])->
                        get_all();
                    $quesions_all = [];
                    foreach($question_date as $questions) {
                        $option = [$questions->question_choose_one, $questions->question_choose_two,
                        $questions->question_choose_three, $questions->question_choose_four,
                        $questions->question_choose_five]; 
                        $option = array_filter($option);
                        $question = [
                            'question' => $questions->question,
                            'options'  => $option,
                            'answer_index' => (int)$questions->question_answer
                        ];
                        array_push($quesions_all, $question);
                    }    
                    // print_r($quesions_all);die;
                    if(!empty($question_date)) {
                        // $question = array_chunk($question_date, 10);
                        // $questions = [
                        //     'questions' => array_chunk($question_date, 10)
                        // ];
                        $questions = [
                            'questions' => $quesions_all
                        ];

                    } else {
                        $data = [
                            'request'       => true,
                            'status_code'   => 200,
                            'message'       => 'Empty Resource',
                        ];
                    }

                }
            }
            $responce = ($questions) ? $questions : $data; 
            echo json_encode($responce);
        }

        private function _check_token($token)
        {
            // language
            // category

            $check_student = $this->student_model->
                fields([
                    'student_licence_category as student_category',
                    'student_training_language as student_language',
                ])->
                where([
                    'student_token' => $token,
                    'student_status' => 'active'
            ])->with_category('fields:category_courses')->get();

            // print_r($check_student);die;

            if($check_student) {
                return [
                    'category' => $check_student->student_category,
                    'language' => $check_student->student_language,
                    'courses' => (!empty($check_student->category->category_courses)) ? $check_student->category->category_courses: '',
                ];
            } else {
                return false;
            }
        }

        public function check_token_expiry($token)
        {
            // language
            // category
            $data = [];
            $check_student = $this->student_model->
                fields([
                    'student_licence_category as category',
                    'student_training_language as language',
                ])->
                where([
                    'student_token' => $token,
                    'student_status' => 'active'
            ])->get();
            if($check_student) {
                $data = [
                    'request'       => true,
                    'status_code'   => 200,
                    'message'       => 'Token not Expired',
                ];
            } else {
                $data = [
                    'request'       => true,
                    'status_code'   => 401,
                    'message'       => 'Unautorized Request or Token Expired',
                ];
            }
            echo json_encode($data);
        }

        
    }

?>