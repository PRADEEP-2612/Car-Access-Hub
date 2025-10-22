<?php
require "../config.php";
require "../includes/customer_header.php";

// Fetch active cars only
$result = $conn->query("SELECT * FROM Car_Details WHERE Status='Active'");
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
    margin: 20px 0;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin: 0 auto 40px auto;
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
    padding: 8px 15px;
    border-radius: 6px;
    font-weight: 600;
    transition: background 0.3s;
}

.btn:hover {
    background: #c4161a;
}

/* Responsive Table */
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
    <h1>Available Cars</h1>

    <?php if($result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Reg No</th>
                <th>Brand</th>
                <th>Model</th>
                <th>Year</th>
                <th>Colour</th>
                <th>Seating</th>
                <th>Fuel</th>
                <th>Charges/Km</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td data-label="Reg No"><?php echo htmlspecialchars($row['RegNo'] ?? ''); ?></td>
                <td data-label="Brand"><?php echo htmlspecialchars($row['Brand'] ?? ''); ?></td>
                <td data-label="Model"><?php echo htmlspecialchars($row['Model'] ?? ''); ?></td>
                <td data-label="Year"><?php echo htmlspecialchars($row['YOM'] ?? ''); ?></td>
                <td data-label="Colour"><?php echo htmlspecialchars($row['Colour'] ?? ''); ?></td>
                <td data-label="Seating"><?php echo htmlspecialchars($row['SCapacity'] ?? ''); ?></td>
                <td data-label="Fuel"><?php echo htmlspecialchars($row['FType'] ?? ''); ?></td>
                <td data-label="Charges/Km">₹ <?php echo htmlspecialchars($row['Charges'] ?? ''); ?></td>
                <td data-label="Action">
                    <a href="book_car.php?CAID=<?php echo $row['CAID']; ?>" class="btn">Book</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p style="text-align:center;">No cars available currently.</p>
    <?php endif; ?>
</main>

<?php require "../includes/footer.php"; ?>
