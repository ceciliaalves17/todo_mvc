<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: /todo_mvc/public");
    exit;
}

require_once __DIR__ . "/../../models/Task.php";

$task = new Task();
$tasks = $task->getByUser($_SESSION['user']['id']);
?>

<h1>Dashboard</h1>

<p>Bem-vindo, <?= $_SESSION['user']['name']; ?></p>

<a href="/todo_mvc/public/logout.php">Sair</a>

<h3>Tarefas</h3>

<?php foreach ($tasks as $t): ?>
    <p>
        <?= $t['title'] ?>
        <a href="/todo_mvc/app/controllers/TaskController.php?delete=<?= $t['id'] ?>">Excluir</a>
    </p>
<?php endforeach; ?>

<h3>Adicionar tarefa</h3>

<form method="POST" action="/todo_mvc/app/controllers/TaskController.php">
    <input name="title" placeholder="Nova tarefa">
    <button>Adicionar</button>
</form>