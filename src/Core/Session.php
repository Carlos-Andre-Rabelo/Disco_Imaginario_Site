<?php
declare(strict_types=1);

namespace App\Core;

class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function isLoggedIn(): bool
    {
        self::start();
        return !empty($_SESSION['user_id']);
    }

    public static function isAdmin(): bool
    {
        self::start();
        return self::isLoggedIn() && ($_SESSION['user_role'] ?? '') === 'admin';
    }

    public static function isClient(): bool
    {
        self::start();
        return self::isLoggedIn() && ($_SESSION['user_role'] ?? '') === 'client';
    }

    public static function getUserId(): ?int
    {
        self::start();
        return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    }

    public static function getUserName(): ?string
    {
        self::start();
        return $_SESSION['user_name'] ?? null;
    }

    public static function getUserRole(): ?string
    {
        self::start();
        return $_SESSION['user_role'] ?? null;
    }

    public static function login(array $user): void
    {
        self::start();
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_name'] = (string)$user['name'];
        $_SESSION['user_email'] = (string)$user['email'];
        $_SESSION['user_role'] = ($user['role'] === 'admin') ? 'admin' : 'client';
    }

    public static function logout(): void
    {
        self::start();
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        session_destroy();
    }

    public static function setFlash(string $type, string $message): void
    {
        self::start();
        $_SESSION['flash_message'] = [
            'type' => $type, // 'success', 'error', 'info', 'warning'
            'text' => $message
        ];
    }

    public static function getFlash(): ?array
    {
        self::start();
        if (isset($_SESSION['flash_message'])) {
            $msg = $_SESSION['flash_message'];
            unset($_SESSION['flash_message']);
            return $msg;
        }
        return null;
    }
}
