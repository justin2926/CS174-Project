<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'RSVP';
$basePath = '../';

// Verify that the user is logged in.
if (!isLoggedIn()) {
    redirect('../auth/login.php');
}

// Only students can register for events.
if (($_SESSION['user_role'] ?? '') !== 'student') {
    http_response_code(403);
    exit('Only students can RSVP for events.');
}

$userId = currentUserId();
$eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$event = null;
$eventIsFull = false;
$alreadyRegistered = false;
$success = false;
$error = '';

$_SESSION['rsvp_csrf'] ??= bin2hex(random_bytes(32));

try {
    $pdo = getDatabaseConnection();

    if ($eventId && $eventId > 0) {

        // Handle RSVP confirmation.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (
                !is_string($_POST['csrf_token'] ?? null) ||
                !hash_equals(
                    $_SESSION['rsvp_csrf'],
                    $_POST['csrf_token']
                )
            ) {
                throw new RuntimeException('Invalid request. Please try again.');
            }

            $pdo->beginTransaction();

            // Lock the event to prevent simultaneous overbooking.
            $statement = $pdo->prepare(
                'SELECT capacity FROM events
                 WHERE id = :id FOR UPDATE'
            );

            $statement->execute(['id' => $eventId]);
            $selectedEvent = $statement->fetch();

            if (!$selectedEvent) {
                $error = 'Event not found.';
            } else {

                // Check whether the student already registered.
                $statement = $pdo->prepare(
                    'SELECT id FROM rsvps
                     WHERE user_id = :user_id
                     AND event_id = :event_id'
                );

                $statement->execute([
                    'user_id' => $userId,
                    'event_id' => $eventId
                ]);

                if ($statement->fetch()) {
                    $error = 'You have already registered for this event.';
                } else {

                    // Count existing registrations.
                    $statement = $pdo->prepare(
                        'SELECT COUNT(*) FROM rsvps
                         WHERE event_id = :event_id'
                    );

                    $statement->execute([
                        'event_id' => $eventId
                    ]);

                    $registered = (int) $statement->fetchColumn();

                    if ($registered >= $selectedEvent['capacity']) {
                        $error = 'This event has reached its maximum capacity.';
                    } else {

                        // Save the RSVP in MySQL.
                        $statement = $pdo->prepare(
                            'INSERT INTO rsvps (user_id, event_id)
                             VALUES (:user_id, :event_id)'
                        );

                        $statement->execute([
                            'user_id' => $userId,
                            'event_id' => $eventId
                        ]);
                    }
                }
            }

            if ($error) {
                $pdo->rollBack();
            } else {
                $pdo->commit();
                $success = true;
            }
        }

        // Retrieve event details and registration count.
        $statement = $pdo->prepare(
            'SELECT e.*,
                (SELECT COUNT(*) FROM rsvps
                 WHERE event_id = e.id) AS registered
             FROM events e
             WHERE e.id = :id'
        );

        $statement->execute(['id' => $eventId]);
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

            $eventIsFull =
                $event['registered'] >= $event['capacity'];

            $statement = $pdo->prepare(
                'SELECT id FROM rsvps
                 WHERE user_id = :user_id
                 AND event_id = :event_id'
            );

            $statement->execute([
                'user_id' => $userId,
                'event_id' => $eventId
            ]);

            $alreadyRegistered = (bool) $statement->fetch();
        }
    }
} catch (PDOException $exception) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $error = 'Unable to process the request right now.';
    error_log($exception->getMessage());
} catch (RuntimeException $exception) {
    $error = $exception->getMessage();
}

include __DIR__ . '/../includes/header.php';
?>


<section class="section">
    <div class="container">
        <?php if ($success): ?>

            <div class="detail-card">
                <h1>RSVP Confirmed!</h1>
                <p>You have successfully registered for this event.</p>

                <a href="my-rsvps.php" class="button">
                    View My RSVPs
                </a>
            </div>

        <?php elseif ($error): ?>

            <div class="detail-card">
                <div class="alert alert-error">
                    <?= e($error) ?>
                </div>

                <a href="../index.php" class="button">
                    Return Home
                </a>
            </div>

        <?php elseif (!$event): ?>

            <div class="detail-card">
                <h1>Event Not Found</h1>

                <p>
                    We could not find the event you are trying to register for.
                </p>

                <a href="../index.php" class="button">
                    Return Home
                </a>
            </div>

        <?php elseif ($alreadyRegistered): ?>

            <div class="detail-card">
                <h1>Already Registered</h1>

                <p>You have already registered for this event.</p>

                <a href="my-rsvps.php" class="button">
                    View My RSVPs
                </a>
            </div>

        <?php elseif ($eventIsFull): ?>

            <div class="detail-card">
                <p class="detail-label">Registration Unavailable</p>

                <h1>Event Full</h1>

                <p>
                    <?= e($event['title']) ?> has reached its maximum capacity.
                </p>

                <a
                    href="../events/details.php?id=<?= $eventId ?>"
                    class="button">
                    Return to Event
                </a>
            </div>

        <?php else: ?>

            <div class="detail-card">
                <p class="detail-label">RSVP Confirmation</p>

                <h1>You're almost registered!</h1>

                <p>
                    Confirm that you would like to RSVP for:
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
                    <button type="submit" class="button">
                        Confirm RSVP
                    </button>

                    <a
                        href="../events/details.php?id=<?= $eventId ?>"
                        class="button button-outline">
                        Cancel
                    </a>
                </form>


            </div>

        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>