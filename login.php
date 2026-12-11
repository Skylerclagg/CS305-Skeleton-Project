<?php
/**
 * login.php
 * Shows the login form and checks submitted credentials against the
 * users table. The form posts back to this same file.
 */

session_start();
require_once 'config.php';

// If the user is already logged in, skip the form and go to the dashboard.
if (isset($_SESSION['username'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$username = '';

// Only run the authentication logic when the form was submitted.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Read the submitted values.
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter both a username and a password.';
    } else {
        // 2. Connect to the database.
        $conn = db_connect();

        // 3. Prepared statement: the username is sent separately from the
        //    SQL, so it cannot be used for SQL injection.
        $stmt = mysqli_prepare($conn, 'SELECT username, password_hash FROM users WHERE username = ?');
        mysqli_stmt_bind_param($stmt, 's', $username);

        // 4. Run the query and fetch the matching row (if any).
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        // 5 & 6. The user must exist AND the password must match the stored hash.
        if ($user && password_verify($password, $user['password_hash'])) {
            // 7. Success: issue a fresh session ID (prevents session fixation),
            //    remember the user, and go to the dashboard.
            session_regenerate_id(true);
            $_SESSION['username'] = $user['username'];
            header('Location: dashboard.php');
            exit();
        }

        // 8. Same message for "no such user" and "wrong password", so the page
        //    doesn't reveal which usernames exist.
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="card">
        <h2>Login</h2>
        <p class="subtitle">Sign in to continue to your dashboard</p>

        <?php if (!empty($error)): ?>
            <p class="error" role="alert"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <!-- action="" submits the form back to login.php -->
        <form method="POST" action="" id="loginForm">
            <label for="username">Username</label>
            <input type="text" id="username" name="username"
                   value="<?php echo htmlspecialchars($username); ?>"
                   autocomplete="username" required autofocus>

            <label for="password">Password</label>
            <div class="password-wrap">
                <input type="password" id="password" name="password"
                       autocomplete="current-password" required>
                <button type="button" class="toggle" id="togglePassword"
                        aria-label="Show password">Show</button>
            </div>

            <input type="submit" value="Login">
        </form>
    </main>

    <script>
        // Show/hide password toggle (front-end only; no effect on security).
        const toggle = document.getElementById('togglePassword');
        const pwd = document.getElementById('password');
        toggle.addEventListener('click', () => {
            const hidden = pwd.type === 'password';
            pwd.type = hidden ? 'text' : 'password';
            toggle.textContent = hidden ? 'Hide' : 'Show';
            toggle.setAttribute('aria-label', hidden ? 'Hide password' : 'Show password');
        });
    </script>
</body>
</html>
