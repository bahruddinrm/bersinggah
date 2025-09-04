<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Pengguna;
use Psr\Log\LoggerInterface;

class Auth extends BaseController
{
    // Login
    public function login()
    {
        return view('auth/login');
    }

    public function doLogin()
    {
        $session = session();
        $modelPengguna = new Pengguna();

        $nama = $this->request->getPost('nama');
        $wa = $this->request->getPost('wa');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $role = $this->request->getPost('role');

        $pengguna = $modelPengguna->where('email', $email)->where('role', $role)->first();

        if ($pengguna) {
            if (password_verify($password, $pengguna['password'])) {
                $session->set([
                    'idPengguna' => $pengguna['idPengguna'],
                    'nama' => $pengguna['nama'],
                    'wa' => $pengguna['wa'],
                    'email' => $pengguna['email'],
                    'role' => $pengguna['role'],
                ]);
                if ($pengguna['role'] == 'Kasir') {
                    return redirect()->to('/admin/dashboard');
                } elseif ($pengguna['role'] == 'Dapur') {
                    return redirect()->to('/dapur');
                } else {
                    return redirect()->to('/pelanggan');
                }
            } else {
                session()->setFlashdata('error', 'Password salah');
                return redirect()->back()->withInput();
            }
        } else {
            session()->setFlashdata('error', 'Email atau role peran tidak sesuai');
            return redirect()->back()->withInput();
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('login');
    }

    // Register
    public function register()
    {
        return view('auth/register');
    }

    public function doRegister()
    {
        $nama     = $this->request->getPost('nama');
        $wa       = $this->request->getPost('wa');
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $role     = $this->request->getPost('role');

        $modelPengguna = new Pengguna();

        // cek apakah email sudah ada
        $existingUser = $modelPengguna->where('email', $email)->first();
        if ($existingUser) {
            return redirect()->back()->withInput()->with('error', 'Email sudah terdaftar!');
        }

        // simpan user baru
        $modelPengguna->save([
            'nama'     => $nama,
            'wa'       => $wa,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role'     => $role
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil, silakan login!');
    }
}
