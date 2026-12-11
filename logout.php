<?php
/**
 * logout.php
 * Ends the user's session and sends them back to the login page.
 */

session_start();

// Clear all session data.
$_SESSION = [];

// Delete the session cookie in the browser as well.
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}

// Destroy the session on the server.
session_destroy();

header('Location: login.php');
exit();
