<?php
session_start();
require('../config.php'); // Database connection

$login_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $usertype = $_POST['usertype']; // admin / customer / owner

    if ($usertype === 'admin') {
        $stmt = $conn->prepare("SELECT * FROM Admin_Details WHERE AUser = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        if ($admin && password_verify($password, $admin['APwd'])) {
            $_SESSION['AdminID'] = $admin['AdminID'];
            $_SESSION['admin_name'] = $admin['AName'];
            header("Location: ../admin/dashboard.php");
            exit;
        } else {
            $login_error = "Invalid Admin credentials!";
        }

    } elseif ($usertype === 'customer') {
        $stmt = $conn->prepare("SELECT * FROM Customer_Details WHERE CEmail = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $customer = $result->fetch_assoc();

        if ($customer && password_verify($password, $customer['CPwd'])) {
            if ($customer['Status'] === 'Approved') {
                $_SESSION['CID'] = $customer['CID'];
                $_SESSION['customer_name'] = $customer['Cname'];
                header("Location: ../customer/dashboard.php");
                exit;
            } else {
                $login_error = "Your account is not approved yet!";
            }
        } else {
            $login_error = "Invalid Customer credentials!";
        }

    } elseif ($usertype === 'owner') {
        $stmt = $conn->prepare("SELECT * FROM CarOwner_Details WHERE OEmail = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $owner = $result->fetch_assoc();

        if ($owner && password_verify($password, $owner['OPwd'])) {
            if ($owner['Status'] === 'Approved') {
                $_SESSION['OID'] = $owner['OID'];
                $_SESSION['owner_name'] = $owner['Oname'];
                header("Location: ../owner/dashboard.php");
                exit;
            } else {
                $login_error = "Your account is not approved yet!";
            }
        } else {
            $login_error = "Invalid Owner credentials!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - Car Access Hub</title>
<link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
<div class="login-container">
    <h2>Login</h2>
    <?php if ($login_error) echo "<p class='error'>$login_error</p>"; ?>

    <form method="POST" action="">
        <label for="username">Email</label>
        <input type="text" name="username" required>

        <label for="password">Password</label>
        <input type="password" name="password" required>

        <label for="usertype">Login as</label>
        <select name="usertype" required>
            <option value="">Select role</option>
            <option value="admin">Admin</option>
            <option value="customer">Customer</option>
            <option value="owner">Car Owner</option>
        </select>

        <button type="submit">Login</button>
    </form>

    <div class="links-row">
        <a class="btn-link" href="register.php">New Member? Register</a>
        <a class="btn-link" href="../index.php">Back to Home</a>
    </div>
</div>
</body>
</html>
