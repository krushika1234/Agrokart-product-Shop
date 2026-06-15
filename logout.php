<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Clear the cookie (optional)
if (isset($_COOKIE['user_fullName'])) {
    setcookie('user_fullName', '', time() - 3600, "/");
}

// Redirect to login or homepage
header("Location: logout.html");
exit();
?>
