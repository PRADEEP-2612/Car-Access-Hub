<?php
require "../config.php";
require "../includes/customer_header.php";

// Ensure customer is logged in
$CID = $_SESSION['CID'] ?? null;

if (!$CID) {
    echo "<p style='color:red; text-align:center;'>Please login to book a car.</p>";
    exit;
}

// Fetch customer name from DB
$stmt = $conn->prepare("SELECT Cname FROM customer_details WHERE CID=?");
$stmt->bind_param("s", $CID);
$stmt->execute();
$result = $stmt->get_result();
$customer = $result->fetch_assoc();
$Cname = $customer['Cname'] ?? 'Customer';

// Validate CAID from URL
$CAID = isset($_GET['CAID']) ? intval($_GET['CAID']) : 0;

// Fetch car info if CAID provided
$car = null;
if ($CAID > 0) {
    $stmt2 = $conn->prepare("SELECT * FROM Car_Details WHERE CAID=? AND Status='Active'");
    $stmt2->bind_param("i", $CAID);
    $stmt2->execute();
    $car = $stmt2->get_result()->fetch_assoc();
}
?>

<style>
main.content {
    width: 95%;
    max-width: 1200px;
    margin: 20px auto;
    font-family: Arial, sans-serif;
}
h1, h2 {
    text-align: center;
    color: #e81f23;
}
form {
    background: #fff;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 0 12px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-bottom: 40px;
}
form label {
    font-weight: 600;
    color: #333;
}
form input, form select {
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
    width: 100%;
}
form button {
    background: #e81f23;
    color: #fff;
    padding: 12px;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s;
}
form button:hover {
    background: #c4161a;
}
.success-msg, .error-msg {
    text-align: center;
    font-weight: 600;
    margin-bottom: 10px;
}
.success-msg { color: green; }
.error-msg { color: red; }

/* Booking table */
table {
    width: 100%;
    max-width: 1200px;
    border-collapse: collapse;
    margin-bottom: 40px;
    table-layout: fixed; /* keep columns fixed width */
}
table th, table td {
    border: 1px solid #ccc;
    padding: 8px;
    text-align: center;
    font-size: 14px;
    word-wrap: break-word;
}
table th {
    background-color: #e81f23;
    color: #fff;
}
table tr:nth-child(even) {
    background-color: #f9f9f9;
}
table tr:hover {
    background-color: #ffe5e5;
}

@media (max-width: 1024px) {
    table th, table td {
        font-size: 13px;
        padding: 6px;
    }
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

<?php if ($car): ?>
    <h1>Book Car: <?php echo htmlspecialchars($car['Brand'] . " " . $car['Model']); ?></h1>

    <?php
    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $BType = $_POST['BType'];
        $Piclocation = $_POST['Piclocation'];
        $Droplocation = $_POST['Droplocation'];
        $RSDate = $_POST['RSDate'];
        $REDate = $_POST['REDate'];
        $BDate = date('Y-m-d');
        $BStatus = 'Pending';
        $RegNo = $car['RegNo'];

        $stmt3 = $conn->prepare("
            INSERT INTO Booking_Details 
            (CID, Cname, CAID, RegNo, BType, Piclocation, Droplocation, RSDate, REDate, BDate, BStatus)
            VALUES (?,?,?,?,?,?,?,?,?,?,?)
        ");
        $stmt3->bind_param("ssiisssssss", $CID, $Cname, $CAID, $RegNo, $BType, $Piclocation, $Droplocation, $RSDate, $REDate, $BDate, $BStatus);

        if ($stmt3->execute()) {
            echo "<p class='success-msg'>Booking successful!</p>";
        } else {
            echo "<p class='error-msg'>Booking failed: " . $conn->error . "</p>";
        }
    }
    ?>

    <form method="post">
        <label>Booking Type</label>
        <select name="BType" required>
            <option value="">--Select--</option>
            <option value="One Way">One Way</option>
            <option value="Two Way">Two Way</option>
        </select>

        <label>Pickup Location</label>
        <input type="text" name="Piclocation" required>

        <label>Drop Location</label>
        <input type="text" name="Droplocation" required>

        <label>Rental Start Date</label>
        <input type="date" name="RSDate" required>

        <label>Rental End Date</label>
        <input type="date" name="REDate" required>

        <button type="submit">Book Now</button>
    </form>
<?php else: ?>
    <p style="color:red; text-align:center;">Invalid Car ID or car not available.</p>
<?php endif; ?>

<h2>My Bookings</h2>

<?php
// Fetch existing bookings with car info
$stmt4 = $conn->prepare("
    SELECT b.*, c.RegNo, c.Brand, c.Model
    FROM Booking_Details b
    JOIN Car_Details c ON b.CAID = c.CAID
    WHERE b.CID=? 
    ORDER BY b.BID DESC
");
$stmt4->bind_param("s", $CID);
$stmt4->execute();
$bookings = $stmt4->get_result();
?>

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
            <td data-label="Car Model"><?php echo htmlspecialchars($b['Brand'] . " " . $b['Model']); ?></td>
            <td data-label="Booking Type"><?php echo htmlspecialchars($b['BType']); ?></td>
            <td data-label="Pickup"><?php echo htmlspecialchars($b['Piclocation']); ?></td>
            <td data-label="Drop"><?php echo htmlspecialchars($b['Droplocation']); ?></td>
            <td data-label="Start"><?php echo $b['RSDate']; ?></td>
            <td data-label="End"><?php echo $b['REDate']; ?></td>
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
