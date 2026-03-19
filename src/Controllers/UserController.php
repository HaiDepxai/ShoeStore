<?php

namespace App\Controllers;

use App\Controller;
use App\Models\User;

class UserController extends Controller
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function index()
    {
        $users = $this->userModel->getAllUsers();
        $this->render('users\user-list', ['users' => $users]);
    }

    public function show($userId)
    {
        $user = $this->userModel->getUserById($userId);
        $this->render('users\user-detail', ['user' => $user]);
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $firstName = trim($_POST['firstname'] ?? '');
            $lastName = trim($_POST['lastname'] ?? '');
            $passwordInput = $_POST['password_input'] ?? '';
            $passwordCheck = $_POST['password_check'] ?? '';
            $email = trim($_POST['email'] ?? '');

            $this->userModel->createUser($username, $firstName, $lastName, $passwordInput, $passwordCheck, $email);
        }

        $this->render('users\user-form', ['user' => []]);
    }

    public function update($userId)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $firstName = trim($_POST['firstname'] ?? '');
            $lastName = trim($_POST['lastname'] ?? '');
            $passwordInput = $_POST['password_input'] ?? '';
            $passwordCheck = $_POST['password_check'] ?? '';
            $email = trim($_POST['email'] ?? '');

            $this->userModel->updateUser(
                $userId,
                $username,
                $firstName,
                $lastName,
                $passwordInput,
                $passwordCheck,
                $email
            );
        }

        $user = $this->userModel->getUserById($userId);
        $this->render('users\user-form', ['user' => $user]);
    }

    public function delete($userId)
    {
        $this->userModel->deleteUser($userId);
        header('Location: /user');
        exit;
    }
}
