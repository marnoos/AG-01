document.addEventListener('DOMContentLoaded', () => {
	const cfg = window.EXAM_RUNNER_CONFIG;
	if (!cfg) return;

	const questions = cfg.questions || [];
	const storageKey = `cbt_draft_${cfg.examId}_${cfg.userId}`;
	let savedDraft = null;
	try {
		savedDraft = JSON.parse(sessionStorage.getItem(storageKey) || 'null');
	} catch (_) {
		savedDraft = null;
	}

	let current = 0;
	const answers = Array.isArray(savedDraft?.answers) && savedDraft.answers.length === questions.length
		? savedDraft.answers
		: Array(questions.length).fill(null);
	const flagged = Array.isArray(savedDraft?.flagged) && savedDraft.flagged.length === questions.length
		? savedDraft.flagged
		: Array(questions.length).fill(false);

	let remaining = Number(cfg.durationMinutes || 60) * 60;
	let completed = false;

	const $ = (id) => document.getElementById(id);

	function saveDraft() {
		try {
			sessionStorage.setItem(storageKey, JSON.stringify({ answers, flagged }));
		} catch (_) {}
	}

	function render() {
		if (!questions.length) {
			$('question-content').innerHTML = '<p class="question-text">Belum ada soal aktif untuk ujian ini.</p>';
			return;
		}

		const q = questions[current];
		$('question-number').textContent = current + 1;
		$('question-type').textContent = q.type || 'Pilihan Ganda';
		$('question-content').innerHTML = '<p class="question-text"></p><div class="answers"></div>';
		$('question-content').querySelector('.question-text').textContent = q.text;

		const answerBox = $('question-content').querySelector('.answers');
		(q.options || []).forEach((option, index) => {
			const button = document.createElement('button');
			button.type = 'button';
			button.className = 'answer' + (answers[current] === index ? ' selected' : '');
			button.setAttribute('aria-pressed', answers[current] === index ? 'true' : 'false');

			const key = document.createElement('span');
			key.className = 'choice-key';
			key.textContent = String.fromCharCode(65 + index);

			const text = document.createElement('span');
			text.className = 'answer-text';
			text.textContent = option;

			button.append(key, text);
			button.addEventListener('click', () => {
				answers[current] = index;
				saveDraft();
				render();
			});
			answerBox.appendChild(button);
		});

		$('prev-btn').disabled = current === 0;
		$('next-btn').innerHTML = current === questions.length - 1
			? 'Selesai <svg viewBox="0 0 24 24" fill="none"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>'
			: 'Selanjutnya <svg viewBox="0 0 24 24" fill="none"><path d="m9 18 6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';

		$('flag-btn').classList.toggle('active', flagged[current]);
		$('flag-btn').querySelector('span').textContent = flagged[current] ? 'Hapus tanda ragu-ragu' : 'Tandai ragu-ragu';
		renderNavigation();
	}

	function renderNavigation() {
		const answeredCount = answers.filter((a) => a !== null).length;
		$('answered-label').textContent = `${answeredCount}/${questions.length} terjawab`;
		$('progress-bar').style.width = `${questions.length ? (answeredCount / questions.length) * 100 : 0}%`;

		const grid = $('number-grid');
		grid.innerHTML = '';
		questions.forEach((_, index) => {
			const button = document.createElement('button');
			button.type = 'button';
			button.className = 'number'
				+ (index === current ? ' current' : '')
				+ (flagged[index] ? ' flagged' : answers[index] !== null ? ' answered' : '');
			button.textContent = index + 1;
			button.setAttribute(
				'aria-label',
				`Soal ${index + 1}${answers[index] !== null ? ', terjawab' : ', belum dijawab'}${flagged[index] ? ', ditandai ragu-ragu' : ''}`
			);
			button.addEventListener('click', () => {
				current = index;
				render();
			});
			grid.appendChild(button);
		});
	}

	function openSubmit() {
		$('confirm-answered').textContent = `${answers.filter((a) => a !== null).length} dari ${questions.length}`;
		$('confirm-overlay').classList.add('show');
		$('cancel-submit').focus();
	}

	async function submitExam() {
		if (completed) return;
		completed = true;
		$('confirm-overlay').classList.remove('show');

		try {
			const res = await fetch(cfg.submitUrl, {
				method: 'POST',
				headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
				body: JSON.stringify({ exam_id: cfg.examId, answers }),
			});
			const data = await res.json();
			sessionStorage.removeItem(storageKey);

			if (!res.ok || !data.ok) {
				throw new Error(data.message || 'Gagal mengirim jawaban.');
			}

			const g = data.grading;
			if (data.showScore) {
				$('result-score').textContent = `${g.score}%`;
				$('result-correct').textContent = `${g.correct} soal`;
				$('result-wrong').textContent = `${g.wrong} soal`;
				$('result-unanswered').textContent = `${g.unanswered} soal`;
			} else {
				$('result-score').textContent = 'Terkirim';
				$('result-correct').textContent = 'Disimpan';
				$('result-wrong').textContent = '-';
				$('result-unanswered').textContent = `${g.unanswered} soal`;
			}
			$('result-overlay').classList.add('show');
		} catch (err) {
			completed = false;
			alert(err.message);
		}
	}

	$('prev-btn').addEventListener('click', () => {
		if (current > 0) { current--; render(); }
	});
	$('next-btn').addEventListener('click', () => {
		if (current < questions.length - 1) { current++; render(); } else openSubmit();
	});
	$('flag-btn').addEventListener('click', () => {
		flagged[current] = !flagged[current];
		saveDraft();
		render();
	});
	$('submit-btn').addEventListener('click', openSubmit);
	$('cancel-submit').addEventListener('click', () => $('confirm-overlay').classList.remove('show'));
	$('confirm-submit').addEventListener('click', submitExam);

	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape') {
			$('confirm-overlay').classList.remove('show');
		}
		const maxOpt = (questions[current]?.options?.length || 4);
		if (!completed && !event.altKey && !event.ctrlKey && !event.metaKey && /^[1-5]$/.test(event.key) && Number(event.key) <= maxOpt && !['INPUT', 'TEXTAREA'].includes(document.activeElement.tagName)) {
			answers[current] = Number(event.key) - 1;
			saveDraft();
			render();
		}
	});

	function updateClock() {
		const minutes = Math.floor(remaining / 60).toString().padStart(2, '0');
		const seconds = (remaining % 60).toString().padStart(2, '0');
		$('clock').textContent = `${minutes}:${seconds}`;
		$('clock').style.color = remaining <= 300 ? 'var(--red)' : '';
		if (remaining <= 0) { submitExam(); return; }
		remaining--;
	}

	$('total-count').textContent = questions.length;
	render();
	updateClock();
	setInterval(() => { if (!completed) updateClock(); }, 1000);
});
