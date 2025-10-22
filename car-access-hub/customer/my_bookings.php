<?php
require "../config.php";
require "../includes/customer_header.php";

$CID = $_SESSION['CID'];

// Fetch bookings with car details
$stmt = $conn->prepare("
    SELECT b.BID, b.BType, b.Piclocation, b.Droplocation, b.RSDate, b.REDate, b.BStatus, c.RegNo, c.Brand, c.Model
    FROM Booking_Details b
    JOIN Car_Details c ON b.CAID = c.CAID
    WHERE b.CID = ?
    ORDER BY b.BID DESC
");
$stmt->bind_param("s", $CID);
$stmt->execute();
$bookings = $stmt->get_result();
?>

<style>
main.content {
    width: 95%;
    margin: 20px auto;
    font-family: Arial, sans-serif;
}

h1 {
    text-align: center;
    color: #e81f23;
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 0 12px rgba(0,0,0,0.1);
    background: #fff;
}

th, td {
    padding: 12px 15px;
    text-align: center;
}

th {
    background-color: #e81f23;
    color: #fff;
    font-weight: 600;
    text-transform: uppercase;
}

tr:nth-child(even) {
    background-color: #f9f9f9;
}

tr:hover {
    background-color: #ffe5e5;
}

@media (max-width: 768px) {
    table, thead, tbody, th, td, tr {
        display: block;
    }
    thead { display: none; }
    tr { margin-bottom: 15px; border-bottom: 2px solid #e81f23; }
    td {
        text-align: right;
        padding-left: 50%;
        position: relative;
    }
    td::before {
        content: attr(data-label);
        position: absolute;
        left: 15px;
        width: 45%;
        text-align: left;
        font-weight: 600;
        color: #333;
    }
}
</style>

<main class="content">
<h1>My Bookings</h1>

<?php if($bookings->num_rows > 0): ?>
<table>
    <thead>
        <tr>
            <th>Booking ID</th>
            <th>Car RegNo</th>
            <th>Car Model</th>
            <th>Booking Type</th>
            <th>Pickup</th>
            <th>Drop</th>
            <th>Start</th>
            <th>End</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    <?php while($b = $bookings->fetch_assoc()): ?>
        <tr>
            <td data-label="Booking ID"><?php echo $b['BID']; ?></td>
            <td data-label="Car RegNo"><?php echo htmlspecialchars($b['RegNo']); ?></td>
            <td data-label="Car Model"><?php echo htmlspecialchars($b['Brand'] . ' ' . $b['Model']); ?></td>
            <td data-label="Booking Type"><?php echo htmlspecialchars($b['BType']); ?></td>
            <td data-label="Pickup"><?php echo htmlspecialchars($b['Piclocation']); ?></td>
            <td data-label="Drop"><?php echo htmlspecialchars($b['Droplocation']); ?></td>
            <td data-label="Start"><?php echo htmlspecialchars($b['RSDate']); ?></td>
            <td data-label="End"><?php echo htmlspecialchars($b['REDate']); ?></td>
            <td data-label="Status"><?php echo htmlspecialchars($b['BStatus']); ?></td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
<p style="text-align:center;">No bookings yet.</p>
<?php endif; ?>
</main>

<?php require "../includes/footer.php"; ?>
