<?php
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'My RSVPs';
$basePath = '../';

$rsvps = [
    1 => [
        'title' => 'Computer Science Club Meeting',
        'description' => 'Meet other students and discuss upcoming projects.',
        'date' => 'December 5, 2026',
        'time' => '5:00 PM',
        'location' => 'Engineering Building, Room 101'
    ],
    3 => [
        'title' => 'Career Networking Workshop',
        'description' => 'Connect with professionals and learn networking strategies.',
        'date' => 'December 15, 2026',
        'time' => '3:00 PM',
        'location' => 'Business Hall, Room 204'
    ]
];

include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-heading">
            <p class="detail-label">Student Account</p>
            <h1>My RSVPs</h1>
            <p>View and manage the events you registered for.</p>
        </div>

        <?php if (!$rsvps): ?>

            <div class="detail-card">
                <h2>You have no RSVPs yet.</h2>
                <p>Browse upcoming events and reserve your seat.</p>

                <a href="../index.php" class="button">
                    Browse Events
                </a>
            </div>

        <?php else: ?>

            <div class="event-grid">
                <?php foreach ($rsvps as $eventId => $event): ?>
                    <article class="event-card">
                        <div class="event-card-content">
                            <h3><?= e($event['title']) ?></h3>

                            <p class="event-description">
                                <?= e($event['description']) ?>
                            </p>

                            <div class="event-info">
                                <p>
                                    <strong>Date:</strong>
                                    <?= e($event['date']) ?>
                                </p>

                                <p>
                                    <strong>Time:</strong>
                                    <?= e($event['time']) ?>
                                </p>

                                <p>
                                    <strong>Location:</strong>
                                    <?= e($event['location']) ?>
                                </p>
                            </div>

                            <div class="event-footer">
                                <a
                                    href="../events/details.php?id=<?= $eventId ?>"
                                    class="button button-small"
                                >
                                    View Event
                                </a>

                                <a
                                    href="cancel.php?id=<?= $eventId ?>"
                                    class="cancel-link"
                                >
                                    Cancel RSVP
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
