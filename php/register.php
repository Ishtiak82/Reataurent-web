<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/db.php';

/* Ensure table exists (safe to keep) */
$pdo->exec("
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  fullname VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  phone VARCHAR(30) NOT NULL,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
  http_response_code(405);
  exit('Method Not Allowed');
}

$fullname = trim($_POST['fullname'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';

$errors = [];
if (strlen($fullname) < 2) $errors[] = 'Full name must be at least 2 characters.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
if (strlen($phone) < 6) $errors[] = 'Invalid phone number.';
if (!preg_match('/^[A-Za-z0-9._-]{3,}$/', $username)) $errors[] = 'Username must be 3+ chars (letters, numbers, dot, underscore, hyphen).';
if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
if ($password !== $confirm) $errors[] = 'Passwords do not match.';

if (!$errors) {
  $stmt = $pdo->prepare('SELECT 1 FROM users WHERE email = :email OR username = :username LIMIT 1');
  $stmt->execute([':email' => $email, ':username' => $username]);
  if ($stmt->fetch()) $errors[] = 'Email or username already in use.';
}

if ($errors) {
  $errText = implode(' | ', $errors);
  header('Location: ../registration.php?err=' . urlencode($errText));
  exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$ins = $pdo->prepare('INSERT INTO users(fullname,email,phone,username,password_hash) VALUES(:fn,:em,:ph,:un,:pw)');
$ins->execute([
  ':fn' => $fullname,
  ':em' => $email,
  ':ph' => $phone,
  ':un' => $username,
  ':pw' => $hash,
]);

header('Location: ../login.php?registered=1');
exit;
