<?php

// Event management helpers


// Starts session only if it isn't already running
if (!function_exists('ensureSession')) {
    function ensureSession() : void {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

    }
}
    

// CSRF token (random value stored in session and placed in each form)
if (!function_exists('csrfToken')) {
    function csrfToken(): string {
        ensureSession();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        }

        return $_SESSION['csrf_token'];
    }

}

// Checks token sent with form matches one in session
if (!function_exists('verifyCsrf')) {
    function verifyCsrf(): bool {
        ensureSession();
        $sent = $_POST['csrf_token'] ?? '';
        return is_string($sent)
            && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $sent);
    }
}


// Success/Error message (flash message) shown after a redirect 
if (!function_exists('setFlash')) {
    function setFlash(string $type, string $message): void {
        ensureSession();
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }
}

// Reads success/error message and removes it so only shows once
if (!function_exists('takeFlash')) {
    function takeFlash(): ?array {
        ensureSession();
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }

}

// Authorization

// Only logged-in organizers can continue
// Send to login page if necessary and return organizer's id
function requireOrganizer(string $basePath): int {
    ensureSession();
    if (empty($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'organizer') {
        header('Location: ' . $basePath . 'auth/login.php');
        exit;
    }

    return (int)$_SESSION['user_id'];
}


// Validation

// Returns list of error messages 
function validateEvent(array $d, bool $isNew = true): array {
    $errors = [];

    $title = trim((string)($d['title'] ?? ''));
    if ($title === '' || mb_strlen($title) > 150) {

        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }

    if (mb_strlen(trim((string)($d['description'] ?? ''))) > 2000) {
        $errors[] = 'Description must be 2000 characters or fewer.';
    }


    $location = trim((string)($d['location'] ?? ''));
    if ($location === '' || mb_strlen($location) > 255) {

        $errors[] = 'Location is required and must be 255 characters or fewer.';

    }

    // Date must be calendar date in YYYY-MM-DD format
    $dateStr = (string)($d['event_date'] ?? '');
    $date = DateTime::createFromFormat('Y-m-d', $dateStr);
    if (!$date || $date->format('Y-m-d') !== $dateStr) {
        $errors[] = 'Please enter a valid date.';

    } elseif ($isNew && $dateStr < date('Y-m-d')) {

        $errors[] = 'The event date cannot be in the past.';
    }

    // Time must be real time in HH:MM format
    $timeStr = (string)($d['event_time'] ?? '');
    $time = DateTime::createFromFormat('H:i', $timeStr);
    if (!$time || $time->format('H:i') !== $timeStr) {
        $errors[] = 'Please enter a valid time.';

    }

    // Capacity must be whole number 
    $capacity = filter_var($d['capacity'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 10000]]);
    if ($capacity === false) {
        $errors[] = 'Capacity must be a whole number between 1 and 10,000.';
    }

    return $errors;

}


// Create/Read/Update/Delete events

// Inserts new event owned by given organizer
// Returns new event's id
function createEvent(PDO $pdo, int $organizerId, array $d): int {
    $stmt = $pdo->prepare(
        'INSERT INTO events (organizer_id, title, description, location, event_date, event_time, capacity)
        VALUES (?, ?, ?, ?, ?, ?, ?)'
    );

    $stmt->execute([
        $organizerId,
        trim($d['title']),
        trim($d['description'] ?? ''),
        trim($d['location']),
        $d['event_date'],
        $d['event_time'],
        (int)$d['capacity'],
    ]);


    return (int)$pdo->lastInsertId();
}


// Gets one event plus amount of students that RSVPed
// Return null if not found
function getEvent(PDO $pdo, int $eventId): ?array {
    $stmt = $pdo->prepare(
        'SELECT e.*, (SELECT COUNT(*) FROM rsvps r WHERE r.event_id = e.id) AS rsvp_count
         FROM events e WHERE e.id = ?'

    );

    $stmt->execute([$eventId]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

}

// Gets all events create by one organizer
// with RSVP counts and soonest is first
function getOrganizerEvents(PDO $pdo, int $organizerId): array {
    $stmt = $pdo->prepare(

        'SELECT e.*, COUNT(r.id) AS rsvp_count
         FROM events e LEFT JOIN rsvps r ON r.event_id = e.id
         WHERE e.organizer_id = ?
         GROUP BY e.id
         ORDER BY e.event_date, e.event_time'

    );

    $stmt->execute([$organizerId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Updates event and returns error message or null if successful
// Event row is locked so capacity can't be changed lower than
// the amount of students registered at same time
function updateEvent(PDO $pdo, int $eventId, int $organizerId, array $d): ?string {
    $pdo->beginTransaction();

    try {
        // Only organizer who owns event can edit
        $stmt = $pdo->prepare('SELECT id FROM events WHERE id = ? AND organizer_id = ? FOR UPDATE');
        $stmt->execute([$eventId, $organizerId]);
        if (!$stmt->fetch()) {
            $pdo->rollBack();
            return 'Event not found.';
    }

    //Count current RSVPs
    $count = $pdo->prepare('SELECT COUNT(*) FROM rsvps WHERE event_id = ?');
    $count->execute([$eventId]);
    $rsvps = (int)$count->fetchColumn();


    // Refuse capacity smaller than amount of people already registered
    if ((int)$d['capacity'] < $rsvps) {
        $pdo->rollBack();
        return "Capacity cannot be lower than the $rsvps students already registered.";
    }

    $update = $pdo->prepare(
        'UPDATE events SET title = ?, description = ?, location = ?, event_date = ?, event_time = ?, capacity = ?
        WHERE id = ? AND organizer_id = ?'
    );

    $update->execute([
        trim($d['title']),
        trim($d['description'] ?? ''),
        trim($d['location']),
        $d['event_date'],
        $d['event_time'],
        (int)$d['capacity'],
        $eventId,
        $organizerId,

    ]);
    $pdo->commit();
    return null;

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }

}

// Deletes event ownd by organizer and returns true if row was deleted
// RSVPs automatically removed 
function deleteEvent(PDO $pdo, int $eventId, int $organizerId): bool {
    $stmt = $pdo->prepare('DELETE FROM events WHERE id = ? AND organizer_id = ?');
    $stmt->execute([$eventId, $organizerId]);
    return $stmt->rowCount() > 0;
}


// Viewing RSVPs and seat management

// Lists students registered for event (name, email, when registered)
function getEventRsvps(PDO $pdo, int $eventId): array {
    $stmt = $pdo->prepare(
        'SELECT u.name, u.email, r.created_at
         FROM rsvps r JOIN users u ON u.id = r.user_id
         WHERE r.event_id = ? ORDER BY r.created_at'

    );

    $stmt->execute([$eventId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Seats left for event array that includes capacity and rsvp count
function seatsRemaining(array $event): int {
    return max(0, (int)$event['capacity'] - (int)($event['rsvp_count'] ?? 0));
}


// Register student for event only if seat is free
// Returns error message or null if successful
// Event row is locked so two student both can't take last seat
function registerForEvent(PDO $pdo, int $eventId, int $userId): ?string {
    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare('SELECT capacity FROM events WHERE id = ? FOR UPDATE');
        $stmt->execute([$eventId]);
        $capacity = $stmt->fetchColumn();
        if ($capacity === false) {
            $pdo->rollBack();
            return 'That event does not exist.';

        }

    $count = $pdo->prepare('SELECT COUNT(*) FROM rsvps WHERE event_id = ?');
        $count->execute([$eventId]);

        if ((int)$count->fetchColumn() >= (int)$capacity) {
            $pdo->rollBack();
            return 'Sorry, this event is full.';
        }

        $insert = $pdo->prepare('INSERT INTO rsvps (event_id, user_id) VALUES (?, ?)');
        $insert->execute([$eventId, $userId]);
        $pdo->commit();

        return null;

    } catch(PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        // 23000 is duplicate key meaning student already has an RSVP for event
        if ($e->getCode() === '23000') {
            return 'You are already registered for this event.';
        }

        throw $e;
    }


}