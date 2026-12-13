<?php

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\StudentController;
use Core\Auth;
use Core\Router;

Auth::startSession();

$router = new Router();

// Auth & Root Routes
$router->get('', AuthController::class, 'index');
$router->match(['GET', 'POST'], 'login', AuthController::class, 'login');
$router->match(['GET', 'POST'], 'register', AuthController::class, 'register');
$router->get('logout', AuthController::class, 'logout');
$router->get('demo', AuthController::class, 'demo');
$router->post('reset-demo', AuthController::class, 'resetDemo');

// Admin Routes
$router->get('admin/dashboard', AdminController::class, 'dashboard');
$router->get('admin/manajemen-ujian', AdminController::class, 'manajemenUjian');
$router->post('admin/api/exams/save', AdminController::class, 'apiSaveExam');
$router->post('admin/api/exams/delete', AdminController::class, 'apiDeleteExam');

$router->match(['GET', 'POST'], 'admin/setting-ujian', AdminController::class, 'settingUjian');

$router->get('admin/bank-soal', AdminController::class, 'bankSoal');
$router->post('admin/api/questions/save', AdminController::class, 'apiSaveQuestion');
$router->post('admin/api/questions/delete', AdminController::class, 'apiDeleteQuestion');
$router->post('admin/api/questions/import', AdminController::class, 'apiImportQuestions');
$router->get('admin/input-soal', AdminController::class, 'inputSoal');

$router->get('admin/data-peserta', AdminController::class, 'dataPeserta');
$router->post('admin/api/participants/save', AdminController::class, 'apiSaveParticipant');
$router->post('admin/api/participants/delete', AdminController::class, 'apiDeleteParticipant');

$router->get('admin/hasil-laporan', AdminController::class, 'hasilLaporan');
$router->get('admin/jadwal-ujian', AdminController::class, 'jadwalUjian');

$router->get('admin/manajemen-pengguna', AdminController::class, 'manajemenPengguna');
$router->post('admin/api/users/save', AdminController::class, 'apiSaveUser');
$router->post('admin/api/users/delete', AdminController::class, 'apiDeleteUser');

$router->match(['GET', 'POST'], 'admin/pengaturan', AdminController::class, 'pengaturan');

// Student Routes
$router->get('siswa/dashboard', StudentController::class, 'dashboard');
$router->get('siswa/ujian', StudentController::class, 'ujianSaya');
$router->get('siswa/hasil', StudentController::class, 'hasilUjian');
$router->get('siswa/jadwal', StudentController::class, 'jadwal');
$router->get('siswa/kerjakan', StudentController::class, 'pengerjaanSoal');
$router->post('siswa/api/submit', StudentController::class, 'submitUjian');

$router->dispatch();
