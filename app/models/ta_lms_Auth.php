<?php
class TaLmsAuth {
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function check(): bool { return self::user() !== null; }
    public static function requireLogin(): void { if (!self::check()) { header('Location: ?page=login'); exit; } }
    public static function requireAdmin(): void { self::requireLogin(); if ((self::user()['role'] ?? '') !== 'admin') { http_response_code(403); exit('Access denied: administrator only.'); } }
}
