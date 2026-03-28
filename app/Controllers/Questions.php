<?php
defined('BASEPATH') or exit('No direct script access allowed');
    class Questions extends MY_Controller
    {
        public function __construct()
        {
            parent::__construct();
            $this->load->database();
            $this->load->helper('array');
            $this->load->library('form_validation', 'session');
            $this->load->model([
                'admin/course_model', 
                'admin/question_model', 
                'admin/language_model' 
            ]);
            // $this->
        }

        public $stored_csv_question = [];


        public function csv_import()
        {
			// $courses = $this->input->post('bulk_question');

            $all_questions    = [];
            // question, choose_one, choose_two, choose_three, choose_four, choose_five, course, language, answer

            $file = $_FILES["bulk_question"]["tmp_name"];

            $this->stored_csv_question = $file;

            $file_open = fopen($file,"r");
            // print_r($this->stored_csv_question);die;
            $check_csv_rules = $this->check_csv_rules();
            // print_r($check_csv_rules);die;

            while(($csv = fgetcsv($file_open, 1000, ",")) !== false)
            {
				$question = [
                    "question" => $csv[0],
					"choose_one" => $csv[1],
					"choose_two" => $csv[2],
					"choose_three" => $csv[3],
					"choose_four" => $csv[4],
					"choose_five" => $csv[5],
					"course" => $csv[6],
					"language" => $csv[7],
					"answer" => $csv[8]
				];
                // print_r($question);die;
				array_push($all_questions, $question);
                
            }

            // print_r($all_questions);

            array_shift($all_questions);
            foreach($all_questions as $question) {
                $this->question_model->insert([
                    "question" => $question['question'],
                    "question_choose_one" => $question['choose_one'],
                    "question_choose_two" => $question['choose_two'],
                    "question_choose_three" => $question['choose_three'],
                    "question_choose_four" => $question['choose_four'],
                    "question_choose_five" => $question['choose_five'],
                    "question_course_id" => !empty((int) $question['course']) ? (int) $question['course']:  1,
                    "question_language_id" => !empty((int) $question['language']) ? (int) $question['language'] : 2,
                    "question_answer" => !empty((int) $question['answer']) ? $question['answer'] : 1
                ]);
            }


            $this->session->set_flashdata('success', 'Question had been registered successfully.');

			redirect('admin_questions');  // code...
        }

        public function index()
        {
            $this->load->model('admin/question_model');
            if (($this->input->post('new_question') !== null) || ($this->input->post('edit_question') !== null) || 
                ($this->input->post('suspend_question') !== null) || ($this->input->post('reactivate_question') !== null) ||
                ($this->input->post('delete_question') !== null)) {
                if ($this->input->post('new_question') !== null) {
                    $check_questions = $this->question_model->from_form($this->question_model->rules);
                    if (!$check_questions) {
                        $data['error'] = $this->form_validation->error_array();
                        $this->session->set_flashdata('fail', validation_errors());
                    } else {
                        $courses = implode(',',$this->input->post('question_courses'));
                        // image upload
                        $images=basename($_FILES['new_image']['name']);
                        if ($images) {
                            $images=str_replace(' ', '|', $images);
                            $type = explode(".", $images);
                            $type = $type[count($type)-1];
                            $image="uploads/questions/".uniqid(rand()).".".$type;
                            move_uploaded_file($_FILES['new_image']['tmp_name'], $image);
                            $question_image = base_url($image);

                            $check_questions->insert(array(
                                'question_image' => $question_image,
                            ));
                        } else {
                            $check_questions->insert();
                        }
                        $this->session->set_flashdata('success', 'New question has been created succesfully.');
                    }
                }

                if ($this->input->post('edit_question') !== null) {
                    $check_questions = $this->question_model->from_form($this->question_model->edit_rules);
                    if (!$check_questions) {
                        $data['error'] = $this->form_validation->error_array();
                        $this->session->set_flashdata('fail', $data['error']);
                    } else {
                        $courses = implode(',',$this->input->post('question_courses'));
                        $images=basename($_FILES['new_image']['name']);
                        if ($images) {
                            $images=str_replace(' ','|',$images);
                            $type = explode(".",$images);
                            $type = $type[count($type)-1];
                            $image="uploads/questions/".uniqid(rand()).".".$type;
                            move_uploaded_file($_FILES['new_image']['tmp_name'],$image);
                            $question_image = base_url($image);
                            $check_questions->where(['question_id' => $this->input->post('question_id')])->update([
                                'question_image' => $question_image,
                            ]);
                        } else {
                            $check_questions->where(['question_id' => $this->input->post('question_id')])->update();
                        }
                        $this->session->set_flashdata('success', 'questions had been updated.');
                    }
                }

                if ($this->input->post('suspend_question') !== null) {
                    $this->question_model->where(['question_id' => $this->input->post('question_id')])->update([
                        'question_status' => 'inactive',
                    ]);
                    $this->session->set_flashdata('success', 'questions had been inactive.');
                }

                if ($this->input->post('delete_question') !== null) {
                    // check if there is any data associated with it before deleting it, exam, material or etc
                    //  SOFT DELETE, TRASH, COMPLETELY DELETE - Move it to trash


                    $this->question_model->where(['question_id' => $this->input->post('question_id')])->delete();

                    $this->session->set_flashdata('success', 'questions had been Deleted.');
                }

                if ($this->input->post('reactivate_question') !== null) {
                    $this->question_model->where(['question_id' => $this->input->post('question_id')])->update([
                        'question_status' => 'active',
                    ]);
                    $this->session->set_flashdata('success', 'questions had been reactivated.');
                }

                redirect('admin_questions');
            }

            $data['courses'] = $this->course_model->fields('course_id, course_name')->where(['course_status' => 'active'])->order_by('course_id', 'asc')->get_all();
            $course_id = [];
            $course_name = [];
            foreach ($data['courses'] as $key => $courses) {
                $course_ids[$key] = $courses->course_id; 
                $course_names[$key] = $courses->course_name; 
            }
            $all_course_name = implode(',',$course_names);
            $all_course_id = implode(',',$course_ids);

            $data['languages'] = $this->language_model->where(['language_status' => 'active'])->order_by('language_id', 'asc')->get_all();
            $language_id = [];
            $language_name = [];
            foreach ($data['languages'] as $key => $language) {
                $language_ids[$key] = $language->language_id; 
                $language_names[$key] = $language->language_name; 
            }
            $all_language_name = implode(',',$language_names);
            $all_language_id = implode(',',$language_ids);

            $data['questions']  =    [];
            $questions  =    $this->question_model->order_by('question_id', 'desc')->with_course()->with_language()->get_all();
            
                if(!empty($questions)) { foreach ($questions as $key => $questions) {
                    if($questions->question_answer == 1) {
                        $answer_name = $questions->question_choose_one;
                    } else if($questions->question_answer == 2){
                        $answer_name = $questions->question_choose_two;
                    } else if($questions->question_answer == 3){
                        $answer_name = $questions->question_choose_three;
                    } else if($questions->question_answer == 4){
                        $answer_name = $questions->question_choose_four;
                    } else if($questions->question_answer == 5){
                        $answer_name = $questions->question_choose_five;
                    }
                    $all_question = [
                        'question_id' => $questions->question_id,
                        'question' => $questions->question,
                        'question_choose_one' => $questions->question_choose_one,
                        'question_choose_two' => $questions->question_choose_two,
                        'question_choose_three' => $questions->question_choose_three,
                        'question_choose_four' => $questions->question_choose_four,
                        'question_choose_five' => $questions->question_choose_five,
                        'question_status' => $questions->question_status,
                        'question_course_id' => $questions->question_course_id,
                        'question_language_id' => $questions->question_language_id,
                        'question_answer' => $questions->question_answer,
                        'question_answer_name' => $answer_name,
                        'question_image' => $questions->question_image,
                        'course_name' => $questions->course->course_name,
                        'language_name' => $questions->language->language_name,
                        'question_date_time' => date('d-m-Y H:i', strtotime($questions->question_date_time)),
                        'all_course_name' => $all_course_name,
                        'all_course_id' => $all_course_id,
                        'all_language_name' => $all_language_name,
                        'all_language_id' => $all_language_id,
                        'base_url_image' => base_url().'assets/admin/bundles/img/add_image.png'
                    ];
                    array_push($data['questions'], $all_question);
                } 
            }
            $this->load->view('admin/question/index', $data);
        }


        /**
         * Callback function of course
         * callback check if course already have agent level on registration
         *
         * @param [string] $value
         * @return bool 
         */
        public function check_question($value) {
            $exists = $this->question_model->where('question', $value)->count_rows();
            if ($exists) {
                $this->form_validation->set_message('check_question', 'Question already exists, please change and try again!');
                return false;
            }
            return true;
        }

            /**
         * Callback function of course
         * callback check if course already have agent level on edit
         *
         * @param [string] $value
         * @return bool 
         */
        public function edit_question($str)
        {
            $id    = $this->input->post('question_id');
            $question = $this->input->post('question');
            if (!empty($question)) {
                $check_question = $this->question_model->where(array(
                    'question' => $question,
                    'question_id!=' => $id
                ))->count_rows();

                if ($check_question) {
                    $this->form_validation->set_message('edit_question', ' {field} already existed');
                    return false;
                } else {
                    return true;
                }
            }
        }

        public function check_csv_rules()
        {   
            $csv_file = $this->stored_csv_question;

            $file_open = fopen($csv_file,"r");

            $question_format = [];

            $sample_question = [
                "question" => '',
                "choose_one" => '',
                "choose_two" => '',
                "choose_three" => '',
                "choose_four" => '',
                "choose_five" => '',
                "course" => '',
                "language" => '',
                "answer" => ''
            ];

            while(($csv = fgetcsv($file_open, 1000, ",")) !== false)
            {
				$from_csv = [
                    $csv[0] => $csv[0],
					$csv[1] => $csv[1],
					$csv[2] => $csv[2],
					$csv[3] => $csv[3],
					$csv[4] => $csv[4],
					$csv[5] => $csv[5],
					$csv[6] => $csv[6],
					$csv[7] => $csv[7],
					$csv[8] => $csv[8]
				];
                
				array_push($question_format, $from_csv);
                
            }
            
            $check = $this->keys_are_equal($sample_question, $question_format[0]);
            // print_r($check);die;
            if($check == '1') {
                // check the order
                $check_position = (array_keys($question_format[0]) == array_keys($sample_question));
                if($check_position) {
                    return true;
                } else { 
                    $this->session->set_flashdata('fail', 'CSV Question import is not succecsful. The required data is fulfilled but please rearrange the fields position.');
                    redirect('admin_questions');
                }
            } else {
                $this->session->set_flashdata('fail', 'CSV Question import is not succecsful. Please fulfill the requirment and required field first.');
                redirect('admin_questions');
            }

        }

        private function keys_are_equal($array1, $array2) {
            return !array_diff_key($array1, $array2) && !array_diff_key($array2, $array1);
        }

        
    }

?>