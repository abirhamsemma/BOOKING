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
            $this->load->model(['admin/agents_model', 'admin/agent_transactions_model']);
            $data['total_agents'] = $this->agents_model->count_rows();
            $data['total_clients'] = $this->agent_transactions_model->count_rows();
            // will be changed
            $data['total_revenue'] = $this->agent_transactions_model->get_revenue();
            $this->load->view('admin/exam/index', $data);
        }

        
    }

?>