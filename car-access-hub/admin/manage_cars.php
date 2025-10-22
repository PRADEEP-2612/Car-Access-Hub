<?php
require('../config.php');
//include('../includes/admin_header.php');

// Fetch all cars with owner info
$query = "
    SELECT c.*, o.Oname 
    FROM Car_Details c
    JOIN CarOwner_Details o ON c.OID=o.OID
    ORDER BY c.CAID DESC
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
    font-size: 28px;
    letter-spacing: 1px;
}

.table-wrapper {
    overflow-x: auto;
    background: #fff;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1400px; /* ensures horizontal scroll if window is small */
}

th, td {
    padding: 12px 15px;
    text-align: center;
    border-bottom: 1px solid #ddd;
    font-size: 14px;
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
    white-space: nowrap; /* keeps content on one line */
}

@media (max-width: 1200px) {
    table {
        font-size: 13px;
    }
}

@media (max-width: 768px) {
    .table-wrapper {
        padding: 5px;
    }
    table {
        min-width: 1000px;
    }
}
</style>
<?php include('../includes/admin_header.php'); ?>
<main class="content">
    <h1>Manage Cars</h1>

    <?php if($result && $result->num_rows > 0): ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Car ID</th>
                    <th>Owner</th>
                    <th>Reg No</th>
                    <th>Brand</th>
                    <th>Model</th>
                    <th>Category</th>
                    <th>Year</th>
                    <th>Colour</th>
                    <th>Seats</th>
                    <th>RC Status</th>
                    <th>Insurance</th>
                    <th>Air Bag</th>
                    <th>Fuel</th>
                    <th>Min Charge</th>
                    <th>Per Km</th>
                </tr>
            </thead>
            <tbody>
                <?php while($car = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $car['CAID']; ?></td>
                    <td><?php echo htmlspecialchars($car['Oname']); ?></td>
                    <td><?php echo htmlspecialchars($car['RegNo']); ?></td>
                    <td><?php echo htmlspecialchars($car['Brand']); ?></td>
                    <td><?php echo htmlspecialchars($car['Model']); ?></td>
                    <td><?php echo htmlspecialchars($car['CACategory']); ?></td>
                    <td><?php echo htmlspecialchars($car['YOM']); ?></td>
                    <td><?php echo htmlspecialchars($car['Colour']); ?></td>
                    <td><?php echo $car['SCapacity']; ?></td>
                    <td><?php echo htmlspecialchars($car['RCStatus']); ?></td>
                    <td><?php echo htmlspecialchars($car['InsStatus']); ?></td>
                    <td><?php echo htmlspecialchars($car['ABag']); ?></td>
                    <td><?php echo htmlspecialchars($car['FType']); ?></td>
                    <td>₹<?php echo $car['MCharge']; ?></td>
                    <td>₹<?php echo $car['Charges']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <p style="text-align:center; font-size:16px; color:#555;">No cars available.</p>
    <?php endif; ?>
    
<?php include(__DIR__ . '/../includes/footer.php'); ?>
</main>
