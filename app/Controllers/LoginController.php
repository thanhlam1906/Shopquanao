<?php

namespace App\Controllers;

use App\Models\LoginModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class LoginController extends ResourceController
{
    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        return view('LoginView');
    }

    public function checkLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if (empty($username) || empty($password)) {
            echo "<script>
                    alert('Vui lòng nhập đầy đủ thông tin tài khoản!');
                    window.location.href = '/dang_nhap';
                  </script>";
            return;
        }

        $userLogin = new LoginModel();
        $user = $userLogin->where('email', $username)->orWhere('so_dien_thoai', $username)->first();
        
        if($user){
            if($password === $user->mat_khau){
                session()->set('username', $username);
                if ($user->username === "admin@gmail.com" || $user->so_dien_thoai === "123456789") {
                    echo "<script>alert('Đăng nhập thành công!');window.location.href = '/trang_chu'</script>";
                }else{
                    echo "<script>alert('Đăng nhập thành công!');window.location.href = '/trang_chu'</script>";
                }
            }
            else{
                echo "<script>alert('Sai pass!');window.history.back();</script>";
            }
        }
        else{
            echo "<script>alert('Sai pass!');window.history.back();;</script>";
        }
        
    }
}
