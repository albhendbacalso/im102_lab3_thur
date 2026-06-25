<?php
include "config.php";
include "auth.php";

// Redirect if already logged in
redirectIfLoggedIn();

$errors = [];
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get and trim inputs
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation: Empty fields
    if (empty($username)) {
        $errors[] = "Username is required";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    }
    
    if (empty($password)) {
        $errors[] = "Password is required";
    }
    
    if (empty($confirm_password)) {
        $errors[] = "Please confirm your password";
    }
    
    // Validation: Username length (3-50 characters)
    if (!empty($username) && (strlen($username) < 3 || strlen($username) > 50)) {
        $errors[] = "Username must be between 3 and 50 characters";
    }
    
    // Validation: Username format (alphanumeric and underscore only)
    if (!empty($username) && !preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors[] = "Username can only contain letters, numbers, and underscores";
    }
    
    // Validation: Email format
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    // Validation: Password length (minimum 6 characters)
    if (!empty($password) && strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long";
    }
    
    // Validation: Password match
    if (!empty($password) && !empty($confirm_password) && $password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    // Check if username already exists
    if (empty($errors)) {
        $username_escaped = $conn->real_escape_string($username);
        $check_username = $conn->query("SELECT id FROM users WHERE username = '$username_escaped'");
        
        if ($check_username->num_rows > 0) {
            $errors[] = "Username already taken";
        }
    }
    
    // Check if email already exists
    if (empty($errors)) {
        $email_escaped = $conn->real_escape_string($email);
        $check_email = $conn->query("SELECT id FROM users WHERE email = '$email_escaped'");
        
        if ($check_email->num_rows > 0) {
            $errors[] = "Email already registered";
        }
    }
    
    // If no errors, proceed with registration
    if (empty($errors)) {
        // Hash the password
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        // Escape inputs for SQL
        $username_escaped = $conn->real_escape_string($username);
        $email_escaped = $conn->real_escape_string($email);
        
        // Insert user
        $sql = "INSERT INTO users (username, email, password_hash, role) 
                VALUES ('$username_escaped', '$email_escaped', '$password_hash', 'staff')";
        
        if ($conn->query($sql)) {
            // Auto-login after registration
            $user_id = $conn->insert_id;
            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = 'staff';
            
            // Redirect to main page
            header('Location: index.php');
            exit;
        } else {
            $errors[] = "Registration failed: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Inventory System</title>
    <link rel="stylesheet" href="style.css?">
</head>
<body>

<div class="auth-container">
    <div class="auth-box">
        <h1> Inventory System</h1>
        <h2>Create Account</h2>
        
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul style="margin: 0; padding-left: 20px;">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form method="POST" class="auth-form">
            <div class="form-group">
                <label for="username">Username *</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    placeholder="Enter username"
                    value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                    required
                >
                <small>3-50 characters, letters, numbers, and underscores only</small>
            </div>
            
            <div class="form-group">
                <label for="email">Email *</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    placeholder="Enter email"
                    value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                    required
                >
            </div>
            
            <div class="form-group">
                <label for="password">Password *</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="Enter password"
                    required
                >
                <small>Minimum 6 characters</small>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm Password *</label>
                <input 
                    type="password" 
                    id="confirm_password" 
                    name="confirm_password" 
                    placeholder="Re-enter password"
                    required
                >
            </div>
            
            <button type="submit" class="btn-submit btn-full">Register</button>
        </form>
        
        <p class="auth-link">
            Already have an account? <a href="login.php">Login here</a>
        </p>
    </div>
</div>

</body>
</html>