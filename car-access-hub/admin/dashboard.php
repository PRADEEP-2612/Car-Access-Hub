<?php
session_start();
require "../config.php";

// Check if admin is logged in
if(!isset($_SESSION['AdminID'])){
    header("Location: ../auth/login.php");
    exit();
}

// Fetch admin details
$admin_id = $_SESSION['AdminID'];
$adminQuery = $conn->prepare("SELECT * FROM Admin_Details WHERE AdminID = ?");
$adminQuery->bind_param("s", $admin_id);
$adminQuery->execute();
$adminResult = $adminQuery->get_result();
$admin = $adminResult->fetch_assoc();

// Count totals
$customerCount = $conn->query("SELECT COUNT(*) as total FROM Customer_Details")->fetch_assoc()['total'];
$ownerCount    = $conn->query("SELECT COUNT(*) as total FROM CarOwner_Details")->fetch_assoc()['total'];
$carCount      = $conn->query("SELECT COUNT(*) as total FROM Car_Details")->fetch_assoc()['total'];
$bookingCount  = $conn->query("SELECT COUNT(*) as total FROM Booking_Details")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../assets/css/admin.css">
<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<?php include('../includes/admin_header.php'); ?>

<div class="dashboard-container">
    <h2>Welcome, <?php echo htmlspecialchars($admin['AName']); ?></h2>

    <div class="stats">
        <div class="stat-box">
            <i class="fa fa-users"></i>
            <h3>Customers</h3>
            <p><?php echo $customerCount; ?></p>
        </div>
        <div class="stat-box">
            <i class="fa fa-user-tie"></i>
            <h3>Owners</h3>
            <p><?php echo $ownerCount; ?></p>
        </div>
        <div class="stat-box">
            <i class="fa fa-car"></i>
            <h3>Cars</h3>
            <p><?php echo $carCount; ?></p>
        </div>
        <div class="stat-box">
            <i class="fa fa-book"></i>
            <h3>Bookings</h3>
            <p><?php echo $bookingCount; ?></p>
        </div>
    </div>

    <a href="../auth/logout.php" class="btn logout-btn">Logout</a>
</div>

<?php include('../includes/footer.php'); ?>
</body>
</html>
