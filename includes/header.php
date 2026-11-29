<?php
$pageTitle = $pageTitle ?? "Student Events";
$basePath = $basePath ?? "";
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
            <a href="<?= $basePath ?>auth/login.php" class="login-link">
                Log In
            </a>
            <a href="<?= $basePath ?>auth/register.php" class="button button-small">
                Sign Up
            </a>
        </nav>
    </div>
</header>

<main>