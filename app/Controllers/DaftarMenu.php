<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Keranjang;
use App\Models\Barang;
use App\Models\DetailPesanan;
use App\Models\Pesanan;

class DaftarMenu extends BaseController
{
    protected $modelKeranjang;
    protected $modelBarang;
    protected $modelPesanan;
    protected $modelDetailPesanan;

    public function __construct()
    {
        $this->modelKeranjang = new Keranjang();
        $this->modelBarang = new Barang();
        $this->modelPesanan = new Pesanan();
        $this->modelDetailPesanan = new DetailPesanan();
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
        $idPengguna = session()->get('idPengguna');
        $namaPelanggan = session()->get('namaPelanggan');
        $keranjang = $this->modelKeranjang->getKeranjang($idPengguna);

        $data = [
            'kategori' => 'All',
            'keranjang' => $keranjang,
            'namaPelanggan' => $namaPelanggan,
            'idPengguna' => $idPengguna,
        ];

        return view('pelanggan/keranjang', $data);
    }

    public function tambahKeranjang()
    {
        if ($this->request->getMethod() !== 'post') {
            return $this->response->setStatusCode(405)
                ->setJSON(['error' => 'Method tidak diizinkan']);
        }

        $idBarang  = $this->request->getPost('idBarang');
        $qty       = (int) $this->request->getPost('qty');
        $idPengguna = session()->get('idPengguna');

        if (!$idBarang || $qty < 1) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Data tidak valid'
            ]);
        }

        // cek apakah barang sudah ada di keranjang session ini
        $existing = $this->modelKeranjang
            ->where('idBarang', $idBarang)
            ->where('idPengguna', $idPengguna)
            ->first();

        if ($existing) {
            $this->modelKeranjang->update($existing['idKeranjang'], [
                'qty' => $existing['qty'] + $qty
            ]);
        } else {
            $this->modelKeranjang->insert([
                'idBarang'  => $idBarang,
                'qty'       => $qty,
                'idPengguna' => $idPengguna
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

        session()->setFlashdata('success', 'Barang berhasil dihapus');
        return redirect()->to(site_url('daftarmenu/keranjang'))
            ->with('success', 'Item berhasil dihapus dari keranjang');
    }

    public function checkout()
    {
        // Modal checkout sudah handle tampilan, prosesnya di bawah
        return redirect()->to(site_url('daftarmenu/keranjang'));
    }

    public function prosesCheckout()
    {
        $idPengguna = session()->get('idPengguna');
        $keranjang  = $this->modelKeranjang->getKeranjang($idPengguna);

        if (!$keranjang) {
            return redirect()->to(site_url('daftarmenu/keranjang'))
                ->with('error', 'Keranjang masih kosong!');
        }

        // hitung total
        $total = 0;
        foreach ($keranjang as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        // buat pesanan baru
        $pesananData = [
            'idPengguna' => $idPengguna,
            'tanggal'    => date('Y-m-d H:i:s'),
            'status'     => 'pending',
            'total'      => $total,
        ];

        $this->modelPesanan->insert($pesananData);
        $idPesanan = $this->modelPesanan->getInsertID();

        // masukkan detail pesanan
        foreach ($keranjang as $item) {
            $subtotal = $item['harga'] * $item['qty'];
            $this->modelDetailPesanan->insert([
                'idPesanan' => $idPesanan,
                'idBarang'  => $item['idBarang'],
                'jumlah'    => $item['qty'],
                'harga'     => $item['harga'],
                'subTotal'  => $subtotal,
            ]);
        }

        // kosongkan keranjang
        $this->modelKeranjang->where('idPengguna', $idPengguna)->delete();

        return redirect()->to(site_url('daftarmenu/keranjang'))
            ->with('success', 'Checkout berhasil! Pesanan Anda sedang diproses.');
    }

    public function pesanan()
    {
        $idPengguna = session()->get('idPengguna');

        if (!$idPengguna) {
            return redirect()->to('/login')->with('error', 'Silakan login dulu');
        }

        // Ambil semua pesanan user
        $pesananModel = new \App\Models\Pesanan();
        $detailModel  = new \App\Models\DetailPesanan();

        $pesanan = $pesananModel->where('idPengguna', $idPengguna)
            ->orderBy('tanggal', 'DESC')
            ->findAll();

        // Tambahkan detail untuk setiap pesanan
        foreach ($pesanan as &$p) {
            $p['detail'] = $detailModel->select('detailpesanan.*, barang.namaBarang')
                ->join('barang', 'barang.idBarang = detailpesanan.idBarang')
                ->where('idPesanan', $p['idPesanan'])
                ->findAll();
        }

        $data = [
            'kategori' => 'All',
            'pesanan' => $pesanan,
            'namaPelanggan' => session()->get('namaPelanggan')
        ];

        return view('pelanggan/pesanan', $data);
    }
}
