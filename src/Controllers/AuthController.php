<?php

namespace App\Controllers;

use App\Controller;
use App\Models\User;

class AuthController extends Controller
{
    private $userModel;

    public function __construct()
    {
        // Session is auto-started via config/session.php
        try {
            $this->userModel = new User();
        } catch (\Exception $e) {
            die('Database connection error: ' . $e->getMessage());
        }
    }

    public function login()
    {
        // If already logged in, redirect
        if (isset($_SESSION['user_id'])) {
            if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
                header('Location: /admin/dashboard');
            } else {
                header('Location: /');
            }
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $error = 'Please fill in all required fields.';
                $this->render('auth\login', ['error' => $error]);
                return;
            }

            $user = $this->userModel->verifyPassword($email, $password);
            
            if ($user && $user['status'] == 1) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                
                if ($user['role'] === 'admin') {
                    header('Location: /admin/dashboard');
                } else {
                    header('Location: /');
                }
                exit;
            } else {
                $error = 'Incorrect email or password.';
                $this->render('auth\login', ['error' => $error]);
                return;
            }
        }

        $this->render('auth\login', []);
    }

    public function register()
    {
        // If already logged in, redirect
        if (isset($_SESSION['user_id'])) {
            header('Location: /');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $passwordConfirm = $_POST['password_confirm'] ?? '';

            if (empty($name) || empty($email) || empty($password)) {
                $error = 'Please fill in all required fields.';
                $this->render('auth\register', ['error' => $error]);
                return;
            }

            if ($password !== $passwordConfirm) {
                $error = 'Passwords do not match.';
                $this->render('auth\register', ['error' => $error]);
                return;
            }

            // Check if email exists
            $existingUser = $this->userModel->getUserByEmail($email);
            if ($existingUser) {
                $error = 'This email is already in use.';
                $this->render('auth\register', ['error' => $error]);
                return;
            }

            $userId = $this->userModel->createUser($name, $email, $password);
            
            if ($userId) {
                $_SESSION['user_id'] = $userId;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_role'] = 'user';
                
                header('Location: /');
                exit;
            } else {
                $error = 'Registration failed. Please try again.';
                $this->render('auth\register', ['error' => $error]);
                return;
            }
        }

        $this->render('auth\register', []);
    }

    public function logout()
    {
        // Session is auto-started via config/session.php
        session_destroy();
        header('Location: /');
        exit;
    }

    public static function requireAuth()
    {
        // Session is auto-started via config/session.php
        if (!isset($_SESSION['user_id'])) {
            header('Location: /auth/login');
            exit;
        }
    }

    public static function requireAdmin()
    {
        // Session is auto-started via config/session.php
        if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
            header('Location: /auth/login');
            exit;
        }
    }

    public static function getCurrentUser()
    {
        // Session is auto-started via config/session.php
        if (isset($_SESSION['user_id'])) {
            return [
                'id' => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'] ?? '',
                'email' => $_SESSION['user_email'] ?? '',
                'role' => $_SESSION['user_role'] ?? 'user'
            ];
        }
        return null;
    }
}
