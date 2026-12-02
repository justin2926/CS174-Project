
<?php
$pageTitle = "Home";

require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/auth.php";

$pdo = getDatabaseConnection();

// Find the student's next RSVP within 7 days.
$reminder = null;

if (
    isLoggedIn() &&
    ($_SESSION['user_role'] ?? '') === 'student'
) {
    $reminderStmt = $pdo->prepare(
        "SELECT e.id, e.title, e.event_date, e.event_time
         FROM events e
         INNER JOIN rsvps r ON e.id = r.event_id
         WHERE r.user_id = :user_id
           AND TIMESTAMP(e.event_date, e.event_time) >= NOW()
           AND TIMESTAMP(e.event_date, e.event_time)
               <= DATE_ADD(NOW(), INTERVAL 7 DAY)
         ORDER BY e.event_date ASC, e.event_time ASC
         LIMIT 1"
    );

    $reminderStmt->execute([
        ':user_id' => currentUserId()
    ]);

    $reminder = $reminderStmt->fetch(PDO::FETCH_ASSOC);
}

// Retrieve upcoming events and registration counts.
$stmt = $pdo->query(
    "SELECT e.*,
        (SELECT COUNT(*) FROM rsvps
         WHERE event_id = e.id) AS registered
     FROM events e
     WHERE e.event_date >= CURDATE()
     ORDER BY e.event_date ASC, e.event_time ASC"
);

$events = $stmt->fetchAll();

foreach ($events as &$event) {
    $event["date"] = date(
        "F j, Y",
        strtotime($event["event_date"])
    );

    $event["time"] = date(
        "g:i A",
        strtotime($event["event_time"])
    );

    $event["available_seats"] = max(
        0,
        (int) $event["capacity"] -
        (int) $event["registered"]
    );
}
unset($event);

include "includes/header.php";
?>

<section class="hero">
    <div class="container hero-content">
        <h1>Discover events happening on campus.</h1>
        <p>
            Find student events, connect with your campus community,
            and reserve your seat before spaces fill up.
        </p>
        <a href="calendar.php" class="button">View Event Calendar</a>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading">
            <h2>Upcoming Events</h2>
            <p>Explore events that are happening soon.</p>
        </div>

        <?php if (!$events): ?>
            <div class="detail-card">
                <h3>No upcoming events</h3>
                <p>Check back later for new student events.</p>
            </div>
        <?php endif; ?>

        <div class="event-grid">
            <?php foreach ($events as $event): ?>
                <article class="event-card">
                    <div class="event-card-content">
                        <h3>
                            <?= htmlspecialchars($event["title"]) ?>
                        </h3>

                        <p class="event-description">
                            <?= htmlspecialchars($event["description"]) ?>
                        </p>

                        <div class="event-info">
                            <p>
                                <strong>Date:</strong>
                                <?= htmlspecialchars($event["date"]) ?>
                            </p>

                            <p>
                                <strong>Time:</strong>
                                <?= htmlspecialchars($event["time"]) ?>
                            </p>

                            <p>
                                <strong>Location:</strong>
                                <?= htmlspecialchars($event["location"]) ?>
                            </p>
                        </div>

                        <div class="event-footer">
                            <span class="attendance-badge">
                                <?php if ($event["available_seats"] === 0): ?>
                                    Event Full
                                <?php else: ?>
                                    <?= $event["available_seats"] ?> seats available
                                <?php endif; ?>
                            </span>

                            <a
                                href="events/details.php?id=<?= (int) $event["id"] ?>"
                                class="button button-small"
                            >
                                View Details
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if ($reminder): ?>
    <div
        id="notification-modal"
        class="notification-modal hidden"
        data-notification-key="eventNotificationDismissed:<?= (int) currentUserId() ?>:<?= (int) $reminder['id'] ?>"
    >
        <div class="notification-overlay"></div>

        <div class="notification-box">
            <button
                id="close-notification"
                class="notification-close"
                aria-label="Close notification"
            >
                &times;
            </button>

            <p class="detail-label">Upcoming Event</p>

            <h2>Your event is coming up soon!</h2>

            <p>
                Your RSVP for
                <strong>
                    <?= htmlspecialchars($reminder['title'], ENT_QUOTES, 'UTF-8') ?>
                </strong>
                is scheduled for
                <?= htmlspecialchars(
                    date('F j, Y', strtotime($reminder['event_date'])),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
                at
                <?= htmlspecialchars(
                    date('g:i A', strtotime($reminder['event_time'])),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>.
            </p>

            <a href="rsvp/my-rsvps.php" class="button">
                View My RSVPs
            </a>
        </div>
    </div>
<?php endif; ?>

<?php include "includes/footer.php"; ?>
