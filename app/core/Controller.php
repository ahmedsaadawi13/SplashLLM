<?php
// FILE: /app/core/Controller.php

class Controller {

    protected function view($view, $data = [], $layout = 'main') {
        View::render($view, $data, $layout);
    }

    protected function json($data, $statusCode = 200) {
        Response::json($data, $statusCode);
    }

    protected function redirect($url) {
        Response::redirect($url);
    }

    protected function back() {
        Response::back();
    }

    protected function validate($data, $rules) {
        return ValidationHelper::validate($data, $rules);
    }

    protected function requireAuth() {
        Auth::requireAuth();
    }

    protected function requireRole($roles) {
        Auth::requireRole($roles);
    }

    protected function user() {
        return Auth::user();
    }

    protected function tenantId() {
        return Auth::tenantId();
    }
}
