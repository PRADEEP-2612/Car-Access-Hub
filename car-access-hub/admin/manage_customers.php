<?php
session_start();
require "../config.php";

// Check if admin is logged in
if (!isset($_SESSION['AdminID'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Fetch all customers
$customersQuery = $conn->query("SELECT * FROM Customer_Details ORDER BY RDate DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Customers - Admin</title>
<link rel="stylesheet" href="../assets/css/admin.css">
<style>
/* Table styles */
.dashboard-container h2 {
    color: #e81f23;
    margin-bottom: 1.5rem;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 2rem;
    background-color: #fff;
    border-radius: 10px;
    overflow: hidden;
}
th, td {
    padding: 12px 15px;
    text-align: left;
}
th {
    background-color: #e81f23;
    color: white;
}
tr:nth-child(even) {
    background-color: #f4f4f4;
}
.status-approved { color: green; font-weight: bold; }
.status-pending { color: orange; font-weight: bold; }
.status-rejected { color: red; font-weight: bold; }
.action-links a {
    text-decoration: none;
    margin-right: 10px;
    padding: 5px 10px;
    border-radius: 5px;
    color: #fff;
    background-color: #e81f23;
    transition: 0.3s;
}
.action-links a:hover {
    background-color: #c71a1f;
}
</style>
</head>
<body>
<?php include('../includes/admin_header.php'); ?>

<div class="dashboard-container">
    <h2>Manage Customers</h2>

    <table>
        <thead>
            <tr>
                <th>Customer ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Status</th>
                <th>Registered On</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while($customer = $customersQuery->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($customer['CID']); ?></td>
                <td><?php echo htmlspecialchars($customer['Cname']); ?></td>
                <td><?php echo htmlspecialchars($customer['CEmail']); ?></td>
                <td><?php echo htmlspecialchars($customer['Mno']); ?></td>
                <td class="status-<?php echo strtolower($customer['Status']); ?>">
                    <?php echo $customer['Status']; ?>
                </td>
                <td><?php echo $customer['RDate']; ?></td>
                <td class="action-links">
                    <a href="update_customer_status.php?cid=<?php echo $customer['CID']; ?>&status=Approved">Approve</a>
                    <a href="update_customer_status.php?cid=<?php echo $customer['CID']; ?>&status=Rejected">Reject</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include('../includes/footer.php'); ?>
</body>
</html>
