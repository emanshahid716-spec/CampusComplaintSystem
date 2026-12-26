<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';

redirectIfLoggedIn();

$errors = [];
$old = ['name' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid()) {
        $errors['form'] = 'Your session expired. Please try again.';
    } else {
        $name    = clean($_POST['name'] ?? '');
        $email   = strtolower(clean($_POST['email'] ?? ''));
        $pass    = (string)($_POST['password'] ?? '');
        $confirm = (string)($_POST['confirm_password'] ?? '');
        $old = ['name' => $name, 'email' => $email];

        $errors = validateRegistration($name, $email, $pass, $confirm);

        if (!$errors) {
            $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
            $stmt->execute([':email' => $email]);
            if ($stmt->fetch()) {
                $errors['email'] = 'This email is already registered. Try logging in.';
            }
        }
        if (!$errors) {
            // Role is ALWAYS 'student' here: nobody can register as admin.
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (:n, :e, :p, 'student')");
            $stmt->execute([':n' => $name, ':e' => $email, ':p' => password_hash($pass, PASSWORD_DEFAULT)]);
            setFlash('success', 'Account created. You can log in now.');
            redirect('login.php');
        }
    }
}

$pageTitle = 'Create account';
$layout = 'public';
$banner = ['title' => 'Student Registration', 'sub' => 'Create your student account to start reporting problems.'];
include __DIR__ . '/includes/header.php';
?>
<div class="auth-wrap">
  <div class="auth-card">
    <h2>Create student account</h2>
    <p class="text-muted">Already registered? <a href="login.php">Log in</a></p>
    <?php if (isset($errors['form'])): ?><div class="alert alert-danger"><?= e($errors['form']) ?></div><?php endif; ?>
    <form method="post" id="registerForm" novalidate>
      <?= csrfField() ?>
      <div class="mb-3">
        <label for="name" class="form-label">Full name</label>
        <input type="text" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= e($old['name']) ?>" maxlength="100" required>
        <div class="invalid-feedback"><?= e($errors['name'] ?? 'Name must be 3 to 100 characters.') ?></div>
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input type="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" id="email" name="email" value="<?= e($old['email']) ?>" maxlength="150" required>
        <div class="invalid-feedback"><?= e($errors['email'] ?? 'Enter a valid email address.') ?></div>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" id="password" name="password" required>
        <div class="form-text">At least 8 characters, with letters and numbers.</div>
        <div class="invalid-feedback"><?= e($errors['password'] ?? 'Password needs at least 8 characters, with letters and numbers.') ?></div>
      </div>
      <div class="mb-4">
        <label for="confirm_password" class="form-label">Confirm password</label>
        <input type="password" class="form-control <?= isset($errors['confirm']) ? 'is-invalid' : '' ?>" id="confirm_password" name="confirm_password" required>
        <div class="invalid-feedback"><?= e($errors['confirm'] ?? 'Passwords do not match.') ?></div>
      </div>
      <button type="submit" class="btn btn-gold w-100 py-2">Create account</button>
    </form>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
