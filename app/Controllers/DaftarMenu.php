<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Keranjang;
use App\Models\Barang;

class DaftarMenu extends BaseController
{
    protected $modelKeranjang;
    protected $modelBarang;

    public function __construct()
    {
        $this->modelKeranjang = new Keranjang();
        $this->modelBarang = new Barang();
    }

    public function index()
    {
        $data = [
            'barang' => $this->modelBarang->paginate(10),
            'pager' => $this->modelBarang->pager,
            'kategori' => 'All',
        ];
        return view('pelanggan/daftarMenu', $data);
    }

    public function kategori($kategori)
    {
        $data = [
            'kategori' => $kategori,
            'barang'   => $this->modelBarang->where('kategori', $kategori)->paginate(10),
            'pager' => $this->modelBarang->pager,
        ];
        return view('pelanggan/daftarMenu', $data);
    }

    public function keranjang()
    {
        $idSession = session()->getId();

        $keranjang = $this->modelKeranjang->getKeranjang($idSession);

        $data = [
            'keranjang' => $keranjang
        ];

        return view('pelanggan/keranjang', $data);
    }

    // public function tambahKeranjang()
    // {
    //     try {
    //         $idBarang  = $this->request->getPost('idBarang');
    //         $qty       = (int) $this->request->getPost('qty');
    //         $idSession = session()->getId();

    //         log_message('debug', 'Data masuk: idBarang=' . $idBarang . ', qty=' . $qty . ', idSession=' . $idSession);

    //         if (!$idBarang || $qty < 1) {
    //             return $this->response->setStatusCode(400)
    //                 ->setJSON(['error' => 'Data tidak valid']);
    //         }

    //         $this->modelKeranjang->insert([
    //             'idSession' => $idSession,
    //             'idBarang'  => $idBarang,
    //             'qty'       => $qty
    //         ]);

    //         return $this->response->setJSON(['success' => true]);
    //     } catch (\Exception $e) {
    //         log_message('error', $e->getMessage());
    //         return $this->response->setStatusCode(500)
    //             ->setJSON(['error' => $e->getMessage()]);
    //     }
    // }

    public function tambahKeranjang()
    {
        if ($this->request->getMethod() !== 'post') {
            return $this->response->setStatusCode(405)
                ->setJSON(['error' => 'Method tidak diizinkan']);
        }

        $idBarang  = $this->request->getPost('idBarang');
        $qty       = (int) $this->request->getPost('qty');
        $idSession = session_id();

        if (!$idBarang || $qty < 1) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Data tidak valid'
            ]);
        }

        // cek apakah barang sudah ada di keranjang session ini
        $existing = $this->modelKeranjang
            ->where('idBarang', $idBarang)
            ->where('idSession', $idSession)
            ->first();

        if ($existing) {
            $this->modelKeranjang->update($existing['idKeranjang'], [
                'qty' => $existing['qty'] + $qty
            ]);
        } else {
            $this->modelKeranjang->insert([
                'idBarang'  => $idBarang,
                'qty'       => $qty,
                'idSession' => $idSession
            ]);
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Barang berhasil ditambahkan ke keranjang'
        ]);
    }

    public function hapusKeranjang($idKeranjang)
    {
        $this->modelKeranjang->delete($idKeranjang);

        return redirect()->to(site_url('daftarmenu/keranjang'))
            ->with('success', 'Item berhasil dihapus dari keranjang');
    }
}
