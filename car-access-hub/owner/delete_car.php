<?php
include('../includes/owner_header.php');
require('../config.php');

$id = $_GET['id'] ?? 0;

// Delete car
$stmt = $conn->prepare("DELETE FROM Car_Details WHERE CAID=? AND OID=?");
$stmt->bind_param("is", $id, $oid);
$stmt->execute();

header("Location: my_cars.php");
exit();
