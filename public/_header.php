<?php
require_once __DIR__ . '/../inc/auth.php';
$user = current_user();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MiniLinked</title>
  <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="topbar">
  <div class="brand">MiniLinked</div>
  <nav>
    <?php if ($user): ?>
      <a href="/feed.php">Feed</a>
      <a href="/profile.php">Profile</a>
      <span class="user">👤 <?= esc($user['name']) ?></span>
      <a class="btn" href="/logout.php">Logout</a>
    <?php else: ?>
      <a class="btn" href="/signup.php">Sign up</a>
      <a class="btn" href="/login.php">Log in</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
