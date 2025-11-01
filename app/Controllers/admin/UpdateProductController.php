<?php

namespace App\Controllers\Admin;

use App\Entities\UpdateProduct;
use App\Models\ProductSizeModel;
use App\Models\UpdateProductModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class UpdateProductController extends ResourceController
{
    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        // if (!session()->has('username')) {
        //     return redirect()->to('/dang_nhap'); 
        // }
        return view('admin\UpdateProductView');
    }

    /**
     * Create a new resource object, from "posted" parameters.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        //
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
        $ProductId = $this->request->getPost('ProductId');
        $ProductName = $this->request->getPost('ProductName');
        $Price = $this->request->getPost('Price');
        $Sale = $this->request->getPost('Sale');
        $Size = $this->request->getPost('Size');
        $Detail = $this->request->getPost('Detail');
        $Inventory = $this->request->getPost('Inventory');
        $ProductKind = $this->request->getPost('ProductKind');

        // Kiểm tra dữ liệu đầu vào
        if (
            empty($ProductId) || empty($ProductName) || empty($Price) || empty($Sale) ||
            empty($Size) || empty($Detail) || empty($Inventory) || empty($ProductKind)
        ) {
            echo "<script>alert('Bạn cần nhập đầy đủ thông tin sản phẩm!');window.history.back();</script>";
            return;
        }

        $productModel = new UpdateProductModel();
        $productSizeModel = new ProductSizeModel();

        // Kiểm tra sản phẩm trong bảng `danhsach_sanpham`
        $existingProduct = $productModel->where('ProductId', $ProductId)->first();

        // Nếu sản phẩm chưa tồn tại, thêm mới vào `danhsach_sanpham`
        if (!$existingProduct) {
            $san_pham = [
                'ProductId' => $ProductId,
                'ProductName' => $ProductName,
                'Price' => $Price,
                'Sale' => $Sale,
                'Image' => null,
                'Detail' => $Detail,
                'ProductKind' => $ProductKind,
                'QuantitySell' => 0,
            ];

            $file = $this->request->getFile('fileUpload');
            if ($file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move(ROOTPATH . 'public/anh_sanpham', $newName);
                $san_pham['Image'] = 'anh_sanpham/' . $newName;
            }

            $productModel->insert($san_pham);
        }

        // Kiểm tra `ProductId` và `Size` trong bảng `size`
        $existingSize = $productSizeModel->where('ProductId', $ProductId)
            ->where('Size', $Size)
            ->first();

        if ($existingSize) {
            echo "<script>alert('Size này đã tồn tại cho sản phẩm này!');window.history.back();</script>";
            return;
        }

        // Thêm mới vào bảng `size`
        $san_pham_size = [
            'ProductId' => $ProductId,
            'Size' => $Size,
            'Inventory' => $Inventory,
            'QuantitySell' => 0,
        ];

        $productSizeModel->insert($san_pham_size);

        echo "<script>alert('Thêm sản phẩm thành công!');window.history.back();</script>";
    }
}
