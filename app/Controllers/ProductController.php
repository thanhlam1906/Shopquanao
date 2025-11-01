<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\ProductSizeModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class ProductController extends ResourceController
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
        $ProductModel = new ProductModel();

        $products = $ProductModel->getProduct();
        
        return view('ProductView', ['products' => $products]);
    }

    /**
     * Return the properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function show($id = null)
    {
       $ProductSizeModel = new ProductSizeModel();

       $productsizes = $ProductSizeModel->getProductSize();

       return view ('ProductView', ['productsizes' => $productsizes]);
    }
}
