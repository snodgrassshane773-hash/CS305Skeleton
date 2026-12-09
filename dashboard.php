<?php
// dashboard.php - protected page. Only logged-in users can see it.
session_start();

// Session protection: no username in the session means not logged in.
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="card">
        <h1>Dashboard</h1>
        <!-- htmlspecialchars prevents the username from being interpreted as HTML (XSS). -->
        <p class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
        <a class="button" href="logout.php">Logout</a>
    </main>
</body>
</html>
