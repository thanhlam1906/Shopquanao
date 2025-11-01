<?php

namespace App\Controllers;

use App\Models\RegisterModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class RegisterController extends ResourceController
{
    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        return view('RegisterView');
    }

    
    /**
     * Add or update a model resource, from "posted" properties.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function update($id = null)
    {
        $email = $this->request->getPost('email');
        $sdt = $this->request->getPost('sdt');
        $password = $this->request->getPost('mat_khau');
        $UserRegister = new RegisterModel();
        $user = $UserRegister->where('email', $email)->orWhere('so_dien_thoai', $sdt)->first();
        
        if($email == "" || $sdt == "" || $password == ""){
            echo "<script>alert('Bạn cần nhập đầy đủ thông tin cá nhân!');
            window.history.back();</script>";
        }elseif($user){
            echo "<script>alert('Email hoặc số điện thoại đã được đăng ký!');
            window.history.back();</script>";
        }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            echo "<script>alert('Email không đúng định dạng! Vui lòng nhập lại!');window.history.back();</script>";
        }elseif(!(strlen($sdt) == 10 || strlen($sdt) == 11) || !is_numeric($sdt)){
            echo "<script>alert('Số điện thoại không đúng định dạng! Vui lòng nhập lại!');window.history.back();</script>";
        }elseif(strlen($password) < 6 || strlen($password) > 16){
            echo "<script>alert('Mật khẩu phải có từ 6->16 ký tự!');window.history.back();</script>";
        }
        else{
            date_default_timezone_set('Asia/Ho_Chi_Minh');
            $tai_khoan = [
                'email' => $email,
                'so_dien_thoai' => $sdt,
                'mat_khau' => $password,
                'loai_tai_khoan' => 0,
            ];

            if ($UserRegister->insert($tai_khoan)) {
                echo "<script>alert('Đăng ký thành công!');
                window.location.href = '/dang_nhap';</script>";
            } else {
                echo "<script>alert('Đăng ký thất bại!');
                window.history.back();</script>";
            }
        }
    }
}
