<?php

// Event form 
// Page that includes this file needs to set these variables first:
// $event, $errors, $formAction, $heading, $submitLabel

?>

<section class="section auth-section">
    <div class="auth-card">
        <p class="detail-label">Event Organizer</p>
        <h1><?= e($heading) ?></h1>

        <?php // Show validation errors, one per line ?>
        <?php if ($errors): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>

                    </ul>

            </div>
        <?php endif; ?>

        <form method="post" action="<?= e($formAction) ?>" class="auth-form">
            <?php // CSRF token which proves form was submitted from own site ?>
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

            <label for="title">Event title</label>
            <input type="text" id="title" name="title" maxlength="150"
                   value="<?= e($event['title']) ?>" required>

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5" maxlength="2000"><?= e($event['description']) ?></textarea>

            <label for="location">Location</label>
            <input type="text" id="location" name="location" maxlength="255"
                   value="<?= e($event['location']) ?>" required>

            <label for="event_date">Date</label>
            <input type="date" id="event_date" name="event_date"
                   value="<?= e($event['event_date']) ?>" required>

            <?php // Database stores HH:MM:SS, but time input wants HH:MM, so cut the seconds ?>
            <label for="event_time">Time</label>
            <input type="time" id="event_time" name="event_time"
                   value="<?= e(substr((string)$event['event_time'], 0, 5)) ?>" required>

            <label for="capacity">Maximum capacity (seats)</label>
            <input type="number" id="capacity" name="capacity" min="1" max="10000"
                   value="<?= e($event['capacity']) ?>" required>

            <button type="submit" class="button auth-submit"><?= e($submitLabel) ?></button>
        
        </form>

        <p class="auth-footer-text">
            <a href="../organizer/dashboard.php">Back to dashboard</a>
        </p>

    </div>


</section>

