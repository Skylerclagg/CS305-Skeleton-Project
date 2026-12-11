<?php
/**
 * config.php
 * Database connection settings, shared by every page that talks to MySQL.
 * These are the XAMPP defaults (user "root", empty password).
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'user_auth');

/**
 * Opens a MySQLi connection to the user_auth database.
 * Stops the script with a generic message if the connection fails,
 * so database details are never shown to the user.
 */
function db_connect(): mysqli
{
    mysqli_report(MYSQLI_REPORT_OFF); // handle errors ourselves below
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if (!$conn) {
        error_log('Database connection failed: ' . mysqli_connect_error());
        die('Could not connect to the database. Make sure MySQL is running in XAMPP.');
    }

    mysqli_set_charset($conn, 'utf8mb4');
    return $conn;
}
