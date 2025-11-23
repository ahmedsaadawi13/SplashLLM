<?php
// FILE: /app/core/Auth.php

class Auth {

    public static function login($user) {
        Session::regenerate();
        Session::set('user_id', $user['id']);
        Session::set('tenant_id', $user['tenant_id']);
        Session::set('role', $user['role']);
        Session::set('email', $user['email']);
        Session::set('name', $user['name']);
    }

    public static function logout() {
        Session::destroy();
    }

    public static function check() {
        return Session::has('user_id');
    }

    public static function user() {
        if (!self::check()) {
            return null;
        }

        return [
            'id' => Session::get('user_id'),
            'tenant_id' => Session::get('tenant_id'),
            'role' => Session::get('role'),
            'email' => Session::get('email'),
            'name' => Session::get('name'),
        ];
    }

    public static function id() {
        return Session::get('user_id');
    }

    public static function tenantId() {
        return Session::get('tenant_id');
    }

    public static function role() {
        return Session::get('role');
    }

    public static function isRole($role) {
        return Session::get('role') === $role;
    }

    public static function hasRole($roles) {
        if (!is_array($roles)) {
            $roles = [$roles];
        }
        return in_array(Session::get('role'), $roles);
    }

    public static function isPlatformAdmin() {
        return self::isRole('platform_admin');
    }

    public static function isTenantAdmin() {
        return self::isRole('tenant_admin');
    }

    public static function isDeveloper() {
        return self::hasRole(['tenant_admin', 'developer']);
    }

    public static function isAnalyst() {
        return self::hasRole(['tenant_admin', 'developer', 'analyst']);
    }

    public static function requireAuth() {
        if (!self::check()) {
            header('Location: /auth/login');
            exit;
        }
    }

    public static function requireRole($roles) {
        self::requireAuth();

        if (!self::hasRole($roles)) {
            http_response_code(403);
            die('Access Denied: Insufficient permissions');
        }
    }
}
