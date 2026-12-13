<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

/**
 * Model Participant — Terhubung ke tabel MySQL `participants`.
 */
class Participant extends Model
{
    protected function tableName(): string
    {
        return 'participants';
    }

    protected function defaultOrderBy(): string
    {
        return 'created_at DESC, id DESC';
    }

    protected function mapFromDb(array $row): array
    {
        $regDate = (string) ($row['registered_date'] ?? date('Y-m-d'));
        $ts = strtotime($regDate);
        return [
            'id' => $row['id'],
            'user_id' => $row['user_id'] ?? null,
            'name' => $row['name'],
            'class' => $row['class_name'],
            'email' => $row['email'],
            'date' => $ts ? date('d M Y', $ts) : $regDate,
            'registered_date' => $regDate,
            'status' => $row['status'],
        ];
    }

    protected function mapToDb(array $data): array
    {
        $out = [];
        if (array_key_exists('id', $data)) {
            $out['id'] = $data['id'];
        }
        if (array_key_exists('user_id', $data)) {
            $out['user_id'] = $data['user_id'];
        }
        if (array_key_exists('name', $data)) {
            $out['name'] = $data['name'];
        }
        if (array_key_exists('class', $data) || array_key_exists('class_name', $data)) {
            $out['class_name'] = $data['class'] ?? $data['class_name'];
        }
        if (array_key_exists('email', $data)) {
            $out['email'] = $data['email'];
        }
        if (array_key_exists('registered_date', $data)) {
            $out['registered_date'] = $data['registered_date'];
        } elseif (array_key_exists('date', $data)) {
            $ts = strtotime((string) $data['date']);
            $out['registered_date'] = $ts ? date('Y-m-d', $ts) : date('Y-m-d');
        }
        if (array_key_exists('status', $data)) {
            $out['status'] = $data['status'];
        }
        return $out;
    }

    public function validate(array $data): array
    {
        $errors = [];
        if (trim((string) ($data['name'] ?? '')) === '') {
            $errors['name'] = 'Nama peserta wajib diisi.';
        }
        if (trim((string) ($data['id'] ?? '')) === '') {
            $errors['id'] = 'Nomor peserta wajib diisi.';
        }
        $email = trim((string) ($data['email'] ?? ''));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email peserta tidak valid.';
        }
        return $errors;
    }

    public function emailExists(string $email, ?string $excludeId = null): bool
    {
        $needle = strtolower(trim($email));
        if ($excludeId !== null && $excludeId !== '') {
            $row = $this->db->fetchOne(
                'SELECT `id` FROM `participants` WHERE LOWER(`email`) = :email AND `id` <> :excludeId LIMIT 1',
                ['email' => $needle, 'excludeId' => $excludeId]
            );
        } else {
            $row = $this->db->fetchOne(
                'SELECT `id` FROM `participants` WHERE LOWER(`email`) = :email LIMIT 1',
                ['email' => $needle]
            );
        }
        return $row !== null;
    }

    public function countByStatus(string $status): int
    {
        $row = $this->db->fetchOne(
            'SELECT COUNT(*) AS cnt FROM `participants` WHERE `status` = :status',
            ['status' => $status]
        );
        return (int) ($row['cnt'] ?? 0);
    }

    public function nextId(): string
    {
        $rows = $this->db->fetchAll('SELECT `id` FROM `participants`');
        $max = 0;
        foreach ($rows as $p) {
            $parts = explode('-', (string) ($p['id'] ?? ''));
            $num = (int) end($parts);
            if ($num > $max) {
                $max = $num;
            }
        }
        return 'CBT-' . date('Y') . '-' . str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }
}
