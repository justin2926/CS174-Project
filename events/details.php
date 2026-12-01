
<?php
$pageTitle = "Event Details";
$basePath = "../";

require_once __DIR__ . "/../includes/db.php";

// Get the event ID from the URL.
$eventId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$event = null;

if ($eventId && $eventId > 0) {
    $pdo = getDatabaseConnection();

    // Retrieve the selected event from MySQL.
    $stmt = $pdo->prepare(
        "SELECT id, title, description, location,
                event_date, event_time, capacity
         FROM events
         WHERE id = :id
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
    }
}

if (!$event) {
    http_response_code(404);
    $event = null;
}

include "../includes/header.php";
?>

<section class="section">
    <div class="container">
        <?php if ($event === null): ?>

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
                        Capacity: <?= (int) $event["capacity"] ?>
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

                        <a
                            href="../rsvp/register.php?id=<?= (int) $event["id"] ?>"
                            class="button rsvp-button"
                        >
                            RSVP for This Event
                        </a>
                    </div>
                </div>
            </div>

        <?php endif; ?>
    </div>
</section>

<?php include "../includes/footer.php"; ?>