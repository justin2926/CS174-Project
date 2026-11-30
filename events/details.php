<?php
$pageTitle = "Event Details";
$basePath = "../";

$events = [
    1 => [
        "title" => "Computer Science Club Meeting",
        "description" => "Meet other students and discuss upcoming projects, classes, and opportunities. This meeting is open to all students interested in computer science.",
        "location" => "Engineering Building, Room 101",
        "date" => "December 5, 2026",
        "time" => "5:00 PM",
        "capacity" => 50,
        "registered" => 32
    ],
    2 => [
        "title" => "Student Game Night",
        "description" => "Join us for games, snacks, and an evening of fun with other students. A variety of board games and multiplayer games will be available.",
        "location" => "Student Union",
        "date" => "December 10, 2026",
        "time" => "7:00 PM",
        "capacity" => 40,
        "registered" => 40
    ],
    3 => [
        "title" => "Career Networking Workshop",
        "description" => "Learn networking strategies and connect with professionals in your field. Bring your resume and prepare questions for industry professionals.",
        "location" => "Business Hall, Room 204",
        "date" => "December 15, 2026",
        "time" => "3:00 PM",
        "capacity" => 75,
        "registered" => 48
    ]
];

$eventId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$eventId || !isset($events[$eventId])) {
    http_response_code(404);
    $event = null;
} else {
    $event = $events[$eventId];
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

            <?php
                $remainingSeats = $event["capacity"] - $event["registered"];
                $eventIsFull = $remainingSeats <= 0;
            ?>

            <a href="../index.php" class="back-link">
                ← Back to Events
            </a>

            <div class="detail-card">
                <div class="detail-header">
                    <div>
                        <p class="detail-label">Student Event</p>
                        <h1><?= htmlspecialchars($event["title"]) ?></h1>
                    </div>

                    <?php if ($eventIsFull): ?>
                        <span class="status-badge status-full">Event Full</span>
                    <?php else: ?>
                        <span class="status-badge status-available">
                            <?= $remainingSeats ?> Seats Left
                        </span>
                    <?php endif; ?>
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
                            <strong><?= htmlspecialchars($event["date"]) ?></strong>
                        </div>

                        <div class="information-row">
                            <span>Time</span>
                            <strong><?= htmlspecialchars($event["time"]) ?></strong>
                        </div>

                        <div class="information-row">
                            <span>Location</span>
                            <strong><?= htmlspecialchars($event["location"]) ?></strong>
                        </div>

                        <div class="information-row">
                            <span>Attendance</span>
                            <strong>
                                <?= $event["registered"] ?> /
                                <?= $event["capacity"] ?> registered
                            </strong>
                        </div>

                        <?php if ($eventIsFull): ?>
                            <button class="button full-button" disabled>
                                Event Full
                            </button>
                        <?php else: ?>
                            <a
                                href="../rsvp/register.php?id=<?= $eventId ?>"
                                class="button rsvp-button"
                            >
                                RSVP for This Event
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        <?php endif; ?>
    </div>
</section>

<?php include "../includes/footer.php"; ?>