<?php
// SECURE: Configure error handling before session start
ini_set('display_errors', 0);                    // Hide errors from users
ini_set('log_errors', 1);                        // Enable error logging
ini_set('error_log', '/var/log/charity/php_errors.log');  // Log file path

// SECURE: Configure session security BEFORE session_start()
ini_set('session.cookie_httponly', 1);     // Prevent JavaScript access to cookies
ini_set('session.cookie_secure', 1);       // HTTPS only transmission
ini_set('session.cookie_samesite', 'Strict'); // CSRF protection
ini_set('session.use_strict_mode', 1);     // Reject uninitialized session IDs
ini_set('session.gc_maxlifetime', 1800);   // 30-minute session timeout

session_start();

// SECURE: Load credentials from environment variables
// Set these in your server environment or use a .env file
$hostname = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER') ?: 'root';  // Fallback for development only
$password = getenv('DB_PASS') ?: '';      // Fallback for development only
$db = getenv('DB_NAME') ?: 'Charity';     // Fallback for development only

// For production, ensure environment variables are set and remove fallback values
if (!$username || !$password || !$db) {
    error_log("Warning: Using default database credentials. Set environment variables for production!");
}

$link = mysqli_connect("$hostname", "$username", "$password", "$db");

date_default_timezone_set('Asia/Kolkata');

if (mysqli_connect_errno()) {
    // SECURE: Log detailed error, show generic message to user
    error_log("Database connection failed: " . mysqli_connect_error());
    die("Unable to connect to database. Please contact support.");
}
?>
