<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

/**
 * Model ExamResult — Terhubung ke tabel MySQL `exam_results` & `exam_answers`.
 */
class ExamResult extends Model
{
    protected function tableName(): string
    {
        return 'exam_results';
    }

    protected function defaultOrderBy(): string
    {
        return 'submitted_date DESC, id DESC';
    }

    protected function mapFromDb(array $row): array
    {
        $submitted = (string) ($row['submitted_date'] ?? date('Y-m-d H:i:s'));
        $ts = strtotime($submitted);

        return [
            'id' => $row['id'],
            'user_id' => $row['user_id'] ?? '',
            'exam_id' => $row['exam_id'],
            'student_name' => $row['student_name'],
            'nis' => $row['nis'],
            'class' => $row['class_name'],
            'exam_name' => $row['exam_name'],
            'date' => $ts ? date('d M Y', $ts) : $submitted,
            'submitted_date' => $submitted,
            'score' => (int) ($row['score'] ?? 0),
            'correct' => (int) ($row['correct_count'] ?? 0),
            'wrong' => (int) ($row['wrong_count'] ?? 0),
            'unanswered' => (int) ($row['unanswered_count'] ?? 0),
            'status' => $row['status'],
        ];
    }

    protected function mapToDb(array $data): array
    {
        return [
            'id' => $data['id'],
            'user_id' => ($data['user_id'] ?? '') !== '' ? $data['user_id'] : null,
            'exam_id' => $data['exam_id'],
            'student_name' => $data['student_name'],
            'nis' => $data['nis'] ?? '-',
            'class_name' => $data['class'] ?? $data['class_name'] ?? '-',
            'exam_name' => $data['exam_name'],
            'submitted_date' => $data['submitted_date'] ?? date('Y-m-d H:i:s'),
            'score' => (int) ($data['score'] ?? 0),
            'correct_count' => (int) ($data['correct'] ?? $data['correct_count'] ?? 0),
            'wrong_count' => (int) ($data['wrong'] ?? $data['wrong_count'] ?? 0),
            'unanswered_count' => (int) ($data['unanswered'] ?? $data['unanswered_count'] ?? 0),
            'status' => $data['status'] ?? 'Tidak lulus',
        ];
    }

    public function byUser(string $userId): array
    {
        $rows = $this->db->fetchAll(
            'SELECT * FROM `exam_results` WHERE `user_id` = :uid ORDER BY ' . $this->defaultOrderBy(),
            ['uid' => $userId]
        );
        return array_map([$this, 'mapFromDb'], $rows);
    }

    public function averageScore(): float
    {
        $row = $this->db->fetchOne('SELECT COALESCE(AVG(`score`), 0) AS avg_score FROM `exam_results`');
        return round((float) ($row['avg_score'] ?? 0), 1);
    }

    public function passRate(int $passScore = 75): float
    {
        $row = $this->db->fetchOne(
            'SELECT COUNT(*) AS total, SUM(CASE WHEN `score` >= :pass THEN 1 ELSE 0 END) AS passed FROM `exam_results`',
            ['pass' => $passScore]
        );
        $total = (int) ($row['total'] ?? 0);
        if ($total === 0) {
            return 0.0;
        }
        return round(((int) ($row['passed'] ?? 0) / $total) * 100, 1);
    }

    /**
     * Menghitung nilai ujian berdasarkan jawaban peserta & kunci soal di database.
     */
    public function gradeSubmission(array $questions, array $submittedAnswers, int $passScore = 75): array
    {
        $totalQuestions = count($questions);
        $correct = 0;
        $answered = 0;

        foreach ($questions as $index => $question) {
            $answer = $submittedAnswers[$index] ?? null;
            if ($answer !== null && $answer !== '') {
                $answered++;
                if ((int) $answer === (int) ($question['correct'] ?? 0)) {
                    $correct++;
                }
            }
        }

        $score = $totalQuestions > 0 ? (int) round(($correct / $totalQuestions) * 100) : 0;
        $wrong = max(0, $answered - $correct);
        $unanswered = max(0, $totalQuestions - $answered);
        $status = $score >= $passScore ? 'Lulus' : ($score >= 60 ? 'Remedial' : 'Tidak lulus');

        return [
            'total' => $totalQuestions,
            'correct' => $correct,
            'wrong' => $wrong,
            'unanswered' => $unanswered,
            'score' => $score,
            'status' => $status,
        ];
    }

    /**
     * Menyimpan detail jawaban per soal ke tabel `exam_answers`.
     */
    public function saveAnswers(string $resultId, array $questions, array $submittedAnswers): void
    {
        foreach ($questions as $index => $question) {
            $answerIdx = $submittedAnswers[$index] ?? null;
            $optionIds = $question['option_ids'] ?? [];
            $selectedOptionId = ($answerIdx !== null && $answerIdx !== '' && isset($optionIds[(int) $answerIdx]))
                ? (int) $optionIds[(int) $answerIdx]
                : null;
            $isCorrect = ($answerIdx !== null && $answerIdx !== '' && (int) $answerIdx === (int) ($question['correct'] ?? 0)) ? 1 : 0;

            $this->db->execute(
                'INSERT INTO `exam_answers` (`result_id`, `question_id`, `selected_option_id`, `is_flagged`, `is_correct`)
                 VALUES (:rid, :qid, :oid, 0, :correct)',
                [
                    'rid' => $resultId,
                    'qid' => $question['id'],
                    'oid' => $selectedOptionId,
                    'correct' => $isCorrect,
                ]
            );
        }
    }
}
