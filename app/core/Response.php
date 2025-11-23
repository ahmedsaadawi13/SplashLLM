<?php
// FILE: /app/core/Response.php

class Response {

    public static function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    public static function success($data = null, $message = '', $code = 200) {
        self::json([
            'status' => 'success',
            'data' => $data,
            'message' => $message,
            'code' => $code
        ], $code);
    }

    public static function error($message = 'An error occurred', $code = 400, $data = null) {
        self::json([
            'status' => 'error',
            'message' => $message,
            'data' => $data,
            'code' => $code
        ], $code);
    }

    public static function redirect($url, $statusCode = 302) {
        header("Location: {$url}", true, $statusCode);
        exit;
    }

    public static function back() {
        $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '/';
        self::redirect($referer);
    }

    public static function download($filepath, $filename = null) {
        if (!file_exists($filepath)) {
            http_response_code(404);
            die('File not found');
        }

        if ($filename === null) {
            $filename = basename($filepath);
        }

        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filepath));

        readfile($filepath);
        exit;
    }

    public static function notFound() {
        http_response_code(404);
        echo '404 - Page Not Found';
        exit;
    }
}
