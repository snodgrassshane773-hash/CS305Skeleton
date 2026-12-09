<?php
// login.php - shows the login form and verifies credentials against MySQL.
session_start();

// If the user is already logged in, skip the form.
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

// Database settings (XAMPP defaults: user "root", empty password).
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "user_auth";

$error = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Get the submitted values.
    $username = trim($_POST['username'] ?? "");
    $password = $_POST['password'] ?? "";

    // 2. Connect to the database.
    $conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

    if (!$conn) {
        $error = "Could not connect to the database. Make sure MySQL is running in XAMPP.";
    } else {
        // 3. Prepared statement: user input is never placed directly in the SQL.
        $stmt = mysqli_prepare($conn, "SELECT password_hash FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);

        // 4. Run the query and fetch the result.
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        // 5-6. If the user exists, compare the password against the stored hash.
        if ($row && password_verify($password, $row['password_hash'])) {
            // 7. Success: new session ID (prevents session fixation), store username, redirect.
            session_regenerate_id(true);
            $_SESSION['username'] = $username;
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            header("Location: dashboard.php");
            exit();
        } else {
            // 8. Same message for "no such user" and "wrong password" so attackers learn nothing.
            $error = "Invalid username or password.";
        }

        mysqli_stmt_close($stmt);
        mysqli_close($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="card">
        <h1>Sign in</h1>
        <p class="sub">Enter your username and password to continue.</p>

        <?php if (!empty($error)): ?>
            <p class="error" role="alert"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Login</button>
        </form>
    </main>
</body>
</html>
