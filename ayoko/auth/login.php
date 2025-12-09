<?php
require_once __DIR__ . '/../includes/config.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Valid email required.';
  } else {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['user_name'] = $user['name'];
      header('Location: /dashboard.php');
      exit;
    } else {
      $error = 'Incorrect email or password.';
    }
  }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="auth-wrapper">
  <div class="auth-card">
    <h3 class="auth-title">Welcome Back</h3>
    <p class="auth-subtitle">Sign in to manage your expenses</p>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= s($error) ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
      <div class="mb-3">
        <input class="form-control" name="email" type="email" placeholder="Email address"
          value="<?= s($_POST['email'] ?? '') ?>">
      </div>

      <div class="mb-3">
        <input class="form-control" name="password" type="password" placeholder="Password">
      </div>

      <button class="btn btn-primary w-100">Login</button>
    </form>

    <div class="text-center mt-3">
      No account? <a class="muted-link" href="/auth/register.php">Create one</a>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>