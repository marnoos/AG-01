<?php

declare(strict_types=1);

namespace Core;

/**
 * Abstract Base Controller (MVC Layer).
 */
abstract class Controller
{
    protected function render(string $view, array $data = [], ?string $layout = null): void
    {
        $data['currentUser'] = Auth::user();
        $data['flash'] = $this->consumeFlash();
        echo View::render($view, $data, $layout);
    }

    protected function json(array $payload, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function redirect(string $route, array $params = []): void
    {
        header('Location: ' . route_url($route, $params));
        exit;
    }

    protected function isPost(): bool
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    protected function isJsonRequest(): bool
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
        return str_contains($contentType, 'application/json') || str_contains($accept, 'application/json');
    }

    protected function input(): array
    {
        if ($this->isJsonRequest()) {
            $raw = file_get_contents('php://input');
            $decoded = json_decode($raw ?: '', true);
            return is_array($decoded) ? $decoded : [];
        }
        return $_POST;
    }

    protected function setFlash(string $type, string $message): void
    {
        Auth::startSession();
        $_SESSION['cbt_flash'] = ['type' => $type, 'message' => $message];
    }

    protected function consumeFlash(): ?array
    {
        Auth::startSession();
        $flash = $_SESSION['cbt_flash'] ?? null;
        unset($_SESSION['cbt_flash']);
        return $flash;
    }

    protected function requireAuth(): void
    {
        if (!Auth::check()) {
            if ($this->isJsonRequest()) {
                $this->json(['ok' => false, 'message' => 'Sesi login telah berakhir.'], 401);
            }
            $this->setFlash('warning', 'Silakan masuk terlebih dahulu.');
            $this->redirect('login');
        }
    }

    protected function requireAdmin(): void
    {
        $this->requireAuth();
        if (!Auth::isAdmin()) {
            if ($this->isJsonRequest()) {
                $this->json(['ok' => false, 'message' => 'Akses khusus Administrator / Guru.'], 403);
            }
            $this->redirect('siswa/dashboard');
        }
    }
}
