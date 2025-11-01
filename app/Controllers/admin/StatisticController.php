<?php

namespace App\Controllers\Admin;

use App\Entities\Buy;
use App\Models\BuyModel;
use App\Models\OrderModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class StatisticController extends ResourceController
{
    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $orderModel = new OrderModel();
        $orders = $orderModel->getOrderAll();

        return view('admin/StatisticView', [
            'orders' => $orders
        ]);
    }

    public function duyet($id = null)
    {
        $id = $this->request->getGet('id');
        $orderModel = new OrderModel();
        $trang_thai = 'Đã duyệt, chờ thanh toán';
        $data = [
            'trang_thai_don_hang' => $trang_thai
        ];

        $updateTrangThai = $orderModel->changeTrangThai($id, $data);
        if ($updateTrangThai) {
            echo "<script>alert('Đơn hàng đã được duyệt!');window.history.back();</script>";
        } else {
            echo "<script>alert('Xảy ra lỗi!');window.history.back();</script>";
        }
    }

    public function khong_duyet($id = null)
    {
        $id = $this->request->getGet('id');
        $orderModel = new OrderModel();

        $trang_thai = 'Không duyệt';
        $data = [
            'trang_thai_don_hang' => $trang_thai
        ];

        $updateTrangThai = $orderModel->changeTrangThai($id, $data);
        if ($updateTrangThai) {
            echo "<script>alert('Đơn hàng không được duyệt!');window.history.back();</script>";
        } else {
            echo "<script>alert('Xảy ra lỗi!');window.history.back();</script>";
        }
    }

    /**
     * Delete the designated resource object from the model.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function delete($id = null)
    {
        $id = $this->request->getGet('id');

        $buyModel = new BuyModel();

        $deleteProduct = $buyModel->deleteProductBuyById($id);
        return redirect()->to(base_url('/dashboard/thong_ke'));
    }
}
