<?php
// login.php - User registration & sign-in for SpiceRoute Transit
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$mode = ($_GET['mode'] ?? 'login') === 'register' ? 'register' : 'login';
$errors = [];
$fullName = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = ($_POST['mode'] ?? 'login') === 'register' ? 'register' : 'login';
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($password === '') {
        $errors[] = 'Password is required.';
    }

    if ($mode === 'register') {
        $fullName = trim($_POST['full_name'] ?? '');
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($fullName === '' || mb_strlen($fullName) < 2) {
            $errors[] = 'Full name must be at least 2 characters.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }
        if ($password !== $confirmPassword) {
            $errors[] = 'Passwords do not match.';
        }

        if (empty($errors)) {
            $checkStmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
            $checkStmt->execute(['email' => $email]);
            if ($checkStmt->fetch()) {
                $errors[] = 'An account with that email already exists.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $insertStmt = $pdo->prepare(
                    'INSERT INTO users (full_name, email, password_hash, role) VALUES (:full_name, :email, :password_hash, :role)'
                );
                $insertStmt->execute([
                    'full_name' => $fullName,
                    'email' => $email,
                    'password_hash' => $hash,
                    'role' => 'rider',
                ]);

                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $pdo->lastInsertId();
                $_SESSION['full_name'] = $fullName;
                $_SESSION['role'] = 'rider';

                header('Location: index.php');
                exit;
            }
        }
    } else {
        if (empty($errors)) {
            $stmt = $pdo->prepare('SELECT id, full_name, password_hash, role FROM users WHERE email = :email LIMIT 1');
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['password_hash'])) {
                $errors[] = 'Invalid email or password.';
            } else {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];

                header('Location: index.php');
                exit;
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="auth-card" aria-labelledby="auth-heading">
    <h1 id="auth-heading"><?= $mode === 'register' ? 'Create Account' : 'Sign In' ?></h1>
    <p class="subtitle">
        <?= $mode === 'register'
            ? 'Register for SpiceRoute Transit commuter tools.'
            : 'Access SpiceRoute Transit routes and commuter tools.' ?>
    </p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="login.php?mode=<?= $mode ?>" novalidate>
        <input type="hidden" name="mode" value="<?= $mode ?>">

        <?php if ($mode === 'register'): ?>
            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
        <?php endif; ?>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="form-group">
            <label for="password">
                Password
                <?php if ($mode === 'register'): ?>
                    <span class="tooltip-wrap" tabindex="0" data-tooltip="Minimum 8 characters">?</span>
                <?php endif; ?>
            </label>
            <input type="password" id="password" name="password" required>
        </div>

        <?php if ($mode === 'register'): ?>
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
        <?php endif; ?>

        <button type="submit" class="btn btn-primary">
            <?= $mode === 'register' ? 'Register' : 'Sign In' ?>
        </button>
    </form>

    <p class="switch-mode">
        <?php if ($mode === 'register'): ?>
            Already have an account? <a href="login.php?mode=login">Sign in here</a>.
        <?php else: ?>
            Need an account? <a href="login.php?mode=register">Register here</a>.
        <?php endif; ?>
    </p>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>