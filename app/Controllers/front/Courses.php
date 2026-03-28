<?php
defined('BASEPATH') or exit('No direct script access allowed');
    class Courses extends MY_Controller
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
            $this->load->view('front/courses/index');
        }

        
    }

?>