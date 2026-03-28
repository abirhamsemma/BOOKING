<?php
defined('BASEPATH') or exit('No direct script access allowed');
    class Library extends MY_Controller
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
            $this->load->model('admin/course_material_model');
            $data['course_materials'] =  $this->course_material_model->get_all();
            // print_r($data['course_materials']);die;
            $this->load->view('front/library/index', $data);
        }

        
    }

?>