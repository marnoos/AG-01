<?php

declare(strict_types=1);

namespace App\Models;

use Core\Database;

/**
 * Model SystemSetting — Terhubung ke tabel MySQL `system_settings`.
 */
class SystemSetting
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function get(): array
    {
        $row = $this->db->fetchOne('SELECT * FROM `system_settings` WHERE `id` = 1 LIMIT 1');
        if (!$row) {
            return [
                'school_name' => 'SMA Negeri 1 Nusantara',
                'admin_email' => 'admin@sman1.sch.id',
                'phone' => '(021) 555-0182',
                'timezone' => 'WIB — Jakarta (UTC+7)',
                'language' => 'Bahasa Indonesia',
                'default_duration' => 90,
                'default_pass_score' => 75,
                'default_order' => 'Acak untuk setiap peserta',
                'default_attempt' => '1 kali',
                'fullscreen_proctoring' => true,
                'show_result_after' => true,
                'notify_on_submit' => true,
                'weekly_digest' => false,
                'two_factor' => false,
                'session_timeout' => '1 jam',
            ];
        }

        $row['default_duration'] = (int) $row['default_duration'];
        $row['default_pass_score'] = (int) $row['default_pass_score'];
        $row['fullscreen_proctoring'] = (bool) $row['fullscreen_proctoring'];
        $row['show_result_after'] = (bool) $row['show_result_after'];
        $row['notify_on_submit'] = (bool) $row['notify_on_submit'];
        $row['weekly_digest'] = (bool) $row['weekly_digest'];
        $row['two_factor'] = (bool) $row['two_factor'];

        return $row;
    }

    public function save(array $payload): array
    {
        $current = $this->get();
        $params = [
            'id' => 1,
            'school_name' => trim((string) ($payload['school_name'] ?? $current['school_name'])),
            'admin_email' => trim((string) ($payload['admin_email'] ?? $current['admin_email'])),
            'phone' => trim((string) ($payload['phone'] ?? $current['phone'])),
            'timezone' => (string) ($payload['timezone'] ?? $current['timezone']),
            'language' => (string) ($payload['language'] ?? $current['language']),
            'default_duration' => max(1, (int) ($payload['default_duration'] ?? $current['default_duration'])),
            'default_pass_score' => min(100, max(0, (int) ($payload['default_pass_score'] ?? $current['default_pass_score']))),
            'default_order' => (string) ($payload['default_order'] ?? $current['default_order']),
            'default_attempt' => (string) ($payload['default_attempt'] ?? $current['default_attempt']),
            'fullscreen_proctoring' => !empty($payload['fullscreen_proctoring']) ? 1 : 0,
            'show_result_after' => !empty($payload['show_result_after']) ? 1 : 0,
            'notify_on_submit' => !empty($payload['notify_on_submit']) ? 1 : 0,
            'weekly_digest' => !empty($payload['weekly_digest']) ? 1 : 0,
            'two_factor' => !empty($payload['two_factor']) ? 1 : 0,
            'session_timeout' => (string) ($payload['session_timeout'] ?? $current['session_timeout']),
        ];

        $this->db->execute(
            'INSERT INTO `system_settings` (
                `id`, `school_name`, `admin_email`, `phone`, `timezone`, `language`,
                `default_duration`, `default_pass_score`, `default_order`, `default_attempt`,
                `fullscreen_proctoring`, `show_result_after`, `notify_on_submit`,
                `weekly_digest`, `two_factor`, `session_timeout`
             ) VALUES (
                :id, :school_name, :admin_email, :phone, :timezone, :language,
                :default_duration, :default_pass_score, :default_order, :default_attempt,
                :fullscreen_proctoring, :show_result_after, :notify_on_submit,
                :weekly_digest, :two_factor, :session_timeout
             ) ON DUPLICATE KEY UPDATE
                `school_name` = VALUES(`school_name`),
                `admin_email` = VALUES(`admin_email`),
                `phone` = VALUES(`phone`),
                `timezone` = VALUES(`timezone`),
                `language` = VALUES(`language`),
                `default_duration` = VALUES(`default_duration`),
                `default_pass_score` = VALUES(`default_pass_score`),
                `default_order` = VALUES(`default_order`),
                `default_attempt` = VALUES(`default_attempt`),
                `fullscreen_proctoring` = VALUES(`fullscreen_proctoring`),
                `show_result_after` = VALUES(`show_result_after`),
                `notify_on_submit` = VALUES(`notify_on_submit`),
                `weekly_digest` = VALUES(`weekly_digest`),
                `two_factor` = VALUES(`two_factor`),
                `session_timeout` = VALUES(`session_timeout`)',
            $params
        );

        return $this->get();
    }
}
