
<?php
require_once __DIR__ . '/auth.php';

$pageTitle = $pageTitle ?? "Student Events";
$basePath = $basePath ?? "";

$userRole = $_SESSION['user_role'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?> | Student Events</title>

    <link rel="stylesheet" href="<?= $basePath ?>assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container nav-container">
        <a href="<?= $basePath ?>index.php" class="logo">
            Student Events
        </a>

        <nav class="main-nav">
            <a href="<?= $basePath ?>index.php">Home</a>
            <a href="<?= $basePath ?>calendar.php">Calendar</a>

            <?php if (isLoggedIn()): ?>

                <?php if ($userRole === 'organizer'): ?>
                    <a href="<?= $basePath ?>organizer/dashboard.php">
                        Organizer Dashboard
                    </a>
                <?php else: ?>
                    <a href="<?= $basePath ?>rsvp/my-rsvps.php">
                        My RSVPs
                    </a>
                <?php endif; ?>

                <a
                    href="<?= $basePath ?>auth/logout.php"
                    class="button button-small"
                >
                    Log Out
                </a>

            <?php else: ?>

                <a href="<?= $basePath ?>auth/login.php">
                    Log In
                </a>

                <a
                    href="<?= $basePath ?>auth/register.php"
                    class="button button-small"
                >
                    Sign Up
                </a>

            <?php endif; ?>
        </nav>
    </div>
</header>

<main>
