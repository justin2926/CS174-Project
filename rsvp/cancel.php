<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Cancel RSVP';
$basePath = '../';

// Verify that the user is logged in.
if (!isLoggedIn()) {
    redirect('../auth/login.php');
}

// Only students can cancel RSVPs.
if (($_SESSION['user_role'] ?? '') !== 'student') {
    http_response_code(403);
    exit('Only students can cancel RSVPs.');
}

$userId = currentUserId();
$eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$event = null;
$cancelled = false;
$error = '';

$_SESSION['rsvp_csrf'] ??= bin2hex(random_bytes(32));

try {
    $pdo = getDatabaseConnection();

    if ($eventId && $eventId > 0) {

        // Retrieve the student's registered event.
        $statement = $pdo->prepare(
            'SELECT e.*
             FROM events e
             INNER JOIN rsvps r ON e.id = r.event_id
             WHERE r.user_id = :user_id
             AND r.event_id = :event_id'
        );

        $statement->execute([
            'user_id' => $userId,
            'event_id' => $eventId
        ]);

        $event = $statement->fetch();

        if ($event) {
            $event['date'] = date(
                'F j, Y',
                strtotime($event['event_date'])
            );

            $event['time'] = date(
                'g:i A',
                strtotime($event['event_time'])
            );

            // Handle cancellation confirmation.
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                // Validate the CSRF token.
                if (
                    !is_string($_POST['csrf_token'] ?? null) ||
                    !hash_equals(
                        $_SESSION['rsvp_csrf'],
                        $_POST['csrf_token']
                    )
                ) {
                    throw new RuntimeException('Invalid request. Please try again.');
                }

                // Delete only the current student's RSVP.
                $statement = $pdo->prepare(
                    'DELETE FROM rsvps
                     WHERE user_id = :user_id
                     AND event_id = :event_id'
                );

                $statement->execute([
                    'user_id' => $userId,
                    'event_id' => $eventId
                ]);

                if ($statement->rowCount() > 0) {
                    $cancelled = true;
                } else {
                    $error = 'No registration was found to cancel.';
                }
            }
        }
    }
} catch (PDOException $exception) {
    $error = 'Unable to cancel your RSVP right now.';
    error_log($exception->getMessage());
} catch (RuntimeException $exception) {
    $error = $exception->getMessage();
}

include __DIR__ . '/../includes/header.php';
?>


<section class="section">
    <div class="container">
        <div class="detail-card">
            <?php if ($error): ?>

                <h1>Unable to Cancel RSVP</h1>

                <div class="alert alert-error">
                    <?= e($error) ?>
                </div>

                <a href="my-rsvps.php" class="button">
                    Return to My RSVPs
                </a>

            <?php elseif (!$event): ?>

                <h1>Event Not Found</h1>

                <p>
                    We could not find the RSVP you are trying to cancel.
                </p>

                <a href="my-rsvps.php" class="button">
                    Return to My RSVPs
                </a>

            <?php elseif ($cancelled): ?>

                <p class="detail-label">RSVP Cancelled</p>

                <h1>Your RSVP was cancelled</h1>

                <p>
                    You are no longer registered for
                    <strong><?= e($event['title']) ?></strong>.
                </p>

                <a href="my-rsvps.php" class="button">
                    Return to My RSVPs
                </a>

            <?php else: ?>

                <p class="detail-label">Cancel RSVP</p>

                <h1>Cancel your RSVP?</h1>

                <p>
                    Are you sure you want to cancel your registration for:
                </p>

                <div class="detail-information">
                    <h2><?= e($event['title']) ?></h2>

                    <div class="information-row">
                        <span>Date</span>
                        <strong><?= e($event['date']) ?></strong>
                    </div>

                    <div class="information-row">
                        <span>Time</span>
                        <strong><?= e($event['time']) ?></strong>
                    </div>

                    <div class="information-row">
                        <span>Location</span>
                        <strong><?= e($event['location']) ?></strong>
                    </div>
                </div>

                <form method="post" class="rsvp-confirmation-form">
                    <input type="hidden" name="csrf_token"
                        value="<?= e($_SESSION['rsvp_csrf']) ?>">
                    <button type="submit" class="button cancel-button">
                        Yes, Cancel RSVP
                    </button>

                    <a href="my-rsvps.php" class="button button-outline">
                        Keep RSVP
                    </a>
                </form>

            <?php endif; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>