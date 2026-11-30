<?php
$pageTitle = "Home";

$events = [
    [
        "id" => 1,
        "title" => "Computer Science Club Meeting",
        "description" => "Meet other students and discuss upcoming projects, classes, and opportunities.",
        "location" => "Engineering Building, Room 101",
        "date" => "December 5, 2026",
        "time" => "5:00 PM",
        "capacity" => 50,
        "registered" => 32
    ],
    [
        "id" => 2,
        "title" => "Student Game Night",
        "description" => "Join us for games, snacks, and an evening of fun with other students.",
        "location" => "Student Union",
        "date" => "December 10, 2026",
        "time" => "7:00 PM",
        "capacity" => 40,
        "registered" => 40
    ],
    [
        "id" => 3,
        "title" => "Career Networking Workshop",
        "description" => "Learn networking strategies and connect with professionals in your field.",
        "location" => "Business Hall, Room 204",
        "date" => "December 15, 2026",
        "time" => "3:00 PM",
        "capacity" => 75,
        "registered" => 48
    ]
];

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
                <?php
                    $remainingSeats = $event["capacity"] - $event["registered"];
                    $eventIsFull = $remainingSeats <= 0;
                ?>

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
                            <?php if ($eventIsFull): ?>
                                <span class="seats-full">Event Full</span>
                            <?php else: ?>
                                <span class="seats-available">
                                    <?= $remainingSeats ?> seats left
                                </span>
                            <?php endif; ?>

                            <a
                                href="events/details.php?id=<?= $event["id"] ?>"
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

<div id="notification-modal" class="notification-modal hidden">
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
            <strong>Computer Science Club Meeting</strong>
            is scheduled for December 5, 2026 at 5:00 PM.
        </p>

        <a href="rsvp/my-rsvps.php" class="button">
            View My RSVPs
        </a>
    </div>
</div>

<?php include "includes/footer.php"; ?>