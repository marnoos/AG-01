<?php

use Core\Auth;

$user = $currentUser ?? Auth::user() ?? ['name' => 'Aulia Nabila', 'role' => 'Siswa', 'unit' => 'XII IPA 1'];
$initials = Auth::initials((string) ($user['name'] ?? 'AN'));
$schoolName = $settings['school_name'] ?? 'EduTest CBT';

$studentNav = [
    ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => '▦', 'route' => 'siswa/dashboard'],
    ['key' => 'ujian', 'label' => 'Ujian Saya', 'icon' => '▤', 'route' => 'siswa/ujian'],
    ['key' => 'hasil', 'label' => 'Hasil Ujian', 'icon' => '▥', 'route' => 'siswa/hasil'],
    ['key' => 'jadwal', 'label' => 'Jadwal', 'icon' => '◷', 'route' => 'siswa/jadwal'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= e($pageTitle ?? 'Portal Siswa — CBT') ?></title>
	<link rel="stylesheet" href="<?= e(asset_url('css/app.css')) ?>">
	<link rel="stylesheet" href="<?= e(asset_url('css/pages.css')) ?>">
</head>
<body>
	<div class="app-layout">
		<aside class="sidebar" aria-label="Navigasi utama siswa">
			<a class="brand" href="<?= e(route_url('siswa/dashboard')) ?>">
				<span class="brand-mark">E</span>
				<div>
					<strong>EduTest</strong>
					<small><?= e($schoolName) ?></small>
				</div>
			</a>

			<div class="nav-label">Menu Utama</div>
			<nav class="nav">
				<?php foreach ($studentNav as $item): ?>
					<a class="<?= ($activeMenu ?? '') === $item['key'] ? 'active' : '' ?>" href="<?= e(route_url($item['route'])) ?>">
						<span class="icon"><?= e($item['icon']) ?></span>
						<span><?= e($item['label']) ?></span>
					</a>
				<?php endforeach; ?>
			</nav>

			<div class="sidebar-bottom">
				<?php if (Auth::isAdmin()): ?>
					<div class="mode-switch-card">
						<strong>Anda sedang di Mode Siswa</strong>
						<p>Kembali ke panel administrator untuk mengelola ujian &amp; bank soal.</p>
						<a class="mode-btn" href="<?= e(route_url('admin/dashboard')) ?>">← Kembali ke Admin</a>
					</div>
				<?php else: ?>
					<div class="mode-switch-card">
						<strong>Butuh bantuan?</strong>
						<p>Hubungi pengawas jika mengalami kendala saat ujian berlangsung.</p>
						<a class="mode-btn" href="mailto:<?= e($settings['admin_email'] ?? 'admin@sekolah.sch.id') ?>">Hubungi Bantuan</a>
					</div>
				<?php endif; ?>

				<div class="profile-box">
					<div class="avatar"><?= e($initials) ?></div>
					<div>
						<strong><?= e($user['name'] ?? 'Siswa') ?></strong>
						<small><?= e(($user['role'] ?? 'Siswa') . ' · ' . ($user['unit'] ?? 'XII IPA 1')) ?></small>
					</div>
					<a class="logout-link" href="<?= e(route_url('logout')) ?>">Keluar</a>
				</div>
			</div>
		</aside>

		<div class="main-area">
			<header class="topbar">
				<div class="crumb">
					<?= e($breadcrumb[0] ?? 'Beranda') ?> &nbsp;/&nbsp; <b><?= e($breadcrumb[1] ?? 'Dashboard') ?></b>
				</div>
				<div class="top-actions">
					<?php if (Auth::isAdmin()): ?>
						<a class="top-pill" href="<?= e(route_url('admin/dashboard')) ?>">← Panel Admin</a>
					<?php endif; ?>
					<a class="top-pill" href="<?= e(route_url('siswa/kerjakan')) ?>">▶ Mulai Ujian Demo</a>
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
</body>
</html>
