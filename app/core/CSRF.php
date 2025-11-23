<?php
// FILE: /app/core/CSRF.php

class CSRF {

    public static function generate() {
        Session::start();

        if (!Session::has('csrf_token')) {
            Session::set('csrf_token', bin2hex(random_bytes(32)));
        }

        return Session::get('csrf_token');
    }

    public static function verify($token) {
        Session::start();

        if (!Session::has('csrf_token')) {
            return false;
        }

        return hash_equals(Session::get('csrf_token'), $token);
    }

    public static function field() {
        $token = self::generate();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
    }

    public static function check() {
        $token = Request::post('csrf_token');

        if (!self::verify($token)) {
            http_response_code(403);
            die('CSRF token validation failed');
        }
    }
}
