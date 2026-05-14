<?php
require_once 'backend/db_connect.php';

$username = 'admin';
$email = 'admin@carrental.com';
$password = password_hash('admin123', PASSWORD_DEFAULT);
$role = 'admin';

try {
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $email, $password, $role]);
    echo "✅ Admin user created successfully!<br>";
    echo "📝 Username: admin<br>";
    echo "🔒 Password: admin123<br>";
    echo "👤 Role: Administrator<br>";
    echo "<br><a href='login.html'>Go to Login Page</a>";
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
    echo "<br>If user already exists, that's fine! Just use the login page.";
}
?>