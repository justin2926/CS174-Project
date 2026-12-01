<?php
$pageTitle = "Home";


require_once __DIR__ . "/includes/db.php";

$pdo = getDatabaseConnection();

$stmt = $pdo->query(
    "SELECT id, title, description, location,
            event_date, event_time, capacity
     FROM events
     ORDER BY event_date ASC, event_time ASC"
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

        <div class="event-grid">
            <?php foreach ($events as $event): ?>
                <article class="event-card">
                    <div class="event-card-content">
                        <h3><?= htmlspecialchars($event["title"]) ?></h3>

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
                                Capacity: <?= (int) $event["capacity"] ?>
                            </span>

                            <a href="events/details.php?id=<?= (int) $event["id"] ?>" class="button button-small">
                                View Details
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<div id="notification-modal" class="notification-modal hidden">
    <div class="notification-overlay"></div>

    <div class="notification-box">
        <button id="close-notification" class="notification-close" aria-label="Close notification">
            &times;
        </button>

        <p class="detail-label">Upcoming Event</p>

        <h2>Your event is coming up soon!</h2>

        <p>
            Your RSVP for
            <strong>Computer Science Club Meeting</strong>
            is scheduled for December 5, 2026 at 5:00 PM.
        </p>

        <a href="rsvp/my-rsvps.php" class="button">
            View My RSVPs
        </a>
    </div>
</div>

<?php include "includes/footer.php"; ?>