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

function q_admin_pdo(): ?PDO {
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

if (empty($_SESSION['q_admin_csrf'])) {
  $_SESSION['q_admin_csrf'] = bin2hex(random_bytes(32));
}

$pdo = q_admin_pdo();
$adminName = 'Admin';
$msg = '';
$err = '';
$challenges = [];
$questions = [];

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
    $pdo->exec("CREATE TABLE IF NOT EXISTS questions (
      id INT AUTO_INCREMENT PRIMARY KEY,
      challenge_id INT NOT NULL,
      question_text TEXT NOT NULL,
      option_a VARCHAR(255) NOT NULL,
      option_b VARCHAR(255) NOT NULL,
      option_c VARCHAR(255) NOT NULL,
      option_d VARCHAR(255) NOT NULL,
      correct_option CHAR(1) NOT NULL DEFAULT 'A',
      marks INT DEFAULT 1
    )");
  } catch (Throwable $e) {}

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? '';
    if (!$token || !hash_equals($_SESSION['q_admin_csrf'], $token)) {
      $_SESSION['q_admin_csrf'] = bin2hex(random_bytes(32));
      $err = 'Token refreshed. Please submit again.';
    } else {
      $act = $_POST['action'] ?? '';
      if ($act === 'add') {
        $cid   = (int)($_POST['challenge_id'] ?? 0);
        $qText = trim($_POST['question_text'] ?? '');
        $optA  = trim($_POST['option_a'] ?? '');
        $optB  = trim($_POST['option_b'] ?? '');
        $optC  = trim($_POST['option_c'] ?? '');
        $optD  = trim($_POST['option_d'] ?? '');
        $corr  = strtoupper(trim($_POST['correct_option'] ?? 'A'));
        $marks = max(1, (int)($_POST['marks'] ?? 1));

        if (!in_array($corr, ['A', 'B', 'C', 'D'], true)) {
          $corr = 'A';
        }

        if ($cid <= 0 || $qText === '' || $optA === '' || $optB === '' || $optC === '' || $optD === '') {
          $err = 'Please fill challenge, question text, and all four options (A, B, C, D).';
        } else {
          try {
            $ins = $pdo->prepare('INSERT INTO questions(challenge_id, question_text, option_a, option_b, option_c, option_d, correct_option, marks) VALUES(?, ?, ?, ?, ?, ?, ?, ?)');
            $ins->execute([$cid, $qText, $optA, $optB, $optC, $optD, $corr, $marks]);
            $msg = 'Question added successfully.';
          } catch (Throwable $e) {
            $err = 'Could not save question: ' . $e->getMessage();
          }
        }
      } elseif ($act === 'delete') {
        try {
          $del = $pdo->prepare('DELETE FROM questions WHERE id = ?');
          $del->execute([(int)($_POST['id'] ?? 0)]);
          $msg = 'Question deleted.';
        } catch (Throwable $e) {
          $err = 'Could not delete question: ' . $e->getMessage();
        }
      }
    }
  }

  try {
    $challenges = $pdo->query("
      SELECT c.id, c.title, b.name AS branch_name
      FROM challenges c
      LEFT JOIN branches b ON b.id = c.branch_id
      ORDER BY c.id DESC
    ")->fetchAll();
  } catch (Throwable $e) {
    $challenges = [];
  }

  try {
    $questions = $pdo->query("
      SELECT q.*, c.title AS challenge_title
      FROM questions q
      LEFT JOIN challenges c ON c.id = q.challenge_id
      ORDER BY q.id DESC
    ")->fetchAll();
  } catch (Throwable $e) {
    $err = 'Could not load questions: ' . $e->getMessage();
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Questions | Avsarmarg Admin</title>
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
      grid-template-columns: repeat(2, 1fr);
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
    input, select, textarea {
      width: 100%;
      padding: 10px 13px;
      border-radius: 10px;
      border: 1px solid #cbd5e1;
      font-family: inherit;
      font-size: 0.92rem;
      background: #fff;
      color: #0f172a;
    }
    input:focus, select:focus, textarea:focus {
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
      <a href="questions.php" class="active">❓ Questions</a>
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
    <h1>Assessment Questions (<?= count($questions) ?>)</h1>
    <?php if ($msg): ?><div class="alert-ok"><?= e($msg) ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert-err"><?= e($err) ?></div><?php endif; ?>

    <div class="card">
      <h3>Add New Question</h3>
      <form method="post" class="form-grid">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['q_admin_csrf']) ?>">
        <input type="hidden" name="action" value="add">

        <label class="field span-all">Select Challenge
          <select name="challenge_id" required>
            <?php if (!$challenges): ?>
              <option value="1">Default Challenge (Create a challenge first)</option>
            <?php else: foreach ($challenges as $ch): ?>
              <option value="<?= (int)$ch['id'] ?>">
                <?= e(($ch['branch_name'] ?? 'Branch') . ' — ' . ($ch['title'] ?? 'Challenge')) ?>
              </option>
            <?php endforeach; endif; ?>
          </select>
        </label>

        <label class="field span-all">Question Text
          <textarea name="question_text" rows="2" required placeholder="Enter your assessment question here..."></textarea>
        </label>

        <label class="field">Option A
          <input type="text" name="option_a" required placeholder="Option A">
        </label>
        <label class="field">Option B
          <input type="text" name="option_b" required placeholder="Option B">
        </label>
        <label class="field">Option C
          <input type="text" name="option_c" required placeholder="Option C">
        </label>
        <label class="field">Option D
          <input type="text" name="option_d" required placeholder="Option D">
        </label>

        <label class="field">Correct Option
          <select name="correct_option">
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
            <option value="D">D</option>
          </select>
        </label>

        <label class="field">Marks
          <input type="number" name="marks" value="1" min="1">
        </label>

        <div class="span-all">
          <button type="submit" class="btn-grad">+ Add Question</button>
        </div>
      </form>
    </div>

    <div class="card table-wrap">
      <table>
        <thead>
          <tr><th>#</th><th>Challenge</th><th>Question</th><th>Answer</th><th>Marks</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php if (!$questions): ?>
            <tr><td colspan="6" style="color:#64748b;">No questions added yet.</td></tr>
          <?php else: foreach ($questions as $q): ?>
            <tr>
              <td><?= (int)($q['id'] ?? 0) ?></td>
              <td><?= e($q['challenge_title'] ?? 'Challenge') ?></td>
              <td><?= e($q['question_text'] ?? '') ?></td>
              <td><strong><?= e($q['correct_option'] ?? 'A') ?></strong></td>
              <td><?= (int)($q['marks'] ?? 1) ?></td>
              <td>
                <form method="post" style="display:inline;" onsubmit="return confirm('Delete this question?');">
                  <input type="hidden" name="csrf" value="<?= e($_SESSION['q_admin_csrf']) ?>">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)($q['id'] ?? 0) ?>">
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