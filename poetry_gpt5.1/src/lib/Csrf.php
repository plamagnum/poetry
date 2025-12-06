<?php
class Csrf {
    public static function token(string $key): string {
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = bin2hex(random_bytes(32));
        }
        return $_SESSION[$key];
    }

    public static function validate(string $key, ?string $token): bool {
        return isset($_SESSION[$key]) && hash_equals($_SESSION[$key], (string)$token);
    }
}