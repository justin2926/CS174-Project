<?php
$pageTitle = "My Events";
$basePath = "../";

// Temporary until the RSVP database is connected.
$registeredEvents = [];

include __DIR__ . "/../includes/header.php";
?>

<section class="section">
    <div class="container">

        <div class="section-heading">
            <h1>My Events</h1>
            <p>View and manage your registered events.</p>
        </div>

        <?php if (empty($registeredEvents)): ?>

            <div class="my-events-empty">
                <h2>No Events Registered Yet</h2>

                <p>
                    You haven't registered for any events yet.
                    Explore upcoming campus events and reserve your spot!
                </p>

                <a href="../index.php" class="button">
                    Explore Events
                </a>

                <a href="../calendar.php" class="button button-blue">
                    View Calendar
                </a>
            </div>

        <?php else: ?>

            <div class="event-grid">
                <?php foreach ($registeredEvents as $event): ?>
                    <article class="event-card">
                        <div class="event-card-content">
                            <span class="registration-status">
                                Registered
                            </span>
                            <h3>
                                <?= htmlspecialchars($event["title"]) ?>
                            </h3>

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


                            <div class="my-event-actions">
                                <span class="attendance-badge">
                                    <?= (int) $event["registered"] ?> /
                                    <?= (int) $event["capacity"] ?> going
                                </span>

                                <a href="../events/details.php?id=<?= (int) $event["id"] ?>" class="button button-small">
                                    View Details
                                </a>
                            </div>


                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>

    </div>
</section>

<?php include __DIR__ . "/../includes/footer.php"; ?>
