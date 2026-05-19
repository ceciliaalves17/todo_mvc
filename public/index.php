<?php

session_start();

// caminho CORRETO absoluto dentro do projeto
require_once __DIR__ . "/../app/controllers/AuthController.php";

$auth = new AuthController();

if (isset($_POST['login'])) {
    $auth->login();
}

if (isset($_POST['register'])) {
    $auth->register();
}

require_once "../app/views/login.php";