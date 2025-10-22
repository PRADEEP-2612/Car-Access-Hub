<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if customer is not logged in
if (!isset($_SESSION['CID'])) {
    header("Location: ../auth/login.php");
    exit();
}

$customerName = $_SESSION['Cname'] ?? "Customer";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Module - Car Access Hub</title>
    <style>
        header {
            background: #e81f23;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 20px;
        }
        .logo {
            font-size: 22px;
            font-weight: bold;
            color: #fff;
        }
        nav {
            display: flex;
            gap: 20px;
        }
        nav a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            padding: 6px 10px;
            border-radius: 4px;
            transition: background 0.3s ease;
        }
        nav a:hover {
            background: #c4161a;
        }
    </style>
</head>
<body>
<header>
    <div class="logo">🚗 CAR ACCESS HUB</div>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="available_cars.php">Available Cars</a>
        <a href="book_car.php">Book a Car</a>
        <a href="my_bookings.php">My Bookings</a>
        <a href="fare_details.php">Fare Details</a>
        <a href="feedback.php">Feedback</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>
</header>
