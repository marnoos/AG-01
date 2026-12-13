<main class="card">
	<section class="welcome" aria-label="Informasi CBT">
		<div class="brand">
			<span class="mark" aria-hidden="true">✦</span>
			<span><?= e(strtoupper($schoolName ?? 'CBT SEKOLAH')) ?></span>
		</div>
		<div class="welcome-copy">
			<p class="eyebrow">Computer Based Test</p>
			<h1>Ujian lebih fokus, hasil lebih baik.</h1>
			<p>Masuk menggunakan akun yang telah diberikan sekolah untuk mengakses panel admin atau ruang ujian online.</p>
		</div>
		<div class="caption">Platform ujian digital sekolah · Arsitektur MVC &amp; PBO</div>
	</section>

	<section class="form-side" aria-labelledby="login-title">
		<div class="form-content">
			<h2 id="login-title">Selamat datang</h2>
			<p class="intro">Masuk untuk melanjutkan ke dashboard CBT.</p>

			<?php if (!empty($error)): ?>
				<div class="alert error"><?= e($error) ?></div>
			<?php elseif (!empty($flash)): ?>
				<div class="alert <?= e($flash['type'] ?? 'info') ?>"><?= e($flash['message'] ?? '') ?></div>
			<?php endif; ?>

			<form action="<?= e(route_url('login')) ?>" method="post">
				<div class="field">
					<label for="username">Username / Email / NISN</label>
					<input id="username" name="username" type="text" value="<?= e($oldUsername ?? '') ?>" placeholder="Masukkan username, email, atau NISN" autocomplete="username" required>
				</div>
				<div class="field">
					<label for="password">Password</label>
					<div class="password">
						<input id="password" name="password" type="password" placeholder="Masukkan password" autocomplete="current-password" required>
						<button class="toggle" type="button" aria-label="Tampilkan password" aria-pressed="false">Lihat</button>
					</div>
				</div>
				<div class="options">
					<label class="remember"><input type="checkbox" name="remember"> Ingat saya</label>
					<a href="<?= e(route_url('register')) ?>">Daftar akun baru</a>
				</div>
				<button class="submit" type="submit">Masuk ke CBT <span aria-hidden="true">→</span></button>
			</form>

			<div class="demo-box">
				<p class="demo-title">Masuk Cepat Prototype</p>
				<div class="demo-actions">
					<a class="demo-btn" href="<?= e(route_url('demo', ['role' => 'admin'])) ?>">⚙ Demo Admin</a>
					<a class="demo-btn" href="<?= e(route_url('demo', ['role' => 'siswa'])) ?>">🎓 Demo Siswa</a>
				</div>
			</div>

			<p class="note">
				Akun demo: <b>admin</b> / <code>admin123</code> atau <b>siswa</b> / <code>siswa123</code>.<br>
				Hubungi <a href="mailto:<?= e($adminEmail ?? 'admin@sekolah.sch.id') ?>">admin sekolah</a> jika ada kendala.
			</p>
		</div>
	</section>
</main>
