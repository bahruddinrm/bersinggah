<?php

namespace App\Models;

use CodeIgniter\Model;

class Keranjang extends Model
{
    protected $table            = 'keranjang';
    protected $primaryKey       = 'idKeranjang';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['idSession', 'idBarang', 'qty', 'waktuPemesanan', 'waktuUpdate'];

    public function getKeranjang($idSession)
    {
        return $this->select('keranjang.*, barang.namaBarang, barang.harga, barang.gambar')
            ->join('barang', 'barang.idBarang = keranjang.idBarang')
            ->where('keranjang.idSession', $idSession)
            ->findAll();
    }

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'waktuPemesanan';
    protected $updatedField  = 'waktuUpdate';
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
}
