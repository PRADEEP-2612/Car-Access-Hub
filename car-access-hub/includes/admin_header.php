<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<style>
.admin-header {
    background-color: #e81f23;
    padding: 15px 0;
    color: #fff;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 999;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.admin-header .container {
    width: 95%;
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.admin-header h1 a {
    color: #fff;
    text-decoration: none;
    font-size: 24px;
    font-weight: 700;
}

.admin-header nav ul {
    list-style: none;
    display: flex;
    margin: 0;
    padding: 0;
    gap: 20px;
}

.admin-header nav ul li a {
    color: #fff;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s;
}

.admin-header nav ul li a:hover,
.admin-header nav ul li a.active {
    color: #ffd700; /* Highlight on hover or active page */
}

@media (max-width: 768px) {
    .admin-header .container {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    .admin-header nav ul {
        flex-direction: column;
        gap: 10px;
    }
}
</style>

<header class="admin-header">
    <div class="container">
        <h1><a href="../index.php">Car Access Hub</a></h1>
        <nav>
            <ul>
                <li><a href="../index.php">Home</a></li>
                <?php if(isset($_SESSION['AdminID'])): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="manage_customers.php">Customers</a></li>
                    <li><a href="manage_owners.php">Car Owners</a></li>
                    <li><a href="manage_bookings.php">Bookings</a></li>
                    <li><a href="manage_cars.php">Cars</a></li>
                    <li><a href="manage_feedback.php">Feedback</a></li>
                    <li><a href="../auth/logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="../auth/login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
