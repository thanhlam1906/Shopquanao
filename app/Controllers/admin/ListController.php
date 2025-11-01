<?php

namespace App\Controllers\Admin;

use App\Models\Admin\ListModel;
use App\Models\ProductSizeModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ListController extends BaseController
{
    public function index()
    {
        $ListModel = new ListModel();

        $products = $ListModel->getProductAll();

        return view('admin/ListView', ['products' => $products]);
    }
    
    public function delete($id = null)
    {
        $id = $this->request->getGet('id');

        $ListModel = new ListModel();
        $productSizeModel = new ProductSizeModel();

        $deleteProductSize = $productSizeModel->deleteProductSize($id);
        $deleteProduct = $ListModel->deleteProductById($id);
    
        return redirect()->to(base_url('/dashboard/danh_sach_san_pham')); 
    }
}
