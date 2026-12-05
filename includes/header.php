<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($page_title) ? e($page_title) : 'Avsarmarg | Internship Challenges 2026-27' ?></title>
  <style>
    .site-header {
      background: rgba(255, 255, 255, 0.96);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid #e0e7ff;
      position: sticky;
      top: 0;
      z-index: 1000;
      padding: 12px 0;
    }
    .nav-wrap {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .brand-logo {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
    }
    .brand-logo img {
      height: 42px;
      width: auto;
      object-fit: contain;
      display: block;
    }
    .nav-links {
      display: flex;
      align-items: center;
      gap: 24px;
    }
    .nav-links a {
      color: #334155;
      text-decoration: none;
      font-weight: 500;
      font-size: 0.95rem;
      transition: color 0.2s ease;
    }
    .nav-links a:hover, .nav-links a.active {
      color: #4f46e5;
    }
    .nav-btn {
      background: linear-gradient(135deg, #2563eb, #7c3aed) !important;
      color: #ffffff !important;
      padding: 10px 22px;
      border-radius: 50px;
      font-weight: 600;
      box-shadow: 0 4px 14px rgba(124, 58, 237, 0.3);
    }
    .nav-btn:hover {
      opacity: 0.95;
      transform: translateY(-1px);
    }
    @media (max-width: 768px) {
      .nav-links a:not(.nav-btn) {
        display: none;
      }
      .brand-logo img {
        height: 36px;
      }
    }
  </style>
</head>
<body>

<header class="site-header">
  <div class="nav-wrap">
    <!-- Navbar Logo -->
    <a href="index.php" class="brand-logo">
      <img src="avasarmarg.webp" alt="Avsarmarg Logo">
    </a>

    <nav class="nav-links">
      <a href="index.php" class="<?= ($active ?? '') === 'home' ? 'active' : '' ?>">Home</a>
      <a href="index.php#benefits">Benefits</a>
      <a href="index.php#challenges">Assessment</a>
      <a href="index.php#faq">FAQ</a>
      <?php if (function_exists('logged_in') && logged_in()): ?>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php" class="nav-btn">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php" class="nav-btn">Register</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main>