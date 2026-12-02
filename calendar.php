<?php
$pageTitle = "Event Calendar";
$basePath = "";

require_once __DIR__ . "/includes/db.php";

$currentMonth = new DateTimeImmutable('first day of this month');

$requestedMonth = $_GET['month'] ?? $currentMonth->format('Y-m');

if (
    !is_string($requestedMonth) ||
    !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $requestedMonth)
) {
    $requestedMonth = $currentMonth->format('Y-m');
}

$month = DateTimeImmutable::createFromFormat(
    '!Y-m-d',
    $requestedMonth . '-01'
);

if ($month === false || $month->format('Y-m') !== $requestedMonth) {
    $month = $currentMonth;
}

$previousMonth = $month->modify("-1 month")->format("Y-m");
$nextMonth = $month->modify("+1 month")->format("Y-m");

$daysInMonth = (int) $month->format("t");
$firstWeekday = (int) $month->format("w");

// Retrieve events for the selected month from MySQL.
$startDate = $month->format("Y-m-d");
$endDate = $month->modify("+1 month")->format("Y-m-d");

$pdo = getDatabaseConnection();

$stmt = $pdo->prepare(
    "SELECT id, title, event_date, event_time
     FROM events
     WHERE event_date >= :start_date
       AND event_date < :end_date
     ORDER BY event_date ASC, event_time ASC"
);

$stmt->execute([
    "start_date" => $startDate,
    "end_date" => $endDate
]);

$events = $stmt->fetchAll();

// Group events by date for calendar display.
$eventsByDate = [];

foreach ($events as $event) {
    $date = $event["event_date"];

    $event["time"] = date(
        "g:i A",
        strtotime($event["event_time"])
    );

    $eventsByDate[$date][] = $event;
}

include __DIR__ . "/includes/header.php";
?>

<section class="section">
    <div class="container">

        <div class="section-heading">
            <h1>Event Calendar</h1>
            <p>Browse upcoming student events by date.</p>
        </div>

        <div class="calendar-container">

            <div class="calendar-header">
                <a class="button button-small" href="?month=<?= $previousMonth ?>">
                    &larr; Previous
                </a>

                <h2><?= htmlspecialchars($month->format("F Y")) ?></h2>

                <a class="button button-small" href="?month=<?= $nextMonth ?>">
                    Next &rarr;
                </a>
            </div>

            <div class="calendar-grid">

                <?php
                $weekdays = [
                    "Sun",
                    "Mon",
                    "Tue",
                    "Wed",
                    "Thu",
                    "Fri",
                    "Sat"
                ];
                ?>

                <?php foreach ($weekdays as $weekday): ?>
                    <div class="calendar-weekday">
                        <?= $weekday ?>
                    </div>
                <?php endforeach; ?>

                <?php for ($i = 0; $i < $firstWeekday; $i++): ?>
                    <div class="calendar-day calendar-empty"></div>
                <?php endfor; ?>

                <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>
                    <?php
                    $date = $month->format("Y-m-") .
                        str_pad($day, 2, "0", STR_PAD_LEFT);

                    $dayEvents = $eventsByDate[$date] ?? [];
                    ?>

                    <div class="calendar-day">
                        <span class="calendar-date">
                            <?= $day ?>
                        </span>

                        <?php foreach ($dayEvents as $event): ?>
                            <a
                                class="calendar-event"
                                href="events/details.php?id=<?= (int) $event["id"] ?>"
                            >
                                <strong>
                                    <?= htmlspecialchars($event["title"]) ?>
                                </strong>
                                <small>
                                    <?= htmlspecialchars($event["time"]) ?>
                                </small>
                            </a>
                        <?php endforeach; ?>
                    </div>

                <?php endfor; ?>

                <?php
                $totalCells = $firstWeekday + $daysInMonth;
                $trailingEmptyCells = (7 - ($totalCells % 7)) % 7;
                ?>

                <?php for ($i = 0; $i < $trailingEmptyCells; $i++): ?>
                    <div class="calendar-day calendar-empty"></div>
                <?php endfor; ?>

            </div>

        </div>
    </div>
</section>

<?php include __DIR__ . "/includes/footer.php"; ?>