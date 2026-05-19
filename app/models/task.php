<?php
require_once __DIR__ . "/../../config/database.php";

class Task {

    public function create($title, $user_id) {
        $conn = Database::connect();

        $stmt = $conn->prepare(
            "INSERT INTO tasks (title, user_id) VALUES (?, ?)"
        );

        return $stmt->execute([$title, $user_id]);
    }

    public function getByUser($user_id) {
        $conn = Database::connect();

        $stmt = $conn->prepare(
            "SELECT * FROM tasks WHERE user_id = ?"
        );

        $stmt->execute([$user_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete($id) {
        $conn = Database::connect();

        $stmt = $conn->prepare(
            "DELETE FROM tasks WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }
}