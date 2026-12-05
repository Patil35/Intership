<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

define('DB_HOST', 'localhost');
define('DB_NAME', 'avsarmarg_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', '/avsarmarg');

function db(): PDO {
  static $pdo = null;
  if ($pdo === null) {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
  }
  return $pdo;
}

function e(?string $v): string {
  return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string {
  if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }
  return $_SESSION['csrf_token'];
}

function verify_csrf(): void {
  $token = $_POST['csrf'] ?? '';
  if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    http_response_code(403);
    die('Invalid CSRF token.');
  }
}

function get_branches(): array {
  try {
    $rows = db()->query('SELECT * FROM branches WHERE is_active = 1 ORDER BY name ASC')->fetchAll();
    if ($rows) return $rows;
  } catch (Throwable $e) {}
  return [
    ['id'=>1,'name'=>'Computer Engineering','code'=>'COMP'],
    ['id'=>2,'name'=>'Information Technology','code'=>'IT'],
    ['id'=>3,'name'=>'Electronics & Telecommunication','code'=>'ENTC'],
    ['id'=>4,'name'=>'Electrical Engineering','code'=>'ELEC'],
    ['id'=>5,'name'=>'Mechanical Engineering','code'=>'MECH'],
    ['id'=>6,'name'=>'Artificial Intelligence & Data Science','code'=>'AIDS'],
  ];
}