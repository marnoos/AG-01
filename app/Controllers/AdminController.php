<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\ExamSetting;
use App\Models\Participant;
use App\Models\Question;
use App\Models\SystemSetting;
use App\Models\User;
use Core\Auth;
use Core\Controller;

class AdminController extends Controller
{
    public function dashboard(): void
    {
        $this->requireAdmin();

        $examModel = new Exam();
        $participantModel = new Participant();
        $questionModel = new Question();
        $resultModel = new ExamResult();
        $settings = (new SystemSetting())->get();

        $exams = $examModel->all();
        $results = $resultModel->all();

        $totalExams = count($exams);
        $activeExams = $examModel->countByStatus('Berlangsung');
        $scheduledExams = $examModel->countByStatus('Akan Datang');
        $finishedExams = $examModel->countByStatus('Selesai');
        $draftExams = $examModel->countByStatus('Draft');

        $this->render('admin/dashboard', [
            'pageTitle' => 'Dashboard Admin — CBT',
            'activeMenu' => 'dashboard',
            'breadcrumb' => ['Halaman', 'Dashboard'],
            'settings' => $settings,
            'stats' => [
                'totalParticipants' => $participantModel->count(),
                'activeExams' => $activeExams,
                'totalQuestions' => $questionModel->count(),
                'averageScore' => $resultModel->averageScore(),
                'passRate' => $resultModel->passRate((int) ($settings['default_pass_score'] ?? 75)),
                'totalExams' => $totalExams,
                'finishedExams' => $finishedExams,
                'scheduledExams' => $scheduledExams,
                'draftExams' => $draftExams,
            ],
            'exams' => $exams,
            'resultsCount' => count($results),
        ], 'admin');
    }

    public function manajemenUjian(): void
    {
        $this->requireAdmin();
        $examModel = new Exam();
        $exams = $examModel->all();

        $this->render('admin/manajemen_ujian', [
            'pageTitle' => 'Manajemen Ujian | Admin CBT',
            'activeMenu' => 'manajemen_ujian',
            'breadcrumb' => ['Akademik', 'Manajemen Ujian'],
            'exams' => $exams,
            'settings' => (new SystemSetting())->get(),
        ], 'admin');
    }

    public function apiSaveExam(): void
    {
        $this->requireAdmin();
        $payload = $this->input();
        $examModel = new Exam();

        $errors = $examModel->validate($payload);
        if (!empty($errors)) {
            $this->json(['ok' => false, 'message' => reset($errors), 'errors' => $errors], 422);
        }

        $id = trim((string) ($payload['id'] ?? ''));
        $isoDate = (string) ($payload['iso_date'] ?? date('Y-m-d'));
        $timeStart = (string) ($payload['time_start'] ?? '08:00');
        $duration = max(1, (int) ($payload['duration'] ?? 90));
        $endTime = Exam::calculateEndTime($timeStart, $duration);

        $record = [
            'name' => trim((string) $payload['name']),
            'subject' => trim((string) $payload['subject']),
            'kelas' => trim((string) ($payload['kelas'] ?? 'Semua kelas')),
            'room' => trim((string) ($payload['room'] ?? 'Online CBT')),
            'iso_date' => $isoDate,
            'date_label' => Exam::formatDateLabel($isoDate),
            'time_start' => $timeStart,
            'time_range' => $timeStart . ' - ' . $endTime,
            'duration' => $duration,
            'status' => (string) ($payload['status'] ?? 'Draft'),
            'question_set' => trim((string) ($payload['question_set'] ?? 'Paket A')),
        ];

        if ($id !== '' && ($existing = $examModel->find($id)) !== null) {
            $record['id'] = $id;
            $record['participants'] = (int) ($existing['participants'] ?? 0);
            $record['progress'] = (int) ($existing['progress'] ?? 0);
            $saved = $examModel->update($id, $record);
            $message = 'Perubahan ujian berhasil disimpan.';
        } else {
            $record['id'] = $examModel->nextId();
            $record['participants'] = (int) ($payload['participants'] ?? 0);
            $record['progress'] = $record['status'] === 'Selesai' ? 100 : ($record['status'] === 'Berlangsung' ? 35 : 0);
            $record['created_by'] = Auth::user()['id'] ?? null;
            $saved = $examModel->create($record);
            $message = 'Ujian baru berhasil ditambahkan.';
        }

        $this->json(['ok' => true, 'message' => $message, 'exam' => $saved, 'exams' => $examModel->all()]);
    }

    public function apiDeleteExam(): void
    {
        $this->requireAdmin();
        $payload = $this->input();
        $id = (string) ($payload['id'] ?? '');
        $examModel = new Exam();

        if (!$examModel->delete($id)) {
            $this->json(['ok' => false, 'message' => 'Ujian tidak ditemukan.'], 404);
        }

        $this->json(['ok' => true, 'message' => 'Ujian berhasil dihapus.', 'exams' => $examModel->all()]);
    }

    public function settingUjian(): void
    {
        $this->requireAdmin();
        $examModel = new Exam();
        $settingModel = new ExamSetting();
        $exams = $examModel->all();

        $payload = $this->isPost() ? $this->input() : [];
        $selectedExamId = (string) ($payload['exam_id'] ?? $_GET['id'] ?? ($exams[0]['id'] ?? 'UJ-2025-001'));

        if ($this->isPost()) {
            if ($examModel->find($selectedExamId) === null) {
                if ($this->isJsonRequest()) {
                    $this->json(['ok' => false, 'message' => 'Ujian yang dipilih tidak ditemukan.'], 404);
                }
                $this->setFlash('warning', 'Ujian yang dipilih tidak ditemukan.');
                $this->redirect('admin/setting-ujian');
            }

            $saved = $settingModel->saveForExam($selectedExamId, $payload);

            if ($this->isJsonRequest()) {
                $this->json(['ok' => true, 'message' => 'Pengaturan ujian berhasil disimpan.', 'setting' => $saved]);
            }

            $this->setFlash('success', 'Pengaturan ujian berhasil disimpan.');
            $this->redirect('admin/setting-ujian', ['id' => $selectedExamId]);
        }

        $this->render('admin/setting_ujian', [
            'pageTitle' => 'Pengaturan Ujian — Admin CBT',
            'activeMenu' => 'setting_ujian',
            'breadcrumb' => ['Dashboard', 'Setting Ujian'],
            'exams' => $exams,
            'selectedExamId' => $selectedExamId,
            'examSetting' => $settingModel->forExam($selectedExamId),
            'settings' => (new SystemSetting())->get(),
        ], 'admin');
    }

    public function bankSoal(): void
    {
        $this->requireAdmin();
        $questionModel = new Question();
        $examModel = new Exam();

        $this->render('admin/bank_soal', [
            'pageTitle' => 'Bank Soal | Admin CBT',
            'activeMenu' => 'bank_soal',
            'breadcrumb' => ['Menu Utama', 'Bank Soal'],
            'questions' => $questionModel->all(),
            'subjects' => $questionModel->subjects(),
            'exams' => $examModel->all(),
            'settings' => (new SystemSetting())->get(),
        ], 'admin');
    }

    public function apiSaveQuestion(): void
    {
        $this->requireAdmin();
        $payload = $this->input();
        $questionModel = new Question();

        $errors = $questionModel->validate($payload);
        if (!empty($errors)) {
            $this->json(['ok' => false, 'message' => reset($errors), 'errors' => $errors], 422);
        }

        $id = trim((string) ($payload['id'] ?? ''));
        $subject = trim((string) $payload['subject']);
        $options = $payload['options'] ?? [];
        if (!is_array($options) || empty($options)) {
            $options = ['Pilihan A', 'Pilihan B', 'Pilihan C', 'Pilihan D'];
        }
        $options = array_values(array_map(fn($o) => trim((string) $o), $options));

        $record = [
            'exam_id' => trim((string) ($payload['exam_id'] ?? '')),
            'subject' => $subject,
            'topic' => trim((string) ($payload['topic'] ?? 'Umum')),
            'text' => trim((string) $payload['text']),
            'options' => $options,
            'correct' => min(max(0, (int) ($payload['correct'] ?? 0)), max(0, count($options) - 1)),
            'points' => max(1, (int) ($payload['points'] ?? 10)),
            'level' => (string) ($payload['level'] ?? 'Sedang'),
            'type' => (string) ($payload['type'] ?? 'Pilihan Ganda'),
            'status' => (string) ($payload['status'] ?? 'Aktif'),
        ];

        if ($id !== '' && ($existing = $questionModel->find($id)) !== null) {
            $record['id'] = $id;
            $record['code'] = $existing['code'] ?? $questionModel->nextCode($subject);
            $saved = $questionModel->update($id, $record);
            $message = 'Soal berhasil diperbarui.';
        } else {
            $record['id'] = $questionModel->nextId();
            $record['code'] = trim((string) ($payload['code'] ?? '')) ?: $questionModel->nextCode($subject);
            $saved = $questionModel->create($record);
            $message = 'Soal berhasil ditambahkan ke Bank Soal.';
        }

        $this->json(['ok' => true, 'message' => $message, 'question' => $saved, 'questions' => $questionModel->all()]);
    }

    public function apiDeleteQuestion(): void
    {
        $this->requireAdmin();
        $payload = $this->input();
        $id = (string) ($payload['id'] ?? '');
        $questionModel = new Question();

        if (!$questionModel->delete($id)) {
            $this->json(['ok' => false, 'message' => 'Soal tidak ditemukan.'], 404);
        }

        $this->json(['ok' => true, 'message' => 'Soal berhasil dihapus.', 'questions' => $questionModel->all()]);
    }

    public function apiImportQuestions(): void
    {
        $this->requireAdmin();
        $payload = $this->input();
        $items = $payload['items'] ?? [];
        if (!is_array($items) || empty($items)) {
            $this->json(['ok' => false, 'message' => 'Tidak ada baris soal valid untuk diimpor.'], 422);
        }

        $questionModel = new Question();
        $imported = 0;
        foreach ($items as $item) {
            $text = trim((string) ($item['text'] ?? ''));
            if ($text === '') {
                continue;
            }
            $subject = trim((string) ($item['subject'] ?? 'Umum')) ?: 'Umum';
            $questionModel->create([
                'id' => $questionModel->nextId(),
                'code' => $questionModel->nextCode($subject),
                'exam_id' => trim((string) ($item['exam_id'] ?? '')),
                'subject' => $subject,
                'topic' => trim((string) ($item['topic'] ?? 'Import CSV')),
                'text' => $text,
                'options' => $item['options'] ?? ['A', 'B', 'C', 'D'],
                'correct' => max(0, (int) ($item['correct'] ?? 0)),
                'points' => max(1, (int) ($item['points'] ?? 10)),
                'level' => (string) ($item['level'] ?? 'Sedang'),
                'type' => 'Pilihan Ganda',
                'status' => 'Aktif',
            ]);
            $imported++;
        }

        $this->json([
            'ok' => true,
            'message' => "{$imported} soal berhasil diimpor ke Bank Soal.",
            'imported' => $imported,
            'questions' => $questionModel->all(),
        ]);
    }

    public function inputSoal(): void
    {
        $this->requireAdmin();
        $examModel = new Exam();
        $questionModel = new Question();
        $editId = (string) ($_GET['id'] ?? '');
        $editingQuestion = $editId !== '' ? $questionModel->find($editId) : null;
        $selectedExamId = (string) ($_GET['exam_id'] ?? ($editingQuestion['exam_id'] ?? ''));

        $this->render('admin/input_soal', [
            'pageTitle' => 'Input Soal — Admin CBT',
            'activeMenu' => 'input_soal',
            'breadcrumb' => ['Manajemen Soal', 'Input Soal'],
            'exams' => $examModel->all(),
            'editingQuestion' => $editingQuestion,
            'selectedExamId' => $selectedExamId,
            'totalQuestions' => $questionModel->count(),
            'settings' => (new SystemSetting())->get(),
        ], 'admin');
    }

    public function dataPeserta(): void
    {
        $this->requireAdmin();
        $participantModel = new Participant();

        $this->render('admin/data_peserta', [
            'pageTitle' => 'Data Peserta | CBT Admin',
            'activeMenu' => 'data_peserta',
            'breadcrumb' => ['Manajemen Data', 'Data Peserta'],
            'participants' => $participantModel->all(),
            'settings' => (new SystemSetting())->get(),
        ], 'admin');
    }

    public function apiSaveParticipant(): void
    {
        $this->requireAdmin();
        $payload = $this->input();
        $participantModel = new Participant();

        $editingId = trim((string) ($payload['editing_id'] ?? ''));
        $id = trim((string) ($payload['id'] ?? ''));
        if ($id === '') {
            $id = $participantModel->nextId();
        }
        $payload['id'] = $id;

        $errors = $participantModel->validate($payload);
        if (!empty($errors)) {
            $this->json(['ok' => false, 'message' => reset($errors), 'errors' => $errors], 422);
        }

        $existingWithSameId = $participantModel->find($id);
        if ($existingWithSameId !== null && $editingId !== $id) {
            $this->json(['ok' => false, 'message' => 'Nomor peserta sudah terdaftar.'], 422);
        }

        $email = trim((string) $payload['email']);
        if ($participantModel->emailExists($email, $editingId !== '' ? $editingId : null)) {
            $this->json(['ok' => false, 'message' => 'Email peserta sudah terdaftar.'], 422);
        }

        $record = [
            'id' => $id,
            'name' => trim((string) $payload['name']),
            'class' => trim((string) ($payload['class'] ?? 'XII IPA 1')),
            'email' => trim((string) $payload['email']),
            'status' => (string) ($payload['status'] ?? 'Aktif'),
        ];

        if ($editingId !== '' && ($existing = $participantModel->find($editingId)) !== null) {
            $saved = $participantModel->update($editingId, $record);
            $message = 'Data peserta berhasil diperbarui.';
        } else {
            $record['registered_date'] = date('Y-m-d');
            $saved = $participantModel->create($record);
            $message = 'Peserta baru berhasil ditambahkan.';
        }

        $this->json(['ok' => true, 'message' => $message, 'participant' => $saved, 'participants' => $participantModel->all()]);
    }

    public function apiDeleteParticipant(): void
    {
        $this->requireAdmin();
        $payload = $this->input();
        $id = (string) ($payload['id'] ?? '');
        $participantModel = new Participant();

        if (!$participantModel->delete($id)) {
            $this->json(['ok' => false, 'message' => 'Peserta tidak ditemukan.'], 404);
        }

        $this->json(['ok' => true, 'message' => 'Peserta telah dihapus.', 'participants' => $participantModel->all()]);
    }

    public function hasilLaporan(): void
    {
        $this->requireAdmin();
        $resultModel = new ExamResult();
        $examModel = new Exam();
        $settings = (new SystemSetting())->get();

        $results = $resultModel->all();
        $passScore = (int) ($settings['default_pass_score'] ?? 75);

        $this->render('admin/hasil_laporan', [
            'pageTitle' => 'Hasil & Laporan — CBT Admin',
            'activeMenu' => 'hasil_laporan',
            'breadcrumb' => ['Dashboard', 'Hasil & Laporan'],
            'results' => $results,
            'exams' => $examModel->all(),
            'averageScore' => $resultModel->averageScore(),
            'passRate' => $resultModel->passRate($passScore),
            'finishedExams' => $examModel->countByStatus('Selesai'),
            'totalExams' => $examModel->count(),
            'settings' => $settings,
        ], 'admin');
    }

    public function jadwalUjian(): void
    {
        $this->requireAdmin();
        $examModel = new Exam();

        $this->render('admin/jadwal_ujian', [
            'pageTitle' => 'Jadwal Ujian | Admin CBT',
            'activeMenu' => 'jadwal_ujian',
            'breadcrumb' => ['Akademik', 'Jadwal Ujian'],
            'exams' => $examModel->all(),
            'settings' => (new SystemSetting())->get(),
        ], 'admin');
    }

    public function manajemenPengguna(): void
    {
        $this->requireAdmin();
        $userModel = new User();

        // Jangan kirim password hash ke view
        $safeUsers = array_map(function (array $u) {
            unset($u['password']);
            return $u;
        }, $userModel->all());

        $this->render('admin/manajemen_pengguna', [
            'pageTitle' => 'Manajemen Pengguna — CBT Admin',
            'activeMenu' => 'manajemen_pengguna',
            'breadcrumb' => ['Pengaturan', 'Manajemen Pengguna'],
            'users' => $safeUsers,
            'settings' => (new SystemSetting())->get(),
        ], 'admin');
    }

    public function apiSaveUser(): void
    {
        $this->requireAdmin();
        $payload = $this->input();
        $userModel = new User();

        $errors = $userModel->validate($payload);
        if (!empty($errors)) {
            $this->json(['ok' => false, 'message' => reset($errors), 'errors' => $errors], 422);
        }

        $id = trim((string) ($payload['id'] ?? ''));
        $email = trim((string) $payload['email']);

        if ($userModel->emailExists($email, $id !== '' ? $id : null)) {
            $this->json(['ok' => false, 'message' => 'Email sudah terdaftar pada pengguna lain.'], 422);
        }

        $fields = [
            'name' => trim((string) $payload['name']),
            'email' => $email,
            'role' => (string) ($payload['role'] ?? 'Siswa'),
            'status' => (string) ($payload['status'] ?? 'Aktif'),
            'unit' => trim((string) ($payload['unit'] ?? '—')) ?: '—',
        ];

        if ($id !== '' && ($existing = $userModel->find($id)) !== null) {
            $saved = $userModel->update($id, $fields);
            $message = 'Data pengguna berhasil diperbarui.';
        } else {
            $defaultPass = $fields['role'] === 'Siswa' ? 'siswa123' : 'admin123';
            $fields['id'] = $userModel->nextId();
            $baseUsername = preg_replace('/[^a-z0-9._-]/', '', strtolower(explode('@', $email)[0])) ?: 'user';
            $fields['username'] = $userModel->findByCredential($baseUsername) ? ($baseUsername . '_' . random_int(100, 999)) : $baseUsername;
            $fields['password'] = password_hash($defaultPass, PASSWORD_DEFAULT);
            $fields['last_active'] = 'Belum pernah';
            $saved = $userModel->create($fields);
            $message = 'Pengguna berhasil ditambahkan.';
        }

        if ($saved) {
            unset($saved['password']);
        }

        $safeUsers = array_map(function (array $u) {
            unset($u['password']);
            return $u;
        }, $userModel->all());

        $this->json(['ok' => true, 'message' => $message, 'user' => $saved, 'users' => $safeUsers]);
    }

    public function apiDeleteUser(): void
    {
        $this->requireAdmin();
        $payload = $this->input();
        $id = (string) ($payload['id'] ?? '');
        if ($id === (Auth::user()['id'] ?? '')) {
            $this->json(['ok' => false, 'message' => 'Tidak dapat menghapus akun yang sedang aktif login.'], 422);
        }

        $userModel = new User();

        if (!$userModel->delete($id)) {
            $this->json(['ok' => false, 'message' => 'Pengguna tidak ditemukan.'], 404);
        }

        $safeUsers = array_map(function (array $u) {
            unset($u['password']);
            return $u;
        }, $userModel->all());

        $this->json(['ok' => true, 'message' => 'Pengguna berhasil dihapus.', 'users' => $safeUsers]);
    }

    public function pengaturan(): void
    {
        $this->requireAdmin();
        $settingModel = new SystemSetting();

        if ($this->isPost()) {
            $payload = $this->input();
            $saved = $settingModel->save($payload);

            if ($this->isJsonRequest()) {
                $this->json(['ok' => true, 'message' => 'Pengaturan sistem berhasil disimpan.', 'settings' => $saved]);
            }

            $this->setFlash('success', 'Pengaturan sistem berhasil disimpan.');
            $this->redirect('admin/pengaturan');
        }

        $this->render('admin/pengaturan', [
            'pageTitle' => 'Pengaturan Admin CBT',
            'activeMenu' => 'pengaturan',
            'breadcrumb' => ['Panel Admin', 'Pengaturan'],
            'settings' => $settingModel->get(),
        ], 'admin');
    }
}
