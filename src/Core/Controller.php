<?php
declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function render(string $view, array $data = [], ?string $layout = 'main'): void
    {
        View::render($view, $data, $layout);
    }

    protected function json(mixed $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function redirect(string $url, int $statusCode = 303): void
    {
        http_response_code($statusCode);
        header("Location: {$url}");
        exit;
    }

    protected function requireAuth(): void
    {
        if (!Session::isLoggedIn()) {
            Session::setFlash('warning', 'Você precisa estar logado para acessar esta página.');
            $this->redirect('/login');
        }
    }

    protected function requireAdmin(): void
    {
        $this->requireAuth();
        if (!Session::isAdmin()) {
            Session::setFlash('error', 'Acesso negado: área restrita a administradores.');
            $this->redirect('/');
        }
    }

    protected function requireClient(): void
    {
        $this->requireAuth();
        if (!Session::isClient()) {
            Session::setFlash('error', 'Apenas clientes podem acessar este recurso.');
            $this->redirect('/');
        }
    }
}
