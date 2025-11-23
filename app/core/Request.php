<?php
// FILE: /app/core/Request.php

class Request {

    public static function method() {
        return $_SERVER['REQUEST_METHOD'];
    }

    public static function isPost() {
        return self::method() === 'POST';
    }

    public static function isGet() {
        return self::method() === 'GET';
    }

    public static function isPut() {
        return self::method() === 'PUT';
    }

    public static function isDelete() {
        return self::method() === 'DELETE';
    }

    public static function uri() {
        return trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    }

    public static function get($key, $default = null) {
        return isset($_GET[$key]) ? self::clean($_GET[$key]) : $default;
    }

    public static function post($key, $default = null) {
        return isset($_POST[$key]) ? self::clean($_POST[$key]) : $default;
    }

    public static function input($key, $default = null) {
        return self::post($key) ?? self::get($key, $default);
    }

    public static function all() {
        return array_merge($_GET, $_POST);
    }

    public static function has($key) {
        return isset($_GET[$key]) || isset($_POST[$key]);
    }

    public static function file($key) {
        return isset($_FILES[$key]) ? $_FILES[$key] : null;
    }

    public static function header($key) {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $key));
        return isset($_SERVER[$key]) ? $_SERVER[$key] : null;
    }

    public static function bearerToken() {
        $header = self::header('Authorization');
        if ($header && preg_match('/Bearer\s+(.*)$/i', $header, $matches)) {
            return $matches[1];
        }
        return null;
    }

    public static function ip() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            return $_SERVER['REMOTE_ADDR'];
        }
    }

    public static function userAgent() {
        return isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';
    }

    public static function isAjax() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    public static function json() {
        $input = file_get_contents('php://input');
        return json_decode($input, true);
    }

    private static function clean($data) {
        if (is_array($data)) {
            return array_map([self::class, 'clean'], $data);
        }
        return trim($data);
    }
}
