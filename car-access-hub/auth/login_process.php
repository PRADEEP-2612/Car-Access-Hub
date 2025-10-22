<?php
session_start();
require 'config.php'; // contains $conn = new mysqli(...);

if(isset($_POST['login'])){
    $role = $_POST['role'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if($role == "admin"){
        $stmt = $conn->prepare("SELECT * FROM Admin_Details WHERE AUser=?");
    } elseif($role == "customer"){
        $stmt = $conn->prepare("SELECT * FROM Customer_Details WHERE CEmail=?");
    } elseif($role == "owner"){
        $stmt = $conn->prepare("SELECT * FROM CarOwner_Details WHERE OEmail=?");
    } else {
        die("Invalid role");
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){
        $user = $result->fetch_assoc();
        // Verify password
        if(password_verify($password, $user[$role == 'admin' ? 'APwd' : ($role=='customer' ? 'CPwd' : 'OPwd')])){
            $_SESSION['role'] = $role;
            $_SESSION['id'] = $user[$role == 'admin' ? 'AdminID' : ($role=='customer' ? 'CID' : 'OID')];
            $_SESSION['name'] = $user[$role == 'admin' ? 'AName' : ($role=='customer' ? 'Cname' : 'Oname')];

            // Redirect to dashboards
            if($role == "admin") header("Location: admin_dashboard.php");
            elseif($role == "customer") header("Location: customer_dashboard.php");
            elseif($role == "owner") header("Location: owner_dashboard.php");
        } else {
            echo "Invalid password";
        }
    } else {
        echo "User not found";
    }
}
?>
