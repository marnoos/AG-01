<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Halaman Tidak Ditemukan</title>
	<link rel="stylesheet" href="<?= e(asset_url('css/auth.css')) ?>">
</head>
<body>
	<main class="register-card" style="text-align:center">
		<div class="brand-mark" style="margin:0 auto 18px">404</div>
		<h1>Halaman tidak ditemukan</h1>
		<p class="intro">Rute <code><?= e($route ?? '') ?></code> tidak tersedia di sistem CBT.</p>
		<a class="submit" style="display:inline-grid;place-items:center;text-decoration:none" href="<?= e(route_url('')) ?>">Kembali ke Beranda</a>
	</main>
</body>
</html>
