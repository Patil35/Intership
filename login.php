<?php
require_once __DIR__ . '/includes/auth.php';
if (isset($_GET['logout'])) {
  unset($_SESSION['student_id']);
  header('Location: login.php');
  exit;
}
if (logged_in()) { header('Location: dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $email = strtolower(trim($_POST['email'] ?? ''));
  $pass  = $_POST['password'] ?? '';
  $stmt  = db()->prepare('SELECT id, password_hash, branch FROM students WHERE email = ?');
  $stmt->execute([$email]);
  $u = $stmt->fetch();
  if ($u && password_verify($pass, $u['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['student_id'] = (int)$u['id'];
    header('Location: dashboard.php?branch=' . urlencode($u['branch'] ?? ''));
    exit;
  }
  $error = 'Invalid email or password.';
}

$page_title = 'Student Login | Avsarmarg';
include __DIR__ . '/includes/header.php';
?>
<section style="padding:70px 0;background:linear-gradient(135deg,#090d1f 0%,#1e1b4b 100%);min-height:85vh;">
  <div class="am-container" style="max-width:440px;">
    <div class="card">
      <div style="font-size:0.75rem;font-weight:700;letter-spacing:1.2px;color:#4f46e5;text-transform:uppercase;margin-bottom:6px;">Internship Challenges 2026-27</div>
      <h2>Student login</h2>
      <p style="color:#475569;margin-bottom:20px;">Sign in to access your branch challenges and results.</p>
      <?php if ($error): ?><div class="alert-err"><?= e($error) ?></div><?php endif; ?>
      <form method="post" style="display:flex;flex-direction:column;gap:14px;">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label class="field">Email<input type="email" name="email" required></label>
        <label class="field">Password<input type="password" name="password" required></label>
        <button type="submit" class="btn btn-primary" style="justify-content:center;margin-top:6px;">Login →</button>
      </form>
      <p style="text-align:center;margin-top:18px;font-size:0.9rem;color:#475569;">New student? <a href="register.php" style="color:#4f46e5;font-weight:600;">Create account</a></p>
    </div>
  </div>
</section>
</body></html>