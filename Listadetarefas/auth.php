<?php

require_once __DIR__ . '/config.php';

function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function get_user($pdo, $id) {
    $stmt = $pdo->prepare('SELECT id, nome, email FROM usuarios WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
