<?php
namespace App\Controllers;

use App\Controllers\BaseController;

class Api extends BaseController
{
    public function hello()
    {
        // Cho phép React gọi test nhanh (tạm)
        header('Access-Control-Allow-Origin: *');
        $data = ["message" => "Xin chào CodeIgniter!"];
        return $this->response->setJSON($data);
    }
}