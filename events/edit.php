<?php

// Page where organizer edits one of their own events

require_once __DIR__ . '/../includes/db.php'; // getDatabaseConnection()
require_once __DIR__ . '/../includes/functions.php';        // e() for escaping output
require_once __DIR__ . '/../includes/event_functions.php';  // event helpers


// Only organizers can use this page and it returns the organizer's id
$organizerId = requireOrganizer('../');

$pageTitle = 'Edit Event';
$basePath = '../';

// Event id comes from URL when page loads, or when form is submitted
$eventId = filter_var($_GET['id'] ?? $_POST['id'] ?? '', FILTER_VALIDATE_INT);
$errors = [];


// Load event from the database
try {
    $pdo = getDatabaseConnection();
    $existing = $eventId ? getEvent($pdo, $eventId) : null;
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    $existing = null;

}

// If event does not exist, or belongs to different organizer, go back to dashboard
if (!$existing || (int)$existing['organizer_id'] !== $organizerId) {
    setFlash('error', 'That event could not be found.');
    header('Location: ../organizer/dashboard.php');
    exit;
}


// Start with saved values so the form arrives pre-filled
$event = $existing;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Reject request if CSRF token is missing or wrong
    if (!verifyCsrf()) {
        $errors[] = 'Your session expired. Please try again.';
    }

    // Replace saved values with what the organizer typed
    foreach (['title', 'description', 'location', 'event_date', 'event_time', 'capacity'] as $field) {

        $event[$field] = trim((string)($_POST[$field] ?? ''));
    }

    // Check data on the server 
    if (!$errors) {
        $errors = validateEvent($event, false);
    }

    // If no errors then save. 
    // updateEvent() returns an error message or null if successful
    if (!$errors) {

        try {
            $error = updateEvent($pdo, $eventId, $organizerId, $event);
            if ($error === null) {
                setFlash('success', 'Event "' . $event['title'] . '" was updated.');
                header('Location: ../organizer/dashboard.php');
                exit;
            }

            $errors[] = $error;

        } catch (PDOException $exception) {

            error_log($exception->getMessage());
            $errors[] = 'We could not update the event right now. Please try again later.';
        }

    }

}

// Setting the shared form needs
$formAction = 'edit.php?id=' . $eventId;
$heading = 'Edit event';
$submitLabel = 'Save changes';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/event_form.php';
include __DIR__ . '/../includes/footer.php';

