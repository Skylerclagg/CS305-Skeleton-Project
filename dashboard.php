<?php
/**
 * dashboard.php
 * Protected page: only reachable with a valid login session.
 */

session_start();

// Session protection: anyone without a logged-in session goes back to login.
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// Escape the username before printing it to prevent XSS.
$username = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="card">
        <h2>Dashboard</h2>
        <p class="welcome">Welcome, <?php echo $username; ?>!</p>
        <p class="subtitle">You are logged in. Your session is active.</p>
        <a href="logout.php" class="button">Logout</a>
    </main>
</body>
</html>
