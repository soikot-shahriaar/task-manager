<?php
/**
 * Main Index File
 * Redirects users to appropriate page based on login status
 */

require_once 'includes/functions.php';

// Check if user is logged in
if (isLoggedIn()) {
    // Redirect to dashboard if logged in
    header('Location: ' . getAbsolutePath('pages/dashboard.php'));
} else {
    // Redirect to login if not logged in
    header('Location: ' . getAbsolutePath('pages/login.php'));
}
exit();
?>

