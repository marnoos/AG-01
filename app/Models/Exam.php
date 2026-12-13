<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

/**
 * Model Exam — Terhubung ke tabel MySQL `exams`.
 */
class Exam extends Model
{
    protected function tableName(): string
    {
        return 'exams';
    }

    protected function defaultOrderBy(): string
    {
        return 'exam_date DESC, time_start ASC, id DESC';
    }

    protected function mapFromDb(array $row): array
    {
        $isoDate = (string) ($row['exam_date'] ?? date('Y-m-d'));
        $timeStart = substr((string) ($row['time_start'] ?? '08:00:00'), 0, 5);
        $timeEnd = substr((string) ($row['time_end'] ?? '09:30:00'), 0, 5);

        return [
            'id' => $row['id'],
            'name' => $row['name'],
            'subject' => $row['subject'],
            'kelas' => $row['class_name'],
            'room' => $row['room'],
            'iso_date' => $isoDate,
            'date_label' => self::formatDateLabel($isoDate),
            'time_start' => $timeStart,
            'time_end' => $timeEnd,
            'time_range' => $timeStart . ' - ' . $timeEnd,
            'duration' => (int) ($row['duration_minutes'] ?? 90),
            'participants' => (int) ($row['participants_count'] ?? 0),
            'progress' => (int) ($row['progress_percent'] ?? 0),
            'status' => $row['status'],
            'question_set' => $row['question_set'] ?? 'Paket A',
        ];
    }

    protected function mapToDb(array $data): array
    {
        $out = [];
        if (array_key_exists('id', $data)) {
            $out['id'] = $data['id'];
        }
        if (array_key_exists('name', $data)) {
            $out['name'] = $data['name'];
        }
        if (array_key_exists('subject', $data)) {
            $out['subject'] = $data['subject'];
        }
        if (array_key_exists('kelas', $data) || array_key_exists('class_name', $data)) {
            $out['class_name'] = $data['kelas'] ?? $data['class_name'];
        }
        if (array_key_exists('room', $data)) {
            $out['room'] = $data['room'];
        }
        if (array_key_exists('iso_date', $data) || array_key_exists('exam_date', $data)) {
            $out['exam_date'] = $data['iso_date'] ?? $data['exam_date'];
        }
        if (array_key_exists('time_start', $data)) {
            $t = (string) $data['time_start'];
            $out['time_start'] = strlen($t) === 5 ? $t . ':00' : $t;
        }
        if (array_key_exists('duration', $data) || array_key_exists('duration_minutes', $data)) {
            $dur = (int) ($data['duration'] ?? $data['duration_minutes']);
            $out['duration_minutes'] = $dur;
            $start = substr((string) ($data['time_start'] ?? '08:00'), 0, 5);
            $out['time_end'] = self::calculateEndTime($start, $dur) . ':00';
        }
        if (array_key_exists('participants', $data) || array_key_exists('participants_count', $data)) {
            $out['participants_count'] = (int) ($data['participants'] ?? $data['participants_count']);
        }
        if (array_key_exists('progress', $data) || array_key_exists('progress_percent', $data)) {
            $out['progress_percent'] = (int) ($data['progress'] ?? $data['progress_percent']);
        }
        if (array_key_exists('status', $data)) {
            $out['status'] = $data['status'];
        }
        if (array_key_exists('question_set', $data)) {
            $out['question_set'] = $data['question_set'];
        }
        if (array_key_exists('created_by', $data)) {
            $out['created_by'] = $data['created_by'];
        }
        return $out;
    }

    public function validate(array $data): array
    {
        $errors = [];
        if (trim((string) ($data['name'] ?? '')) === '') {
            $errors['name'] = 'Nama ujian wajib diisi.';
        }
        if (trim((string) ($data['subject'] ?? '')) === '') {
            $errors['subject'] = 'Mata pelajaran wajib dipilih.';
        }
        if ((int) ($data['duration'] ?? 0) < 1) {
            $errors['duration'] = 'Durasi minimal 1 menit.';
        }
        return $errors;
    }

    public function countByStatus(string $status): int
    {
        $row = $this->db->fetchOne(
            'SELECT COUNT(*) AS cnt FROM `exams` WHERE `status` = :status',
            ['status' => $status]
        );
        return (int) ($row['cnt'] ?? 0);
    }

    public function nextId(): string
    {
        $rows = $this->db->fetchAll('SELECT `id` FROM `exams`');
        $max = 0;
        foreach ($rows as $exam) {
            $parts = explode('-', (string) ($exam['id'] ?? ''));
            $num = (int) end($parts);
            if ($num > $max) {
                $max = $num;
            }
        }
        return 'UJ-' . date('Y') . '-' . str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }

    public static function calculateEndTime(string $startTime, int $durationMinutes): string
    {
        [$h, $m] = array_map('intval', explode(':', $startTime . ':0'));
        $total = ($h * 60 + $m + $durationMinutes) % 1440;
        return sprintf('%02d:%02d', intdiv($total, 60), $total % 60);
    }

    public static function formatDateLabel(string $isoDate): string
    {
        if ($isoDate === date('Y-m-d')) {
            return 'Hari ini';
        }
        $ts = strtotime($isoDate);
        return $ts ? date('d M Y', $ts) : $isoDate;
    }
}
