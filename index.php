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
        <p class="hero-label">THE SPIDER WEBS</p>

        <h1>Your campus.<br>Your events.</h1>

        <p class="hero-description">
            Discover what is happening, find your people,
            and reserve your spot.
        </p>

        <div class="hero-buttons">
            <a href="#upcoming-events" class="button">
                Explore Events
            </a>

            <a href="calendar.php" class="button button-blue">
                View Calendar
            </a>
        </div>
    </div>
</section>


<section class="section" id="upcoming-events">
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
                                <span class="attendance-badge full">
                                    <?= $event["registered"] ?> / <?= $event["capacity"] ?> · Full
                                </span>
                            <?php else: ?>
                                <span class="attendance-badge">
                                    <?= $event["registered"] ?> / <?= $event["capacity"] ?> going
                                </span>
                            <?php endif; ?>

                            <a href="events/details.php?id=<?= $event["id"] ?>" class="button button-small">
                                View Details
                            </a>
                        </div>

                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include "includes/footer.php"; ?>