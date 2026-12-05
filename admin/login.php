<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

foreach ([__DIR__ . '/../includes/auth.php', __DIR__ . '/../config/config.php', __DIR__ . '/../includes/config.php'] as $inc) {
  if (file_exists($inc)) {
    @require_once $inc;
  }
}

if (!defined('BASE_URL')) {
  define('BASE_URL', '/avsarmarg_platform');
}

function admin_pdo(): ?PDO {
  if (function_exists('db')) {
    try {
      $c = db();
      if ($c instanceof PDO) return $c;
    } catch (Throwable $e) {}
  }
  try {
    $host = defined('DB_HOST') ? DB_HOST : 'localhost';
    $name = defined('DB_NAME') ? DB_NAME : 'avsarmarg_db';
    $user = defined('DB_USER') ? DB_USER : 'root';
    $pass = defined('DB_PASS') ? DB_PASS : '';
    return new PDO("mysql:host={$host};dbname={$name};charset=utf8mb4", $user, $pass, [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
  } catch (Throwable $e) {
    return null;
  }
}

if (!function_exists('e')) {
  function e(?string $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
}

if (empty($_SESSION['admin_login_csrf'])) {
  $_SESSION['admin_login_csrf'] = bin2hex(random_bytes(32));
}

if (isset($_GET['logout'])) {
  unset($_SESSION['admin_id']);
  header('Location: login.php');
  exit;
}

if (!empty($_SESSION['admin_id'])) {
  header('Location: dashboard.php');
  exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $token = $_POST['csrf'] ?? '';
  if (!$token || !hash_equals($_SESSION['admin_login_csrf'], $token)) {
    $_SESSION['admin_login_csrf'] = bin2hex(random_bytes(32));
    $error = 'Form token refreshed. Please enter your password and sign in again.';
  } else {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass  = $_POST['password'] ?? '';
    $pdo   = admin_pdo();
    if (!$pdo) {
      $error = 'Database connection failed. Start MySQL and check database credentials.';
    } else {
      try {
        $stmt = $pdo->prepare('SELECT id, password_hash FROM admins WHERE email = ?');
        $stmt->execute([$email]);
        $adm = $stmt->fetch();
        if ($adm && password_verify($pass, $adm['password_hash'])) {
          session_regenerate_id(true);
          $_SESSION['admin_id'] = (int)$adm['id'];
          $_SESSION['admin_login_csrf'] = bin2hex(random_bytes(32));
          header('Location: dashboard.php');
          exit;
        }
        $error = 'Invalid admin email or password.';
      } catch (Throwable $ex) {
        $error = 'Admins table missing in database. Please create an admin account via Register below.';
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | Avsarmarg</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #090d1f 0%, #1e1b4b 55%, #312e81 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      color: #0f172a;
    }
    .box { width: 100%; max-width: 430px; }
    .top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
    .brand { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 1.25rem; color: #fff; text-decoration: none; }
    .brand span { color: #a78bfa; }
    .back { color: #cbd5e1; text-decoration: none; font-size: 0.88rem; }
    .card {
      background: #fff;
      border-radius: 20px;
      padding: 28px 24px;
      box-shadow: 0 22px 50px rgba(9, 13, 31, 0.45);
    }
    .eyebrow { font-size: 0.74rem; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; color: #7c3aed; }
    h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.6rem; margin: 6px 0 6px; }
    p.sub { margin: 0 0 18px; color: #475569; font-size: 0.9rem; }
    .err { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 10px 14px; border-radius: 10px; margin-bottom: 14px; font-size: 0.86rem; }
    label { display: flex; flex-direction: column; gap: 6px; font-size: 0.85rem; font-weight: 600; margin-bottom: 14px; }
    input { width: 100%; padding: 11px 13px; border-radius: 10px; border: 1px solid #cbd5e1; font-size: 0.92rem; }
    input:focus { outline: none; border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79,70,229,0.14); }
    button {
      width: 100%;
      padding: 13px;
      border: none;
      border-radius: 999px;
      background: linear-gradient(135deg, #2563eb, #7c3aed);
      color: #fff;
      font-weight: 700;
      font-size: 0.95rem;
      cursor: pointer;
    }
    .foot { text-align: center; margin-top: 16px; font-size: 0.88rem; color: #475569; }
    .foot a { color: #4f46e5; font-weight: 600; text-decoration: none; }
  </style>
</head>
<body>
  <div class="box">
    <div class="top">
      <a class="brand" href="<?= e(BASE_URL) ?>/index.php">Avsar<span>marg</span></a>
      <a class="back" href="<?= e(BASE_URL) ?>/login.php">Student Login →</a>
    </div>
    <div class="card">
      <div class="eyebrow">Avsarmarg Admin Portal</div>
      <h1>Admin Login</h1>
      <p class="sub">Sign in to manage branches, challenges, questions &amp; students.</p>
      <?php if ($error): ?><div class="err"><?= e($error) ?></div><?php endif; ?>
      <form method="post">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['admin_login_csrf']) ?>">
        <label>Admin Email
          <input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>" placeholder="admin@avsarmarg.in">
        </label>
        <label>Password
          <input type="password" name="password" required placeholder="••••••••">
        </label>
        <button type="submit">Sign in to Admin →</button>
      </form>
      <div class="foot">Need a new admin account? <a href="register.php">Create Admin Account</a></div>
    </div>
  </div>
</body>
</html>