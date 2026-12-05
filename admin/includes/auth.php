<?php
require_once __DIR__ . '/config.php';

function logged_in(): bool {
  return !empty($_SESSION['student_id']);
}

function require_login(): void {
  if (!logged_in()) {
    header('Location: login.php');
    exit;
  }
}

function current_student(): ?array {
  if (!logged_in()) return null;
  $s = db()->prepare('SELECT * FROM students WHERE id = ?');
  $s->execute([$_SESSION['student_id']]);
  return $s->fetch() ?: null;
}

function admin_logged_in(): bool {
  return !empty($_SESSION['admin_id']);
}

function require_admin(): void {
  if (!admin_logged_in()) {
    header('Location: login.php');
    exit;
  }
}

function current_admin(): ?array {
  if (!admin_logged_in()) return null;
  $s = db()->prepare('SELECT id, full_name, email FROM admins WHERE id = ?');
  $s->execute([$_SESSION['admin_id']]);
  return $s->fetch() ?: null;
}