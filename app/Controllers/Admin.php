<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Barang;

class Admin extends BaseController
{
    protected $modelBarang;

    public function __construct()
    {
        $this->modelBarang = new Barang();
    }

    public function index()
    {
        return view('admin/login');
    }

    public function dashboard()
    {
        return view('admin/dashboard');
    }

    public function barang()
    {
        $data = [
            'barang' => $this->modelBarang->paginate(10),
            'pager' => $this->modelBarang->pager,
        ];
        return view('admin/barang', $data);
    }

    public function simpanBarang()
    {
        $namaBarang = $this->request->getVar('namaBarang');
        $cekBarang = $this->modelBarang->where('namaBarang', $namaBarang)->first();
        if ($cekBarang) {
            return redirect()->back()->with('error', 'Nama barang sudah ada. Gunakan nama lain.');
        }
        $namaBarang = preg_replace('/[^a-zA-Z0-9-_]/', '_', $namaBarang);
        $gambar = $this->request->getFile('gambar');

        if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
            $ekstensi = $gambar->getClientExtension();
            $namaGambar = $namaBarang . '.' . $ekstensi;
            $gambar->move(FCPATH . 'gambar', $namaGambar);
        } else {
            return redirect()->back()->with('error', 'Gagal mengupload gambar');
        }

        $this->modelBarang->insert([
            'namaBarang' => $this->request->getVar('namaBarang'),
            'kategori' => $this->request->getVar('kategori'),
            'deskripsi' => $this->request->getVar('deskripsi'),
            'harga' => $this->request->getVar('harga'),
            'gambar' => $namaGambar,
        ]);

        session()->setFlashdata('success','Barang berhasil ditambah');
        return redirect()->to('admin/barang')->with('success', 'Barang berhasil ditambahkan');
    }

    public function updateBarang()
    {
        $modelBarang = new Barang();
        $idBarang = $this->request->getPost('idBarang');

        $rules = [
            'namaBarang' => 'required',
            'kategori' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|numeric',
            // 'gambar' => 'is_image[gambar]|max_size[gambar,1024]|mime_in[gambar,image/png,image/jpeg,image/jpg]',
        ];

        $fileGambar = $this->request->getFile('gambar');
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $rules['gambar'] = 'is_image[gambar]|max_size[gambar,1024]|mime_in[gambar,image/png,image/jpeg,image/jpg]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Validasi gagal! Pastikan semua inputan benar');
        }

        $barangLama = $modelBarang->find($idBarang);
        $gambarLama = $barangLama['gambar'];
        $namaGambar = $gambarLama;

        // Proses upload gambar baru (jika ada)
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move(FCPATH . 'gambar', $namaGambar);

            // Hapus gambar lama jika ada
            if (!empty($gambarLama) && file_exists('gambar/' . $gambarLama)) {
                unlink('gambar/' . $gambarLama);
            }
        }

        // Update data di database
        $modelBarang->update($idBarang, [
            'namaBarang'      => $this->request->getPost('namaBarang'),
            'kategori'  => $this->request->getPost('kategori'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'harga'     => $this->request->getPost('harga'),
            'gambar'    => $namaGambar,
        ]);

        session()->setFlashdata('success','Barang berhasil diubah');
        return redirect()->back()->with('success', 'Barang berhasil diperbarui.');
    }

    public function hapusBarang($idBarang)
    {
        $barang = $this->modelBarang->find($idBarang);
        if ($barang) {
            if (is_file('gambar/' . $barang['gambar'])) {
                unlink('gambar/' . $barang['gambar']);
            }

            $this->modelBarang->delete($idBarang);

            session()->setFlashdata('success','Barang berhasil dihapus');
            return redirect()->back()->with('success', 'Barang berhasil dihapus.');
        } else {
            return redirect()->back()->with('error', 'Barang tidak ditemukan');
        }
    }
}
