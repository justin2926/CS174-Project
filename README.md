# CS 174 Student Events Website

An RSVP system for students events created using PHP and MySQL. 

**Students**: browse events, see events on a calendar, create personal accounts and log in to them, reserve a spot, cancel reservations, and receive pop up reminders for upcoming registered events. 

**Organizers**: create, edit, delete, and monitor events such as its attendance.

## Features

### Students

- Create account
- Log in and log out
- Browse upcoming events
- View upcoming events in a calendar
- View event details and availablility
- RSVP to an event
- Cancel an RSVP
- Receive reminders for an event

**Sample credentials**:
```
Email: testy123@gmail.com
Password: testy1234
```

### Organizers

- Log in with an organizer account
- Create events with a title, description, location, date, time, and capacity
- Edit and delete events
- View total event attendees.

**Sample credentials**:
```
Email: organizer@example.com
Password: Organizer88
```


## Technologies

- PHP
- MySQL
- HTML and CSS
- JavaScript

## Dependencies

- PHP 8.0 or newer
- PHP PDO and `pdo_mysql` extensions
- MySQL
- A modern browser with JavaScript enabled

## Project structure

```text
.
├── assets/
│   ├── css/style.css
│   └── js/main.js
├── auth/
│   ├── login.php
│   ├── logout.php
│   └── register.php
├── database/
│   └── schema.sql
├── events/
│   ├── create.php
│   ├── delete.php
│   ├── details.php
│   └── edit.php
├── includes/
│   ├── auth.php
│   ├── config.php
│   ├── db.php
│   ├── event_form.php
│   ├── event_functions.php
│   ├── functions.php
│   ├── header.php
│   └── footer.php
├── organizer/dashboard.php
├── rsvp/
│   ├── cancel.php
│   ├── my-rsvps.php
│   └── register.php
├── calendar.php
└── index.php
```

## Database

The database contains three main tables:

- `users` — student and organizer accounts
- `events` — event information and capacity
- `rsvps` — one RSVP per student/event pair

The database schema is stored in [`database/schema.sql`](database/schema.sql).

## Configuration

Database credentials are stored in a local file:

```text
includes/config.local.php
```

An example of the aforementioned file:

```php
<?php

putenv('DB_HOST=localhost');
putenv('DB_PORT=3306');
putenv('DB_NAME=YOUR_TEAM_DATABASE');
putenv('DB_USER=YOUR_DATABASE_USERNAME');
putenv('DB_PASSWORD=YOUR_DATABASE_PASSWORD');
```

Placeholder values should be replaced with database credentials.

## Running locally

From the project root:

```bash
php -S localhost:8000
```

Open:

```text
http://localhost:8000/index.php
```

## Routes and workflows

### Public routes

| Route | Purpose |
|---|---|
| `index.php` | Homepage and displays upcoming events and available seats |
| `calendar.php` | Displays events by month |
| `events/details.php?id=EVENT_ID` | Displays event details and RSVP actions |
| `auth/register.php` | Creates a student account |
| `auth/login.php` | Authenticates a student or organizer |
| `auth/logout.php` | Ends the current session |

### Student routes

| Route | Purpose |
|---|---|
| `rsvp/register.php?event_id=EVENT_ID` | Registers the logged-in student for an event |
| `rsvp/cancel.php?event_id=EVENT_ID` | Cancels an RSVP |
| `rsvp/my-rsvps.php` | Lists the student's RSVPs |

### Organizer routes

| Route | Purpose |
|---|---|
| `organizer/dashboard.php` | Display organizer events and registration totals |
| `events/create.php` | Create events |
| `events/edit.php?id=EVENT_ID` | Edit events |
| `events/delete.php?id=EVENT_ID` | Delete events |

### Main workflow

1. A student creates an account or logs in.
2. The student browses the homepage or calendar.
3. The student opens an event and submits an RSVP.
4. The application checks authentication, capacity, and duplicate registrations.
5. The student views or cancels the RSVP from **My RSVPs**.
6. An organizer logs in to create and manage events.

## Deployment

Project files need to be uploaded to the server's root directory via an FTP software such as FileZilla. Upload `includes/config.local.php` separately through FTP directly to the server and should not be pushed to GitHub as it contains the database credentials.

If a page does not update or appear empty after deploying and testing features such as viewing the calendar for newly created events, use a temporary query string such as `?refresh=2000`. This issue is most likely due to the server caching content

## Testing instructions

### Page testing

From the project root, start the server and open `http://localhost:8000`:

1. Confirm upcoming events appear on the homepage.
2. Navigate between calendar months.
3. Create a student account with a valid email and an eight-character password.
4. Log in and confirm the navigation shows **My RSVPs** and **Log Out**.
5. RSVP to an event and confirm it appears on **My RSVPs**.
6. Confirm the available-seat count decreases after the RSVP.
7. Cancel the RSVP and confirm the RSVP is removed and the seat becomes available.
8. Log in as an organizer and test event creation, editing, deletion, and registration counts.
9. Log out and confirm protected actions require authentication.

## Security decisions

- Passwords are stored using `password_hash()` and checked with `password_verify()`.
- PDO prepared statements are used for database queries.
- Database credentials are kept outside tracked source files.
- PHP sessions store the authenticated user's ID, name, and role.
- Organizer and student actions are checked by role.
- RSVP forms use CSRF tokens.
- RSVP creation checks capacity and duplicate registrations inside a database transaction.
- User-provided output is escaped with HTML escaping before rendering.

## Known limitations

- Organizer accounts are created by changing a student’s role in the database. There is no separate organizer sign-up page. 
- The homepage reminder is an on-page popup for the logged-in students. There are no emails, or push notifications.
- There is no password reset or email confirmation.
- There is no limit on login attempts.
- The login and registration forms don’t use CSRF tokens. 


