<?php
session_start();
require "../config.php";
include('../includes/admin_header.php');

if (!isset($_SESSION['AdminID'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Fetch all bookings with car, customer info, and grand total
$query = "
    SELECT b.*, c.RegNo, cu.Cname, f.GTotal AS GrandTotal
    FROM Booking_Details b
    JOIN Car_Details c ON b.CAID = c.CAID
    JOIN Customer_Details cu ON b.CID = cu.CID
    LEFT JOIN FareCalculation_Details f ON b.BID = f.BID
    ORDER BY b.BDate DESC
";
$result = $conn->query($query);
?>

<style>
main.content {
    width: 95%;
    margin: 20px auto;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

h1 {
    text-align: center;
    color: #e81f23;
    margin-bottom: 20px;
}

.table-wrapper {
    overflow-x: auto;
    background: #fff;
    padding: 10px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1000px; /* horizontal scroll if window is small */
}

th, td {
    padding: 12px 15px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #e81f23;
    color: #fff;
    font-weight: 600;
    text-transform: uppercase;
    position: sticky;
    top: 0;
    z-index: 1;
}

tr:nth-child(even) {
    background-color: #f9f9f9;
}

tr:hover {
    background-color: #ffe5e5;
}

td {
    white-space: nowrap; /* keep content on one line */
}

@media (max-width: 768px) {
    .table-wrapper {
        padding: 5px;
    }
}
</style>

<main class="content">
    <h1>Manage Bookings</h1>

    <?php if($result && $result->num_rows > 0): ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Customer</th>
                    <th>Car RegNo</th>
                    <th>Booking Type</th>
                    <th>Pickup</th>
                    <th>Drop</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th>Grand Total</th>
                </tr>
            </thead>
            <tbody>
                <?php while($b = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $b['BID']; ?></td>
                    <td><?php echo htmlspecialchars($b['Cname']); ?></td>
                    <td><?php echo htmlspecialchars($b['RegNo']); ?></td>
                    <td><?php echo htmlspecialchars($b['BType']); ?></td>
                    <td><?php echo htmlspecialchars($b['Piclocation']); ?></td>
                    <td><?php echo htmlspecialchars($b['Droplocation']); ?></td>
                    <td><?php echo htmlspecialchars($b['RSDate']); ?></td>
                    <td><?php echo htmlspecialchars($b['REDate']); ?></td>
                    <td><?php echo htmlspecialchars($b['BStatus']); ?></td>
                    <td>
                        <?php echo isset($b['GrandTotal']) ? '₹'.number_format($b['GrandTotal'], 2) : '-'; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <p style="text-align:center;">No bookings found.</p>
    <?php endif; ?>
</main>

<?php include('../includes/footer.php'); ?>
