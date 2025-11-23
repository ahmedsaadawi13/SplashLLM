<?php
// FILE: /app/controllers/AuthController.php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/User.php';

class AuthController extends Controller {

    public function login() {
        if (Auth::check()) {
            $this->redirect('/dashboard');
            return;
        }

        if (Request::isPost()) {
            CSRF::check();

            $email = Request::post('email');
            $password = Request::post('password');

            $userModel = new User();
            $user = $userModel->authenticate($email, $password);

            if ($user) {
                Auth::login($user);
                $this->redirect('/dashboard');
            } else {
                Session::flash('error', 'Invalid email or password');
                $this->redirect('/auth/login');
            }

            return;
        }

        $this->view('auth/login', [], null);
    }

    public function logout() {
        Auth::logout();
        $this->redirect('/auth/login');
    }
}
