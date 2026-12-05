<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

/* Load config & auth if present, with safe fallbacks */
foreach ([__DIR__ . '/includes/auth.php', __DIR__ . '/config/config.php', __DIR__ . '/includes/config.php'] as $inc) {
  if (file_exists($inc)) {
    require_once $inc;
  }
}

if (!defined('BASE_URL')) {
  define('BASE_URL', '/avsarmarg_platform');
}

if (!function_exists('am_pdo')) {
  function am_pdo(): ?PDO {
    if (function_exists('db')) {
      try {
        $conn = db();
        if ($conn instanceof PDO) return $conn;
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
}

if (!function_exists('e')) {
  function e(?string $v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
  }
}

if (!function_exists('csrf_token')) {
  function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
      $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
  }
}

if (!function_exists('verify_csrf')) {
  function verify_csrf(): void {
    $token = $_POST['csrf'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
      http_response_code(403);
      die('Invalid CSRF token.');
    }
  }
}

if (!function_exists('logged_in')) {
  function logged_in(): bool {
    return !empty($_SESSION['student_id']);
  }
}

if (logged_in()) {
  header('Location: dashboard.php');
  exit;
}

$branches = [
  ['id' => 1, 'name' => 'Computer Engineering'],
  ['id' => 2, 'name' => 'Information Technology'],
  ['id' => 3, 'name' => 'Electronics & Telecommunication'],
  ['id' => 4, 'name' => 'Electrical Engineering'],
  ['id' => 5, 'name' => 'Mechanical Engineering'],
  ['id' => 6, 'name' => 'Artificial Intelligence & Data Science'],
];

$pdo = am_pdo();
if ($pdo) {
  try {
    $rows = $pdo->query('SELECT id, name FROM branches WHERE is_active = 1 ORDER BY name ASC')->fetchAll();
    if ($rows) $branches = $rows;
  } catch (Throwable $e) {}
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $name     = trim($_POST['full_name'] ?? '');
  $email    = strtolower(trim($_POST['email'] ?? ''));
  $password = $_POST['password'] ?? '';
  $phone    = trim($_POST['phone'] ?? '');
  $college  = trim($_POST['college'] ?? '');
  $branch   = trim($_POST['branch'] ?? '');
  $year     = trim($_POST['year_of_study'] ?? '');

  if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
    $error = 'Enter your full name, valid email, and password (minimum 8 characters).';
  } elseif ($branch === '') {
    $error = 'Please select your engineering branch.';
  } elseif (!$pdo) {
    $error = 'Database connection failed. Check MySQL service and database credentials.';
  } else {
    try {
      $stmt = $pdo->prepare(
        'INSERT INTO students (full_name, email, password_hash, phone, college, branch, year_of_study) VALUES (?, ?, ?, ?, ?, ?, ?)'
      );
      $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $phone, $college, $branch, $year]);
      $_SESSION['student_id'] = (int)$pdo->lastInsertId();
      header('Location: dashboard.php?branch=' . urlencode($branch));
      exit;
    } catch (PDOException $ex) {
      $error = 'This email is already registered or students table is missing. Please check database.sql.';
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | Avsarmarg Internship Challenges 2026-27</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #090d1f 0%, #1e1b4b 55%, #312e81 100%);
      min-height: 100vh;
      padding: 28px 14px;
      color: #0f172a;
    }
    .reg-wrap {
      max-width: 640px;
      margin: 0 auto;
    }
    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 16px;
      color: #fff;
    }
    .brand {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 800;
      font-size: 1.25rem;
      color: #fff;
      text-decoration: none;
    }
    .brand span { color: #a78bfa; }
    .top-link {
      color: #e2e8f0;
      text-decoration: none;
      font-size: 0.9rem;
      font-weight: 500;
    }
    .reg-card {
      background: #ffffff;
      border: 1px solid #e0e7ff;
      border-radius: 20px;
      padding: 26px 22px;
      box-shadow: 0 20px 50px rgba(9, 13, 31, 0.35);
    }
    .eyebrow {
      font-size: 0.74rem;
      font-weight: 700;
      letter-spacing: 1.2px;
      text-transform: uppercase;
      color: #4f46e5;
      margin-bottom: 6px;
    }
    h1 {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 1.65rem;
      margin: 0 0 6px;
      color: #0f172a;
    }
    .sub {
      margin: 0 0 20px;
      color: #475569;
      font-size: 0.92rem;
    }
    .alert-err {
      background: #fef2f2;
      border: 1px solid #fecaca;
      color: #b91c1c;
      padding: 11px 14px;
      border-radius: 10px;
      margin-bottom: 16px;
      font-size: 0.88rem;
    }
    .form-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 14px;
    }
    .span-2 { grid-column: 1 / -1; }
    label.field {
      display: flex;
      flex-direction: column;
      gap: 6px;
      font-size: 0.85rem;
      font-weight: 600;
      color: #0f172a;
    }
    input, select {
      width: 100%;
      padding: 11px 13px;
      border-radius: 10px;
      border: 1px solid #cbd5e1;
      font-family: inherit;
      font-size: 0.92rem;
      background: #fff;
      color: #0f172a;
    }
    input:focus, select:focus {
      outline: none;
      border-color: #4f46e5;
      box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14);
    }
    .btn-submit {
      width: 100%;
      margin-top: 8px;
      padding: 13px 20px;
      border: none;
      border-radius: 999px;
      background: linear-gradient(135deg, #2563eb, #7c3aed);
      color: #fff;
      font-weight: 700;
      font-size: 0.96rem;
      cursor: pointer;
      box-shadow: 0 8px 22px rgba(124, 58, 237, 0.4);
    }
    .btn-submit:hover { filter: brightness(1.06); }
    .foot-note {
      text-align: center;
      margin-top: 16px;
      font-size: 0.88rem;
      color: #475569;
    }
    .foot-note a { color: #4f46e5; font-weight: 600; text-decoration: none; }
    @media (max-width: 600px) {
      .form-grid { grid-template-columns: 1fr; }
      .reg-card { padding: 20px 16px; }
    }
  </style>
</head>
<body>
  <div class="reg-wrap">
    <div class="top-bar">
      <a class="brand" href="<?= e(BASE_URL) ?>/index.php">Avsar<span>marg</span></a>
      <a class="top-link" href="<?= e(BASE_URL) ?>/login.php">Login →</a>
    </div>

    <div class="reg-card">
      <div class="eyebrow">Internship Challenges 2026-27</div>
      <h1>Create Student Account</h1>
      <p class="sub">Select your engineering branch to unlock all branch challenges on your dashboard.</p>

      <?php if ($error): ?>
        <div class="alert-err"><?= e($error) ?></div>
      <?php endif; ?>

      <form method="post" class="form-grid">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

        <label class="field">
          Full Name
          <input type="text" name="full_name" required value="<?= e($_POST['full_name'] ?? '') ?>" placeholder="Enter your full name">
        </label>

        <label class="field">
          Email Address
          <input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>" placeholder="you@college.edu">
        </label>

        <label class="field">
          Password (min 8 chars)
          <input type="password" name="password" minlength="8" required placeholder="Create password">
        </label>

        <label class="field">
          Phone Number
          <input type="text" name="phone" value="<?= e($_POST['phone'] ?? '') ?>" placeholder="10-digit mobile number">
        </label>

        <label class="field span-2">
          College / Institute
          <input type="text" name="college" value="<?= e($_POST['college'] ?? '') ?>" placeholder="Your engineering college name">
        </label>

        <label class="field">
          Engineering Branch
          <select name="branch" required>
            <option value="">Select branch</option>
            <?php foreach ($branches as $b): ?>
              <option value="<?= e($b['name']) ?>" <?= (($_POST['branch'] ?? '') === $b['name']) ? 'selected' : '' ?>>
                <?= e($b['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </label>

        <label class="field">
          Year of Study
          <select name="year_of_study">
            <option value="">Select year</option>
            <?php foreach (['First Year', 'Second Year', 'Third Year', 'Final Year', 'Graduate'] as $y): ?>
              <option value="<?= e($y) ?>" <?= (($_POST['year_of_study'] ?? '') === $y) ? 'selected' : '' ?>>
                <?= e($y) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </label>

        <div class="span-2">
          <button type="submit" class="btn-submit">Register &amp; Open Challenges →</button>
        </div>
      </form>

      <p class="foot-note">Already registered? <a href="<?= e(BASE_URL) ?>/login.php">Sign in</a></p>
    </div>
  </div>
</body>
</html>