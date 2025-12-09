<?php
require_once __DIR__ . '/../includes/config.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $confirm = $_POST['confirm'] ?? '';

  if ($name === '') $errors[] = 'Name required.';
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
  if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
  if ($password !== $confirm) $errors[] = 'Passwords do not match.';

  if (empty($errors)) {
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
      $errors[] = 'Email already registered.';
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $pdo->prepare('INSERT INTO users (name,email,password) VALUES (?,?,?)')
        ->execute([$name, $email, $hash]);
      header('Location: /auth/login.php');
      exit;
    }
  }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="auth-wrapper">
  <div class="auth-card">
    <h3 class="auth-title">Create Account</h3>
    <p class="auth-subtitle">Start tracking your expenses today</p>

    <?php if ($errors): ?>
      <div class="alert alert-danger"><?= s(implode('<br>', $errors)) ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
      <div class="mb-3">
        <input class="form-control" name="name" placeholder="Full name" value="<?= s($_POST['name'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <input class="form-control" name="email" type="email" placeholder="Email address"
          value="<?= s($_POST['email'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <input class="form-control" name="password" type="password" placeholder="Password">
      </div>
      <div class="mb-3">
        <input class="form-control" name="confirm" type="password" placeholder="Confirm password">
      </div>

      <button class="btn btn-primary w-100">Register</button>
    </form>

    <div class="text-center mt-3">
      Already have an account? <a class="muted-link" href="/auth/login.php">Login</a>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>