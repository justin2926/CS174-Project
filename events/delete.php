<?php

// Deletes an event
// Page doesn't show anything, just accepts form submitted by dashboard's Delete button
// Then will send the organizer back to dashboard

require_once __DIR__ . '/../includes/db.php'; // getDatabaseConnection()
require_once __DIR__ . '/../includes/functions.php';        // e() for escaping output
require_once __DIR__ . '/../includes/event_functions.php';  // event helpers

// Only organizers can use this page and it returns organizer's id
$organizerId = requireOrganizer('../');

// Deleting must be a POST with valid CSRF token
// Opening URL directly in browser will do nothing
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
    setFlash('error', 'Invalid request. The event was not deleted.');
    header('Location: ../organizer/dashboard.php');

    exit;
}

$eventId = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);


try {
    $pdo = getDatabaseConnection();
    // deleteEvent() only deletes the event if organizer owns it
    if ($eventId && deleteEvent($pdo, $eventId, $organizerId)) {
        setFlash('success', 'The event and its RSVPs were deleted.');
    } else {
        setFlash('error', 'That event could not be found.');
    }

} catch (PDOException $exception) {

    error_log($exception->getMessage());
    setFlash('error', 'We could not delete the event right now. Please try again later.');

}

header('Location: ../organizer/dashboard.php');
exit;


