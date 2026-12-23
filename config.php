<?php
// Database settings. Keep this file out of GitHub (it is listed in .gitignore).
// Replace the three YOUR_... values, or copy your working config.php over this file.
if (PHP_SAPI === 'cli-server') {
    // php -S on your computer: through the SSH tunnel
    $host = '127.0.0.1;port=3307';
} else {
    // on the server
    $host = 'localhost';
}

$db      = 'YOUR_DATABASE';   // your username
$user    = 'YOUR_USERNAME';   // your username
$pass    = 'YOUR_PASSWORD';   // from your login email
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
