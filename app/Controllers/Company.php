<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\admin\User_model;

class Company extends BaseController
{
    protected $userModel;
    protected $validation;

    public function __construct()
    {
        $this->userModel = new User_model();
        $this->validation = \Config\Services::validation();
    }

    public function dashboard()
    {
        $data = [];
        // if login button is clicked
        return view('company/dashboard/index', $data);
        
    }

    public function send_test_email()
    {
        $email = \Config\Services::email();

        $email->setTo('abelmulugeta2006@gmail.com');
        $email->setSubject(subject: '🎉 Welcome to DallolTech!');
        $email->setMessage('<h2 style="color:#2c3e50;">Hello 👋</h2><p>This is a test HTML email from Dallol Tech.</p>');


        if ($email->send()) {

            echo "Email sent";

        } else {

            echo "Email not sent";

        }

    }

}
