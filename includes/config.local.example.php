<?php
// Template only
// Copy file to config.local.php and replace 
// YOUR_... placeholders with correct MYSQL details

// Database is here 
putenv('DB_HOST=localhost');

// MYSQL's standard port
putenv('DB_PORT=3306');

// Replace these three items (database, username, password)
// as given for project
putenv('DB_NAME=YOUR_DATABASE_NAME');
putenv('DB_USER=YOUR_USERNAME');
putenv('DB_PASSWORD=YOUR_PASSWORD');


