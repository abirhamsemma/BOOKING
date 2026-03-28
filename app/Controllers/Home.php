<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\admin\User_model;

class Home extends BaseController
{
    protected $userModel;
    protected $validation;

    public function __construct()
    {
        $this->userModel = new User_model();
        $this->validation = \Config\Services::validation();
    }

    public function index()
    {
        $data = [];
        // if login button is clicked
        return view('website/home/index', $data);
        
    }

}
