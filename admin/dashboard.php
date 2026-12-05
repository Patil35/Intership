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

function dash_pdo(): ?PDO {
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

$pdo = dash_pdo();
$adminName = 'Admin';
$counts = ['students' => 0, 'branches' => 0, 'challenges' => 0, 'internships' => 0];
$recentResults = [];
$dbNotice = '';

if (!$pdo) {
  $dbNotice = 'Database connection unavailable. Check MySQL service and database name.';
} else {
  try {
    $aStmt = $pdo->prepare('SELECT full_name FROM admins WHERE id = ?');
    $aStmt->execute([(int)$_SESSION['admin_id']]);
    $aRow = $aStmt->fetch();
    if ($aRow && !empty($aRow['full_name'])) {
      $adminName = $aRow['full_name'];
    }
  } catch (Throwable $e) {}

  foreach (['students', 'branches', 'challenges', 'internships'] as $tbl) {
    try {
      $counts[$tbl] = (int)$pdo->query("SELECT COUNT(*) FROM `$tbl`")->fetchColumn();
    } catch (Throwable $e) {
      $counts[$tbl] = 0;
    }
  }

  try {
    $recentResults = $pdo->query("
      SELECT r.score, r.total_score, r.created_at, s.full_name, s.branch, c.title AS challenge_title
      FROM results r
      LEFT JOIN students s ON s.id = r.student_id
      LEFT JOIN challenges c ON c.id = r.challenge_id
      ORDER BY r.created_at DESC LIMIT 8
    ")->fetchAll();
  } catch (Throwable $e) {
    $recentResults = [];
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | Avsarmarg</title>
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
    .top-row { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 22px; }
    .btn-grad {
      text-decoration: none;
      background: linear-gradient(135deg, #2563eb, #7c3aed);
      color: #fff;
      padding: 10px 18px;
      border-radius: 999px;
      font-size: 0.88rem;
      font-weight: 600;
    }
    .notice {
      background: #fef2f2;
      border: 1px solid #fecaca;
      color: #b91c1c;
      padding: 12px 16px;
      border-radius: 12px;
      margin-bottom: 20px;
      font-size: 0.9rem;
    }
    .stats {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 16px;
      margin-bottom: 24px;
    }
    .card {
      background: #fff;
      border: 1px solid #e0e7ff;
      border-radius: 16px;
      padding: 20px;
      box-shadow: 0 8px 24px rgba(79,70,229,0.06);
    }
    .card small { font-size: 0.74rem; font-weight: 700; color: #64748b; letter-spacing: 0.8px; }
    .card .num { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 2rem; font-weight: 800; margin-top: 6px; color: #0f172a; }
    table { width: 100%; border-collapse: collapse; text-align: left; }
    th { background: #eef2ff; color: #3730a3; font-size: 0.78rem; text-transform: uppercase; padding: 11px 14px; }
    td { padding: 12px 14px; border-bottom: 1px solid #eef2ff; font-size: 0.9rem; }
    .table-wrap { overflow-x: auto; }
    @media (max-width: 900px) {
      .stats { grid-template-columns: repeat(2, 1fr); }
      .shell { flex-direction: column; }
      .sidebar { width: 100%; }
    }
    @media (max-width: 520px) {
      .stats { grid-template-columns: 1fr; }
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
      <a href="dashboard.php" class="active">◈ Dashboard</a>
      <a href="students.php">◉ Students</a>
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
    <div class="top-row">
      <div>
        <h1 style="margin-bottom:4px;">Admin Dashboard</h1>
        <p style="margin:0;color:#475569;font-size:0.92rem;">Welcome back, <?= e($adminName) ?> · Internship Challenges 2026–27</p>
      </div>
      <a class="btn-grad" href="challenges.php">+ Create Challenge</a>
    </div>

    <?php if ($dbNotice): ?>
      <div class="notice"><?= e($dbNotice) ?></div>
    <?php endif; ?>

    <div class="stats">
      <div class="card"><small>REGISTERED STUDENTS</small><div class="num"><?= $counts['students'] ?></div></div>
      <div class="card"><small>BRANCHES</small><div class="num"><?= $counts['branches'] ?></div></div>
      <div class="card"><small>CHALLENGES</small><div class="num"><?= $counts['challenges'] ?></div></div>
      <div class="card"><small>INTERNSHIPS</small><div class="num"><?= $counts['internships'] ?></div></div>
    </div>

    <div class="card">
      <h3>Recent Assessment Submissions</h3>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Student</th><th>Branch</th><th>Challenge</th><th>Score</th><th>Date</th></tr>
          </thead>
          <tbody>
            <?php if (!$recentResults): ?>
              <tr><td colspan="5" style="color:#64748b;">No submissions yet.</td></tr>
            <?php else: foreach ($recentResults as $r): ?>
              <tr>
                <td><strong><?= e($r['full_name'] ?? 'Student') ?></strong></td>
                <td><?= e($r['branch'] ?? '-') ?></td>
                <td><?= e($r['challenge_title'] ?? 'Challenge') ?></td>
                <td><strong><?= (int)$r['score'] ?> / <?= (int)$r['total_score'] ?></strong></td>
                <td><?= e(!empty($r['created_at']) ? date('d M Y', strtotime($r['created_at'])) : '-') ?></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>
</body>
</html>