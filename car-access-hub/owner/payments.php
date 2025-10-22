<?php
include('../includes/owner_header.php');
require('../config.php');

// Fetch booking payments for this owner with fare total
$stmt = $conn->prepare("
SELECT b.BID, b.CID, cu.Cname, c.RegNo, b.BType, b.Piclocation, b.Droplocation, 
       b.RSDate, b.REDate, b.BStatus, f.GTotal
FROM Booking_Details b
JOIN Car_Details c ON b.CAID=c.CAID
JOIN customer_details cu ON b.CID=cu.CID
LEFT JOIN FareCalculation_Details f ON f.BID=b.BID
WHERE c.OID=?
");
$stmt->bind_param("s", $oid);
$stmt->execute();
$payments = $stmt->get_result();
?>

<style>
h2 {
    text-align: center;
    color: #e81f23;
    margin: 25px 0;
}

table {
    width: 95%;
    margin: 0 auto 30px auto;
    border-collapse: collapse;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 0 12px rgba(0,0,0,0.1);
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
    table, thead, tbody, th, td, tr { display: block; }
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

<h2>Payments Received</h2>
<table>
    <thead>
        <tr>
            <th>Booking ID</th>
            <th>Customer</th>
            <th>Car</th>
            <th>Booking Type</th>
            <th>Pick</th>
            <th>Drop</th>
            <th>Start</th>
            <th>End</th>
            <th>Status</th>
            <th>Total Charges</th>
        </tr>
    </thead>
    <tbody>
    <?php while($p = $payments->fetch_assoc()): ?>
        <tr>
            <td data-label="Booking ID"><?php echo $p['BID'];?></td>
            <td data-label="Customer"><?php echo htmlspecialchars($p['Cname']);?></td>
            <td data-label="Car"><?php echo htmlspecialchars($p['RegNo']);?></td>
            <td data-label="Booking Type"><?php echo htmlspecialchars($p['BType']);?></td>
            <td data-label="Pick"><?php echo htmlspecialchars($p['Piclocation']);?></td>
            <td data-label="Drop"><?php echo htmlspecialchars($p['Droplocation']);?></td>
            <td data-label="Start"><?php echo $p['RSDate'];?></td>
            <td data-label="End"><?php echo $p['REDate'];?></td>
            <td data-label="Status"><?php echo htmlspecialchars($p['BStatus']);?></td>
            <td data-label="Total Charges">₹ <?php echo $p['GTotal'] ?? 0; ?></td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<?php include('../includes/footer.php'); ?>
