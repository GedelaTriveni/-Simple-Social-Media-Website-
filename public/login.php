<?php
require_once __DIR__ . '/../inc/auth.php';
require_once __DIR__ . '/../inc/functions.php';
verify_csrf();

$errors = [];
$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE email = :e');
    $stmt->execute([':e' => $email]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($u && password_verify($pass, $u['password_hash'])) {
        $_SESSION['user_id'] = (int)$u['id'];
        redirect('/feed.php');
    } else {
        $errors[] = "Invalid email or password.";
    }
}
include __DIR__ . '/_header.php';
?>
<section class="card narrow">
  <h2>Welcome back</h2>
  <?php if ($errors): ?>
    <div class="alert">
      <?php foreach ($errors as $er): ?><div><?= esc($er) ?></div><?php endforeach; ?>
    </div>
  <?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
    <label>Email</label>
    <input name="email" type="email" value="<?= esc($email) ?>" required>
    <label>Password</label>
    <input name="password" type="password" required>
    <button type="submit">Log in</button>
    <p class="hint">No account? <a href="/signup.php">Sign up</a></p>
  </form>
</section>
<?php include __DIR__ . '/_footer.php'; ?>
