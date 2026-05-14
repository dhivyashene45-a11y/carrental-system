<?php
// Start session to store user login state
session_start();

// Include database connection
require_once 'db_connect.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get username and password from form
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Prepare SQL to find user by username
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    // Check if user exists AND password is correct
    if ($user && password_verify($password, $user['password'])) {
        
        // Store user info in session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        // Redirect based on user role
        if ($user['role'] === 'admin') {
            // Admin goes to admin dashboard
            header("Location: ../admin_dashboard.php");
        } else {
            // Customer goes to customer home page
            header("Location: ../customer_home.php");
        }
        exit(); // Stop further execution
        
    } else {
        // Invalid login - show error message
        echo "<!DOCTYPE html>";
        echo "<html><head><title>Login Failed</title>";
        echo "<style>
                body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f0f0f0; }
                .error-box { background: white; padding: 30px; border-radius: 10px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                .error-box h2 { color: #c33; }
                .error-box a { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; }
              </style>";
        echo "</head><body>";
        echo "<div class='error-box'>";
        echo "<h2>❌ Login Failed</h2>";
        echo "<p>Invalid username or password. Please try again.</p>";
        echo "<a href='../login.html'>Back to Login</a>";
        echo "</div></body></html>";
    }
} else {
    // If someone tries to access this file directly (not via POST)
    header("Location: ../login.html");
    exit();
}
?>