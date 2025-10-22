<?php
require "../config.php";
require "../includes/customer_header.php";

$CID = $_SESSION['CID'];

// Fetch current customer details
$stmt = $conn->prepare("SELECT * FROM Customer_Details WHERE CID=?");
$stmt->bind_param("s", $CID);
$stmt->execute();
$customer = $stmt->get_result()->fetch_assoc();

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $Cname = $_POST['Cname'];
    $Email = $_POST['Email'];
    $Mobile = $_POST['Mobile'];
    $Password = $_POST['Password'];

    // Hash password if not empty
    if(!empty($Password)){
        $PasswordHash = password_hash($Password, PASSWORD_DEFAULT);
        $stmt2 = $conn->prepare("UPDATE Customer_Details SET Cname=?, Email=?, Mobile=?, Password=? WHERE CID=?");
        $stmt2->bind_param("sssss", $Cname, $Email, $Mobile, $PasswordHash, $CID);
    } else {
        $stmt2 = $conn->prepare("UPDATE Customer_Details SET Cname=?, Email=?, Mobile=? WHERE CID=?");
        $stmt2->bind_param("ssss", $Cname, $Email, $Mobile, $CID);
    }

    if($stmt2->execute()){
        $_SESSION['Cname'] = $Cname; // update session name
        echo "<p style='color:green;'>Profile updated successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error updating profile!</p>";
    }
}
?>
<main>
<h1>My Profile</h1>
<form method="post">
    <label>Name:</label>
    <input type="text" name="Cname" value="<?php echo htmlspecialchars($customer['Cname']); ?>" required>

    <label>Email:</label>
    <input type="text" name="Email" value="<?php echo htmlspecialchars($customer['Email']); ?>" required>

    <label>Mobile:</label>
    <input type="text" name="Mobile" value="<?php echo htmlspecialchars($customer['Mobile']); ?>" required>

    <label>New Password: <small>(leave blank to keep current)</small></label>
    <input type="password" name="Password">

    <button type="submit">Update Profile</button>
</form>
</main>
<?php require "../includes/footer.php"; ?>
