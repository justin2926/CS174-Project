<?php 

// Organizer dashboard that lists the organizer's events with RSVP counts 
// and seats left, with links to edit, delete, and view attendee list

require_once __DIR__ . '/../includes/db.php'; // getDatabaseConnection()
require_once __DIR__ . '/../includes/functions.php';        // e() for escaping output
require_once __DIR__ . '/../includes/event_functions.php';  // event helpers


// Only organizers can use page and returns organizer's id
$organizerId = requireOrganizer('../');

$pageTitle = 'Organizer Dashboard';
$basePath = '../';
$flash = takeFlash();      // success/error message from create/edit/delete
$events = [];
$attendees = [];
$attendeeEvent = null;
$loadError = '';

try {
    $pdo = getDatabaseConnection();
    $events = getOrganizerEvents($pdo, $organizerId);

    // If URL has ?attendees=ID then show who registered for that event
    // Only events in this organizer's list can be viewed
    $viewId = filter_var($_GET['attendees'] ?? '', FILTER_VALIDATE_INT);
    if ($viewId) {
        foreach ($events as $ev) {
            if ((int)$ev['id'] === $viewId) {
                $attendeeEvent = $ev;
                $attendees = getEventRsvps($pdo, $viewId);
                break;
            }
        }

    }

} catch (PDOException $exception) {
    // Log the real error and show message
    error_log($exception->getMessage());
    $loadError = 'We could not load your events right now. Please try again later.';
}


include __DIR__ . '/../includes/header.php';
?>

<style>
    .dash-table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
    .dash-table th, .dash-table td { padding: .6rem .75rem; text-align: left; border-bottom: 1px solid #ddd; }
    .dash-table-wrap { overflow-x: auto; }
    .dash-actions { display: flex; gap: .5rem; flex-wrap: wrap; align-items: center; }
    .dash-actions form { margin: 0; }
    .dash-full { color: #b00020; font-weight: 600; }
</style>

<section class="section">
    <div class="container">

    <h1>Organizer Dashboard</h1>

    <p><a class="button" href="../events/create.php">+ Create New Event</a></p>

    <?php // Success/error message from last action ?>
    <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
            <?= e($flash['message']) ?>
        </div>
    <?php endif; ?>

    <?php if ($loadError): ?>
        <div class="alert alert-error"><?= e($loadError) ?></div>
    <?php elseif (!$events): ?>
        <p>You haven't created any events yet.</p>


    <?php else: ?>
        <div class="dash-table-wrap">
            <table class="dash-table">
                <thead>

                    <tr>
                        <th>Event</th>
                        <th>Date &amp; time</th>
                        <th>Location</th>
                        <th>RSVPs</th>
                        <th>Seats left</th>
                        <th>Actions</th>
                    </tr>

                </thead>
                <tbody>
                    <?php foreach ($events as $ev): ?>
                        <?php $left = seatsRemaining($ev); ?>
                        <tr>
                            <td><?= e($ev['title']) ?></td>
                            <td><?= e($ev['event_date']) ?> <?= e(substr($ev['event_time'], 0, 5)) ?></td>
                            <td><?= e($ev['location']) ?></td>
                            <td><?= (int)$ev['rsvp_count'] ?> / <?= (int)$ev['capacity'] ?></td>
                            <td class="<?= $left === 0 ? 'dash-full' : '' ?>">
                                <?= $left === 0 ? 'FULL' : $left ?>
                            </td>

                            <td> 
                                <div class="dash-actions">
                                    <a class="button button-small button-outline" href="dashboard.php?attendees=<?= (int)$ev['id'] ?>">Attendees</a>
                                    <a class="button button-small button-outline" href="../events/edit.php?id=<?= (int)$ev['id'] ?>">Edit</a>
                                    <?php // Delete is a POST form with a CSRF token and with a confirm popup first ?>

                                    <form method="post" action="../events/delete.php"
                                    onsubmit="return confirm('Delete this event and all its RSVPs? This cannot be undone.');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                        <input type="hidden" name="id" value="<?= (int)$ev['id'] ?>">
                                        <button type="submit" class="button button-small">Delete</button>
                                    </form>  

                                </div>
                            </td>
                        </tr>
                    
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>


    <?php endif; ?>


    <?php // Attendee list for the event picked with ?attendees=ID ?>
    <?php if ($attendeeEvent): ?>
        <h2>Attendees for <?= e($attendeeEvent['title']) ?></h2>

        <?php if (!$attendees): ?>
            <p>No one has registered yet.</p>
        <?php else: ?>

            <div class="dash-table-wrap">
                <table class="dash-table">
                    <thead><tr><th>Name</th><th>Email</th><th>Registered</th></tr></thead>

                    <tbody>
                        <?php foreach ($attendees as $a): ?>
                            <tr>
                                <td><?= e($a['name']) ?></td>
                                <td><?= e($a['email']) ?></td>
                                <td><?= e($a['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>
        <?php endif; ?>
    <?php endif; ?>
    </div>
</section>


<?php include __DIR__ . '/../includes/footer.php'; ?>
                
                                        
