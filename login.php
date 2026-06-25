<?php
include "config.php";
include "auth.php";

// Redirect if already logged in
redirectIfLoggedIn();

$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    // Validation
    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password";
    } else {
        // Escape username for SQL
        $username_escaped = $conn->real_escape_string($username);
        
        // Find user by username
        $sql = "SELECT * FROM users WHERE username = '$username_escaped'";
        $result = $conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Verify password against stored hash
            if (password_verify($password, $user['password_hash'])) {
                // Password correct - create session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                
                // Redirect to main page
                header('Location: index.php');
                exit;
            } else {
                // Wrong password
                $error = "Invalid username or password";
            }
        } else {
            // User not found
            $error = "Invalid username or password";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Inventory System</title>
    <link rel="stylesheet" href="style.css?">
</head>
<body>

<div class="auth-container">
    <div class="auth-box">
        <h1>Inventory System</h1>
        <h2>Login to Your Account</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <?= htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" class="auth-form">
            <div class="form-group">
                <label for="username">Username</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    placeholder="Enter your username"
                    value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                    required
                    autofocus
                >
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="Enter your password"
                    required
                >
            </div>
            
            <button type="submit" class="btn-submit btn-full">Login</button>
        </form>
        
        <p class="auth-link">
            Don't have an account? <a href="register.php">Register here</a>
        </p>
        
    </div>
</div>

</body>
</html>