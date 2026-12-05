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

function stu_admin_pdo(): ?PDO {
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

if (empty($_SESSION['stu_admin_csrf'])) {
  $_SESSION['stu_admin_csrf'] = bin2hex(random_bytes(32));
}

$pdo = stu_admin_pdo();
$adminName = 'Admin';
$msg = '';
$err = '';
$students = [];
$search = trim($_GET['q'] ?? '');
$branchFilter = trim($_GET['branch'] ?? '');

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

  if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_student') {
    $token = $_POST['csrf'] ?? '';
    if (!$token || !hash_equals($_SESSION['stu_admin_csrf'], $token)) {
      $_SESSION['stu_admin_csrf'] = bin2hex(random_bytes(32));
      $err = 'Token refreshed. Please click Delete again.';
    } else {
      try {
        $del = $pdo->prepare('DELETE FROM students WHERE id = ?');
        $del->execute([(int)($_POST['id'] ?? 0)]);
        $msg = 'Student record deleted successfully.';
      } catch (Throwable $e) {
        $err = 'Could not delete student: ' . $e->getMessage();
      }
    }
  }

  try {
    $sql = 'SELECT * FROM students WHERE 1=1';
    $params = [];
    if ($search !== '') {
      $sql .= ' AND (full_name LIKE ? OR email LIKE ? OR college LIKE ?)';
      $like = '%' . $search . '%';
      $params[] = $like;
      $params[] = $like;
      $params[] = $like;
    }
    if ($branchFilter !== '') {
      $sql .= ' AND branch = ?';
      $params[] = $branchFilter;
    }
    $sql .= ' ORDER BY id DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $students = $stmt->fetchAll();
  } catch (Throwable $e) {
    $err = 'Students table not found or query error: ' . $e->getMessage();
  }
}

$branches = [
  'Computer Engineering',
  'Information Technology',
  'Electronics & Telecommunication',
  'Electrical Engineering',
  'Mechanical Engineering',
  'Artificial Intelligence & Data Science',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Students | Avsarmarg Admin</title>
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
      padding: 20px;
      box-shadow: 0 8px 24px rgba(79,70,229,0.06);
      margin-bottom: 20px;
    }
    .filter-bar {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      align-items: center;
    }
    .filter-bar input, .filter-bar select {
      padding: 10px 13px;
      border-radius: 10px;
      border: 1px solid #cbd5e1;
      font-size: 0.9rem;
      background: #fff;
      color: #0f172a;
      min-width: 210px;
    }
    .btn-grad {
      background: linear-gradient(135deg, #2563eb, #7c3aed);
      color: #fff;
      border: none;
      padding: 10px 18px;
      border-radius: 999px;
      font-size: 0.88rem;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
    }
    .btn-reset {
      background: #eef2ff;
      color: #4f46e5;
      border: 1px solid #c7d2fe;
      padding: 10px 14px;
      border-radius: 999px;
      font-size: 0.86rem;
      font-weight: 600;
      text-decoration: none;
    }
    .btn-del {
      background: #fee2e2;
      color: #b91c1c;
      border: 1px solid #fecaca;
      padding: 6px 12px;
      border-radius: 8px;
      font-size: 0.82rem;
      font-weight: 600;
      cursor: pointer;
    }
    .alert-ok { background: #eef2ff; border: 1px solid #a5b4fc; color: #3730a3; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 0.9rem; }
    .alert-err { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 0.9rem; }
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; text-align: left; }
    th { background: #eef2ff; color: #3730a3; font-size: 0.78rem; text-transform: uppercase; padding: 11px 14px; }
    td { padding: 12px 14px; border-bottom: 1px solid #eef2ff; font-size: 0.9rem; }
    @media (max-width: 900px) {
      .shell { flex-direction: column; }
      .sidebar { width: 100%; }
      .filter-bar input, .filter-bar select { width: 100%; min-width: 0; }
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
      <a href="students.php" class="active">◉ Students</a>
      <a href="branches.php">❖ Branches</a>
      <a href="challenges.php">⚡ Challenges</a>
      <a href="questions.php">❓ Questions</a>
      <a href="results.php">▤ Results</a>
      <a href="internships.php">♧ Internships</a>
      <a href="settings.php">⚙ Settings</a>
    </nav>
    <div class="foot">
      <div><?= e($adminName) ?></div>
      <a href="login.php?logout=1">Logout →</a>
    </div>
  </aside>

  <main class="main">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:18px;">
      <div>
        <h1 style="margin-bottom:4px;">Registered Students (<?= count($students) ?>)</h1>
        <p style="margin:0;color:#475569;font-size:0.92rem;">View and filter engineering students by branch, name, or college.</p>
      </div>
    </div>

    <?php if ($msg): ?><div class="alert-ok"><?= e($msg) ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert-err"><?= e($err) ?></div><?php endif; ?>

    <div class="card">
      <form method="get" class="filter-bar">
        <input type="text" name="q" value="<?= e($search) ?>" placeholder="Search name, email, college...">
        <select name="branch">
          <option value="">All Branches</option>
          <?php foreach ($branches as $b): ?>
            <option value="<?= e($b) ?>" <?= ($branchFilter === $b) ? 'selected' : '' ?>><?= e($b) ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="btn-grad">Filter</button>
        <?php if ($search !== '' || $branchFilter !== ''): ?>
          <a href="students.php" class="btn-reset">Reset</a>
        <?php endif; ?>
      </form>
    </div>

    <div class="card table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Branch</th>
            <th>Year</th>
            <th>College</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$students): ?>
            <tr><td colspan="8" style="color:#64748b;">No student records found.</td></tr>
          <?php else: foreach ($students as $st): ?>
            <tr>
              <td><?= (int)($st['id'] ?? 0) ?></td>
              <td><strong><?= e($st['full_name'] ?? '') ?></strong></td>
              <td><?= e($st['email'] ?? '') ?></td>
              <td><?= e($st['phone'] ?? '-') ?></td>
              <td><?= e($st['branch'] ?? '-') ?></td>
              <td><?= e($st['year_of_study'] ?? '-') ?></td>
              <td><?= e($st['college'] ?? '-') ?></td>
              <td>
                <form method="post" style="display:inline;" onsubmit="return confirm('Delete this student?');">
                  <input type="hidden" name="csrf" value="<?= e($_SESSION['stu_admin_csrf']) ?>">
                  <input type="hidden" name="action" value="delete_student">
                  <input type="hidden" name="id" value="<?= (int)($st['id'] ?? 0) ?>">
                  <button type="submit" class="btn-del">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
</body>
</html>