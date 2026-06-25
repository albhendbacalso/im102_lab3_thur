<?php
// Start session at the very top
session_start();

/**
 * Require user to be logged in
 * Redirects to login page if not authenticated
 */
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if logged-in user is admin
 * @return bool
 */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Require user to be admin
 * Dies with error message if not admin
 */
function requireAdmin() {
    requireLogin(); // First ensure they're logged in
    
    if (!isAdmin()) {
        // Enhanced access denied page
        http_response_code(403); // Forbidden
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Access Denied - Inventory System</title>
            <link rel="stylesheet" href="style.css">
        </head>
        <body>
            <?php include 'navbar.php'; ?>
            
            <div class="container" style="margin-top: 50px; text-align: center;">
                <div class="access-denied">
                    <div class="access-denied-icon">🚫</div>
                    <h1>Access Denied</h1>
                    <div class="alert alert-error">
                        You do not have permission to access this page.<br>
                        This page is restricted to administrators only.
                    </div>
                    <p>
                        <strong>Your Role:</strong> 
                        <span class="badge-role <?= isAdmin() ? 'badge-admin' : 'badge-staff'; ?>">
                            <?= htmlspecialchars(getUserRole()); ?>
                        </span>
                    </p>
                    <p style="margin-top: 30px;">
                        <a href="index.php" class="btn-back">← Back to Products</a>
                        <a href="report.php" class="btn-add" style="margin-left: 10px;">View Reports</a>
                    </p>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}

/**
 * Get logged-in username
 * @return string|null
 */
function getUsername() {
    return isset($_SESSION['username']) ? $_SESSION['username'] : null;
}

/**
 * Get logged-in user ID
 * @return int|null
 */
function getUserId() {
    return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
}

/**
 * Get logged-in user role
 * @return string|null
 */
function getUserRole() {
    return isset($_SESSION['role']) ? $_SESSION['role'] : null;
}

/**
 * Redirect if already logged in
 * Used on login/register pages
 */
function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        header('Location: index.php');
        exit;
    }
}
?>