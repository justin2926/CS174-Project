<?php

require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Log In';
$basePath = '../';

$email = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    $message = 'Login functionality will be connected when the database is added.';
}

include __DIR__ . '/../includes/header.php';
?>

<section class="section auth-section">
    <div class="auth-card">
        <p class="detail-label">Student Account</p>

        <h1>Welcome back</h1>

        <p class="auth-subtitle">
            Log in to manage your event registrations.
        </p>

        <?php if ($message): ?>
            <div class="alert alert-success">
                <?= e($message) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="login.php" class="auth-form">
            <label for="email">Email address</label>

            <input
                type="email"
                id="email"
                name="email"
                value="<?= e($email) ?>"
                autocomplete="email"
                required
            >

            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                autocomplete="current-password"
                required
            >

            <button type="submit" class="button auth-submit">
                Log In
            </button>
        </form>

        <p class="auth-footer-text">
            Don’t have an account?

            <a href="register.php">
                Create one
            </a>
        </p>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>