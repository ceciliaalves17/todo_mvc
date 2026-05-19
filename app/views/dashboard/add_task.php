<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new PDO("mysql:host=localhost;dbname=todo_mvc", "root", "");

if (!isset($_POST['title']) || empty($_POST['title'])) {
    die("Título vazio");
}

$title = $_POST['title'];
$userId = $_SESSION['user']['id'];

$stmt = $conn->prepare("INSERT INTO tasks (title, user_id) VALUES (?, ?)");
$stmt->execute([$title, $userId]);

header("Location: index.php");
exit;