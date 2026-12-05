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

function ch_admin_pdo(): ?PDO {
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

if (empty($_SESSION['ch_admin_csrf'])) {
  $_SESSION['ch_admin_csrf'] = bin2hex(random_bytes(32));
}

$pdo = ch_admin_pdo();
$adminName = 'Admin';
$msg = '';
$err = '';
$branches = [];
$challenges = [];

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
    $pdo->exec("CREATE TABLE IF NOT EXISTS branches (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(140) NOT NULL UNIQUE,
      code VARCHAR(30) NOT NULL DEFAULT '',
      description TEXT,
      is_active TINYINT(1) DEFAULT 1,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS challenges (
      id INT AUTO_INCREMENT PRIMARY KEY,
      branch_id INT NOT NULL,
      title VARCHAR(180) NOT NULL,
      description TEXT,
      level VARCHAR(40) DEFAULT 'Beginner',
      duration_minutes INT DEFAULT 30,
      total_questions INT DEFAULT 10,
      points INT DEFAULT 30,
      is_recommended TINYINT(1) DEFAULT 0,
      status VARCHAR(30) DEFAULT 'Active',
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
  } catch (Throwable $e) {}

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? '';
    if (!$token || !hash_equals($_SESSION['ch_admin_csrf'], $token)) {
      $_SESSION['ch_admin_csrf'] = bin2hex(random_bytes(32));
      $err = 'Token refreshed. Please submit again.';
    } else {
      $act = $_POST['action'] ?? '';
      if ($act === 'add') {
        $branchId = (int)($_POST['branch_id'] ?? 0);
        $title    = trim($_POST['title'] ?? '');
        $desc     = trim($_POST['description'] ?? '');
        $level    = trim($_POST['level'] ?? 'Beginner');
        $mins     = max(5, (int)($_POST['duration_minutes'] ?? 30));
        $qCount   = max(1, (int)($_POST['total_questions'] ?? 10));
        $points   = max(1, (int)($_POST['points'] ?? 30));
        $rec      = !empty($_POST['is_recommended']) ? 1 : 0;

        if ($branchId <= 0 || $title === '') {
          $err = 'Select a branch and enter challenge title.';
        } else {
          try {
            $ins = $pdo->prepare('INSERT INTO challenges(branch_id, title, description, level, duration_minutes, total_questions, points, is_recommended, status) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $ins->execute([$branchId, $title, $desc, $level, $mins, $qCount, $points, $rec, 'Active']);
            $msg = 'Challenge created successfully.';
          } catch (Throwable $e) {
            $err = 'Could not save challenge: ' . $e->getMessage();
          }
        }
      } elseif ($act === 'delete') {
        try {
          $del = $pdo->prepare('DELETE FROM challenges WHERE id = ?');
          $del->execute([(int)($_POST['id'] ?? 0)]);
          $msg = 'Challenge deleted.';
        } catch (Throwable $e) {
          $err = 'Could not delete challenge: ' . $e->getMessage();
        }
      }
    }
  }

  try {
    $branches = $pdo->query('SELECT id, name FROM branches ORDER BY name ASC')->fetchAll();
  } catch (Throwable $e) {
    $branches = [];
  }

  try {
    $challenges = $pdo->query("
      SELECT c.*, b.name AS branch_name
      FROM challenges c
      LEFT JOIN branches b ON b.id = c.branch_id
      ORDER BY c.id DESC
    ")->fetchAll();
  } catch (Throwable $e) {
    $err = 'Could not load challenges: ' . $e->getMessage();
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Challenges | Avsarmarg Admin</title>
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
    .form-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 14px;
    }
    .span-2 { grid-column: span 2; }
    .span-all { grid-column: 1 / -1; }
    label.field {
      display: flex;
      flex-direction: column;
      gap: 6px;
      font-size: 0.85rem;
      font-weight: 600;
    }
    input, select {
      width: 100%;
      padding: 10px 13px;
      border-radius: 10px;
      border: 1px solid #cbd5e1;
      font-size: 0.92rem;
      background: #fff;
      color: #0f172a;
    }
    input:focus, select:focus {
      outline: none;
      border-color: #4f46e5;
      box-shadow: 0 0 0 3px rgba(79,70,229,0.14);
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
    .badge-rec {
      background: #eef2ff;
      color: #4f46e5;
      font-size: 0.72rem;
      font-weight: 700;
      padding: 2px 8px;
      border-radius: 999px;
      margin-left: 6px;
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
      .form-grid { grid-template-columns: 1fr; }
      .span-2 { grid-column: auto; }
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
      <a href="challenges.php" class="active">⚡ Challenges</a>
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
    <h1>Branch Challenges (<?= count($challenges) ?>)</h1>
    <?php if ($msg): ?><div class="alert-ok"><?= e($msg) ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert-err"><?= e($err) ?></div><?php endif; ?>

    <div class="card">
      <h3>Create New Challenge</h3>
      <form method="post" class="form-grid">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['ch_admin_csrf']) ?>">
        <input type="hidden" name="action" value="add">

        <label class="field">Engineering Branch
          <select name="branch_id" required>
            <?php if (!$branches): ?>
              <option value="1">General Engineering (Add branches first)</option>
            <?php else: foreach ($branches as $b): ?>
              <option value="<?= (int)$b['id'] ?>"><?= e($b['name']) ?></option>
            <?php endforeach; endif; ?>
          </select>
        </label>

        <label class="field">Challenge Title
          <input type="text" name="title" required placeholder="e.g. Full Stack Web Challenge">
        </label>

        <label class="field">Difficulty Level
          <select name="level">
            <option>Beginner</option>
            <option>Intermediate</option>
            <option>Advanced</option>
          </select>
        </label>

        <label class="field">Duration (Minutes)
          <input type="number" name="duration_minutes" value="30" min="5">
        </label>

        <label class="field">Total Questions
          <input type="number" name="total_questions" value="10" min="1">
        </label>

        <label class="field">Points
          <input type="number" name="points" value="30" min="1">
        </label>

        <label class="field span-2">Description
          <input type="text" name="description" placeholder="Short description of skills tested">
        </label>

        <label style="display:flex;align-items:center;gap:8px;margin-top:20px;font-size:0.88rem;font-weight:600;">
          <input type="checkbox" name="is_recommended" value="1" style="width:auto;"> Mark as Recommended
        </label>

        <div class="span-all">
          <button type="submit" class="btn-grad">+ Save Challenge</button>
        </div>
      </form>
    </div>

    <div class="card table-wrap">
      <table>
        <thead>
          <tr><th>#</th><th>Challenge</th><th>Branch</th><th>Level</th><th>Duration</th><th>Questions</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php if (!$challenges): ?>
            <tr><td colspan="7" style="color:#64748b;">No challenges created yet.</td></tr>
          <?php else: foreach ($challenges as $c): ?>
            <tr>
              <td><?= (int)($c['id'] ?? 0) ?></td>
              <td>
                <strong><?= e($c['title'] ?? '') ?></strong>
                <?php if (!empty($c['is_recommended'])): ?><span class="badge-rec">RECOMMENDED</span><?php endif; ?>
              </td>
              <td><?= e($c['branch_name'] ?? 'Branch') ?></td>
              <td><?= e($c['level'] ?? 'Beginner') ?></td>
              <td><?= (int)($c['duration_minutes'] ?? 30) ?> min</td>
              <td><?= (int)($c['total_questions'] ?? 10) ?></td>
              <td>
                <form method="post" style="display:inline;" onsubmit="return confirm('Delete this challenge?');">
                  <input type="hidden" name="csrf" value="<?= e($_SESSION['ch_admin_csrf']) ?>">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)($c['id'] ?? 0) ?>">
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