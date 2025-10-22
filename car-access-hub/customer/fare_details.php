<?php
require "../config.php";
require "../includes/customer_header.php";

$CID = $_SESSION['CID'];

// Fetch fare details joined with booking and car details
$stmt = $conn->prepare("
    SELECT f.*, b.BDate, c.RegNo, c.Brand, c.Model
    FROM FareCalculation_Details f 
    JOIN Booking_Details b ON f.BID=b.BID
    JOIN Car_Details c ON b.CAID=c.CAID
    WHERE b.CID=? 
    ORDER BY f.FCID DESC
");
$stmt->bind_param("s", $CID);
$stmt->execute();
$fares = $stmt->get_result();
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

.btn {
    background: #e81f23;
    color: #fff;
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 6px;
    font-weight: 600;
    transition: background 0.3s;
}

.btn:hover {
    background: #c4161a;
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
    <h1>Fare Details</h1>

    <?php if($fares->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Booking Date</th>
                <th>Car</th>
                <th>Travelled Km</th>
                <th>Total Charges</th>
                <th>Waiting Charges</th>
                <th>Other Charges</th>
                <th>Grand Total</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while($f = $fares->fetch_assoc()): ?>
            <tr>
                <td data-label="Booking Date"><?php echo $f['BDate']; ?></td>
                <td data-label="Car"><?php echo htmlspecialchars($f['RegNo'].' - '.$f['Brand'].' '.$f['Model']); ?></td>
                <td data-label="Travelled Km"><?php echo $f['TKilometers']; ?></td>
                <td data-label="Total Charges">₹ <?php echo $f['TCharges']; ?></td>
                <td data-label="Waiting Charges">₹ <?php echo $f['WCharges']; ?></td>
                <td data-label="Other Charges">₹ <?php echo $f['OCharges']; ?></td>
                <td data-label="Grand Total">₹ <?php echo $f['GTotal']; ?></td>
                <td data-label="Action">
                    <a href="payment.php?FCID=<?php echo $f['FCID']; ?>" class="btn">Pay Now</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p style="text-align:center;">No fare details yet.</p>
    <?php endif; ?>
</main>

<?php require "../includes/footer.php"; ?>  
