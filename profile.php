<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
$student = current_student();
$active  = 'profile';
$branches = get_branches();
$msg = ''; $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $name    = trim($_POST['full_name'] ?? '');
  $phone   = trim($_POST['phone'] ?? '');
  $college = trim($_POST['college'] ?? '');
  $branch  = trim($_POST['branch'] ?? '');
  $year    = trim($_POST['year_of_study'] ?? '');
  if ($name === '') {
    $err = 'Full name is required.';
  } else {
    $u = db()->prepare('UPDATE students SET full_name=?, phone=?, college=?, branch=?, year_of_study=? WHERE id=?');
    $u->execute([$name, $phone, $college, $branch, $year, $student['id']]);
    $student = current_student();
    $msg = 'Profile updated successfully.';
  }
}

$page_title = 'Student Profile | Avsarmarg';
include __DIR__ . '/includes/header.php';
?>
<section style="padding:48px 0;">
  <div class="am-container" style="max-width:680px;">
    <div class="card">
      <h2>My Profile</h2>
      <?php if ($msg): ?><div class="alert-ok"><?= e($msg) ?></div><?php endif; ?>
      <?php if ($err): ?><div class="alert-err"><?= e($err) ?></div><?php endif; ?>
      <form method="post" class="grid-2">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label class="field">Full name<input name="full_name" required value="<?= e($student['full_name']) ?>"></label>
        <label class="field">Phone<input name="phone" value="<?= e($student['phone']) ?>"></label>
        <label class="field span-2">College<input name="college" value="<?= e($student['college']) ?>"></label>
        <label class="field">Branch
          <select name="branch">
            <?php foreach ($branches as $b): ?>
              <option value="<?= e($b['name']) ?>" <?= ($student['branch'] === $b['name']) ? 'selected' : '' ?>><?= e($b['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="field">Year of study
          <select name="year_of_study">
            <option value="">Select year</option>
            <?php foreach (['First Year','Second Year','Third Year','Final Year','Graduate'] as $y): ?>
              <option <?= ($student['year_of_study'] === $y) ? 'selected' : '' ?>><?= e($y) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <div class="span-2" style="margin-top:8px;">
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</section>
</body></html>