document.addEventListener('DOMContentLoaded', () => {
	const password = document.getElementById('password');
	const toggle = document.querySelector('.toggle');

	if (password && toggle) {
		toggle.addEventListener('click', () => {
			const visible = password.type === 'text';
			password.type = visible ? 'password' : 'text';
			toggle.textContent = visible ? 'Lihat' : 'Sembunyikan';
			toggle.setAttribute('aria-label', visible ? 'Tampilkan password' : 'Sembunyikan password');
			toggle.setAttribute('aria-pressed', String(!visible));
		});
	}

	const registerForm = document.getElementById('registerForm');
	const confirmInput = document.getElementById('konfirmasi-password');
	if (registerForm && password && confirmInput) {
		const checkMatch = () => {
			if (confirmInput.value && confirmInput.value !== password.value) {
				confirmInput.setCustomValidity('Konfirmasi kata sandi harus sama dengan kata sandi.');
			} else {
				confirmInput.setCustomValidity('');
			}
		};
		password.addEventListener('input', checkMatch);
		confirmInput.addEventListener('input', checkMatch);
	}
});
