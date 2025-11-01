<?php

namespace App\Controllers\Admin;

use App\Models\BuyModel;
use App\Models\OrderModel;
use App\Models\LoginModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class DetailOrderController extends ResourceController
{
    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $ma_don_hang = $this->request->getGet('ma_don_hang');
        $buyModel = new BuyModel();
        $orderModel = new OrderModel();
        $loginModel = new LoginModel();
        $order = $orderModel->getOrder($ma_don_hang);
        $productBuys = $buyModel->getProductBuyById($ma_don_hang);
        $account = $loginModel->getInfoUser($order->id_khach_hang);
        return view('admin/DetailOrderView', [
            'ma_don_hang' => $ma_don_hang,
            'productBuys' => $productBuys,
            'order' => $order,
            'account' => $account
        ]);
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
        //
    }

    /**
     * Return a new resource object, with default properties.
     *
     * @return ResponseInterface
     */
    public function new()
    {
        //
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
     * Return the editable properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function edit($id = null)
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
        //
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
        //
    }
}
