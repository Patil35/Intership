<?php
require_once __DIR__ . '/auth.php';
$page_title = $page_title ?? 'Avsarmarg | Internship Challenges 2026-27';
$studentNav = current_student();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/theme.css">
</head>
<body>
<header class="am-header">
  <div class="am-container am-nav-wrap">
    <a href="<?= e(BASE_URL) ?>/dashboard.php" class="am-brand">
      <img src="<?= e(BASE_URL) ?>/assets/images/avasarmarg.webp" alt="Avsarmarg" onerror="this.style.display='none'">
      <span>Avsar<b>marg</b></span>
    </a>
    <nav class="am-nav">
      <a href="<?= e(BASE_URL) ?>/dashboard.php" class="<?= ($active ?? '') === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
      <a href="<?= e(BASE_URL) ?>/profile.php" class="<?= ($active ?? '') === 'profile' ? 'active' : '' ?>">Profile</a>
      <a href="<?= e(BASE_URL) ?>/admin/login.php">Admin</a>
      <?php if ($studentNav): ?>
        <span class="am-chip"><?= e(explode(' ', $studentNav['full_name'])[0]) ?></span>
        <a href="<?= e(BASE_URL) ?>/login.php?logout=1" class="am-btn-sm">Logout</a>
      <?php else: ?>
        <a href="<?= e(BASE_URL) ?>/login.php">Login</a>
        <a href="<?= e(BASE_URL) ?>/register.php" class="am-btn-sm">Register</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main>