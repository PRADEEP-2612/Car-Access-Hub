<?php
require "../config.php";
require "../includes/customer_header.php";

// Ensure customer is logged in
$CID = $_SESSION['CID'] ?? null;
$customerName = $_SESSION['Cname'] ?? "Customer";

if (!$CID) {
    header("Location: ../auth/login.php");
    exit();
}

// Total Bookings
$stmt = $conn->prepare("SELECT COUNT(*) AS total_bookings FROM Booking_Details WHERE CID=?");
$stmt->bind_param("s", $CID);
$stmt->execute();
$totalBookings = $stmt->get_result()->fetch_assoc()['total_bookings'] ?? 0;

// Total Due (GTotal)
$stmt2 = $conn->prepare("
    SELECT SUM(f.GTotal) AS total_due
    FROM farecalculation_details f
    JOIN Booking_Details b ON f.BID = b.BID
    WHERE b.CID = ?
");
$stmt2->bind_param("s", $CID);
$stmt2->execute();
$totalDue = $stmt2->get_result()->fetch_assoc()['total_due'] ?? 0.00;

// Last Booking
$stmt3 = $conn->prepare("
    SELECT BDate, BStatus 
    FROM Booking_Details 
    WHERE CID = ? 
    ORDER BY BID DESC 
    LIMIT 1
");
$stmt3->bind_param("s", $CID);
$stmt3->execute();
$lastBooking = $stmt3->get_result()->fetch_assoc();
?>

<!-- Link Customer CSS -->
<link rel="stylesheet" href="../assets/css/customer.css">

<main class="content">
    <h1>Welcome, <?php echo htmlspecialchars($customerName); ?> 👋</h1>

    <div class="cards">
        <div class="card">
            <h2>Total Bookings</h2>
            <p><?php echo $totalBookings; ?></p>
        </div>
        <div class="card">
            <h2>Total Payments</h2>
            <p>₹ <?php echo number_format($totalDue, 2); ?></p>
        </div>
        <div class="card">
            <h2>Last Booking</h2>
            <?php
            if ($lastBooking) {
                echo "<p>Date: " . $lastBooking['BDate'] . "</p>";
                echo "<p>Status: " . $lastBooking['BStatus'] . "</p>";
            } else {
                echo "<p>No bookings yet</p>";
            }
            ?>
        </div>
    </div>
</main>

<?php require "../includes/footer.php"; ?>
