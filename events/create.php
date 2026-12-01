<?php

// Page where organizer creates a new event

require_once __DIR__ . '/../includes/db.php'; // getDatabaseConnection()
require_once __DIR__ . '/../includes/functions.php';        // e() for escaping output
require_once __DIR__ . '/../includes/event_functions.php';  // event helpers


// Only organizers can use page
// Returns organizer's id
$organizerId = requireOrganizer('../');

$pageTitle = 'Create Event';
$basePath = '../';



// Empty values for blank form
$event = ['title' => '', 'description' => '', 'location' => '', 'event_date' => '', 'event_time' => '', 'capacity' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Reject request if CSRF token is missing or wrong
    if (!verifyCsrf()) {

        $errors[] = 'Your session expired. Please try again.';
    }

    // Copy what organizer typed so form can be refilled if there are errors
    foreach ($event as $field => $default) {
        $event[$field] = trim((string)($_POST[$field] ?? ''));
    }


    // Check the data on server 
    if (!$errors) {
        $errors = validateEvent($event, true);
    }

    // No errors, then save event, go to the dashboard with success message
    if (!$errors) {
        try {
            $pdo = getDatabaseConnection();
            createEvent($pdo, $organizerId, $event);
            setFlash('success', 'Event "' . $event['title'] . '" was created.');
            header('Location: ../organizer/dashboard.php');
            exit;

        } catch (PDOException $exception) {

            // Log real error and show only message to the user.
            error_log($exception->getMessage());
            $errors[] = 'We could not save the event right now. Please try again later.';
        }


    }
}

// Settings the shared form needs
$formAction = 'create.php';
$heading = 'Create an event';
$submitLabel = 'Publish Event';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/event_form.php';
include __DIR__ . '/../includes/footer.php';

