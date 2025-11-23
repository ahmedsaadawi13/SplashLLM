<?php
// FILE: /app/models/User.php

require_once __DIR__ . '/../core/Model.php';

class User extends Model {

    protected $table = 'users';

    public function createUser($data) {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return $this->create($data);
    }

    public function updateUser($id, $data) {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->update($id, $data);
    }

    public function getByEmail($email) {
        return $this->first('email', $email);
    }

    public function getByTenant($tenantId) {
        return $this->where('tenant_id', $tenantId);
    }

    public function verifyPassword($user, $password) {
        return password_verify($password, $user['password']);
    }

    public function authenticate($email, $password) {
        $user = $this->getByEmail($email);

        if (!$user) {
            return null;
        }

        if (!$this->verifyPassword($user, $password)) {
            return null;
        }

        if ($user['status'] !== 'active') {
            return null;
        }

        return $user;
    }
}
