<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'My RSVPs';
$basePath = '../';

// Verify that the user is logged in.
if (!isLoggedIn()) {
    redirect('../auth/login.php');
}

// Only students can view their RSVPs.
if (($_SESSION['user_role'] ?? '') !== 'student') {
    http_response_code(403);
    exit('Only students can access this page.');
}

$userId = currentUserId();
$rsvps = [];
$error = '';

try {
    $pdo = getDatabaseConnection();

    // Retrieve all events registered by the current student.
    $statement = $pdo->prepare(
        'SELECT e.id, e.title, e.description, e.location,
                e.event_date, e.event_time
         FROM events e
         INNER JOIN rsvps r ON e.id = r.event_id
         WHERE r.user_id = :user_id
         ORDER BY e.event_date ASC, e.event_time ASC'
    );

    $statement->execute([
        'user_id' => $userId
    ]);

    // Format event information for display.
    foreach ($statement->fetchAll() as $event) {
        $event['date'] = date(
            'F j, Y',
            strtotime($event['event_date'])
        );

        $event['time'] = date(
            'g:i A',
            strtotime($event['event_time'])
        );

        $rsvps[$event['id']] = $event;
    }
} catch (PDOException $exception) {
    $error = 'Unable to retrieve your RSVPs right now.';
    error_log($exception->getMessage());
}

include __DIR__ . '/../includes/header.php';
?>


<section class="section">
    <div class="container">
        <div class="section-heading">
            <p class="detail-label">Student Account</p>
            <h1>My RSVPs</h1>
            <p>View and manage the events you registered for.</p>
        </div>

        <?php if ($error): ?>

            <div class="detail-card">
                <div class="alert alert-error">
                    <?= e($error) ?>
                </div>

                <a href="../index.php" class="button">
                    Return Home
                </a>
            </div>

        <?php elseif (!$rsvps): ?>

            <div class="detail-card">
                <h2>You have no RSVPs yet.</h2>
                <p>Browse upcoming events and reserve your seat.</p>

                <a href="../index.php" class="button">
                    Browse Events
                </a>
            </div>

        <?php else: ?>

            <div class="event-grid">
                <?php foreach ($rsvps as $eventId => $event): ?>
                    <article class="event-card">
                        <div class="event-card-content">
                            <h3><?= e($event['title']) ?></h3>

                            <p class="event-description">
                                <?= e($event['description']) ?>
                            </p>

                            <div class="event-info">
                                <p>
                                    <strong>Date:</strong>
                                    <?= e($event['date']) ?>
                                </p>

                                <p>
                                    <strong>Time:</strong>
                                    <?= e($event['time']) ?>
                                </p>

                                <p>
                                    <strong>Location:</strong>
                                    <?= e($event['location']) ?>
                                </p>
                            </div>

                            <div class="event-footer">
                                <a
                                    href="../events/details.php?id=<?= $eventId ?>"
                                    class="button button-small">
                                    View Event
                                </a>

                                <a
                                    href="cancel.php?id=<?= $eventId ?>"
                                    class="cancel-link">
                                    Cancel RSVP
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>