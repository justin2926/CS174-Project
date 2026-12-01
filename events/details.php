<?php
$pageTitle = "Event Details";
$basePath = "../";

require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/functions.php";

// Get the event ID from the URL.
$eventId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

$event = null;
$availableSeats = 0;
$alreadyRegistered = false;
$error = '';

try {
    if ($eventId && $eventId > 0) {
        $pdo = getDatabaseConnection();

        // Retrieve event details and count registrations.
        $stmt = $pdo->prepare(
            "SELECT e.*,
                (SELECT COUNT(*) FROM rsvps
                 WHERE event_id = e.id) AS registered
             FROM events e
             WHERE e.id = :id
             LIMIT 1"
        );

        $stmt->execute(["id" => $eventId]);
        $event = $stmt->fetch();

        if ($event) {
            $event["date"] = date(
                "F j, Y",
                strtotime($event["event_date"])
            );

            $event["time"] = date(
                "g:i A",
                strtotime($event["event_time"])
            );

            // Calculate the number of remaining seats.
            $availableSeats = max(
                0,
                (int) $event["capacity"] -
                    (int) $event["registered"]
            );

            // Check whether the current student has registered.
            if (isLoggedIn()) {
                $stmt = $pdo->prepare(
                    "SELECT id FROM rsvps
                     WHERE user_id = :user_id
                     AND event_id = :event_id"
                );

                $stmt->execute([
                    "user_id" => currentUserId(),
                    "event_id" => $eventId
                ]);

                $alreadyRegistered = (bool) $stmt->fetch();
            }
        }
    }
} catch (PDOException $exception) {
    $error = "Unable to retrieve event information.";
    error_log($exception->getMessage());
}

if ($error) {
    http_response_code(500);
} elseif (!$event) {
    http_response_code(404);
    $event = null;
}

include __DIR__ . "/../includes/header.php";
?>


<section class="section">
    <div class="container">
        <?php if ($error): ?>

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
                    The event you are looking for does not exist.
                </p>
                <a href="../index.php" class="button">
                    Return Home
                </a>
            </div>

        <?php else: ?>

            <a href="../index.php" class="back-link">
                &larr; Back to Events
            </a>

            <div class="detail-card">
                <div class="detail-header">
                    <div>
                        <p class="detail-label">Student Event</p>
                        <h1><?= htmlspecialchars($event["title"]) ?></h1>
                    </div>

                    <span class="attendance-badge">
                        <?= $availableSeats ?> seats available
                    </span>
                </div>

                <div class="detail-layout">
                    <div class="detail-description">
                        <h2>About This Event</h2>
                        <p>
                            <?= htmlspecialchars($event["description"]) ?>
                        </p>
                    </div>

                    <div class="detail-information">
                        <h2>Event Information</h2>

                        <div class="information-row">
                            <span>Date</span>
                            <strong>
                                <?= htmlspecialchars($event["date"]) ?>
                            </strong>
                        </div>

                        <div class="information-row">
                            <span>Time</span>
                            <strong>
                                <?= htmlspecialchars($event["time"]) ?>
                            </strong>
                        </div>

                        <div class="information-row">
                            <span>Location</span>
                            <strong>
                                <?= htmlspecialchars($event["location"]) ?>
                            </strong>
                        </div>

                        <div class="information-row">
                            <span>Capacity</span>
                            <strong>
                                <?= (int) $event["capacity"] ?> people
                            </strong>
                        </div>

                        <div class="information-row">
                            <span>Registered</span>
                            <strong>
                                <?= (int) $event["registered"] ?> people
                            </strong>
                        </div>

                        <div class="information-row">
                            <span>Available Seats</span>
                            <strong>
                                <?= $availableSeats ?>
                            </strong>
                        </div>


                        <?php if (!isLoggedIn()): ?>

                            <a href="../auth/login.php" class="button rsvp-button">
                                Log In to RSVP
                            </a>

                        <?php elseif (($_SESSION['user_role'] ?? '') === 'student'): ?>

                            <?php if ($alreadyRegistered): ?>

                                <div class="alert alert-success">
                                    You are registered for this event.
                                </div>

                                <a
                                    href="../rsvp/cancel.php?id=<?= (int) $event["id"] ?>"
                                    class="button button-outline">
                                    Cancel RSVP
                                </a>

                            <?php elseif ($availableSeats === 0): ?>

                                <div class="alert alert-error">
                                    This event is full.
                                </div>

                            <?php else: ?>

                                <a
                                    href="../rsvp/register.php?id=<?= (int) $event["id"] ?>"
                                    class="button rsvp-button">
                                    RSVP for This Event
                                </a>

                            <?php endif; ?>

                        <?php endif; ?>

                    </div>
                </div>
            </div>

        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . "/../includes/footer.php"; ?>