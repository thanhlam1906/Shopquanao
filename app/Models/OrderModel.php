<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'danhsach_donhang';
    protected $primaryKey       = 'ma_don_hang';
    protected $useAutoIncrement = true;
    protected $returnType       = \App\Entities\Order::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['ma_don_hang', 'id_khach_hang','ho_ten_khach_hang', 'ngay_tao_don', 'trang_thai_don_hang', 'tong_tien'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function getOrderAll()
    {
        return $this->findAll();
    }

    public function getOrder($ma_don_hang)
    {
        return $this->where('ma_don_hang', $ma_don_hang)->first();
    }

    public function changeTrangThai($id, $data)
    {
        return $this->where('ma_don_hang', $id)->set($data)->update();
    }

    public function getOrderAllByUser($ten_khach_hang)
    {
        return $this->where('id_khach_hang', $ten_khach_hang)->findAll();
    }

    public function getOrderAllWaitPay($ten_khach_hang)
    {
        return $this->where('id_khach_hang', $ten_khach_hang)->where('trang_thai_don_hang', 'Đã duyệt, chờ thanh toán')->findAll();
    }

    public function getOrderAllWaitAgree($ten_khach_hang)
    {
        return $this->where('id_khach_hang', $ten_khach_hang)->where('trang_thai_don_hang', 'Chờ duyệt')->findAll();
    }

    public function getOrderAllNoAgree($ten_khach_hang)
    {
        return $this->where('id_khach_hang', $ten_khach_hang)->where('trang_thai_don_hang', 'Không duyệt')->findAll();
    }

    public function getOrderAllWaitDelivery($ten_khach_hang)
    {
        return $this->where('id_khach_hang', $ten_khach_hang)->whereIn('trang_thai_don_hang', ['Đã duyệt, chờ thanh toán', 'Đã duyệt, đã thanh toán'])->findAll();
    }

    public function getOrderAllComplete($ten_khach_hang)
    {
        return $this->where('id_khach_hang', $ten_khach_hang)->where('trang_thai_don_hang', 'Hoàn thành')->findAll();
    }

    public function deleteOrderById($id)
    {
        return $this->where('ma_don_hang', $id)->delete();
    }
}
