<main class="register-card">
	<div class="brand-mark" aria-hidden="true">A</div>
	<h1>Buat akun baru</h1>
	<p class="intro">Daftar sebagai peserta ujian CBT. Akun akan langsung aktif dan terhubung ke data peserta.</p>

	<?php if (!empty($error)): ?>
		<div class="alert error"><?= e($error) ?></div>
	<?php endif; ?>

	<form id="registerForm" action="<?= e(route_url('register')) ?>" method="post">
		<div class="field">
			<label for="nama">Nama lengkap</label>
			<input id="nama" name="nama" type="text" value="<?= e($old['nama'] ?? '') ?>" placeholder="Nama lengkap Anda" autocomplete="name" required>
		</div>
		<div class="field">
			<label for="email">Alamat email</label>
			<input id="email" name="email" type="email" value="<?= e($old['email'] ?? '') ?>" placeholder="nama@email.com" autocomplete="email" required>
		</div>
		<div class="field">
			<label for="kelas">Kelas</label>
			<select id="kelas" name="kelas">
				<?php foreach (['X IPA 1', 'X IPA 2', 'XI IPA 1', 'XI IPS 1', 'XII IPA 1', 'XII IPA 2'] as $k): ?>
					<option value="<?= e($k) ?>" <?= ($old['kelas'] ?? '') === $k ? 'selected' : '' ?>><?= e($k) ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="field">
			<label for="password">Kata sandi</label>
			<input id="password" name="password" type="password" placeholder="Minimal 8 karakter" minlength="8" autocomplete="new-password" required>
		</div>
		<div class="field">
			<label for="konfirmasi-password">Konfirmasi kata sandi</label>
			<input id="konfirmasi-password" name="konfirmasi_password" type="password" placeholder="Ulangi kata sandi" minlength="8" autocomplete="new-password" required>
		</div>
		<div class="terms">
			<input id="persetujuan" name="persetujuan" type="checkbox" required>
			<label for="persetujuan">Saya menyetujui Syarat dan Ketentuan serta Kebijakan Privasi CBT Sekolah.</label>
		</div>
		<button class="submit" type="submit">Daftar sekarang</button>
	</form>

	<p class="signin">Sudah punya akun? <a href="<?= e(route_url('login')) ?>">Masuk</a></p>
</main>
