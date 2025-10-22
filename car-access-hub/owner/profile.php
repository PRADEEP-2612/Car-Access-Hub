<?php
if(session_status() == PHP_SESSION_NONE) session_start();
require('../config.php');

// Check if owner is logged in
if(!isset($_SESSION['OID'])){
    header("Location: ../auth/login.php");
    exit();
}

$oid = $_SESSION['OID'];

// Fetch owner details
$stmt = $conn->prepare("SELECT * FROM CarOwner_Details WHERE OID=?");
$stmt->bind_param("s", $oid);
$stmt->execute();
$result = $stmt->get_result();
$owner = $result->fetch_assoc();
?>

<?php include('../includes/owner_header.php'); ?>

<style>
    .content {
        width: 90%;
        max-width: 800px;
        margin: 30px auto;
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .content h2 {
        color: #e81f23;
        text-align: center;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 12px 10px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        width: 30%;
        background: #f9f9f9;
        font-weight: 600;
        color: #333;
    }

    td {
        color: #555;
    }

    @media (max-width: 600px) {
        table, tr, th, td {
            display: block;
            width: 100%;
        }
        th {
            background: #e81f23;
            color: #fff;
            padding: 10px;
            margin-top: 10px;
        }
        td {
            padding: 10px;
            margin-bottom: 10px;
            border: none;
        }
    }
</style>

<div class="content">
    <h2>My Profile</h2>
    <table>
        <tr>
            <th>ID</th>
            <td><?php echo htmlspecialchars($owner['OID'] ?? ''); ?></td>
        </tr>
        <tr>
            <th>Name</th>
            <td><?php echo htmlspecialchars($owner['Oname'] ?? ''); ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?php echo htmlspecialchars($owner['OEmail'] ?? ''); ?></td>
        </tr>
        <tr>
            <th>Mobile</th>
            <td><?php echo htmlspecialchars($owner['Mno'] ?? ''); ?></td>
        </tr>
        <tr>
            <th>Address</th>
            <td><?php echo htmlspecialchars($owner['Addr'] ?? ''); ?></td>
        </tr>
        <tr>
            <th>Status</th>
            <td><?php echo htmlspecialchars($owner['Status'] ?? ''); ?></td>
        </tr>
        <tr>
            <th>Registered On</th>
            <td><?php echo htmlspecialchars($owner['RDate'] ?? ''); ?></td>
        </tr>
    </table>
</div>

<?php include('../includes/footer.php'); ?>
