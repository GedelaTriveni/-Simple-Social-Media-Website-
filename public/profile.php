<?php
require_once __DIR__ . '/../inc/auth.php';
require_login();
require_once __DIR__ . '/../inc/functions.php';

$user = current_user();

// Count posts and likes
$stmt = $pdo->prepare('SELECT COUNT(*) FROM posts WHERE user_id = :u');
$stmt->execute([':u' => $user['id']]);
$post_count = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare('SELECT COUNT(*) FROM likes WHERE user_id = :u');
$stmt->execute([':u' => $user['id']]);
$like_count = (int)$stmt->fetchColumn();

include __DIR__ . '/_header.php';
?>
<section class="card narrow">
  <h2>Your Profile</h2>
  <div class="list">
    <div><strong>Name:</strong> <?= esc($user['name']) ?></div>
    <div><strong>Email:</strong> <?= esc($user['email']) ?></div>
    <div><strong>Joined:</strong> <?= esc(date('M d, Y', strtotime($user['created_at']))) ?></div>
    <div><strong>Your posts:</strong> <?= $post_count ?></div>
    <div><strong>Likes you gave:</strong> <?= $like_count ?></div>
  </div>
</section>
<?php include __DIR__ . '/_footer.php'; ?>
