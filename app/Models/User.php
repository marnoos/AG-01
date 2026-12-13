<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

/**
 * Model User (Admin, Guru, Siswa) — Terhubung ke tabel MySQL `users`.
 */
class User extends Model
{
    protected function tableName(): string
    {
        return 'users';
    }

    protected function defaultOrderBy(): string
    {
        return 'created_at DESC, id DESC';
    }

    protected function mapToDb(array $data): array
    {
        $allowed = ['id', 'username', 'name', 'email', 'password', 'role', 'unit', 'nisn', 'status', 'last_active'];
        $out = [];
        foreach ($allowed as $col) {
            if (array_key_exists($col, $data)) {
                $out[$col] = $data[$col];
            }
        }
        return $out;
    }

    public function validate(array $data): array
    {
        $errors = [];
        if (trim((string) ($data['name'] ?? '')) === '') {
            $errors['name'] = 'Nama lengkap wajib diisi.';
        }
        $email = trim((string) ($data['email'] ?? ''));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Alamat email tidak valid.';
        }
        return $errors;
    }

    public function findByCredential(string $credential): ?array
    {
        $needle = strtolower(trim($credential));
        return $this->db->fetchOne(
            'SELECT * FROM `users` WHERE LOWER(`username`) = :u OR LOWER(`email`) = :e OR LOWER(`nisn`) = :n LIMIT 1',
            ['u' => $needle, 'e' => $needle, 'n' => $needle]
        );
    }

    public function emailExists(string $email, ?string $excludeId = null): bool
    {
        $needle = strtolower(trim($email));
        if ($excludeId !== null && $excludeId !== '') {
            $row = $this->db->fetchOne(
                'SELECT `id` FROM `users` WHERE LOWER(`email`) = :email AND `id` <> :excludeId LIMIT 1',
                ['email' => $needle, 'excludeId' => $excludeId]
            );
        } else {
            $row = $this->db->fetchOne(
                'SELECT `id` FROM `users` WHERE LOWER(`email`) = :email LIMIT 1',
                ['email' => $needle]
            );
        }
        return $row !== null;
    }

    public function nextId(): string
    {
        $rows = $this->db->fetchAll('SELECT `id` FROM `users`');
        $max = 0;
        foreach ($rows as $user) {
            $parts = explode('-', (string) ($user['id'] ?? ''));
            $num = (int) end($parts);
            if ($num > $max) {
                $max = $num;
            }
        }
        return 'USR-' . date('Y') . '-' . str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }
}
