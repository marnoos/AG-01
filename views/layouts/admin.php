<?php

use Core\Auth;

$user = $currentUser ?? Auth::user() ?? ['name' => 'Admin Sekolah', 'role' => 'Administrator'];
$initials = Auth::initials((string) ($user['name'] ?? 'AD'));
$schoolName = $settings['school_name'] ?? 'CBT Sekolah';

$mainNav = [
    ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => '▦', 'route' => 'admin/dashboard'],
    ['key' => 'manajemen_ujian', 'label' => 'Manajemen Ujian', 'icon' => '▤', 'route' => 'admin/manajemen-ujian'],
    ['key' => 'setting_ujian', 'label' => 'Setting Ujian', 'icon' => '⚙', 'route' => 'admin/setting-ujian'],
    ['key' => 'bank_soal', 'label' => 'Bank Soal', 'icon' => '▧', 'route' => 'admin/bank-soal'],
    ['key' => 'input_soal', 'label' => 'Input Soal', 'icon' => '✎', 'route' => 'admin/input-soal'],
    ['key' => 'data_peserta', 'label' => 'Data Peserta', 'icon' => '♙', 'route' => 'admin/data-peserta'],
    ['key' => 'hasil_laporan', 'label' => 'Hasil & Laporan', 'icon' => '▥', 'route' => 'admin/hasil-laporan'],
    ['key' => 'jadwal_ujian', 'label' => 'Jadwal Ujian', 'icon' => '◷', 'route' => 'admin/jadwal-ujian'],
];

$prefNav = [
    ['key' => 'manajemen_pengguna', 'label' => 'Manajemen Pengguna', 'icon' => '♧', 'route' => 'admin/manajemen-pengguna'],
    ['key' => 'pengaturan', 'label' => 'Pengaturan', 'icon' => '⚙', 'route' => 'admin/pengaturan'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= e($pageTitle ?? 'Admin CBT') ?></title>
	<link rel="stylesheet" href="<?= e(asset_url('css/app.css')) ?>">
	<link rel="stylesheet" href="<?= e(asset_url('css/pages.css')) ?>">
</head>
<body>
	<div class="app-layout">
		<aside class="sidebar">
			<a class="brand" href="<?= e(route_url('admin/dashboard')) ?>">
				<div class="brand-mark">C</div>
				<div>
					<strong>CBT<span style="color:var(--blue)">.</span>PRO</strong>
					<small><?= e($schoolName) ?></small>
				</div>
			</a>

			<div class="nav-label">Menu Utama</div>
			<nav class="nav" aria-label="Menu utama admin">
				<?php foreach ($mainNav as $item): ?>
					<a class="<?= ($activeMenu ?? '') === $item['key'] ? 'active' : '' ?>" href="<?= e(route_url($item['route'])) ?>">
						<span class="icon"><?= e($item['icon']) ?></span>
						<span><?= e($item['label']) ?></span>
					</a>
				<?php endforeach; ?>
			</nav>

			<div class="nav-label" style="margin-top:10px">Preferensi</div>
			<nav class="nav" aria-label="Menu preferensi">
				<?php foreach ($prefNav as $item): ?>
					<a class="<?= ($activeMenu ?? '') === $item['key'] ? 'active' : '' ?>" href="<?= e(route_url($item['route'])) ?>">
						<span class="icon"><?= e($item['icon']) ?></span>
						<span><?= e($item['label']) ?></span>
					</a>
				<?php endforeach; ?>
			</nav>

			<div class="sidebar-bottom">
				<div class="mode-switch-card">
					<strong>Pratinjau Portal Siswa</strong>
					<p>Uji coba tampilan &amp; pengerjaan soal dari sisi peserta.</p>
					<a class="mode-btn" href="<?= e(route_url('siswa/dashboard')) ?>">Buka Mode Siswa →</a>
				</div>
				<div class="profile-box">
					<div class="avatar"><?= e($initials) ?></div>
					<div>
						<strong><?= e($user['name'] ?? 'Admin') ?></strong>
						<small><?= e($user['role'] ?? 'Administrator') ?></small>
					</div>
					<a class="logout-link" href="<?= e(route_url('logout')) ?>" title="Keluar">Keluar</a>
				</div>
			</div>
		</aside>

		<div class="main-area">
			<header class="topbar">
				<div class="crumb">
					<?= e($breadcrumb[0] ?? 'Admin') ?> &nbsp;/&nbsp; <b><?= e($breadcrumb[1] ?? 'Dashboard') ?></b>
				</div>
				<div class="top-actions">
					<a class="top-pill" href="<?= e(route_url('siswa/kerjakan')) ?>">▶ Simulasi Ujian</a>
					<a class="top-pill" href="<?= e(route_url('siswa/dashboard')) ?>">Mode Siswa</a>
					<button class="icon-btn" type="button" onclick="CBT.toast('Semua sistem berjalan normal.')" aria-label="Notifikasi">♧<i class="dot"></i></button>
				</div>
			</header>

			<main class="content">
				<?php if (!empty($flash)): ?>
					<div class="flash-banner <?= e($flash['type'] ?? 'info') ?>">
						<span><?= e($flash['message'] ?? '') ?></span>
					</div>
				<?php endif; ?>

				<?= $content ?>
			</main>
		</div>
	</div>

	<div class="toast" id="toast" role="status" aria-live="polite"></div>
	<script src="<?= e(asset_url('js/app.js')) ?>"></script>
	<?php foreach ($scripts ?? [] as $script): ?>
		<script src="<?= e(asset_url('js/' . $script)) ?>"></script>
	<?php endforeach; ?>
</body>
</html>
