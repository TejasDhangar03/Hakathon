<?php
session_start(); // Start the session

// Destroy all session data
$_SESSION = array(); // Clear the session array

// If the session was propagated via a cookie, remove the cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Redirect to the login page
header('Location: login.html'); // Change this to the appropriate login page
exit;
?>