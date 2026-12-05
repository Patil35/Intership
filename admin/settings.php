<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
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

if (!function_exists('e')) {
  function e(?string $v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
  }
}

function set_admin_pdo(): ?PDO {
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

if (empty($_SESSION['admin_id'])) {
  header('Location: login.php');
  exit;
}

if (empty($_SESSION['set_admin_csrf'])) {
  $_SESSION['set_admin_csrf'] = bin2hex(random_bytes(32));
}

$pdo = set_admin_pdo();
$adminName = 'Admin';
$msg = '';
$err = '';
$cfg = [
  'site_title'       => 'Avsarmarg | Internship Challenges 2026-27',
  'challenge_cycle'  => 'Internship Challenges 2026-27',
  'support_email'    => 'support@avsarmarg.in',
  'registration_open'=> '1',
];

if (!$pdo) {
  $err = 'Database connection failed. Please check MySQL service and database credentials.';
} else {
  try {
    $aStmt = $pdo->prepare('SELECT full_name FROM admins WHERE id = ?');
    $aStmt->execute([(int)$_SESSION['admin_id']]);
    $aRow = $aStmt->fetch();
    if ($aRow && !empty($aRow['full_name'])) {
      $adminName = $aRow['full_name'];
    }
  } catch (Throwable $e) {}

  try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
      setting_key VARCHAR(100) PRIMARY KEY,
      setting_value TEXT NOT NULL
    )");
  } catch (Throwable $e) {}

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? '';
    if (!$token || !hash_equals($_SESSION['set_admin_csrf'], $token)) {
      $_SESSION['set_admin_csrf'] = bin2hex(random_bytes(32));
      $err = 'Token refreshed. Please submit again.';
    } else {
      $pairs = [
        'site_title'        => trim($_POST['site_title'] ?? ''),
        'challenge_cycle'   => trim($_POST['challenge_cycle'] ?? ''),
        'support_email'     => trim($_POST['support_email'] ?? ''),
        'registration_open' => !empty($_POST['registration_open']) ? '1' : '0',
      ];
      try {
        $up = $pdo->prepare('INSERT INTO settings(setting_key, setting_value) VALUES(?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
        foreach ($pairs as $k => $v) {
          $up->execute([$k, $v]);
        }
        $msg = 'Portal settings saved successfully.';
      } catch (Throwable $e) {
        $err = 'Could not save settings: ' . $e->getMessage();
      }
    }
  }

  try {
    foreach ($pdo->query('SELECT setting_key, setting_value FROM settings') as $row) {
      $cfg[$row['setting_key']] = $row['setting_value'];
    }
  } catch (Throwable $e) {}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portal Settings | Avsarmarg Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background: #f8faff;
      color: #0f172a;
    }
    h1, h2, h3 { font-family: 'Plus Jakarta Sans', sans-serif; margin-top: 0; }
    .shell { display: flex; min-height: 100vh; }
    .sidebar {
      width: 250px;
      flex-shrink: 0;
      background: linear-gradient(180deg, #090d1f 0%, #1e1b4b 100%);
      color: #e2e8f0;
      padding: 22px 16px;
      display: flex;
      flex-direction: column;
    }
    .brand {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 1.25rem;
      font-weight: 800;
      color: #fff;
      padding-bottom: 16px;
      border-bottom: 1px solid rgba(255,255,255,0.12);
      margin-bottom: 16px;
    }
    .brand span { color: #a78bfa; }
    .brand small { display: block; font-size: 0.7rem; color: #94a3b8; letter-spacing: 1px; margin-top: 2px; }
    .nav { display: flex; flex-direction: column; gap: 6px; flex: 1; }
    .nav a {
      text-decoration: none;
      color: #cbd5e1;
      padding: 10px 14px;
      border-radius: 10px;
      font-size: 0.9rem;
      font-weight: 500;
    }
    .nav a:hover, .nav a.active {
      background: linear-gradient(135deg, rgba(37,99,235,0.4), rgba(124,58,237,0.5));
      color: #fff;
    }
    .foot { border-top: 1px solid rgba(255,255,255,0.12); padding-top: 14px; font-size: 0.85rem; }
    .foot a { color: #a5b4fc; text-decoration: none; display: inline-block; margin-top: 6px; }
    .main { flex: 1; padding: 28px 24px; }
    .card {
      background: #fff;
      border: 1px solid #e0e7ff;
      border-radius: 16px;
      padding: 24px;
      box-shadow: 0 8px 24px rgba(79,70,229,0.06);
      max-width: 680px;
    }
    label.field {
      display: flex;
      flex-direction: column;
      gap: 6px;
      font-size: 0.86rem;
      font-weight: 600;
      margin-bottom: 14px;
    }
    input[type="text"], input[type="email"] {
      width: 100%;
      padding: 10px 13px;
      border-radius: 10px;
      border: 1px solid #cbd5e1;
      font-size: 0.92rem;
      background: #fff;
      color: #0f172a;
    }
    input:focus {
      outline: none;
      border-color: #4f46e5;
      box-shadow: 0 0 0 3px rgba(79,70,229,0.14);
    }
    .check-row {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 0.9rem;
      font-weight: 600;
      margin-bottom: 18px;
    }
    .btn-grad {
      background: linear-gradient(135deg, #2563eb, #7c3aed);
      color: #fff;
      border: none;
      padding: 11px 22px;
      border-radius: 999px;
      font-size: 0.9rem;
      font-weight: 600;
      cursor: pointer;
    }
    .alert-ok { background: #eef2ff; border: 1px solid #a5b4fc; color: #3730a3; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 0.9rem; max-width: 680px; }
    .alert-err { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 0.9rem; max-width: 680px; }
    @media (max-width: 900px) {
      .shell { flex-direction: column; }
      .sidebar { width: 100%; }
    }
  </style>
</head>
<body>
<div class="shell">
  <aside class="sidebar">
    <div class="brand">
      Avsar<span>marg</span>
      <small>ADMIN · 2026–27</small>
    </div>
    <nav class="nav">
      <a href="dashboard.php">◈ Dashboard</a>
      <a href="students.php">◉ Students</a>
      <a href="branches.php">❖ Branches</a>
      <a href="challenges.php">⚡ Challenges</a>
      <a href="questions.php">❓ Questions</a>
      <a href="results.php">▤ Results</a>
      <a href="internships.php">♧ Internships</a>
      <a href="settings.php" class="active">⚙ Settings</a>
    </nav>
    <div class="foot">
      <div><?= e($adminName) ?></div>
      <a href="login.php?logout=1">Logout →</a>
    </div>
  </aside>

  <main class="main">
    <h1>Portal Settings</h1>
    <?php if ($msg): ?><div class="alert-ok"><?= e($msg) ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert-err"><?= e($err) ?></div><?php endif; ?>

    <div class="card">
      <form method="post">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['set_admin_csrf']) ?>">

        <label class="field">Site Title
          <input type="text" name="site_title" required value="<?= e($cfg['site_title']) ?>">
        </label>

        <label class="field">Active Challenge Cycle
          <input type="text" name="challenge_cycle" required value="<?= e($cfg['challenge_cycle']) ?>">
        </label>

        <label class="field">Support Email
          <input type="email" name="support_email" required value="<?= e($cfg['support_email']) ?>">
        </label>

        <label class="check-row">
          <input type="checkbox" name="registration_open" value="1" <?= (($cfg['registration_open'] ?? '1') === '1') ? 'checked' : '' ?>>
          Allow new student registrations for 2026–27
        </label>

        <button type="submit" class="btn-grad">Save Settings</button>
      </form>
    </div>
  </main>
</div>
</body>
</html>