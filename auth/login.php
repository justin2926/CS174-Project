
<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Log In';
$basePath = '../';

$email = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $message = 'Please enter a valid email and password.';
    } else {
        try {
            $pdo = getDatabaseConnection();

            $statement = $pdo->prepare(
                'SELECT id, name, email, password_hash, role
                 FROM users
                 WHERE email = :email
                 LIMIT 1'
            );

            $statement->execute([
                ':email' => $email
            ]);

            $user = $statement->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                // Create a new session ID after successful login.
                session_regenerate_id(true);

                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];

                header('Location: ../index.php');
                exit;
            } else {
                $message = 'Invalid email or password.';
            }
        } catch (PDOException $exception) {
            $message = 'Unable to log in right now. Please try again later.';
            error_log('Login database error: ' . $exception->getMessage());
        }
    }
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
            <div class="alert alert-error">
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