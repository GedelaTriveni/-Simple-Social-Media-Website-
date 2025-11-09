<?php
require_once __DIR__ . '/../inc/auth.php';
require_once __DIR__ . '/../inc/functions.php';
verify_csrf();

$errors = [];
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($name === '' || $email === '' || $pass === '') {
        $errors[] = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email.";
    } else {
        try {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users(name, email, password_hash) VALUES(:n, :e, :p)');
            $stmt->execute([':n' => $name, ':e' => $email, ':p' => $hash]);
            $_SESSION['user_id'] = (int)$pdo->lastInsertId();
            redirect('/feed.php');
        } catch (Throwable $e) {
            if (strpos($e->getMessage(), 'Duplicate') !== false || strpos($e->getMessage(), 'UNIQUE') !== false) {
                $errors[] = "Email already registered.";
            } else {
                $errors[] = "Error: " . $e->getMessage();
            }
        }
    }
}
include __DIR__ . '/_header.php';
?>
<section class="card narrow">
  <h2>Create your account</h2>
  <?php if ($errors): ?>
    <div class="alert">
      <?php foreach ($errors as $er): ?><div><?= esc($er) ?></div><?php endforeach; ?>
    </div>
  <?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
    <label>Name</label>
    <input name="name" value="<?= esc($name) ?>" required>
    <label>Email</label>
    <input name="email" type="email" value="<?= esc($email) ?>" required>
    <label>Password</label>
    <input name="password" type="password" required minlength="6">
    <button type="submit">Sign up</button>
    <p class="hint">Already have an account? <a href="/login.php">Log in</a></p>
  </form>
</section>
<?php include __DIR__ . '/_footer.php'; ?>
