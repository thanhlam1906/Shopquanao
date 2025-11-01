<?php

namespace App\Controllers;

use App\Models\CartModel;
use App\Models\ProductModel;
use App\Models\BuyModel;
use App\Models\OrderModel;
use App\Models\ProductSizeModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class DetailProductController extends ResourceController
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
        return view('DetailProductView');
    }

    /**
     * Return the properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function show($product_id = null)
    {
        if (!session()->has('username')) {
            return redirect()->to('/dang_nhap');
        }
        $productModel = new ProductModel();
        $productSizeModel = new ProductSizeModel();
        $product_id = $this->request->getGet('ProductId');

        if ($product_id !== null) {
            $product = $productModel->getDetailProduct($product_id);
            $productSizes = $productSizeModel->getDetailProductSize($product_id);

            if ($product) {
                $sizes = [];
                foreach ($productSizes as $productSize) {
                    $sizes[] = [
                        'size' => $productSize->Size,
                        'inventory' => $productSize->Inventory,
                        'quantitySell' => $productSize->QuantitySell,
                    ];
                }
                $data = [
                    'product_id' => $product_id,
                    'product_name' => $product->ProductName,
                    'product_price' => number_format($product->Price, 0, ',', '.'),
                    'product_sale' => $product->Sale,
                    'product_image' => $product->Image,
                    'product_sizes' => $sizes,
                    'product_detail' => $product->Detail,
                    'product_productKind' => $product->ProductKind,
                    'product_created_at' => $product->created_at,
                    'product_update_at' => $product->updated_at,
                ];
            } else {
                $data = ['error' => 'Không tìm thấy thông tin của sản phẩm.'];
            }
        } else {
            $data = ['error' => 'Không có ID sản phẩm được cung cấp.'];
        }

        return view('DetailProductView', $data);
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
        $btnUpdateCart = $this->request->getGet('btnUpdateCart');
        if (!$btnUpdateCart) {
            return;
        } else {
            $id = $this->request->getGet('ProductId');
            $size = $this->request->getGet('size');
            $quantity = $this->request->getGet('quantity');

            $productModel = new ProductModel();
            $product = $productModel->getDetailProduct($id);

            $CartModel = new CartModel();
            $productCart = [
                'stt' => null,
                'ten_khach_hang' => session()->get('username'),
                'ProductId' => $id,
                'ten_san_pham' => $product->ProductName,
                'anh_san_pham' => $product->Image,
                'size' => $size,
                'so_luong' => $quantity,
                'price' => $product->Price
            ];

            if ($CartModel->insert($productCart)) {
                echo "<script>alert('Thêm vào giỏ hàng thành công!');window.location.href='/tat_ca_san_pham';</script>";
            } else {
                echo "<script>alert('Thêm vào giỏ hàng thất bại!');window.location.href='/chi_tiet_san_pham';</script>";
            }
        }
    }


    public function buy($id = null)
    {
        $btnBuy = $this->request->getGet('btnBuy');
        if (!$btnBuy) {
            return;
        } else {
            $id = $this->request->getGet('ProductId');
            $size = $this->request->getGet('size');
            $quantity = $this->request->getGet('quantity');

            $productModel = new ProductModel();
            $product = $productModel->getDetailProduct($id);

            $buyModel = new BuyModel();
            $orderModel = new OrderModel();

            $ma_don_hang = 'NH' . rand(1000, 9999) . 'KQ';

            $order = [
                'ma_don_hang' => $ma_don_hang,
                'id_khach_hang' => session()->get('username'),
                'ho_ten_khach_hang' => 0,
                'ngay_tao_don' => null,
                'trang_thai_don_hang' => 'Chờ duyệt',
                'tong_tien' => $product->Price * $quantity
            ];

            $orderResult = $orderModel->insert($order);

            $ProductBuy = [
                'stt' => null,
                'ten_khach_hang' => session()->get('username'),
                'ten_san_pham' => $product->ProductName,
                'ma_san_pham' => $id,
                'anh_san_pham' => $product->Image,
                'size' => $size,
                'so_luong' => $quantity,
                'price' => $product->Price,
                'ma_don_hang' => $ma_don_hang,
                'thoi_gian_mua' => null,
            ];

            $buyResult = $buyModel->insert($ProductBuy);
            
            if (!$orderResult) {
                echo "<script>alert('Mua hàng thành công!');window.location.href='/tat_ca_san_pham';</script>";
            } else {
                echo "<script>alert('Xảy ra lỗi!');window.location.href='/tat_ca_san_pham';</script>";
            }

            if (!$buyResult) {
                echo "<script>alert('Mua hàng thành công!');window.location.href='/tat_ca_san_pham';</script>";
            }else {
                echo "<script>alert('Xảy ra lỗi!');window.location.href='/tat_ca_san_pham';</script>";
            }
        }
    }
}
