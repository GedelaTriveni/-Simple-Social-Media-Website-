<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';

function current_user(): ?array {
    if (!empty($_SESSION['user_id'])) {
        static $cache = null;
        if ($cache !== null) return $cache;
        global $pdo;
        $stmt = $pdo->prepare('SELECT id, name, email, created_at FROM users WHERE id = :id');
        $stmt->execute([':id' => $_SESSION['user_id']]);
        $u = $stmt->fetch(PDO::FETCH_ASSOC);
        $cache = $u ?: null;
        return $cache;
    }
    return null;
}

function require_login(): void {
    if (!current_user()) {
        redirect('/login.php');
    }
}
