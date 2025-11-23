<?php
// FILE: /app/core/Session.php

class Session {

    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            $config = require __DIR__ . '/../../config/config.php';

            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_only_cookies', 1);
            ini_set('session.cookie_secure', $config['app']['https_only'] ? 1 : 0);
            ini_set('session.cookie_samesite', 'Strict');

            session_start();
        }
    }

    public static function set($key, $value) {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function get($key, $default = null) {
        self::start();
        return isset($_SESSION[$key]) ? $_SESSION[$key] : $default;
    }

    public static function has($key) {
        self::start();
        return isset($_SESSION[$key]);
    }

    public static function delete($key) {
        self::start();
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    public static function regenerate() {
        self::start();
        session_regenerate_id(true);
    }

    public static function destroy() {
        self::start();
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        session_destroy();
    }

    public static function flash($key, $value = null) {
        self::start();

        if ($value === null) {
            $flashValue = self::get('_flash_' . $key);
            self::delete('_flash_' . $key);
            return $flashValue;
        }

        self::set('_flash_' . $key, $value);
    }
}
