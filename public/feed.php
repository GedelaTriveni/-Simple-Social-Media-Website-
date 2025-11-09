<?php
require_once __DIR__ . '/../inc/auth.php';
require_login();
require_once __DIR__ . '/../inc/functions.php';
verify_csrf();

$user = current_user();

// Create post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['content'])) {
    $content = trim($_POST['content']);
    if ($content !== '') {
        $stmt = $pdo->prepare('INSERT INTO posts(user_id, content) VALUES(:u, :c)');
        $stmt->execute([':u' => $user['id'], ':c' => $content]);
        redirect('/feed.php');
    }
}

// Load posts latest first with like counts and whether current user liked
$stmt = $pdo->prepare('
    SELECT p.id, p.content, p.created_at, p.updated_at, u.name,
           u.id AS author_id,
           (SELECT COUNT(*) FROM likes l WHERE l.post_id = p.id) AS like_count,
           EXISTS(SELECT 1 FROM likes l2 WHERE l2.post_id = p.id AND l2.user_id = :uid) AS liked
    FROM posts p
    JOIN users u ON u.id = p.user_id
    ORDER BY p.id DESC
');
$stmt->execute([':uid' => $user['id']]);
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/_header.php';
?>
<section class="card">
  <h2>Create a post</h2>
  <form method="post" class="post-form">
    <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
    <textarea name="content" rows="3" maxlength="500" placeholder="Share something..."></textarea>
    <div class="actions">
      <button type="submit">Post</button>
    </div>
  </form>
</section>

<section class="feed">
  <?php foreach ($posts as $p): ?>
  <article class="card post">
    <header>
      <strong><?= esc($p['name']) ?></strong>
      <span class="time">
        <?= esc(date('M d, Y H:i', strtotime($p['created_at']))) ?>
        <?php if ($p['updated_at']): ?> · edited<?php endif; ?>
      </span>
    </header>
    <p><?= nl2br(esc($p['content'])) ?></p>
    <footer>
      <form method="post" action="/like_post.php" class="inline">
        <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
        <input type="hidden" name="post_id" value="<?= (int)$p['id'] ?>">
        <button type="submit"><?= $p['liked'] ? 'Unlike' : 'Like' ?> (<?= (int)$p['like_count'] ?>)</button>
      </form>
      <?php if ((int)$p['author_id'] === (int)$user['id']): ?>
        <a class="btn" href="/edit_post.php?id=<?= (int)$p['id'] ?>">Edit</a>
        <form method="post" action="/delete_post.php" class="inline danger" onsubmit="return confirm('Delete this post?');">
          <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
          <input type="hidden" name="post_id" value="<?= (int)$p['id'] ?>">
          <button type="submit">Delete</button>
        </form>
      <?php endif; ?>
    </footer>
  </article>
  <?php endforeach; ?>

  <?php if (!$posts): ?>
    <div class="card"><em>No posts yet. Be the first!</em></div>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/_footer.php'; ?>
