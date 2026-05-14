<?php
// Start session
session_start();

// Check if user is logged in AND is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    // If not logged in or not admin, redirect to login
    header("Location: login.html");
    exit();
}

// Include database connection
require_once 'backend/db_connect.php';

// Fetch statistics for dashboard
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$totalCars = $pdo->query("SELECT COUNT(*) FROM cars")->fetchColumn();
$availableCars = $pdo->query("SELECT COUNT(*) FROM cars WHERE status = 'available'")->fetchColumn();
$totalBookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$activeBookings = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'active'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Car Rental</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100%;
            background: #2c3e50;
            color: white;
            padding: 20px 0;
        }
        
        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 10px;
            border-bottom: 1px solid #34495e;
        }
        
        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            transition: 0.3s;
        }
        
        .sidebar a:hover {
            background: #34495e;
            padding-left: 30px;
        }
        
        .sidebar a i {
            margin-right: 10px;
        }
        
        .logout-link {
            position: absolute;
            bottom: 20px;
            width: 100%;
            background: #e74c3c;
        }
        
        .logout-link:hover {
            background: #c0392b !important;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 20px;
        }
        
        /* Header */
        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .header h1 {
            color: #2c3e50;
        }
        
        .header p {
            color: #7f8c8d;
            margin-top: 5px;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-card h3 {
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .stat-label {
            color: #95a5a6;
            font-size: 12px;
            margin-top: 5px;
        }
        
        /* Tables */
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .table-container h3 {
            margin-bottom: 15px;
            color: #2c3e50;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            text-align: left;
            padding: 12px;
            background: #ecf0f1;
            color: #2c3e50;
        }
        
        td {
            padding: 12px;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .status-active {
            background: #27ae60;
            color: white;
            padding: 3px 10px;
            border-radius: 3px;
            font-size: 12px;
        }
        
        .status-completed {
            background: #3498db;
            color: white;
            padding: 3px 10px;
            border-radius: 3px;
            font-size: 12px;
        }
        
        .status-available {
            background: #27ae60;
            color: white;
            padding: 3px 10px;
            border-radius: 3px;
            font-size: 12px;
        }
        
        .status-rented {
            background: #e67e22;
            color: white;
            padding: 3px 10px;
            border-radius: 3px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <h2>🚗 CarRental</h2>
        <a href="#">📊 Dashboard</a>
        <a href="#">🚙 Fleet Management</a>
        <a href="#">📅 Bookings</a>
        <a href="#">👥 Customers</a>
        <a href="#">📈 Reports</a>
        <a href="backend/logout.php" class="logout-link">🚪 Logout</a>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
            <p>Here's what's happening with your car rental business today.</p>
        </div>
        
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Customers</h3>
                <div class="stat-number"><?php echo $totalUsers; ?></div>
                <div class="stat-label">Registered users</div>
            </div>
            <div class="stat-card">
                <h3>Total Cars</h3>
                <div class="stat-number"><?php echo $totalCars; ?></div>
                <div class="stat-label">In fleet</div>
            </div>
            <div class="stat-card">
                <h3>Available Cars</h3>
                <div class="stat-number"><?php echo $availableCars; ?></div>
                <div class="stat-label">Ready to rent</div>
            </div>
            <div class="stat-card">
                <h3>Total Bookings</h3>
                <div class="stat-number"><?php echo $totalBookings; ?></div>
                <div class="stat-label">All time</div>
            </div>
            <div class="stat-card">
                <h3>Active Bookings</h3>
                <div class="stat-number"><?php echo $activeBookings; ?></div>
                <div class="stat-label">Currently ongoing</div>
            </div>
        </div>
        
        <!-- Recent Bookings Table -->
        <div class="table-container">
            <h3>📋 Recent Bookings</h3>
            <table>
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Car</th>
                        <th>Pickup Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $recentBookings = $pdo->query("SELECT * FROM bookings ORDER BY created_at DESC LIMIT 10");
                    while($booking = $recentBookings->fetch()) {
                        $statusClass = ($booking['status'] == 'active') ? 'status-active' : 'status-completed';
                        echo "<tr>";
                        echo "<td>#" . $booking['id'] . "</td>";
                        echo "<td>" . htmlspecialchars($booking['car_name']) . "</td>";
                        echo "<td>" . $booking['pickup_date'] . "</td>";
                        echo "<td>" . $booking['return_date'] . "</td>";
                        echo "<td><span class='" . $statusClass . "'>" . $booking['status'] . "</span></td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <!-- Cars Table -->
        <div class="table-container" style="margin-top: 20px;">
            <h3>🚗 Fleet Status</h3>
            <table>
                <thead>
                    <tr>
                        <th>Car Name</th>
                        <th>Category</th>
                        <th>Price/Day</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $cars = $pdo->query("SELECT * FROM cars");
                    while($car = $cars->fetch()) {
                        $statusClass = '';
                        if($car['status'] == 'available') $statusClass = 'status-available';
                        elseif($car['status'] == 'rented') $statusClass = 'status-rented';
                        else $statusClass = 'status-completed';
                        
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($car['car_name']) . "</td>";
                        echo "<td>" . $car['category'] . "</td>";
                        echo "<td>RM " . number_format($car['price_per_day'], 2) . "</td>";
                        echo "<td><span class='" . $statusClass . "'>" . $car['status'] . "</span></td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>