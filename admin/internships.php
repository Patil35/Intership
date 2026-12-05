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

function in_admin_pdo(): ?PDO {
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

if (empty($_SESSION['in_admin_csrf'])) {
  $_SESSION['in_admin_csrf'] = bin2hex(random_bytes(32));
}

$pdo = in_admin_pdo();
$adminName = 'Admin';
$msg = '';
$err = '';
$branches = [];
$internships = [];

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
    $pdo->exec("CREATE TABLE IF NOT EXISTS internships (
      id INT AUTO_INCREMENT PRIMARY KEY,
      company_name VARCHAR(160) NOT NULL,
      role_title VARCHAR(160) NOT NULL,
      branch VARCHAR(140) NOT NULL DEFAULT 'All',
      stipend VARCHAR(80) DEFAULT 'Performance Based',
      location VARCHAR(120) DEFAULT 'Remote / Hybrid',
      min_score_pct INT DEFAULT 60,
      status VARCHAR(30) DEFAULT 'Open',
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
  } catch (Throwable $e) {}

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? '';
    if (!$token || !hash_equals($_SESSION['in_admin_csrf'], $token)) {
      $_SESSION['in_admin_csrf'] = bin2hex(random_bytes(32));
      $err = 'Token refreshed. Please submit again.';
    } else {
      $act = $_POST['action'] ?? '';
      if ($act === 'add') {
        $company = trim($_POST['company_name'] ?? '');
        $role    = trim($_POST['role_title'] ?? '');
        $branch  = trim($_POST['branch'] ?? 'All');
        $stipend = trim($_POST['stipend'] ?? 'Performance Based');
        $loc     = trim($_POST['location'] ?? 'Remote / Hybrid');
        $minPct  = max(0, min(100, (int)($_POST['min_score_pct'] ?? 60)));

        if ($company === '' || $role === '') {
          $err = 'Please enter company name and internship role title.';
        } else {
          try {
            $ins = $pdo->prepare('INSERT INTO internships(company_name, role_title, branch, stipend, location, min_score_pct, status) VALUES(?, ?, ?, ?, ?, ?, ?)');
            $ins->execute([$company, $role, $branch, $stipend, $loc, $minPct, 'Open']);
            $msg = 'Internship opportunity published.';
          } catch (Throwable $e) {
            $err = 'Could not save internship: ' . $e->getMessage();
          }
        }
      } elseif ($act === 'toggle_status') {
        try {
          $id = (int)($_POST['id'] ?? 0);
          $cur = $_POST['cur_status'] ?? 'Open';
          $next = ($cur === 'Open') ? 'Closed' : 'Open';
          $up = $pdo->prepare('UPDATE internships SET status = ? WHERE id = ?');
          $up->execute([$next, $id]);
          $msg = "Status updated to {$next}.";
        } catch (Throwable $e) {
          $err = 'Could not update status: ' . $e->getMessage();
        }
      } elseif ($act === 'delete') {
        try {
          $del = $pdo->prepare('DELETE FROM internships WHERE id = ?');
          $del->execute([(int)($_POST['id'] ?? 0)]);
          $msg = 'Internship deleted.';
        } catch (Throwable $e) {
          $err = 'Could not delete internship: ' . $e->getMessage();
        }
      }
    }
  }

  try {
    $branches = $pdo->query('SELECT name FROM branches ORDER BY name ASC')->fetchAll(PDO::FETCH_COLUMN);
  } catch (Throwable $e) {
    $branches = [];
  }
  if (!$branches) {
    $branches = [
      'Computer Engineering',
      'Information Technology',
      'Electronics & Telecommunication',
      'Electrical Engineering',
      'Mechanical Engineering',
      'Artificial Intelligence & Data Science',
    ];
  }

  try {
    $internships = $pdo->query('SELECT * FROM internships ORDER BY id DESC')->fetchAll();
  } catch (Throwable $e) {
    $err = 'Could not load internships: ' . $e->getMessage();
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Internships | Avsarmarg Admin</title>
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
    .btn-toggle {
      background: #eef2ff;
      color: #3730a3;
      border: 1px solid #a5b4fc;
      padding: 6px 10px;
      border-radius: 8px;
      font-size: 0.8rem;
      font-weight: 600;
      cursor: pointer;
    }
    .btn-del {
      background: #fee2e2;
      color: #b91c1c;
      border: 1px solid #fecaca;
      padding: 6px 10px;
      border-radius: 8px;
      font-size: 0.8rem;
      font-weight: 600;
      cursor: pointer;
    }
    .badge-open { background: #eef2ff; color: #3730a3; padding: 3px 9px; border-radius: 999px; font-size: 0.76rem; font-weight: 700; }
    .badge-closed { background: #f1f5f9; color: #64748b; padding: 3px 9px; border-radius: 999px; font-size: 0.76rem; font-weight: 700; }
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
      <a href="internships.php" class="active">♧ Internships</a>
      <a href="settings.php">⚙ Settings</a>
    </nav>
    <div class="foot">
      <div><?= e($adminName) ?></div>
      <a href="login.php?logout=1">Logout →</a>
    </div>
  </aside>

  <main class="main">
    <h1>Internship Opportunities (<?= count($internships) ?>)</h1>
    <?php if ($msg): ?><div class="alert-ok"><?= e($msg) ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert-err"><?= e($err) ?></div><?php endif; ?>

    <div class="card">
      <h3>Post New Internship</h3>
      <form method="post" class="form-grid">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['in_admin_csrf']) ?>">
        <input type="hidden" name="action" value="add">

        <label class="field">Company Name
          <input type="text" name="company_name" required placeholder="e.g. TechNova Labs">
        </label>

        <label class="field">Role Title
          <input type="text" name="role_title" required placeholder="e.g. Full Stack Web Intern">
        </label>

        <label class="field">Target Branch
          <select name="branch">
            <option value="All">All Branches</option>
            <?php foreach ($branches as $b): ?>
              <option value="<?= e($b) ?>"><?= e($b) ?></option>
            <?php endforeach; ?>
          </select>
        </label>

        <label class="field">Stipend
          <input type="text" name="stipend" value="₹10,000 / mo" placeholder="e.g. ₹10,000 / mo">
        </label>

        <label class="field">Location
          <input type="text" name="location" value="Remote / Hybrid" placeholder="e.g. Remote / Pune">
        </label>

        <label class="field">Min Score (%)
          <input type="number" name="min_score_pct" value="65" min="0" max="100">
        </label>

        <div class="span-all">
          <button type="submit" class="btn-grad">+ Publish Internship</button>
        </div>
      </form>
    </div>

    <div class="card table-wrap">
      <table>
        <thead>
          <tr><th>Company</th><th>Role</th><th>Branch</th><th>Stipend</th><th>Min %</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php if (!$internships): ?>
            <tr><td colspan="7" style="color:#64748b;">No internships published yet.</td></tr>
          <?php else: foreach ($internships as $i):
            $st = $i['status'] ?? 'Open';
          ?>
            <tr>
              <td><strong><?= e($i['company_name'] ?? '') ?></strong></td>
              <td><?= e($i['role_title'] ?? '') ?></td>
              <td><?= e($i['branch'] ?? 'All') ?></td>
              <td><?= e($i['stipend'] ?? '-') ?></td>
              <td><?= (int)($i['min_score_pct'] ?? 60) ?>%</td>
              <td>
                <span class="<?= $st === 'Open' ? 'badge-open' : 'badge-closed' ?>"><?= e($st) ?></span>
              </td>
              <td style="display:flex;gap:6px;flex-wrap:wrap;">
                <form method="post" style="display:inline;">
                  <input type="hidden" name="csrf" value="<?= e($_SESSION['in_admin_csrf']) ?>">
                  <input type="hidden" name="action" value="toggle_status">
                  <input type="hidden" name="id" value="<?= (int)($i['id'] ?? 0) ?>">
                  <input type="hidden" name="cur_status" value="<?= e($st) ?>">
                  <button type="submit" class="btn-toggle">Toggle</button>
                </form>
                <form method="post" style="display:inline;" onsubmit="return confirm('Delete this internship?');">
                  <input type="hidden" name="csrf" value="<?= e($_SESSION['in_admin_csrf']) ?>">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)($i['id'] ?? 0) ?>">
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