<?php
// logout.php - ends the session and sends the user back to the login page.
session_start();
$_SESSION = [];      // clear session variables
session_destroy();   // destroy the session
header("Location: login.php");
exit();
?>
