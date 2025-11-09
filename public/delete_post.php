<?php
require_once __DIR__ . '/../inc/auth.php';
require_login();
require_once __DIR__ . '/../inc/functions.php';
verify_csrf();

$user = current_user();
$post_id = (int)($_POST['post_id'] ?? 0);
if ($post_id > 0) {
    // Ensure ownership
    $stmt = $pdo->prepare('SELECT user_id FROM posts WHERE id = :id');
    $stmt->execute([':id' => $post_id]);
    $owner = $stmt->fetchColumn();
    if ((int)$owner === (int)$user['id']) {
        $pdo->prepare('DELETE FROM posts WHERE id = :id')->execute([':id' => $post_id]);
    }
}
redirect('/feed.php');
