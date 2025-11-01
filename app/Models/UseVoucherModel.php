<?php

namespace App\Models;

use CodeIgniter\Model;

class UseVoucherModel extends Model
{
    protected $table            = 'voucher_user';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = \App\Entities\UseVoucher::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['VoucherId', 'ten_khach_hang', 'Sale', 'VoucherDetail', 'Drought'];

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

    public function getUseVoucher($username)
    {
        return $this->where('ten_khach_hang', $username)->findAll();
    }

    public function getVoucherById($VoucherId, $username)
    {
        return $this->where('VoucherId', $VoucherId)->where('ten_khach_hang', $username)->first();
    }

    public function deleteUseVoucherById($VoucherId, $username)
    {
        return $this->where('VoucherId', $VoucherId)->where('ten_khach_hang', $username)->delete();
    }
}
