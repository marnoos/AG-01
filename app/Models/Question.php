<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;
use Throwable;

/**
 * Model Question — Terhubung ke tabel MySQL `questions` & `question_options`.
 */
class Question extends Model
{
    protected function tableName(): string
    {
        return 'questions';
    }

    protected function defaultOrderBy(): string
    {
        return 'created_at DESC, id DESC';
    }

    private function attachOptions(array $questions): array
    {
        if (empty($questions)) {
            return [];
        }

        $ids = array_column($questions, 'id');
        $placeholders = implode(', ', array_fill(0, count($ids), '?'));
        $optRows = $this->db->fetchAll(
            "SELECT * FROM `question_options` WHERE `question_id` IN ({$placeholders}) ORDER BY `sort_order` ASC, `id` ASC",
            $ids
        );

        $grouped = [];
        foreach ($optRows as $opt) {
            $grouped[$opt['question_id']][] = $opt;
        }

        return array_map(function (array $row) use ($grouped) {
            $opts = $grouped[$row['id']] ?? [];
            $optionTexts = [];
            $optionIds = [];
            $correctIndex = 0;

            foreach ($opts as $idx => $opt) {
                $optionTexts[] = $opt['option_text'];
                $optionIds[] = (int) $opt['id'];
                if ((int) ($opt['is_correct'] ?? 0) === 1) {
                    $correctIndex = $idx;
                }
            }

            return [
                'id' => $row['id'],
                'code' => $row['code'],
                'exam_id' => $row['exam_id'] ?? '',
                'subject' => $row['subject'],
                'topic' => $row['topic'],
                'text' => $row['question_text'],
                'options' => $optionTexts,
                'option_ids' => $optionIds,
                'correct' => $correctIndex,
                'points' => (int) ($row['points'] ?? 10),
                'level' => $row['difficulty'],
                'type' => $row['question_type'],
                'status' => $row['status'],
            ];
        }, $questions);
    }

    public function all(): array
    {
        $rows = $this->db->fetchAll('SELECT * FROM `questions` ORDER BY ' . $this->defaultOrderBy());
        return $this->attachOptions($rows);
    }

    public function find(string $id): ?array
    {
        $row = $this->db->fetchOne('SELECT * FROM `questions` WHERE `id` = :id LIMIT 1', ['id' => $id]);
        if (!$row) {
            return null;
        }
        $list = $this->attachOptions([$row]);
        return $list[0] ?? null;
    }

    public function create(array $item): array
    {
        $this->db->beginTransaction();
        try {
            $this->db->execute(
                'INSERT INTO `questions` (`id`, `code`, `exam_id`, `subject`, `topic`, `question_text`, `question_type`, `difficulty`, `points`, `status`)
                 VALUES (:id, :code, :exam_id, :subject, :topic, :question_text, :question_type, :difficulty, :points, :status)',
                [
                    'id' => $item['id'],
                    'code' => $item['code'],
                    'exam_id' => ($item['exam_id'] ?? '') !== '' ? $item['exam_id'] : null,
                    'subject' => $item['subject'],
                    'topic' => $item['topic'] ?? 'Umum',
                    'question_text' => $item['text'],
                    'question_type' => $item['type'] ?? 'Pilihan Ganda',
                    'difficulty' => $item['level'] ?? 'Sedang',
                    'points' => (int) ($item['points'] ?? 10),
                    'status' => $item['status'] ?? 'Aktif',
                ]
            );

            $this->replaceOptions($item['id'], $item['options'] ?? [], (int) ($item['correct'] ?? 0));
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }

        return $this->find($item['id']) ?? $item;
    }

    public function update(string $id, array $attributes): ?array
    {
        $this->db->beginTransaction();
        try {
            $this->db->execute(
                'UPDATE `questions`
                 SET `exam_id` = :exam_id, `subject` = :subject, `topic` = :topic,
                     `question_text` = :question_text, `question_type` = :question_type,
                     `difficulty` = :difficulty, `points` = :points, `status` = :status
                 WHERE `id` = :id',
                [
                    'id' => $id,
                    'exam_id' => ($attributes['exam_id'] ?? '') !== '' ? $attributes['exam_id'] : null,
                    'subject' => $attributes['subject'],
                    'topic' => $attributes['topic'] ?? 'Umum',
                    'question_text' => $attributes['text'],
                    'question_type' => $attributes['type'] ?? 'Pilihan Ganda',
                    'difficulty' => $attributes['level'] ?? 'Sedang',
                    'points' => (int) ($attributes['points'] ?? 10),
                    'status' => $attributes['status'] ?? 'Aktif',
                ]
            );

            if (isset($attributes['options']) && is_array($attributes['options'])) {
                $this->replaceOptions($id, $attributes['options'], (int) ($attributes['correct'] ?? 0));
            }

            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }

        return $this->find($id);
    }

    private function replaceOptions(string $questionId, array $options, int $correctIndex): void
    {
        $this->db->execute('DELETE FROM `question_options` WHERE `question_id` = :qid', ['qid' => $questionId]);
        $labels = ['A', 'B', 'C', 'D', 'E'];

        foreach (array_values($options) as $idx => $text) {
            $label = $labels[$idx] ?? chr(65 + $idx);
            $this->db->execute(
                'INSERT INTO `question_options` (`question_id`, `option_label`, `option_text`, `is_correct`, `sort_order`)
                 VALUES (:qid, :label, :text, :correct, :sort_order)',
                [
                    'qid' => $questionId,
                    'label' => $label,
                    'text' => (string) $text,
                    'correct' => $idx === $correctIndex ? 1 : 0,
                    'sort_order' => $idx + 1,
                ]
            );
        }
    }

    public function validate(array $data): array
    {
        $errors = [];
        if (trim((string) ($data['text'] ?? '')) === '') {
            $errors['text'] = 'Teks pertanyaan wajib diisi.';
        }
        if (trim((string) ($data['subject'] ?? '')) === '') {
            $errors['subject'] = 'Mata pelajaran wajib dipilih.';
        }
        return $errors;
    }

    public function byExam(string $examId): array
    {
        $rows = $this->db->fetchAll(
            'SELECT * FROM `questions` WHERE `exam_id` = :exam_id AND `status` = "Aktif" ORDER BY `id` ASC',
            ['exam_id' => $examId]
        );

        if (empty($rows)) {
            $exam = (new Exam())->find($examId);
            if ($exam) {
                $rows = $this->db->fetchAll(
                    'SELECT * FROM `questions` WHERE `subject` = :subject AND `status` = "Aktif" ORDER BY `id` ASC',
                    ['subject' => $exam['subject']]
                );
            }
        }

        if (empty($rows)) {
            $rows = $this->db->fetchAll(
                'SELECT * FROM `questions` WHERE `status` = "Aktif" ORDER BY `id` ASC LIMIT 10'
            );
        }

        return $this->attachOptions($rows);
    }

    public function subjects(): array
    {
        $rows = $this->db->fetchAll('SELECT DISTINCT `subject` FROM `questions` ORDER BY `subject` ASC');
        return array_column($rows, 'subject');
    }

    public function nextCode(string $subject): string
    {
        $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $subject) ?: 'SOAL', 0, 3));
        $num = $this->count() + 1;
        do {
            $code = $prefix . '-' . str_pad((string) $num, 3, '0', STR_PAD_LEFT);
            $exists = $this->db->fetchOne('SELECT `id` FROM `questions` WHERE `code` = :code LIMIT 1', ['code' => $code]);
            $num++;
        } while ($exists !== null);

        return $code;
    }

    public function nextId(): string
    {
        return 'Q-' . strtoupper(substr(uniqid(), -6));
    }
}
