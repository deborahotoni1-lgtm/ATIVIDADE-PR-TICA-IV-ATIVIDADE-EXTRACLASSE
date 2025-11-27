<?php
require_once __DIR__ . '/auth.php';
require_login();
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $pdo->prepare('DELETE FROM tarefas WHERE id = ? AND usuario_id = ?');
        $stmt->execute([$id, $_SESSION['user_id']]);
    }
}
header('Location: tasks.php'); exit;
