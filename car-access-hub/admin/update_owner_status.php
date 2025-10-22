<?php
session_start();
require "../config.php";

if (!isset($_SESSION['AdminID'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (isset($_GET['oid']) && isset($_GET['status'])) {
    $oid = $_GET['oid'];
    $status = $_GET['status'];

    if (in_array($status, ['Approved','Rejected'])) {
        $stmt = $conn->prepare("UPDATE CarOwner_Details SET Status=? WHERE OID=?");
        $stmt->bind_param("ss", $status, $oid);
        $stmt->execute();
    }
}

header("Location: manage_owners.php");
exit();
?>
