<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\ExamSetting;
use App\Models\Question;
use App\Models\SystemSetting;
use Core\Auth;
use Core\Controller;
use Core\Database;

class StudentController extends Controller
{
    public function dashboard(): void
    {
        $this->requireAuth();
        $user = Auth::user();

        $examModel = new Exam();
        $resultModel = new ExamResult();
        $settings = (new SystemSetting())->get();

        $exams = array_values(array_filter(
            $examModel->all(),
            fn(array $e) => ($e['status'] ?? '') !== 'Draft'
        ));
        $myResults = $resultModel->byUser((string) ($user['id'] ?? ''));

        $avgScore = 0.0;
        if (!empty($myResults)) {
            $avgScore = round(array_sum(array_column($myResults, 'score')) / count($myResults), 1);
        }

        $totalTarget = max(1, count($exams));
        $completedExamIds = array_unique(array_column($myResults, 'exam_id'));
        $completedCount = count($completedExamIds);
        $progressPct = min(100, (int) round(($completedCount / $totalTarget) * 100));

        $this->render('student/dashboard', [
            'pageTitle' => 'Dashboard CBT | EduTest',
            'activeMenu' => 'dashboard',
            'breadcrumb' => ['Beranda', 'Dashboard'],
            'exams' => $exams,
            'myResults' => $myResults,
            'avgScore' => $avgScore,
            'completedCount' => $completedCount,
            'progressPct' => $progressPct,
            'settings' => $settings,
        ], 'student');
    }

    public function ujianSaya(): void
    {
        $this->requireAuth();
        $user = Auth::user();
        $examModel = new Exam();
        $resultModel = new ExamResult();

        $exams = array_values(array_filter(
            $examModel->all(),
            fn(array $e) => ($e['status'] ?? '') !== 'Draft'
        ));
        $myResults = $resultModel->byUser((string) ($user['id'] ?? ''));
        $completedExamIds = array_column($myResults, 'exam_id');

        $this->render('student/ujian_saya', [
            'pageTitle' => 'Ujian Saya | EduTest',
            'activeMenu' => 'ujian',
            'breadcrumb' => ['Beranda', 'Ujian Saya'],
            'exams' => $exams,
            'completedExamIds' => $completedExamIds,
            'settings' => (new SystemSetting())->get(),
        ], 'student');
    }

    public function hasilUjian(): void
    {
        $this->requireAuth();
        $user = Auth::user();
        $resultModel = new ExamResult();

        $myResults = $resultModel->byUser((string) ($user['id'] ?? ''));

        $this->render('student/hasil_ujian', [
            'pageTitle' => 'Hasil Ujian | EduTest',
            'activeMenu' => 'hasil',
            'breadcrumb' => ['Beranda', 'Hasil Ujian'],
            'myResults' => $myResults,
            'settings' => (new SystemSetting())->get(),
        ], 'student');
    }

    public function jadwal(): void
    {
        $this->requireAuth();
        $examModel = new Exam();
        $exams = array_values(array_filter(
            $examModel->all(),
            fn(array $e) => ($e['status'] ?? '') !== 'Draft'
        ));

        $this->render('student/jadwal', [
            'pageTitle' => 'Jadwal Ujian | EduTest',
            'activeMenu' => 'jadwal',
            'breadcrumb' => ['Beranda', 'Jadwal'],
            'exams' => $exams,
            'settings' => (new SystemSetting())->get(),
        ], 'student');
    }

    public function pengerjaanSoal(): void
    {
        $this->requireAuth();
        $examModel = new Exam();
        $questionModel = new Question();
        $settingModel = new ExamSetting();

        $exams = $examModel->all();
        $examId = (string) ($_GET['exam_id'] ?? ($exams[0]['id'] ?? 'UJ-2025-001'));
        $exam = $examModel->find($examId) ?? $exams[0] ?? [
            'id' => 'UJ-2025-001',
            'name' => 'Ujian Pengetahuan Umum',
            'subject' => 'Umum',
            'duration' => 60,
        ];

        $examSetting = $settingModel->forExam($exam['id']);
        $questions = $questionModel->byExam($exam['id']);

        if (!empty($examSetting['shuffleQuestions'])) {
            // Gunakan urutan deterministik per session agar refresh tidak mengacak ulang di tengah ujian
            // namun tetap berbeda tiap sesi ujian baru
        }

        // Kirim soal ke runner tanpa membocorkan kunci jawaban langsung jika tidak diperlukan,
        // penilaian final dilakukan di server saat submit.
        $clientQuestions = array_map(fn(array $q) => [
            'id' => $q['id'],
            'text' => $q['text'],
            'options' => $q['options'] ?? [],
            'type' => $q['type'] ?? 'Pilihan Ganda',
        ], $questions);

        $this->render('student/pengerjaan_soal', [
            'pageTitle' => 'Pengerjaan Soal — ' . ($exam['name'] ?? 'CBT'),
            'exam' => $exam,
            'examSetting' => $examSetting,
            'questions' => $clientQuestions,
            'settings' => (new SystemSetting())->get(),
        ], 'exam_runner');
    }

    public function submitUjian(): void
    {
        $this->requireAuth();
        $user = Auth::user();
        $payload = $this->input();

        $examId = (string) ($payload['exam_id'] ?? '');
        $submittedAnswers = $payload['answers'] ?? [];
        if (!is_array($submittedAnswers)) {
            $submittedAnswers = [];
        }

        $examModel = new Exam();
        $questionModel = new Question();
        $settingModel = new ExamSetting();
        $resultModel = new ExamResult();

        $exam = $examModel->find($examId);
        if (!$exam) {
            $this->json(['ok' => false, 'message' => 'Data ujian tidak ditemukan.'], 404);
        }

        $examSetting = $settingModel->forExam($examId);
        $questions = $questionModel->byExam($examId);
        $passScore = (int) ($examSetting['passScore'] ?? 75);

        $graded = $resultModel->gradeSubmission($questions, $submittedAnswers, $passScore);
        $db = Database::getInstance();
        $db->beginTransaction();
        try {
            $savedResult = $resultModel->create([
                'id' => 'RES-' . strtoupper(bin2hex(random_bytes(3))),
                'user_id' => (string) ($user['id'] ?? ''),
                'student_name' => (string) ($user['name'] ?? 'Siswa'),
                'nis' => (string) ($user['nisn'] ?? $user['username'] ?? '-'),
                'class' => (string) ($user['unit'] ?? 'XII IPA 1'),
                'exam_id' => $examId,
                'exam_name' => (string) ($exam['name'] ?? 'Ujian CBT'),
                'submitted_date' => date('Y-m-d H:i:s'),
                'score' => $graded['score'],
                'correct' => $graded['correct'],
                'wrong' => $graded['wrong'],
                'unanswered' => $graded['unanswered'],
                'status' => $graded['status'],
            ]);
            $resultModel->saveAnswers($savedResult['id'], $questions, $submittedAnswers);
            $db->commit();
        } catch (\Throwable $e) {
            $db->rollBack();
            $this->json(['ok' => false, 'message' => 'Gagal menyimpan hasil ujian ke database: ' . $e->getMessage()], 500);
        }

        $this->json([
            'ok' => true,
            'message' => 'Ujian berhasil dikumpulkan.',
            'showScore' => (bool) ($examSetting['showScore'] ?? true),
            'result' => $savedResult,
            'grading' => $graded,
        ]);
    }
}
