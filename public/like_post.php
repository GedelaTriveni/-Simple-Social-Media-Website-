<?php
require_once __DIR__ . '/../inc/auth.php';
require_login();
require_once __DIR__ . '/../inc/functions.php';
verify_csrf();

$post_id = (int)($_POST['post_id'] ?? 0);
$user = current_user();

if ($post_id > 0) {
    // toggle like
    $stmt = $pdo->prepare('SELECT id FROM likes WHERE user_id = :u AND post_id = :p');
    $stmt->execute([':u' => $user['id'], ':p' => $post_id]);
    $like = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($like) {
        $pdo->prepare('DELETE FROM likes WHERE id = :id')->execute([':id' => $like['id']]);
    } else {
        try {
            $pdo->prepare('INSERT INTO likes(user_id, post_id) VALUES(:u, :p)')->execute([':u' => $user['id'], ':p' => $post_id]);
        } catch (Throwable $e) { /* ignore unique constraint */ }
    }
}
redirect('/feed.php');
