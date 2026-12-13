<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Participant;
use App\Models\SystemSetting;
use App\Models\User;
use Core\Auth;
use Core\Controller;
use Core\Database;

class AuthController extends Controller
{
    public function index(): void
    {
        if (Auth::check()) {
            $this->redirect(Auth::isAdmin() ? 'admin/dashboard' : 'siswa/dashboard');
        }
        $this->redirect('login');
    }

    public function login(): void
    {
        if (Auth::check() && !$this->isPost()) {
            $this->redirect(Auth::isAdmin() ? 'admin/dashboard' : 'siswa/dashboard');
        }

        $error = null;
        $oldUsername = '';

        if ($this->isPost()) {
            $username = trim((string) ($_POST['username'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');
            $oldUsername = $username;

            $userModel = new User();
            $user = $userModel->findByCredential($username);

            if ($user && password_verify($password, (string) ($user['password'] ?? ''))) {
                if (($user['status'] ?? '') === 'Nonaktif') {
                    $error = 'Akun Anda berstatus nonaktif. Hubungi administrator sekolah.';
                } else {
                    $userModel->update($user['id'], ['last_active' => 'Baru saja']);
                    Auth::login($user);
                    $this->setFlash('success', 'Selamat datang kembali, ' . $user['name'] . '!');
                    $this->redirect(in_array($user['role'], ['Admin', 'Guru'], true) ? 'admin/dashboard' : 'siswa/dashboard');
                }
            } else {
                $error = 'Username/NISN atau password tidak sesuai. Gunakan akun demo atau daftar akun baru.';
            }
        }

        $settings = (new SystemSetting())->get();
        $this->render('auth/login', [
            'title' => 'Login CBT Sekolah',
            'error' => $error,
            'oldUsername' => $oldUsername,
            'schoolName' => $settings['school_name'] ?? 'CBT Sekolah',
            'adminEmail' => $settings['admin_email'] ?? 'admin@sekolah.sch.id',
        ], 'auth');
    }

    public function register(): void
    {
        if (Auth::check() && !$this->isPost()) {
            $this->redirect(Auth::isAdmin() ? 'admin/dashboard' : 'siswa/dashboard');
        }

        $error = null;
        $old = ['nama' => '', 'email' => '', 'kelas' => 'XII IPA 1'];

        if ($this->isPost()) {
            $nama = trim((string) ($_POST['nama'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            $kelas = trim((string) ($_POST['kelas'] ?? 'XII IPA 1')) ?: 'XII IPA 1';
            $password = (string) ($_POST['password'] ?? '');
            $confirm = (string) ($_POST['konfirmasi_password'] ?? '');
            $old = ['nama' => $nama, 'email' => $email, 'kelas' => $kelas];

            $userModel = new User();

            if ($nama === '' || $email === '' || strlen($password) < 8) {
                $error = 'Lengkapi semua data dan pastikan kata sandi minimal 8 karakter.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Format alamat email tidak valid.';
            } elseif ($password !== $confirm) {
                $error = 'Konfirmasi kata sandi tidak cocok.';
            } elseif ($userModel->emailExists($email)) {
                $error = 'Alamat email sudah terdaftar. Silakan masuk menggunakan akun Anda.';
            } else {
                $nisn = (string) random_int(2025100, 2025999);
                $baseUsername = preg_replace('/[^a-z0-9._-]/', '', strtolower(explode('@', $email)[0])) ?: 'siswa';
                $username = $userModel->findByCredential($baseUsername) ? ($baseUsername . '_' . substr($nisn, -3)) : $baseUsername;

                $newUser = $userModel->create([
                    'id' => $userModel->nextId(),
                    'username' => $username,
                    'name' => $nama,
                    'email' => $email,
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'role' => 'Siswa',
                    'unit' => $kelas,
                    'nisn' => $nisn,
                    'status' => 'Aktif',
                    'last_active' => 'Baru saja',
                ]);

                $participantModel = new Participant();
                if (!$participantModel->emailExists($email)) {
                    $participantModel->create([
                        'id' => $participantModel->nextId(),
                        'user_id' => $newUser['id'],
                        'name' => $nama,
                        'class' => $kelas,
                        'email' => $email,
                        'registered_date' => date('Y-m-d'),
                        'status' => 'Aktif',
                    ]);
                }

                Auth::login($newUser);
                $this->setFlash('success', 'Pendaftaran berhasil! Akun siswa Anda sudah aktif.');
                $this->redirect('siswa/dashboard');
            }
        }

        $this->render('auth/register', [
            'title' => 'Daftar Akun CBT',
            'error' => $error,
            'old' => $old,
        ], 'auth');
    }

    public function demo(): void
    {
        $role = strtolower((string) ($_GET['role'] ?? 'admin'));
        $credential = $role === 'siswa' ? 'siswa' : 'admin';
        $user = (new User())->findByCredential($credential);

        if (!$user) {
            $this->redirect('login');
        }

        Auth::login($user);
        $this->setFlash('success', 'Masuk cepat ke mode prototype ' . $user['role'] . ' (' . $user['name'] . ').');
        $this->redirect($role === 'siswa' ? 'siswa/dashboard' : 'admin/dashboard');
    }

    public function logout(): void
    {
        Auth::logout();
        $this->setFlash('info', 'Anda telah keluar dari sistem CBT.');
        $this->redirect('login');
    }

    public function resetDemo(): void
    {
        Database::getInstance()->reset();
        Auth::logout();
        $this->setFlash('success', 'Data prototype berhasil direset ke kondisi awal.');
        $this->redirect('login');
    }
}
