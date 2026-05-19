<?php

require_once __DIR__ . "/../models/User.php";

class AuthController {

    public function login() {

        $userModel = new User();

        $user = $userModel->findByEmail($_POST['email']);

        if ($user && password_verify($_POST['password'], $user['password'])) {

            $_SESSION['user'] = $user;

            header("Location: /todo_mvc/app/views/dashboard/index.php");
            exit;
        }

        echo "Login inválido";
    }

    public function register() {

        $userModel = new User();

        $userModel->create(
            $_POST['name'],
            $_POST['email'],
            $_POST['password']
        );

        echo "Usuário cadastrado!";
    }
}