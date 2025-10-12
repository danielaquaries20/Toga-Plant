<?php
namespace App\Controllers;

use App\Models\UserModel;
defined('PROTECT') || exit('No direct script access allowed');

class Home extends BaseController
{
    protected $userModel, $validation, $session;
    /**
     * Class constructor.
     */
    public function __construct()
    {
        helper(['url', 'form']);
        $this->userModel = new UserModel();
        $this->session = session();
        $this->validation = \Config\Services::validation();
    }
    public function index(): string
    {
        return view('auth/login.php');
    }
    public function auth()
    {
        // Mengambil data 'username' dan 'password' dari form
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Minta UserModel untuk memeriksa kredensial di kolom 'username'
        // --- INILAH PERUBAHANNYA ---
        $user = $this->userModel->where('username', $username)->first();

        // Verifikasi user dan password
        if ($user && password_verify($password, $user['password'])) {
            // Jika login berhasil, siapkan data sesi
            $sessionData = [
                'user_id' => $user['id'],
                'nama' => $user['nama'], // Kita tetap simpan nama untuk ditampilkan
                'username' => $user['username'],
                'role' => $user['role'],
                'isLoggedIn' => true,
            ];
            session()->set($sessionData);

            // Logika pemeriksaan role
            if ($user['role'] === 'admin') {
                return redirect()->to(base_url('admin/dashboard'));
            } else {
                return redirect()->to(base_url('dashboard'));
            }
        } else {
            // Jika login gagal
            session()->setFlashdata('error', 'Username atau password salah.');
            return redirect()->back()->withInput();
        }
    }

    public function logout()
    {
        session()->destroy(); // Menghapus semua data sesi
        return redirect()->to('/'); // Arahkan kembali ke halaman login
    }


    public function register()
    {
        if ($this->request->getMethod() == 'POST') {
            $rules = [
                'nama' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Nama harus diisi.'
                    ],
                ],
                'username' => [
                    'rules' => 'required|is_unique[users.username]',
                    'errors' => [
                        'required' => 'Username harus diisi.',
                        'is_unique' => 'Username sudah digunakan.'
                    ]
                ],
                'alamat' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Alamat harus diisi.'
                    ]
                ],
                'password' => [
                    'rules' => 'required|min_length[6]',
                    'errors' => [
                        'required' => 'Password harus diisi.',
                        'min_length' => 'Password minimal 6 karakter.'
                    ]
                ],
                'confirmPassword' => [
                    'rules' => 'required|matches[password]',
                    'errors' => [
                        'required' => 'Konfirmasi password harus diisi.',
                        'matches' => 'Konfirmasi password tidak cocok dengan password.'
                    ]
                ],
            ];
            if (!$this->validate($rules)) {
                dd($this->validator);
                return view('auth/register.php', [
                    'validation' => $this->validator
                ]);
            }
            $data = [
                'nama' => $this->request->getPost('nama'),
                'username' => $this->request->getPost('username'),
                'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'alamat' => $this->request->getPost('alamat'),
                'role' => 'user',
                'created_at' => date('Y-m-d H:i:s')
            ];
            $success = $this->userModel->save($data);
            if ($success) {
                $this->session->setFlashdata('success', 'Registrasi berhasil, silakan login.');
            } else {
                $this->session->setFlashdata('error', 'Registrasi gagal, silakan coba lagi.');
            }
            return redirect()->to('login'); // Ganti dengan file login Anda view('auth/login.php');
        }
        return view('auth/register.php');
    }
}
