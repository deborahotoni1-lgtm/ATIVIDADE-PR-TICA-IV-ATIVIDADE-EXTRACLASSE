<?php
require_once __DIR__ . '/auth.php';
require_login();
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $pdo->prepare('SELECT concluida FROM tarefas WHERE id = ? AND usuario_id = ?');
        $stmt->execute([$id, $_SESSION['user_id']]);
        $t = $stmt->fetch();
        if ($t) {
            $novo = $t['concluida'] ? 0 : 1;
            $stmt = $pdo->prepare('UPDATE tarefas SET concluida = ? WHERE id = ? AND usuario_id = ?');
            $stmt->execute([$novo, $id, $_SESSION['user_id']]);
        }
    }
}
header('Location: index.php'); exit;
