<?php
namespace App\Controllers;

class TestController extends BaseController
{
    public function testLayout()
    {
        $data = [
            'title' => 'Layout Test Page'
        ];
return view('admin/test_layout', $data);    }
}