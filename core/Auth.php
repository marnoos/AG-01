<?php

declare(strict_types=1);

namespace Core;

/**
 * Auth Manager OOP untuk mengelola sesi pengguna & otorisasi berbasis peran (RBAC).
 */
class Auth
{
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function user(): ?array
    {
        self::startSession();
        return $_SESSION['cbt_user'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function login(array $user): void
    {
        self::startSession();
        // Simpan profil aman tanpa password hash
        unset($user['password']);
        $_SESSION['cbt_user'] = $user;
    }

    public static function logout(): void
    {
        self::startSession();
        unset($_SESSION['cbt_user']);
    }

    public static function role(): string
    {
        $user = self::user();
        return $user['role'] ?? '';
    }

    public static function isAdmin(): bool
    {
        return in_array(self::role(), ['Admin', 'Guru'], true);
    }

    public static function isStudent(): bool
    {
        return self::role() === 'Siswa';
    }

    public static function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $letters = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            if ($part !== '') {
                $letters .= strtoupper($part[0]);
            }
        }
        return $letters !== '' ? $letters : 'U';
    }
}
