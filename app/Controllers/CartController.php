<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CartModel;
use App\Models\BuyModel;
use App\Models\OrderModel;
use App\Models\VoucherModel;
use App\Models\UseVoucherModel;
use App\Models\ProductModel;
use CodeIgniter\HTTP\ResponseInterface;

class CartController extends BaseController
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
        $voucherId = $this->request->getGet('VoucherId');
        $username = session()->get('username');

        $cartModel = new CartModel();
        $productCarts = $cartModel->getProductCartByTenKhachHang($username);

        $voucherModel = new VoucherModel();
        $vouchers = $voucherModel->getVoucher();
        $useVoucherModel = new UseVoucherModel();
        $useVouchers = $useVoucherModel->getUseVoucher($username);

        $sale = 0;
        if ($voucherId) {
            $voucherSale = $useVoucherModel->getVoucherById($voucherId, $username);
            $sale = $voucherSale->Sale ?? 0;
        }
        $useVoucherModel->deleteUseVoucherById($voucherId, $username);

        $product_ids = isset($_GET['product_ids']) ? json_decode($_GET['product_ids'], true) : [];

        return view('CartView', [
            'productCarts' => $productCarts,
            'vouchers' => $vouchers,
            'useVouchers' => $useVouchers,
            'sale' => $sale,
            'product_ids' => $product_ids
        ]);
    }


    public function delete($id = null)
    {
        $id = $this->request->getGet('id');
        $cartModel = new CartModel();

        $deleteProduct = $cartModel->deleteCart($id);

        return redirect()->to(base_url('/gio_hang'));
    }


    public function update($id = null)
    {
        $id = $this->request->getPost('id');
        $quantity = $this->request->getPost('quantity');
        $size = $this->request->getPost('product_size');
        if (empty($id) || empty($quantity) || empty($size)) {
            echo "<script>alert('Dữ liệu không đầy đủ! ID: $id, sl: $quantity, size: $size');window.history.back();</script>";
            return;
        }
        $cartModel = new CartModel();
        $data = [
            'size' => $size,
            'so_luong' => $quantity
        ];

        $updateProduct = $cartModel->updateCart($id, $data);
        if ($updateProduct) {
            echo "<script>confirm('Chỉnh sửa giỏ hàng thành công!');window.history.back();</script>";
        } else {
            echo "<script>alert('Có lỗi xảy ra!');window.history.back();</script>";
        }
    }

    public function save($id = null)
    {
        $voucherId = $this->request->getGet('VoucherId');
        $voucherModel = new VoucherModel();
        $useVoucherModel = new UseVoucherModel();

        $vouchers = $voucherModel->getVoucherById($voucherId);
        $data = [
            'VoucherId' => $vouchers->VoucherId,
            'ten_khach_hang' => session()->get('username'),
            'Sale' => $vouchers->Sale,
            'VoucherDetail' => $vouchers->VoucherDetail,
            'Drought' => $vouchers->Drought
        ];

        if ($useVoucherModel->insert($data) !== false) {
            echo "<script>alert('Lưu Voucher thành công!');window.history.back();</script>";
        } else {
            echo "<script>alert('Có lỗi xảy ra!');window.history.back();</script>";
        }
    }

    public function deleteProduct_select($id = null)
    {
        $product_ids = $this->request->getGet('product_ids') ? json_decode($this->request->getGet('product_ids'), true) : [];
        $cartModel = new CartModel();

        foreach ($product_ids as $product_id) {
            $deleteProduct_select = $cartModel->deleteCart($product_id);
        }

        if ($deleteProduct_select) {
            echo  json_encode([
                "status" => "success",
                "message" => "Xóa thành công!",
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "Có lỗi xảy ra!",
            ]);
        }
    }

    public function buyProduct_select($id = null)
    {
        $product_ids = $this->request->getGet('product_ids') ? json_decode($this->request->getGet('product_ids'), true) : [];
        $cartModel = new CartModel();
        $buyModel = new BuyModel();
        $orderModel = new OrderModel();

        $tong_tien = 0;
        $ma_don_hang = 'NH' . rand(1000, 9999) . 'KQ';
        echo print_r($product_ids);

        foreach ($product_ids as $product_id) {
            echo "ID: $product_id<br>";
            $productCart = $cartModel->getProductCartById((int)$product_id);
            $data = [
                'stt' => null,
                'ten_khach_hang' => $productCart->ten_khach_hang,
                'ma_san_pham' => $productCart->ProductId,
                'ten_san_pham' => $productCart->ten_san_pham,
                'price' => $productCart->price,
                'anh_san_pham' => $productCart->anh_san_pham,
                'size' => $productCart->size,
                'so_luong' => $productCart->so_luong,
                'ma_don_hang' => $ma_don_hang,
            ];
            
            $buyModel->insert($data);

            $tong_tien += ($productCart->price * $productCart->so_luong);

            $cartModel->deleteCart($product_id);
        }

        $order = [
            'ma_don_hang' => $ma_don_hang,
            'id_khach_hang' => session()->get('username'),
            'ho_ten_khach_hang' => 0,
            'ngay_tao_don' => null,
            'trang_thai_don_hang' => 'Chờ duyệt',
            'tong_tien' => $tong_tien
        ];
       
        $orderModel->insert($order);
        
        // if ($buyModel->insert($data) !== false && $orderModel->insert($order) !== false) {
        //     echo  json_encode([
        //         "status" => "success",
        //         "message" => "Xóa thành công!",
        //     ]);
        // } else {
        //     echo json_encode([
        //         "status" => "error",
        //         "message" => "Có lỗi xảy ra!",
        //     ]);
        
    }
}
