<?php
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Cancel RSVP';
$basePath = '../';

$events = [
    1 => [
        'title' => 'Computer Science Club Meeting',
        'date' => 'December 5, 2026',
        'time' => '5:00 PM',
        'location' => 'Engineering Building, Room 101'
    ],
    3 => [
        'title' => 'Career Networking Workshop',
        'date' => 'December 15, 2026',
        'time' => '3:00 PM',
        'location' => 'Business Hall, Room 204'
    ]
];

$eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$event = $eventId && isset($events[$eventId])
    ? $events[$eventId]
    : null;

$cancelled = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $event) {
    $cancelled = true;
}

include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="detail-card">
            <?php if (!$event): ?>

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