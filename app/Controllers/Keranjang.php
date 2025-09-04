<?php

namespace App\Controllers;

use App\Controllers\BaseController;
// use App\Models\Keranjang;
use App\Models\Barang;

class Keranjang extends BaseController
{
    protected $modelBarang;

    public function __construct()
    {
        $this->modelBarang = new Barang();
    }

    public function index()
    {
        $idSession = session()->getId();

        $keranjang = $this->modelKeranjang->getKeranjang($idSession);

        return view('keranjang/index', [
            'keranjang' => $keranjang
        ]);
    }

    public function tambah()
    {
        if ($this->request->getMethod() !== 'post') {
            return $this->response->setStatusCode(405)->setJSON([
                'error' => 'Method not allowed'
            ]);
        }

        $idBarang = $this->request->getPost('idBarang');
        $qty      = (int)$this->request->getPost('qty');

        if (!$idBarang || $qty < 1) {
            return $this->response->setStatusCode(400)->setJSON([
                'error' => 'Data tidak valid'
            ]);
        }

        // Ambil detail barang
        $barang = $this->modelBarang->find($idBarang);
        if (!$barang) {
            return $this->response->setStatusCode(404)->setJSON([
                'error' => 'Barang tidak ditemukan'
            ]);
        }

        // Ambil keranjang lama
        $keranjang = session()->get('keranjang') ?? [];

        // Jika barang sudah ada di keranjang → tambahkan qty
        if (isset($keranjang[$idBarang])) {
            $keranjang[$idBarang]['qty'] += $qty;
        } else {
            $keranjang[$idBarang] = [
                'id'     => $barang['idBarang'],
                'nama'   => $barang['namaBarang'],
                'harga'  => $barang['harga'],
                'gambar' => $barang['gambar'],
                'qty'    => $qty
            ];
        }

        // Simpan kembali ke session
        session()->set('keranjang', $keranjang);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Barang berhasil ditambahkan ke keranjang',
            'keranjang' => $keranjang
        ]);
    }
}
