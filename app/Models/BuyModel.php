<?php

namespace App\Models;

use CodeIgniter\Model;

class BuyModel extends Model
{
    protected $table            = 'danhsach_muahang';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = \App\Entities\Buy::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['stt', 'ten_khach_hang', 'ten_san_pham', 'ma_san_pham','anh_san_pham', 'size', 'so_luong', 'price', 'ma_don_hang', 'thoi_gian_mua'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'thoi_gian_mua';
    protected $updatedField  = '';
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

    public function getProductBuyAll()
    {
        return $this->findAll();
    }

    public function getProductBuyById($ma_don_hang)
    {
        return $this->where('ma_don_hang', $ma_don_hang)->findAll();
    }

    public function deleteProductBuyById($id)
    {
        return $this->where('ma_don_hang', $id)->delete();
    }

    // public function getProductWaitAgree($ten_khach_hang)
    // {
    //     return $this->where('ten_khach_hang', $ten_khach_hang)->where('trang_thai', 'Chờ duyệt')->findAll();
    // }

    // public function getProductNoAgree($ten_khach_hang)
    // {
    //     return $this->where('ten_khach_hang', $ten_khach_hang)->where('trang_thai', 'Không duyệt')->findAll();
    // }

    // public function getProductBuyWaitPay($ten_khach_hang)
    // {
    //     return $this->where('ten_khach_hang', $ten_khach_hang)->where('trang_thai', 'Đã duyệt, chờ thanh toán')->findAll();
    // }

    // public function getProductBuyWaitDelivery($ten_khach_hang)
    // {
    //     return $this->where('ten_khach_hang', $ten_khach_hang)->whereIn('trang_thai', ['Đã duyệt, chờ thanh toán', 'Đã duyệt, đã thanh toán'])->findAll();
    // }

    // public function getProductBuyComplete($ten_khach_hang)
    // {
    //     return $this->where('ten_khach_hang', $ten_khach_hang)->where('trang_thai', 'Hoàn thành')->findAll();
    // }

    public function getUserMoney($ten_khach_hang)
    {
        return $this->db->table('danhsach_muahang')
            ->select('SUM(so_luong * price) as total_money')
            ->where('ten_khach_hang', $ten_khach_hang)
            ->get()
            ->getRow()
            ->total_money ?? 0;
    }
}
