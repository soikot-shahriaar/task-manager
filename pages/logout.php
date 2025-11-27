<?php
/**
 * User Logout Page
 * Handles user logout and session destruction
 */

require_once '../includes/functions.php';

// Check if user is logged in
if (isLoggedIn()) {
    // Destroy session and logout
    logout();
} else {
    // Redirect to login if not logged in
    header('Location: ' . getAbsolutePath('pages/login.php'));
    exit();
}
?>

