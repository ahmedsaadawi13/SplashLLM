<?php
// FILE: /app/controllers/UserController.php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/User.php';

class UserController extends Controller {

    public function index() {
        $this->requireRole(['tenant_admin']);

        $tenantId = $this->tenantId();
        $userModel = new User();

        $users = $userModel->getByTenant($tenantId);

        $this->view('users/index', ['users' => $users]);
    }

    public function create() {
        $this->requireRole(['tenant_admin']);

        if (Request::isPost()) {
            CSRF::check();

            $validation = $this->validate(Request::all(), [
                'name' => 'required|max:255',
                'email' => 'required|email|max:255',
                'password' => 'required|min:8',
                'role' => 'required|in:tenant_admin,developer,analyst,end_user'
            ]);

            if (!$validation['valid']) {
                Session::flash('error', 'Validation failed');
                $this->redirect('/users/create');
                return;
            }

            $userModel = new User();
            $existing = $userModel->getByEmail(Request::post('email'));

            if ($existing) {
                Session::flash('error', 'User with this email already exists');
                $this->redirect('/users/create');
                return;
            }

            $userModel->createUser([
                'tenant_id' => $this->tenantId(),
                'name' => Request::post('name'),
                'email' => Request::post('email'),
                'password' => Request::post('password'),
                'role' => Request::post('role'),
                'status' => 'active'
            ]);

            Session::flash('success', 'User created successfully');
            $this->redirect('/users');
            return;
        }

        $this->view('users/create');
    }

    public function edit($id) {
        $this->requireRole(['tenant_admin']);

        $tenantId = $this->tenantId();
        $userModel = new User();

        $user = $userModel->find($id);

        if (!$user || $user['tenant_id'] != $tenantId) {
            Session::flash('error', 'User not found');
            $this->redirect('/users');
            return;
        }

        if (Request::isPost()) {
            CSRF::check();

            $data = [
                'name' => Request::post('name'),
                'role' => Request::post('role'),
                'status' => Request::post('status')
            ];

            if (!empty(Request::post('password'))) {
                $data['password'] = Request::post('password');
            }

            $userModel->updateUser($id, $data);

            Session::flash('success', 'User updated successfully');
            $this->redirect('/users');
            return;
        }

        $this->view('users/edit', ['user' => $user]);
    }
}
