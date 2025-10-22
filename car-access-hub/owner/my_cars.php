<?php
include('../includes/owner_header.php');
require('../config.php');

$stmt = $conn->prepare("SELECT * FROM Car_Details WHERE OID=?");
$stmt->bind_param("s", $oid);
$stmt->execute();
$cars = $stmt->get_result();
?>

<style>
    h2 {
        text-align: center;
        color: #e81f23;
        margin: 25px 0;
    }

    .btn {
        display: inline-block;
        background: #e81f23;
        color: #fff;
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 6px;
        margin: 0 auto 20px auto;
        display: block;
        width: fit-content;
        font-weight: 600;
        transition: background 0.3s;
    }

    .btn:hover {
        background: #c4161a;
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
        vertical-align: middle;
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

    img {
        border-radius: 6px;
        max-width: 100px;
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
        img {
            max-width: 80px;
        }
    }
</style>

<h2>My Cars</h2>
<a href="add_car.php" class="btn">Add New Car</a>
<table>
    <thead>
        <tr>
            <th>RegNo</th>
            <th>Brand</th>
            <th>Model</th>
            <th>Image</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php while($car = $cars->fetch_assoc()): ?>
        <tr>
            <td data-label="RegNo"><?php echo htmlspecialchars($car['RegNo']);?></td>
            <td data-label="Brand"><?php echo htmlspecialchars($car['Brand']);?></td>
            <td data-label="Model"><?php echo htmlspecialchars($car['Model']);?></td>
            <td data-label="Image">
                <?php if(!empty($car['CarImage']) && file_exists("../uploads/cars/".$car['CarImage'])): ?>
                    <img src="../uploads/cars/<?php echo htmlspecialchars($car['CarImage']); ?>" alt="Car Image">
                <?php else: ?>
                    No Image
                <?php endif; ?>
            </td>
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
