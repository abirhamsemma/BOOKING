<?php
defined('BASEPATH') or exit('No direct script access allowed');
    class Exam extends MY_Controller
    {
        public function __construct()
        {
            parent::__construct();
            $this->load->database();
            $this->load->helper('array');
            $this->load->library('form_validation', 'session');
        }


        public function index()
        {
            $this->load->view('front/exam/index');
        }

        public function take()
        {
            $this->load->model('admin/question_model');
            // Fetch the current question
            $data['questions'] = $this->question_model->fields('question_id, question, question_choose_one, question_choose_two, 
            question_choose_three, question_choose_four, question_choose_five, question_image')->
            where(['question_status' => 'active'])->get();
            // print_r($data);die;
            $this->load->view('front/exam/take', $data);
        }
        
        public function questions()
        {
            $this->load->model('admin/question_model');
            // Update exam answer
            // Exam id get exam
                // question id get the next question that will be fetched
                // fetch it from exam questions
                // count exam index
                
            $question_id = (!empty($this->input->post('question_id'))) ? $this->input->post('question_id') : 5;
            $exam_id = (!empty($this->input->post('question_id'))) ? $this->input->post('exam_id') : 5;
            $questions  =   $this->question_model->fields('question_id, question, question_choose_one, question_choose_two, 
                             question_choose_three, question_choose_four, question_choose_five, question_image')->
                             where(['question_status' => 'active', 'question_id' => $question_id])->get();
            echo json_encode($questions);
        }
        
        public function result()
        {
            $this->load->view('front/exam/result');
        }

        
    }

?>