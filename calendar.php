<?php
$pageTitle = "Event Calendar";
$basePath = "";

$events = [
    [
        "id" => 1,
        "title" => "Computer Science Club Meeting",
        "date" => "2026-12-05",
        "time" => "5:00 PM"
    ],
    [
        "id" => 2,
        "title" => "Student Game Night",
        "date" => "2026-12-10",
        "time" => "7:00 PM"
    ],
    [
        "id" => 3,
        "title" => "Career Networking Workshop",
        "date" => "2026-12-15",
        "time" => "3:00 PM"
    ]
];

$requestedMonth = $_GET["month"] ?? "2026-12";

if (
    !is_string($requestedMonth) ||
    !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $requestedMonth)
) {
    $requestedMonth = "2026-12";
}

$month = DateTimeImmutable::createFromFormat(
    "!Y-m-d",
    $requestedMonth . "-01"
);

if ($month === false || $month->format("Y-m") !== $requestedMonth) {
    $month = new DateTimeImmutable("2026-12-01");
}

$previousMonth = $month->modify("-1 month")->format("Y-m");
$nextMonth = $month->modify("+1 month")->format("Y-m");

$daysInMonth = (int) $month->format("t");
$firstWeekday = (int) $month->format("w");
$eventsByDate = [];

foreach ($events as $event) {
    $eventsByDate[$event["date"]][] = $event;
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
                            <a class="calendar-event" href="events/details.php?id=<?= (int) $event["id"] ?>">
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