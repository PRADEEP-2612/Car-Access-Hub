<?php
session_start();
require "../config.php";

// Check if admin is logged in
if (!isset($_SESSION['AdminID'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Validate input
if(isset($_GET['cid']) && isset($_GET['status'])) {
    $cid = $_GET['cid'];
    $status = $_GET['status'];

    $stmt = $conn->prepare("UPDATE Customer_Details SET Status=? WHERE CID=?");
    $stmt->bind_param("ss", $status, $cid);
    $stmt->execute();
    $stmt->close();
}

// Redirect back to Manage Customers page
header("Location: manage_customers.php");
exit();
?>
