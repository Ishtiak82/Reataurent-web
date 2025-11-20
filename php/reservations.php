<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/db.php';

header('Content-Type: text/plain; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
  http_response_code(405);
  exit('Method Not Allowed');
}

/* Must be logged in */
if (empty($_SESSION['user_id'])) {
  http_response_code(401);
  exit('You must be logged in to make a reservation.');
}

/* Collect & validate */
$name   = trim($_POST['name'] ?? '');
$email  = trim($_POST['email'] ?? '');
$phone  = trim($_POST['phone'] ?? '');
$date   = trim($_POST['date'] ?? '');
$time   = trim($_POST['time'] ?? '');
$guests = (int)($_POST['guests'] ?? 0);

if (strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($phone) < 6 || !$date || !$time || $guests < 1) {
  http_response_code(400);
  exit('Invalid reservation data.');
}
if ($time < '11:00' || $time > '22:00') {
  http_response_code(400);
  exit('We are only open from 11:00 to 22:00.');
}

/* Insert (with user_id; status defaults to 'pending') */
$hasUid = $pdo->query("SHOW COLUMNS FROM reservations LIKE 'user_id'")->fetch();
$hasStatus = $pdo->query("SHOW COLUMNS FROM reservations LIKE 'status'")->fetch();

if ($hasUid && $hasStatus) {
  $sql = 'INSERT INTO reservations (user_id, name, email, phone, date, time, guests, status)
          VALUES (:uid, :n, :e, :p, :d, :t, :g, :s)';
  $params = [
    ':uid' => (int)$_SESSION['user_id'],
    ':n'   => $name,
    ':e'   => $email,
    ':p'   => $phone,
    ':d'   => $date,
    ':t'   => $time,
    ':g'   => $guests,
    ':s'   => 'pending',
  ];
} elseif ($hasUid) {
  $sql = 'INSERT INTO reservations (user_id, name, email, phone, date, time, guests)
          VALUES (:uid, :n, :e, :p, :d, :t, :g)';
  $params = [
    ':uid' => (int)$_SESSION['user_id'],
    ':n'   => $name, ':e' => $email, ':p' => $phone,
    ':d'   => $date, ':t' => $time,  ':g' => $guests,
  ];
} else {
  $sql = 'INSERT INTO reservations (name, email, phone, date, time, guests)
          VALUES (:n, :e, :p, :d, :t, :g)';
  $params = [
    ':n' => $name, ':e' => $email, ':p' => $phone,
    ':d' => $date, ':t' => $time,  ':g' => $guests,
  ];
}

$ins = $pdo->prepare($sql);
$ins->execute($params);

echo 'Reservation successful';
