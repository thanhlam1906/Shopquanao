<?php

namespace App\Controllers;

use App\Models\LoginModel;
use App\Models\RegisterModel;
use App\Models\BuyModel;
use App\Models\OrderModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class UserController extends BaseController
{
    protected $session;
    public function __construct()
    {
        $this->session = \Config\Services::session();
    }

    public function index()
    {
        if (!session()->has('username')) {
            return redirect()->to('/dang_nhap');
        }
        
        $ten_khach_hang = session()->get('username');
        $orderModel = new OrderModel();
        $loginModel = new LoginModel();
        $buyModel = new BuyModel();

        $user = $loginModel->getInfoUser($ten_khach_hang);

        $orders = $orderModel->getOrderAllByUser($ten_khach_hang);
        $orderWaitPays = $orderModel->getOrderAllWaitPay($ten_khach_hang);
        $orderWaitDeliverys = $orderModel->getOrderAllWaitDelivery($ten_khach_hang);
        $orderCompletes = $orderModel->getOrderAllComplete($ten_khach_hang);
        $waitAgrees = $orderModel->getOrderAllWaitAgree($ten_khach_hang);
        $NoAgrees = $orderModel->getOrderAllNoAgree($ten_khach_hang);

        foreach($orders as $order) {
            $order->products = $buyModel->getProductBuyById($order->ma_don_hang);
        }
        
        return view('UserView', [
            'user' => $user,
            'orders' => $orders,
            'orderWaitPays' => $orderWaitPays,
            'orderWaitDeliverys' => $orderWaitDeliverys,
            'orderCompletes' => $orderCompletes,
            'waitAgrees' => $waitAgrees,
            'NoAgrees' => $NoAgrees,
        ]);
    }

    public function delete($id = null)
    {
        $id = $this->request->getGet('id');
        $orderModel = new OrderModel();
        $buyModel = new BuyModel();

        $deleteProduct = $buyModel->deleteProductBuyById($id);
        $deleteOrder = $orderModel->deleteOrderById($id);
        return redirect()->to(base_url('/user'));
    }

    public function  pay($id = null)
    {
        $id = $this->request->getGet('id');
        $orderModel = new OrderModel();

        $trang_thai = "Đã duyệt, đã thanh toán";
        $data = [
            'trang_thai_don_hang' => $trang_thai
        ];

        $updateTrangThai = $orderModel->changeTrangThai($id, $data);
        if ($updateTrangThai) {
            echo "<script>alert('Thanh toán thành công!');window.history.back();</script>";
        } else {
            echo "<script>alert('Có lỗi xảy ra!');window.history.back();</script>";
        }
    }

    public function confirm($id = null) 
    {
        $id = $this->request->getGet('id');
        $orderModel = new OrderModel();

        $trang_thai = "Hoàn thành";
        $data = [
            'trang_thai_don_hang' => $trang_thai
        ];

        $updateTrangThai = $orderModel->changeTrangThai($id, $data);
        if ($updateTrangThai) {
            echo "<script>alert('Đơn hàng được giao thành công!');window.history.back();</script>";
        } else {
            echo "<script>alert('Có lỗi xảy ra!');window.history.back();</script>";
        }
    }

    public function update($id = null){
        $ten_tai_khoan = $this->request->getPost('ten_tai_khoan');
        $email = $this->request->getPost('email');
        $so_dien_thoai = $this->request->getPost('so_dien_thoai');
        $mat_khau = $this->request->getPost('mat_khau');
        $gioi_tinh = $this->request->getPost('gioi_tinh');
        $ngay_sinh = $this->request->getPost('ngay_sinh');
        $tai_khoan = [
            'email' => $email,
            'so_dien_thoai' => $so_dien_thoai,
            'mat_khau' => $mat_khau,
            'ten_tai_khoan' => $ten_tai_khoan,
            'gioi_tinh' => $gioi_tinh,
            'ngay_sinh' => $ngay_sinh,
            'anh' => null
        ];

        $file = $this->request->getFile('fileUpload');
        if($file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/anh_user', $newName);
            $tai_khoan['anh'] = 'anh_user/' . $newName;
        }

        $registerModel = new RegisterModel();
        $updateAccount = $registerModel->updateAccount($email, $tai_khoan);
        if ($updateAccount) {
            echo "<script>confirm('Lưu thông tin tài khoản thành công!');window.history.back();</script>";
        } else {
            echo "<script>alert('Có lỗi xảy ra!');window.history.back();</script>";
        }
    }
}
