<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';

redirectIfLoggedIn();

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid()) {
        $error = 'Your session expired. Please try again.';
    } else {
        $email = strtolower(clean($_POST['email'] ?? ''));
        $pass  = (string)($_POST['password'] ?? '');

        if ($email === '' || $pass === '') {
            $error = 'Please enter your email and password.';
        } else {
            $stmt = $pdo->prepare('SELECT id, name, password, role, status FROM users WHERE email = :email');
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            if ($user && $user['status'] === 'Active' && password_verify($pass, $user['password'])) {
                loginUser($user);
                redirect(dashboardFor($user['role']));
            }
            // Same message for "no such email" and "wrong password" (do not reveal which).
            $error = 'Incorrect email or password.';
        }
    }
}

$pageTitle = 'Log in';
$activeNav = 'login';
$layout = 'public';
$banner = ['title' => 'Log in', 'sub' => 'Sign in to submit or manage campus complaints.'];
include __DIR__ . '/includes/header.php';
?>
<div class="auth-wrap">
  <div class="auth-card">
    <h2>Sign in to your account</h2>
    <p class="text-muted">Students and administrators use the same form. New here? <a href="register.php">Create an account</a></p>
    <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post" id="loginForm" novalidate>
      <?= csrfField() ?>
      <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required autofocus>
        <div class="invalid-feedback">Enter a valid email address.</div>
      </div>
      <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
        <div class="invalid-feedback">Enter your password.</div>
      </div>
      <button type="submit" class="btn btn-gold w-100 py-2">Log in</button>
    </form>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
