<?php
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'RSVP';
$basePath = '../';

$events = [
    1 => [
        'title' => 'Computer Science Club Meeting',
        'date' => 'December 5, 2026',
        'time' => '5:00 PM',
        'location' => 'Engineering Building, Room 101',
        'capacity' => 50,
        'registered' => 32
    ],
    2 => [
        'title' => 'Student Game Night',
        'date' => 'December 10, 2026',
        'time' => '7:00 PM',
        'location' => 'Student Union',
        'capacity' => 40,
        'registered' => 40
    ],
    3 => [
        'title' => 'Career Networking Workshop',
        'date' => 'December 15, 2026',
        'time' => '3:00 PM',
        'location' => 'Business Hall, Room 204',
        'capacity' => 75,
        'registered' => 48
    ]
];

$eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$event = $eventId && isset($events[$eventId])
    ? $events[$eventId]
    : null;

$eventIsFull = $event
    && $event['registered'] >= $event['capacity'];

include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <?php if (!$event): ?>

            <div class="detail-card">
                <h1>Event Not Found</h1>

                <p>
                    We could not find the event you are trying to register for.
                </p>

                <a href="../index.php" class="button">
                    Return Home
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
                    class="button"
                >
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
                    <button type="submit" class="button">
                        Confirm RSVP
                    </button>

                    <a
                        href="../events/details.php?id=<?= $eventId ?>"
                        class="button button-outline"
                    >
                        Cancel
                    </a>
                </form>

                <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                    <div class="alert alert-success">
                        Your RSVP has been confirmed for this demonstration.
                        Permanent RSVP storage will be added with the database.
                    </div>

                    <a href="my-rsvps.php" class="button">
                        View My RSVPs
                    </a>
                <?php endif; ?>
            </div>

        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>