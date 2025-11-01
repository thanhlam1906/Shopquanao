<?php

namespace App\Controllers\Admin;

use App\Models\ProductSizeModel;
use App\Models\Admin\ListModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class EditProductController extends ResourceController
{
    
    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function show($id = null)
    {
        $id = $this->request->getGet('id');
        if (empty($id)) {
            echo "<script>alert('Dữ liệu không đầy đủ! ID: $id');window.history.back();</script>";
        }
        $ListModel = new ListModel();
        $product = $ListModel->getProductById($id);
        if (!$product) {
            echo "<script>alert('Dữ liệu không đầy đủ! ID: $id');window.history.back();</script>";
        }
        $data = [
            'id' => $product['ProductId'],
            'name' => $product['ProductName'],
            'img' => $product['Image'],
            'price' => $product['Price'],
            'sale' => $product['Sale'],
            'detail' => $product['Detail'],
            'product_kind' => $product['ProductKind']
        ];

        $productSizeModel = new ProductSizeModel();
        $infos = $productSizeModel->getDetailProductSize($id);

        $inventoryLists = [];
        foreach ($infos as $info) {
            $inventoryLists[$info->Size] = $info->Inventory;
        }
        return view('admin/EditProductView', 
        [
            'data' => $data,
            'infos' => $infos,
            'inventoryLists' => $inventoryLists
        ]);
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
        $id = $this->request->getGet('id');
        $name = $this->request->getPost('name');
        $size = $this->request->getPost('size');
        $price = $this->request->getPost('price');
        $sale = $this->request->getPost('sale');
        $detail = $this->request->getPost('detail');
        $inventory = $this->request->getPost('inventory');
        $loai_sp = $this->request->getPost('loai-sp');

        $ListModel = new ListModel();
        $productSizeModel = new ProductSizeModel();
        $data1 = [
            'ProductId' => $id,
            'ProductName' => $name,
            'Price' => $price,
            'Sale' => $sale,
            'Image' => null,
            'Detail' => $detail,
            'ProductKind' => $loai_sp
        ];

        $data2 = [
            'ProductId' => $id,
            'Size' => $size,
            'Inventory' => $inventory,
        ];

        $file = $this->request->getFile('fileUpload_anh');
        if($file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/anh_sanpham', $newName);
            $data1['Image'] = 'anh_sanpham/' . $newName;
        }

        $update_sanpham1 = $ListModel->updateProductById($id, $data1);
        $update_sanpham2 = $productSizeModel->updateProductSize($id, $size, $data2);

        if ($update_sanpham1 && $update_sanpham2) {
            echo "<script>confirm('Cập nhật sản phẩm thành công!');window.history.back();</script>";
        } else {
            echo "<script>alert('Có lỗi xảy ra!');window.history.back();</script>";
        }
    }

    /**
     * Delete the designated resource object from the model.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
}
