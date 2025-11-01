<?php

namespace App\Controllers\Admin;

use App\Entities\Voucher;
use App\Models\VoucherModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class VoucherController extends ResourceController
{
    public function index()
    {
        $VoucherModel = new VoucherModel();
        $Vouchers = $VoucherModel->getVoucher();
        return view('admin\VoucherView', ['Vouchers' => $Vouchers]);
    }


    public function create()
    {
        $maSP = $this->request->getPost('maSP');
        $Sale = $this->request->getPost('Sale');
        $VoucherDetail = $this->request->getPost('VoucherDetail');
        $Drought = $this->request->getPost('Drought');
        if (empty($maSP) || empty($Sale) || empty($VoucherDetail) || empty($Drought)) {
            echo "<script>alert('Bạn cần nhập đầy đủ thông tin!');window.history.back();</script>";
        } else {
            $data = [
                'VoucherId' => $maSP,
                'Sale' => $Sale,
                'VoucherDetail' => $VoucherDetail,
                'Drought' => $Drought
            ];

            $VoucherModel = new VoucherModel();
            $insertResult = $VoucherModel->insert($data);

            if ($insertResult) {
                return redirect()->to(base_url('/dashboard/voucher'));
            } else {
                echo "<script>alert('Có lỗi xảy ra trong quá trình thêm dữ liệu!');window.history.back();</script>";
            }
        }
    }

    
    public function update($id = null)
    {
        $id = $this->request->getPost('maSP');
        $sale = $this->request->getPost('Sale');
        $detail = $this->request->getPost('VoucherDetail');
        $drought = $this->request->getPost('Drought');
        
        $voucherModel = new VoucherModel();
        $data = [
            'VoucherId' => $id,
            'Sale' => $sale,
            'VoucherDetail' => $detail,
            'Drought' => $drought
        ];
        $resultInsert = $voucherModel->updateVoucherById($id, $data);
        if ($resultInsert) {
            echo "<script>confirm('Chỉnh sửa Voucher thành công!');window.history.back();</script>";
        } else {
            echo "<script>alert('Có lỗi xảy ra!');window.history.back();</script>";
        }
    }

    
    public function delete($id = null)
    {
        $id = $this->request->getGet('VoucherId');
        $voucherModel = new VoucherModel();
        $deleteVoucher = $voucherModel->deleteVoucherById($id);
        return redirect()->to(base_url('/dashboard/voucher'));
    }
}
