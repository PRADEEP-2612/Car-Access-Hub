<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Admin/Owner login check
if (!isset($_SESSION['OID'])) {
    header("Location: ../auth/login.php");
    exit();
}

$oid        = $_SESSION['OID'];
$owner_name = $_SESSION['owner_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Car Access Hub</title>
    <style>
        /* Reset some basic styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f4f4f4;
        }

        /* Header styles */
        .header {
            background: #e81f23;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 30px;
            flex-wrap: wrap;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }

        .header .logo {
            font-size: 24px;
            font-weight: bold;
            color: #fff;
            letter-spacing: 1px;
        }

        .nav-links {
            display: flex;
            gap: 15px;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s ease;
            position: relative;
        }

        /* Hover effect with background and underline */
        .nav-links a::after {
            content: '';
            display: block;
            height: 2px;
            width: 0;
            background: #fff;
            transition: width 0.3s;
            position: absolute;
            bottom: 4px;
            left: 0;
        }

        .nav-links a:hover {
            background: #c4161a;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        /* Responsive: stack nav on small screens */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .nav-links {
                flex-direction: column;
                width: 100%;
                margin-top: 10px;
            }

            .nav-links a {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">Car Access Hub</div>
        <nav class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="profile.php">Profile</a>
            <a href="my_cars.php">My Cars</a>
            <a href="bookings.php">Bookings</a>
            <a href="payments.php">Payments Received</a>
            <a href="../auth/logout.php">Logout</a>
        </nav>
    </header>
</body>
</html>
