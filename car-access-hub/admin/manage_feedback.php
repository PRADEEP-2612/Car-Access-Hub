<?php
session_start();
require_once __DIR__ . '/../config.php';

// Check if admin is logged in
if(!isset($_SESSION['AdminID'])){
    header("Location: ../auth/login.php");
    exit();
}

// Fetch all feedbacks (LEFT JOIN to handle missing customer info if CID = 0)
$query = $conn->query("
    SELECT f.FID, f.BID, f.CID, f.Rating, f.Feedback, f.CreatedAt,
           c.RegNo, c.Brand, c.Model,
           cu.Cname
    FROM Feedback_Details f
    JOIN Booking_Details b ON f.BID = b.BID
    JOIN Car_Details c ON b.CAID = c.CAID
    LEFT JOIN Customer_Details cu ON f.CID = cu.CID
    ORDER BY f.CreatedAt DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Feedbacks - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        main.content { width: 95%; margin: 20px auto; }
        h1 { text-align: center; color: #e81f23; margin-bottom: 20px; }

        table { width: 100%; border-collapse: collapse; border-radius: 8px; overflow: hidden; box-shadow: 0 0 15px rgba(0,0,0,0.1); background: #fff; }
        th, td { padding: 12px 15px; text-align: center; }
        th { background-color: #e81f23; color: #fff; font-weight: 600; text-transform: uppercase; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #ffe5e5; }

        /* Responsive table */
        @media (max-width:768px){
            table, thead, tbody, th, td, tr { display: block; }
            thead { display: none; }
            tr { margin-bottom: 15px; border-bottom: 2px solid #e81f23; }
            td { text-align: right; padding-left: 50%; position: relative; }
            td::before { content: attr(data-label); position: absolute; left: 15px; width: 45%; text-align: left; font-weight: 600; color: #333; }
        }

        p.no-feedback { text-align: center; font-weight: 600; margin-top: 20px; color: #555; }
    </style>
</head>
<body>
<?php include('../includes/admin_header.php'); ?>

<main class="content">
    <h1>All Customer Feedbacks</h1>

    <?php if($query->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Feedback ID</th>
                <th>Booking ID</th>
                <th>Customer</th>
                <th>Car</th>
                <th>Rating</th>
                <th>Feedback</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
        <?php while($f = $query->fetch_assoc()): ?>
            <tr>
                <td data-label="Feedback ID"><?php echo $f['FID']; ?></td>
                <td data-label="Booking ID"><?php echo $f['BID']; ?></td>
                <td data-label="Customer"><?php echo $f['Cname'] ?? "Unknown"; ?></td>
                <td data-label="Car"><?php echo htmlspecialchars($f['RegNo'] . " - " . $f['Brand'] . " " . $f['Model']); ?></td>
                <td data-label="Rating"><?php echo $f['Rating']; ?> / 5</td>
                <td data-label="Feedback"><?php echo htmlspecialchars($f['Feedback']); ?></td>
                <td data-label="Date"><?php echo $f['CreatedAt']; ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p class="no-feedback">No feedback submitted yet.</p>
    <?php endif; ?>
</main>

<?php include('../includes/footer.php'); ?>
</body>
</html>
