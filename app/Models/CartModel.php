<?php

namespace App\Models;

use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table            = 'giohang';
    protected $primaryKey       = 'stt';
    protected $useAutoIncrement = true;
    protected $returnType       = \App\Entities\Cart::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['stt', 'ten_khach_hang', 'ProductId', 'ten_san_pham', 'anh_san_pham', 'size', 'so_luong', 'price'];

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

    public function getProductCartByTenKhachHang($ten_khach_hang){
        return $this->where('ten_khach_hang', $ten_khach_hang)->findAll();
    }

    public function getProductCartById($id){
        return $this->where('stt', $id)->first();
    }

    public function deleteCart($id){
        return $this->where('stt', $id)->delete();
    }

    public function updateCart($id, $data)
    {
        return $this->where('stt', $id)->set($data)->update();
    }
}
