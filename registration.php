<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/php/db.php';

$error = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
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

  // Password: ≥8 chars, 1 uppercase, 1 special (non-alphanumeric)
  if (!preg_match('/^(?=.*[A-Z])(?=.*[^A-Za-z0-9]).{8,}$/', $password)) {
    $errors[] = 'Password must be at least 8 characters and include 1 uppercase and 1 special character.';
  }
  if ($password !== $confirm) $errors[] = 'Passwords do not match.';

  if (!$errors) {
    $q = $pdo->prepare('SELECT 1 FROM users WHERE email = :em OR username = :un LIMIT 1');
    $q->execute([':em' => $email, ':un' => $username]);
    if ($q->fetch()) $errors[] = 'Email or username already in use.';
  }

  if ($errors) {
    $error = implode('<br>', array_map('htmlspecialchars', $errors));
  } else {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $ins  = $pdo->prepare('
      INSERT INTO users(fullname,email,phone,username,password_hash,role)
      VALUES(:fn,:em,:ph,:un,:pw,"user")
    ');
    $ins->execute([
      ':fn' => $fullname, ':em' => $email, ':ph' => $phone,
      ':un' => $username, ':pw' => $hash,
    ]);
    header('Location: login.php?registered=1');
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register - Fusion of Flavours</title>
  <link rel="stylesheet" href="css/style.css" />
  <style>
    /* page shell so footer sticks and form centers */
    html, body { height: 100%; }
    body { display: flex; flex-direction: column; background:#f9f9f9; }
    main { flex: 1 0 auto; }

    /* optional tiny spacer below nav if your nav is fixed/tall */
    .page-spacer { height: 16px; }

    .registration-wrap{
      min-height: calc(100vh - 140px);
      display:flex; align-items:center; justify-content:center;
      padding: 24px 16px;
    }
    .form-container{
      background:#fff; width:100%; max-width:520px;
      padding: 32px; border-radius:12px;
      box-shadow: 0 10px 30px rgba(0,0,0,.08);
    }
    .form-container h2{ margin:0 0 16px; text-align:center; }
    .form-group{ margin-bottom: 14px; }
    .form-group label{ display:block; font-weight:600; margin-bottom:6px; color:#2c3e50; }
    .form-group input{
      width:100%; padding:12px 14px; border:1px solid #ddd; border-radius:8px; font-size:1rem;
      transition:border .2s, box-shadow .2s;
    }
    .form-group input:focus{
      border-color:#d4af37; outline:none; box-shadow:0 0 0 3px rgba(212,175,55,.15);
    }
    button[type="submit"]{
      width:100%; background:#d4af37; color:#111; border:0; border-radius:8px;
      padding:12px 16px; font-weight:700; cursor:pointer;
    }
    button[type="submit"]:hover{ filter:brightness(.95); }
    .error{
      background:#fdeaea; color:#8b1e1e; border:1px solid #f5c7c7;
      padding:.9rem 1rem; border-radius:8px; margin: .75rem 0 1rem;
    }
    .muted{ text-align:center; margin-top:10px; color:#555; }
    .muted a{ color:#d4af37; text-decoration:none; }
    .muted a:hover{ text-decoration:underline; }
    .hint { font-size:.9rem; color:#666; margin:-6px 0 10px; }
  </style>
</head>
<body>

<header>
  <?php
    // include your real navbar
    $navPath = __DIR__ . '/partials/nav.php';
    if (!file_exists($navPath)) { $navPath = dirname(__DIR__) . '/partials/nav.php'; }
    if (file_exists($navPath)) { require $navPath; }
  ?>
</header>

<div class="page-spacer" aria-hidden="true"></div>

<main>
  <section class="registration-wrap">
    <div class="form-container">
      <h2>Create Your Account</h2>
      <?php if (!empty($error)): ?>
        <div class="error"><?= $error; ?></div>
      <?php endif; ?>

      <form id="registrationForm" method="POST" novalidate>
        <div class="form-group">
          <label for="fullname">Full Name</label>
          <input type="text" id="fullname" name="fullname"
                 value="<?= htmlspecialchars($_POST['fullname'] ?? '', ENT_QUOTES) ?>" required>
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email"
                 value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES) ?>" required>
        </div>

        <div class="form-group">
          <label for="phone">Phone</label>
          <input type="tel" id="phone" name="phone"
                 value="<?= htmlspecialchars($_POST['phone'] ?? '', ENT_QUOTES) ?>" required>
        </div>

        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username"
                 value="<?= htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES) ?>" required>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <!-- client-side pattern: ≥8 chars, 1 uppercase, 1 special -->
          <input type="password" id="password" name="password"
                 pattern="(?=.*[A-Z])(?=.*[^A-Za-z0-9]).{8,}"
                 title="At least 8 characters, including 1 uppercase and 1 special character"
                 required>
          <div class="hint">Must be ≥8 chars, include 1 uppercase and 1 special character.</div>
        </div>

        <div class="form-group">
          <label for="confirm_password">Confirm Password</label>
          <input type="password" id="confirm_password" name="confirm_password" required>
        </div>

        <button type="submit">Register</button>
      </form>

      <p class="muted">Already have an account? <a href="login.php">Login here</a></p>
    </div>
  </section>
</main>

<?php
  // include your shared footer
  $footerPath = __DIR__ . '/partials/footer.php';
  if (!file_exists($footerPath)) { $footerPath = dirname(__DIR__) . '/partials/footer.php'; }
  if (file_exists($footerPath)) { require $footerPath; }
?>

<script>
  // confirm + pattern check (gives clearer message)
  document.getElementById('registrationForm').addEventListener('submit', function(e) {
    const pw  = document.getElementById('password');
    const cpw = document.getElementById('confirm_password');

    // HTML5 pattern check first
    if (!pw.checkValidity()) {
      e.preventDefault();
      alert(pw.title);
      pw.focus();
      return;
    }
    if (pw.value !== cpw.value) {
      e.preventDefault();
      alert('Passwords do not match!');
      cpw.focus();
    }
  });
</script>
</body>
</html>
