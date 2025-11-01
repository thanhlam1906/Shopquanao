<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class ListModel extends Model
{
    protected $table            = 'danhsach_sanpham';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['ProductId', 'ProductName', 'Price', 'Sale', 'Image', 'Detail', 'QuantitySell', 'ProductKind', 'create_at', 'updated_at'];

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

    public function getProductAll(){
        return $this->findAll();
    }

    public function getProductById($id){
        return $this->where('ProductId', $id)->first();
    }

    public function deleteProductById($id){
        return $this->where('ProductId', $id)->delete();
    }

    public function updateProductById($id, $data){
        return $this->where('ProductId', $id)->set($data)->update();
    }

    public function getProductQuantity($ProductId)
    {
        return $this->db->table('size')
            ->select('SUM(Inventory) as ton_kho')
            ->where('ProductId', $ProductId)
            ->get()
            ->getRow()
            ->ton_kho ?? 0;
    }

    public function getProductQuantitySell($ProductId)
    {
        return $this->db->table('size')
            ->select('SUM(QuantitySell) as da_ban')
            ->where('ProductId', $ProductId)
            ->get()
            ->getRow()
            ->da_ban ?? 0;
    }
}
