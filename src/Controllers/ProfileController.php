<?php

namespace App\Controllers;

use App\Controller;
use App\Models\User;
use App\Controllers\AuthController;

class ProfileController extends Controller
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function index()
    {
        AuthController::requireAuth();

        $userId = (int)($_SESSION['user_id'] ?? 0);
        $user = $userId ? $this->userModel->getUserById($userId) : null;

        if (!$user) {
            http_response_code(404);
            echo '<h1>404 - User Not Found</h1>';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = (string)($_POST['password'] ?? '');
            $passwordConfirm = (string)($_POST['password_confirm'] ?? '');

            if ($name === '' || $email === '') {
                $error = 'Please fill in all required fields.';
                $this->render('profile\index', ['user' => $user, 'error' => $error]);
                return;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
                $this->render('profile\index', ['user' => $user, 'error' => $error]);
                return;
            }

            if ($this->userModel->isEmailTaken($email, $userId)) {
                $error = 'This email is already in use.';
                $this->render('profile\index', ['user' => $user, 'error' => $error]);
                return;
            }

            $updateData = [
                'name' => $name,
                'email' => $email,
            ];

            // Optional password change
            if ($password !== '' || $passwordConfirm !== '') {
                if ($password !== $passwordConfirm) {
                    $error = 'Passwords do not match.';
                    $this->render('profile\index', ['user' => $user, 'error' => $error]);
                    return;
                }
                if (strlen($password) < 6) {
                    $error = 'Password must be at least 6 characters.';
                    $this->render('profile\index', ['user' => $user, 'error' => $error]);
                    return;
                }
                $updateData['password'] = $password;
            }

            $ok = $this->userModel->updateUser($userId, $updateData);
            if ($ok) {
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                $_SESSION['success_message'] = 'Profile updated.';
                header('Location: /profile');
                exit;
            }

            $error = 'Could not update profile. Please try again.';
            $this->render('profile\index', ['user' => $user, 'error' => $error]);
            return;
        }

        $this->render('profile\index', [
            'user' => $user,
        ]);
    }
}


