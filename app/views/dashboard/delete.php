<?php
session_start();

$conn = new PDO("mysql:host=localhost;dbname=todo_mvc", "root", "");

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM tasks WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");