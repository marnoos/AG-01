<?php

declare(strict_types=1);

namespace App\Models;

use Core\Database;

/**
 * Model ExamSetting — Terhubung ke tabel MySQL `exam_settings`.
 */
class ExamSetting
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function forExam(string $examId): array
    {
        $exam = (new Exam())->find($examId);
        $row = $this->db->fetchOne('SELECT * FROM `exam_settings` WHERE `exam_id` = :id LIMIT 1', ['id' => $examId]);

        if ($row) {
            return [
                'exam_id' => $row['exam_id'],
                'examName' => $exam['name'] ?? 'Ujian Akhir Semester',
                'subject' => $exam['subject'] ?? 'Matematika',
                'class' => $exam['kelas'] ?? 'Semua kelas',
                'questionSet' => $row['question_set'],
                'startAt' => !empty($row['start_at']) ? str_replace(' ', 'T', substr((string) $row['start_at'], 0, 16)) : '',
                'endAt' => !empty($row['end_at']) ? str_replace(' ', 'T', substr((string) $row['end_at'], 0, 16)) : '',
                'duration' => (int) $row['duration'],
                'attempts' => (int) $row['max_attempts'],
                'passScore' => (int) $row['pass_score'],
                'lateAccess' => $row['late_access'],
                'instructions' => (string) ($row['instructions'] ?? ''),
                'shuffleQuestions' => (bool) $row['shuffle_questions'],
                'shuffleAnswers' => (bool) $row['shuffle_answers'],
                'showScore' => (bool) $row['show_score'],
                'requireSeb' => (bool) $row['require_seb'],
                'monitorTabs' => (bool) $row['monitor_tabs'],
                'restrictClipboard' => (bool) $row['restrict_clipboard'],
                'requireFullscreen' => (bool) $row['require_fullscreen'],
            ];
        }

        return [
            'exam_id' => $examId,
            'examName' => $exam['name'] ?? 'Ujian Akhir Semester',
            'subject' => $exam['subject'] ?? 'Matematika',
            'class' => $exam['kelas'] ?? 'Semua kelas',
            'questionSet' => $exam['question_set'] ?? 'Paket A — 40 soal',
            'startAt' => ($exam['iso_date'] ?? date('Y-m-d')) . 'T' . ($exam['time_start'] ?? '08:00'),
            'endAt' => ($exam['iso_date'] ?? date('Y-m-d')) . 'T10:00',
            'duration' => (int) ($exam['duration'] ?? 90),
            'attempts' => 1,
            'passScore' => 75,
            'lateAccess' => 'Izinkan masuk',
            'instructions' => 'Bacalah setiap soal dengan teliti. Pastikan koneksi internet stabil sebelum memulai ujian.',
            'shuffleQuestions' => true,
            'shuffleAnswers' => true,
            'showScore' => true,
            'requireSeb' => false,
            'monitorTabs' => true,
            'restrictClipboard' => false,
            'requireFullscreen' => false,
        ];
    }

    public function saveForExam(string $examId, array $payload): array
    {
        $startAt = trim((string) ($payload['startAt'] ?? ''));
        $endAt = trim((string) ($payload['endAt'] ?? ''));

        $params = [
            'exam_id' => $examId,
            'question_set' => trim((string) ($payload['questionSet'] ?? 'Paket A — 40 soal')),
            'start_at' => $startAt !== '' ? str_replace('T', ' ', $startAt) . ':00' : null,
            'end_at' => $endAt !== '' ? str_replace('T', ' ', $endAt) . ':00' : null,
            'duration' => max(1, (int) ($payload['duration'] ?? 90)),
            'max_attempts' => max(1, (int) ($payload['attempts'] ?? 1)),
            'pass_score' => min(100, max(0, (int) ($payload['passScore'] ?? 75))),
            'late_access' => (string) ($payload['lateAccess'] ?? 'Izinkan masuk'),
            'instructions' => trim((string) ($payload['instructions'] ?? '')),
            'shuffle_questions' => !empty($payload['shuffleQuestions']) ? 1 : 0,
            'shuffle_answers' => !empty($payload['shuffleAnswers']) ? 1 : 0,
            'show_score' => !empty($payload['showScore']) ? 1 : 0,
            'require_seb' => !empty($payload['requireSeb']) ? 1 : 0,
            'monitor_tabs' => !empty($payload['monitorTabs']) ? 1 : 0,
            'restrict_clipboard' => !empty($payload['restrictClipboard']) ? 1 : 0,
            'require_fullscreen' => !empty($payload['requireFullscreen']) ? 1 : 0,
        ];

        $this->db->execute(
            'INSERT INTO `exam_settings` (
                `exam_id`, `question_set`, `start_at`, `end_at`, `duration`, `max_attempts`,
                `pass_score`, `late_access`, `instructions`, `shuffle_questions`, `shuffle_answers`,
                `show_score`, `require_seb`, `monitor_tabs`, `restrict_clipboard`, `require_fullscreen`
             ) VALUES (
                :exam_id, :question_set, :start_at, :end_at, :duration, :max_attempts,
                :pass_score, :late_access, :instructions, :shuffle_questions, :shuffle_answers,
                :show_score, :require_seb, :monitor_tabs, :restrict_clipboard, :require_fullscreen
             ) ON DUPLICATE KEY UPDATE
                `question_set` = VALUES(`question_set`),
                `start_at` = VALUES(`start_at`),
                `end_at` = VALUES(`end_at`),
                `duration` = VALUES(`duration`),
                `max_attempts` = VALUES(`max_attempts`),
                `pass_score` = VALUES(`pass_score`),
                `late_access` = VALUES(`late_access`),
                `instructions` = VALUES(`instructions`),
                `shuffle_questions` = VALUES(`shuffle_questions`),
                `shuffle_answers` = VALUES(`shuffle_answers`),
                `show_score` = VALUES(`show_score`),
                `require_seb` = VALUES(`require_seb`),
                `monitor_tabs` = VALUES(`monitor_tabs`),
                `restrict_clipboard` = VALUES(`restrict_clipboard`),
                `require_fullscreen` = VALUES(`require_fullscreen`)',
            $params
        );

        // Sinkronkan perubahan utama ke tabel `exams`
        (new Exam())->update($examId, [
            'name' => trim((string) ($payload['examName'] ?? 'Ujian CBT')),
            'subject' => trim((string) ($payload['subject'] ?? 'Umum')),
            'kelas' => trim((string) ($payload['class'] ?? 'Semua kelas')),
            'duration' => $params['duration'],
            'question_set' => $params['question_set'],
        ]);

        return $this->forExam($examId);
    }
}
