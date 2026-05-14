<?php
$host = 'localhost';
$dbname = 'carrental';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Database connection successful!<br>";
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>