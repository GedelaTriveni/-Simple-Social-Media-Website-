<?php
require_once __DIR__ . '/../inc/auth.php';
require_login();
require_once __DIR__ . '/../inc/functions.php';
verify_csrf();

$user = current_user();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT id, user_id, content FROM posts WHERE id = :id');
$stmt->execute([':id' => $id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    http_response_code(404);
    echo "Post not found.";
    exit;
}
if ((int)$post['user_id'] !== (int)$user['id']) {
    http_response_code(403);
    echo "Not allowed.";
    exit;
}

$errors = [];
$content = $post['content'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = trim($_POST['content'] ?? '');
    if ($content === '') {
        $errors[] = "Content cannot be empty.";
    } else {
        $stmt = $pdo->prepare('UPDATE posts SET content = :c, updated_at = CURRENT_TIMESTAMP WHERE id = :id');
        $stmt->execute([':c' => $content, ':id' => $id]);
        redirect('/feed.php');
    }
}

include __DIR__ . '/_header.php';
?>
<section class="card narrow">
  <h2>Edit post</h2>
  <?php if ($errors): ?>
    <div class="alert">
      <?php foreach ($errors as $er): ?><div><?= esc($er) ?></div><?php endforeach; ?>
    </div>
  <?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
    <input type="hidden" name="id" value="<?= (int)$id ?>">
    <textarea name="content" rows="5" required><?= esc($content) ?></textarea>
    <button type="submit">Save</button>
    <a class="btn" href="/feed.php">Cancel</a>
  </form>
</section>
<?php include __DIR__ . '/_footer.php'; ?>
