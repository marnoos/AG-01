document.addEventListener('DOMContentLoaded', () => {
	// 1. Setting Ujian
	const examSettingForm = document.getElementById('examSettingForm');
	if (examSettingForm) {
		const summaryMap = {
			examName: 'sumName',
			subject: 'sumSubject',
			class: 'sumClass',
			questionSet: 'sumQuestions',
			duration: 'sumDuration',
			passScore: 'sumPass',
		};

		const updateSummary = () => {
			Object.entries(summaryMap).forEach(([name, id]) => {
				const input = examSettingForm.elements[name];
				if (!input) return;
				let value = input.value.trim();
				if (name === 'duration') value = value ? `${value} menit` : '—';
				if (name === 'passScore') value = `${value || '—'} / 100`;
				const target = document.getElementById(id);
				if (target) target.textContent = value || 'Belum dipilih';
			});
		};

		examSettingForm.addEventListener('input', updateSummary);
		examSettingForm.addEventListener('change', updateSummary);
		examSettingForm.addEventListener('reset', () => setTimeout(updateSummary, 0));

		const examSelector = document.getElementById('selectExamId');
		if (examSelector) {
			examSelector.addEventListener('change', () => {
				window.location.href = `${examSelector.dataset.baseUrl}&id=${encodeURIComponent(examSelector.value)}`;
			});
		}

		examSettingForm.addEventListener('submit', async (e) => {
			e.preventDefault();
			const payload = {
				exam_id: examSettingForm.elements.exam_id.value,
				examName: examSettingForm.elements.examName.value,
				subject: examSettingForm.elements.subject.value,
				class: examSettingForm.elements.class.value,
				questionSet: examSettingForm.elements.questionSet.value,
				startAt: examSettingForm.elements.startAt.value,
				endAt: examSettingForm.elements.endAt.value,
				duration: examSettingForm.elements.duration.value,
				attempts: examSettingForm.elements.attempts.value,
				passScore: examSettingForm.elements.passScore.value,
				lateAccess: examSettingForm.elements.lateAccess.value,
				instructions: examSettingForm.elements.instructions.value,
				shuffleQuestions: examSettingForm.elements.shuffleQuestions.checked,
				shuffleAnswers: examSettingForm.elements.shuffleAnswers.checked,
				showScore: examSettingForm.elements.showScore.checked,
				requireSeb: examSettingForm.elements.requireSeb.checked,
				monitorTabs: examSettingForm.elements.monitorTabs.checked,
				restrictClipboard: examSettingForm.elements.restrictClipboard.checked,
				requireFullscreen: examSettingForm.elements.requireFullscreen.checked,
			};

			try {
				const res = await CBT.apiPost(examSettingForm.action, payload);
				updateSummary();
				CBT.toast(res.message);
			} catch (err) {
				CBT.toast(err.message);
			}
		});

		updateSummary();
	}

	// 2. Pengaturan Sistem
	const sysForm = document.getElementById('systemSettingsForm');
	if (sysForm) {
		const tabs = [...document.querySelectorAll('.tabs-card button')];
		tabs.forEach((tab) => {
			tab.addEventListener('click', () => {
				tabs.forEach((item) => item.classList.remove('active'));
				tab.classList.add('active');
				const target = document.getElementById(tab.dataset.section);
				if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
			});
		});

		const saveSystem = async (e) => {
			if (e) e.preventDefault();
			const payload = {
				school_name: document.getElementById('school').value,
				admin_email: document.getElementById('email').value,
				phone: document.getElementById('phone').value,
				timezone: document.getElementById('timezone').value,
				language: document.getElementById('language').value,
				default_duration: document.getElementById('duration').value,
				default_pass_score: document.getElementById('pass').value,
				default_order: document.getElementById('order').value,
				default_attempt: document.getElementById('attempt').value,
				fullscreen_proctoring: document.getElementById('swFullscreen').checked,
				show_result_after: document.getElementById('swShowResult').checked,
				notify_on_submit: document.getElementById('swNotifySubmit').checked,
				weekly_digest: document.getElementById('swWeekly').checked,
				two_factor: document.getElementById('swTwoFactor').checked,
				session_timeout: document.getElementById('sessionTimeout').value,
			};

			try {
				const res = await CBT.apiPost(sysForm.action, payload);
				CBT.toast(res.message);
			} catch (err) {
				CBT.toast(err.message);
			}
		};

		sysForm.addEventListener('submit', saveSystem);
		document.querySelectorAll('.save-system-btn').forEach((btn) => {
			btn.addEventListener('click', saveSystem);
		});
	}
});
