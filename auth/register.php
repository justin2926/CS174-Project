<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Create Account';
$basePath = '../';

$name = '';
$email = '';
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = 'Please enter a name no longer than 100 characters.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Your password must be at least 8 characters long.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'The passwords do not match.';
    }

    if (!$errors) {
        try {
            $pdo = getDatabaseConnection();
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $statement = $pdo->prepare(
                'INSERT INTO users (name, email, password_hash, role)
                 VALUES (:name, :email, :password_hash, \'student\')'
            );

            $statement->execute([
                ':name' => $name,
                ':email' => $email,
                ':password_hash' => $passwordHash,
            ]);

            $success = 'Your account was created successfully. You can now log in.';
            $name = '';
            $email = '';
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                $errors[] = 'An account with that email address already exists.';
            } else {
                $errors[] = 'We could not create your account right now. Please try again later.';
            }
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<section class="section auth-section">
    <div class="auth-card">
        <p class="detail-label">Student Account</p>
        <h1>Create your account</h1>
        <p class="auth-subtitle">Register to RSVP for student events.</p>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <?= e($success) ?>
                <a href="login.php">Log in now</a>
            </div>
        <?php endif; ?>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="register.php" class="auth-form">
            <label for="name">Full name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="<?= e($name) ?>"
                maxlength="100"
                autocomplete="name"
                required
            >

            <label for="email">Email address</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= e($email) ?>"
                maxlength="255"
                autocomplete="email"
                required
            >

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                minlength="8"
                autocomplete="new-password"
                required
            >
            <small>Use at least 8 characters.</small>

            <label for="confirm_password">Confirm password</label>
            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                minlength="8"
                autocomplete="new-password"
                required
            >

            <button type="submit" class="button auth-submit">
                Create Account
            </button>
        </form>

        <p class="auth-footer-text">
            Already have an account?
            <a href="login.php">Log in</a>
        </p>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
