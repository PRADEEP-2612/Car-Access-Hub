<?php
include('../includes/owner_header.php');
require('../config.php');

// Fetch owner ID from session
$oid = $_SESSION['OID'];

// Handle Approve / Reject actions
if (isset($_GET['action'], $_GET['BID'])) {
    $BID = intval($_GET['BID']);
    $action = $_GET['action'];

    if ($action === 'approve') {
        $stmt = $conn->prepare("UPDATE Booking_Details SET BStatus='Confirmed' WHERE BID=?");
        $stmt->bind_param("i", $BID);
        $stmt->execute();
    } elseif ($action === 'reject') {
        $stmt = $conn->prepare("UPDATE Booking_Details SET BStatus='Rejected' WHERE BID=?");
        $stmt->bind_param("i", $BID);
        $stmt->execute();
    }
}

// Fetch bookings for this owner's cars
$stmt = $conn->prepare("
    SELECT b.*, c.RegNo, c.Brand, c.Model, cu.Cname 
    FROM Booking_Details b
    JOIN Car_Details c ON b.CAID=c.CAID
    JOIN customer_details cu ON b.CID=cu.CID
    WHERE c.OID=?
    ORDER BY b.BID DESC
");
$stmt->bind_param("s", $oid);
$stmt->execute();
$bookings = $stmt->get_result();
?>

<style>
h2 { text-align: center; color: #e81f23; margin: 25px 0; }
table { width: 95%; margin: 0 auto 30px auto; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 0 12px rgba(0,0,0,0.1); }
th, td { padding: 12px 15px; text-align: center; }
th { background-color: #e81f23; color: #fff; font-weight: 600; text-transform: uppercase; }
tr:nth-child(even) { background-color: #f9f9f9; }
tr:hover { background-color: #ffe5e5; }
.btn { background: #e81f23; color: #fff; text-decoration: none; padding: 6px 12px; border-radius: 6px; font-weight: 600; margin: 2px; display:inline-block; }
.btn:hover { background: #c4161a; }
.approve { background: green; }
.reject { background: red; }
.calculate { background: #007bff; }
@media (max-width: 768px) {
    table, thead, tbody, th, td, tr { display: block; }
    thead { display: none; }
    tr { margin-bottom: 15px; border-bottom: 2px solid #e81f23; }
    td { text-align: right; padding-left: 50%; position: relative; }
    td::before { content: attr(data-label); position: absolute; left: 15px; width: 45%; text-align: left; font-weight: 600; color: #333; }
}
</style>

<h2>Bookings for My Cars</h2>
<?php if($bookings->num_rows > 0): ?>
<table>
    <thead>
        <tr>
            <th>BID</th>
            <th>Customer</th>
            <th>Car</th>
            <th>Pick</th>
            <th>Drop</th>
            <th>Start</th>
            <th>End</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php while($b = $bookings->fetch_assoc()): ?>
        <tr>
            <td data-label="BID"><?php echo $b['BID']; ?></td>
            <td data-label="Customer"><?php echo htmlspecialchars($b['Cname']); ?></td>
            <td data-label="Car"><?php echo htmlspecialchars($b['Brand'].' '.$b['Model'].' ('.$b['RegNo'].')'); ?></td>
            <td data-label="Pick"><?php echo htmlspecialchars($b['Piclocation']); ?></td>
            <td data-label="Drop"><?php echo htmlspecialchars($b['Droplocation']); ?></td>
            <td data-label="Start"><?php echo $b['RSDate']; ?></td>
            <td data-label="End"><?php echo $b['REDate']; ?></td>
            <td data-label="Status"><?php echo htmlspecialchars($b['BStatus']); ?></td>
            <td data-label="Action">
                <?php if($b['BStatus'] === 'Pending'): ?>
                    <a href="?BID=<?php echo $b['BID']; ?>&action=approve" class="btn approve">Approve</a>
                    <a href="?BID=<?php echo $b['BID']; ?>&action=reject" class="btn reject">Reject</a>
                <?php elseif($b['BStatus'] === 'Confirmed'): ?>
                    <a href="calculate_fare.php?BID=<?php echo $b['BID']; ?>" class="btn calculate">Calculate Fare</a>
                <?php else: ?>
                    <span>-</span>
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
<p style="text-align:center;">No bookings found.</p>
<?php endif; ?>

<?php include('../includes/footer.php'); ?>
