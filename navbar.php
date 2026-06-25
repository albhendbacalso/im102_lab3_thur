<?php
// Make sure auth.php is included before this
if (!function_exists('isLoggedIn')) {
    include_once 'auth.php';
}
?>

<?php if (isLoggedIn()): ?>
<nav class="navbar">
    <div class="nav-brand">
        <a href="index.php"> Inventory System</a>
    </div>
    
    <ul class="nav-links">
        <li>
            <a href="index.php" <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'class="active"' : ''; ?>>
                 Home
            </a>
        </li>
        <li>
            <a href="report.php" <?= basename($_SERVER['PHP_SELF']) == 'report.php' ? 'class="active"' : ''; ?>>
                 Reports
            </a>
        </li>
        <li>
            <a href="add.php" <?= basename($_SERVER['PHP_SELF']) == 'add.php' ? 'class="active"' : ''; ?>>
                 Add Product
            </a>
        </li>
        
        <?php if (isAdmin()): ?>
        <li>
            <a href="users.php" <?= basename($_SERVER['PHP_SELF']) == 'users.php' ? 'class="active"' : ''; ?>>
                 Users
            </a>
        </li>
        <?php endif; ?>
    </ul>
    
    <div class="nav-user">
        <span class="user-info">
             <strong><?= htmlspecialchars(getUsername()); ?></strong>
            <span class="badge-role <?= isAdmin() ? 'badge-admin' : 'badge-staff'; ?>">
                <?= htmlspecialchars(getUserRole()); ?>
            </span>
        </span>
        <a href="logout.php" class="btn-logout"> Logout</a>
    </div>
</nav>
<?php endif; ?>