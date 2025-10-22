<?php
include('../includes/owner_header.php');
require('../config.php');

// Total Cars
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM Car_Details WHERE OID=?");
$stmt->bind_param("s", $oid);
$stmt->execute();
$total_cars = $stmt->get_result()->fetch_assoc()['total'];

// Total Bookings
$stmt = $conn->prepare("
    SELECT COUNT(*) AS total FROM Booking_Details b
    JOIN Car_Details c ON b.CAID=c.CAID
    WHERE c.OID=?
");
$stmt->bind_param("s", $oid);
$stmt->execute();
$total_bookings = $stmt->get_result()->fetch_assoc()['total'];
?>

<style>
    h2, h3 {
        text-align: center;
        color: #e81f23;
        margin: 20px 0;
    }

    .summary {
        display: flex;
        justify-content: center;
        gap: 30px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .summary p {
        background: #fff;
        padding: 20px 30px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        font-weight: 600;
        font-size: 18px;
        color: #333;
    }

    table {
        width: 95%;
        margin: 0 auto 40px auto;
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

    a {
        color: #e81f23;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
    }

    a:hover {
        color: #c4161a;
    }

    @media (max-width: 768px) {
        table, thead, tbody, th, td, tr {
            display: block;
        }
        thead {
            display: none;
        }
        tr {
            margin-bottom: 15px;
            border-bottom: 2px solid #e81f23;
        }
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

<h2>Welcome, <?php echo htmlspecialchars($owner_name); ?></h2>

<div class="summary">
    <p>Total Cars: <?php echo $total_cars; ?></p>
    <p>Total Bookings: <?php echo $total_bookings; ?></p>
</div>

<h3>My Cars</h3>
<table>
    <thead>
        <tr>
            <th>RegNo</th>
            <th>Brand</th>
            <th>Model</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $stmt = $conn->prepare("SELECT * FROM Car_Details WHERE OID=?");
    $stmt->bind_param("s", $oid);
    $stmt->execute();
    $cars = $stmt->get_result();
    while($car = $cars->fetch_assoc()):
    ?>
        <tr>
            <td data-label="RegNo"><?php echo htmlspecialchars($car['RegNo']);?></td>
            <td data-label="Brand"><?php echo htmlspecialchars($car['Brand']);?></td>
            <td data-label="Model"><?php echo htmlspecialchars($car['Model']);?></td>
            <td data-label="Status"><?php echo htmlspecialchars($car['Status']);?></td>
            <td data-label="Actions">
                <a href="edit_car.php?id=<?php echo $car['CAID'];?>">Edit</a> |
                <a href="delete_car.php?id=<?php echo $car['CAID'];?>" onclick="return confirm('Delete car?')">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<?php include('../includes/footer.php'); ?>
