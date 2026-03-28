<?php
defined('BASEPATH') or exit('No direct script access allowed');
    class Exam_setting extends MY_Controller
    {
        public function __construct()
        {
            parent::__construct();
            $this->load->database();
            $this->load->helper('array');
            $this->load->library('form_validation', 'session');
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
            $this->load->view('admin/setting/exam_setting');
        }

        
    }

?>