<?php
/**
 * Common Functions
 * Contains utility functions used throughout the application
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Sanitize input data
 * @param string $data Input data to sanitize
 * @return string Sanitized data
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Validate email format
 * @param string $email Email to validate
 * @return bool True if valid, false otherwise
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Hash password securely
 * @param string $password Plain text password
 * @return string Hashed password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify password against hash
 * @param string $password Plain text password
 * @param string $hash Hashed password
 * @return bool True if password matches, false otherwise
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Check if user is logged in
 * @return bool True if logged in, false otherwise
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get current user ID
 * @return int|null User ID if logged in, null otherwise
 */
function getCurrentUserId() {
    return isLoggedIn() ? $_SESSION['user_id'] : null;
}

/**
 * Get current username
 * @return string|null Username if logged in, null otherwise
 */
function getCurrentUsername() {
    return isLoggedIn() ? $_SESSION['username'] : null;
}

/**
 * Redirect to login page if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . getAbsolutePath('pages/login.php'));
        exit();
    }
}

/**
 * Redirect to dashboard if already logged in
 */
function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        header('Location: ' . getAbsolutePath('pages/dashboard.php'));
        exit();
    }
}

/**
 * Logout user
 */
function logout() {
    session_unset();
    session_destroy();
    header('Location: ' . getAbsolutePath('pages/login.php'));
    exit();
}

/**
 * Format date for display
 * @param string $date Date string
 * @return string Formatted date
 */
function formatDate($date) {
    if (empty($date)) return 'No due date';
    return date('M j, Y', strtotime($date));
}

/**
 * Get status badge class for Bootstrap
 * @param string $status Task status
 * @return string Bootstrap badge class
 */
function getStatusBadgeClass($status) {
    switch ($status) {
        case 'completed':
            return 'badge-success';
        case 'pending':
            return 'badge-warning';
        default:
            return 'badge-secondary';
    }
}

/**
 * Get priority badge class for Bootstrap
 * @param string $priority Task priority
 * @return string Bootstrap badge class
 */
function getPriorityBadgeClass($priority) {
    switch ($priority) {
        case 'high':
            return 'badge-danger';
        case 'medium':
            return 'badge-info';
        case 'low':
            return 'badge-secondary';
        default:
            return 'badge-secondary';
    }
}

/**
 * Generate CSRF token
 * @return string CSRF token
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 * @param string $token Token to verify
 * @return bool True if valid, false otherwise
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Get base URL path for the project
 * Returns the project path without port numbers
 * @return string Base path (e.g., /task-manager)
 */
function getBasePath() {
    // Get the script directory relative to document root
    $scriptDir = dirname($_SERVER['SCRIPT_NAME']);
    
    // Remove leading/trailing slashes and split
    $pathParts = array_filter(explode('/', trim($scriptDir, '/')));
    
    // If we have path parts, the first one is the project name
    if (!empty($pathParts)) {
        $pathArray = array_values($pathParts);
        if (!empty($pathArray[0])) {
            return '/' . $pathArray[0];
        }
    }
    
    // Fallback: check REQUEST_URI if script is in root
    $requestUri = $_SERVER['REQUEST_URI'] ?? '';
    $uriPath = parse_url($requestUri, PHP_URL_PATH);
    if ($uriPath) {
        $uriParts = array_filter(explode('/', trim($uriPath, '/')));
        if (!empty($uriParts)) {
            $uriArray = array_values($uriParts);
            if (!empty($uriArray[0])) {
                return '/' . $uriArray[0];
            }
        }
    }
    
    // Default: empty string for root installation
    return '';
}

/**
 * Get absolute URL path (without port) for redirects
 * @param string $path Relative path from project root (e.g., 'pages/dashboard.php')
 * @return string Absolute path (e.g., '/task-manager/pages/dashboard.php')
 */
function getAbsolutePath($path = '') {
    $basePath = getBasePath();
    $path = ltrim($path, '/');
    
    if (empty($path)) {
        return $basePath . '/';
    }
    
    return $basePath . '/' . $path;
}
?>

