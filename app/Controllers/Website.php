<?php
defined('BASEPATH') or exit('No direct script access allowed');
    class Website extends MY_Controller
    {
        public function __construct()
        {
            parent::__construct($auth = true);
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
            $this->load->view('website/index');
        }

        public function manage()
        {
            $this->load->view('admin/setting/website');
        }
        
    }

?>