<?php
require_once("../config.php"); // DB connection
$errors = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_type = $_POST['user_type']; // 'customer' or 'owner'

    if ($user_type === 'customer') {
        $cid    = trim($_POST['cid']);
        $cname  = trim($_POST['cname']);
        $cemail = trim($_POST['cemail']);
        $cmno   = trim($_POST['cmno']);
        $caddr  = trim($_POST['caddr']);
        $cpwd   = password_hash($_POST['cpwd'], PASSWORD_BCRYPT);

        $stmt = $conn->prepare("SELECT CID FROM Customer_Details WHERE CID=? OR CEmail=?");
        $stmt->bind_param("ss", $cid, $cemail);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $errors[] = "Customer ID or Email already exists.";
        } else {
            $stmt = $conn->prepare("INSERT INTO Customer_Details (CID, CPwd, Cname, Mno, CEmail, Addr, RDate, Status) VALUES (?, ?, ?, ?, ?, ?, CURDATE(), 'Pending')");
            $stmt->bind_param("ssssss", $cid, $cpwd, $cname, $cmno, $cemail, $caddr);
            if($stmt->execute()){
                header("Location: login.php?registered=1");
                exit();
            } else {
                $errors[] = "Database error: " . $stmt->error;
            }
        }

    } elseif ($user_type === 'owner') {
        $oid    = trim($_POST['oid']);
        $oname  = trim($_POST['oname']);
        $oemail = trim($_POST['oemail']);
        $omno   = trim($_POST['omno']);
        $oaddr  = trim($_POST['oaddr']);
        $opwd   = password_hash($_POST['opwd'], PASSWORD_BCRYPT);

        $stmt = $conn->prepare("SELECT OID FROM CarOwner_Details WHERE OID=? OR OEmail=?");
        $stmt->bind_param("ss", $oid, $oemail);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $errors[] = "Owner ID or Email already exists.";
        } else {
            $stmt = $conn->prepare("INSERT INTO CarOwner_Details (OID, OPwd, Oname, Mno, OEmail, Addr, RDate, Status) VALUES (?, ?, ?, ?, ?, ?, CURDATE(), 'Pending')");
            $stmt->bind_param("ssssss", $oid, $opwd, $oname, $omno, $oemail, $oaddr);
            if($stmt->execute()){
                header("Location: login.php?registered=1");
                exit();
            } else {
                $errors[] = "Database error: " . $stmt->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register | Car Access Hub</title>
<link rel="stylesheet" href="../assets/css/register.css">
<style>
.register-container { max-width:500px; margin:5% auto; padding:2rem; background:#f5f5f5; border-radius:10px; box-shadow:0 0 15px rgba(0,0,0,0.2);}
.register-container h2 { text-align:center; margin-bottom:1rem; color:#e81f23;}
.register-container input, .register-container select { width:100%; padding:0.75rem; margin-bottom:1rem; border-radius:5px; border:1px solid #ccc;}
.register-container button { width:100%; padding:0.75rem; background:#e81f23; color:#fff; border:none; border-radius:5px; font-size:1rem; cursor:pointer;}
.register-container .message { margin-bottom:1rem; text-align:center;}
.register-container .error { color:red;}
.register-container .success { color:green;}
</style>
</head>
<body>
<div class="register-container">
<h2>Register</h2>

<?php
if(!empty($errors)){
    foreach($errors as $error){
        echo "<div class='message error'>{$error}</div>";
    }
}
?>

<form method="POST" onsubmit="enableAllFields()">
  <label for="user_type">I am a:</label>
  <select name="user_type" required onchange="toggleFields(this.value)">
    <option value="">Select</option>
    <option value="customer">Customer</option>
    <option value="owner">Car Owner</option>
  </select>

  <!-- Customer Fields -->
  <div id="customerFields" style="display:none;">
    <input type="text" name="cid" placeholder="Customer ID">
    <input type="text" name="cname" placeholder="Full Name">
    <input type="email" name="cemail" placeholder="Email">
    <input type="text" name="cmno" placeholder="Mobile No">
    <input type="text" name="caddr" placeholder="Address">
    <input type="password" name="cpwd" placeholder="Password">
  </div>

  <!-- Owner Fields -->
  <div id="ownerFields" style="display:none;">
    <input type="text" name="oid" placeholder="Owner ID">
    <input type="text" name="oname" placeholder="Full Name">
    <input type="email" name="oemail" placeholder="Email">
    <input type="text" name="omno" placeholder="Mobile No">
    <input type="text" name="oaddr" placeholder="Address">
    <input type="password" name="opwd" placeholder="Password">
  </div>

  <button type="submit">Register</button>
</form>
</div>

<script>
function toggleFields(value){
    const customerFields = document.getElementById('customerFields');
    const ownerFields = document.getElementById('ownerFields');

    if(value=='customer'){
        customerFields.style.display='block';
        ownerFields.style.display='none';
        customerFields.querySelectorAll('input').forEach(i => { i.required = true; i.disabled = false; });
        ownerFields.querySelectorAll('input').forEach(i => { i.required = false; i.disabled = true; });
    } else if(value=='owner'){
        ownerFields.style.display='block';
        customerFields.style.display='none';
        ownerFields.querySelectorAll('input').forEach(i => { i.required = true; i.disabled = false; });
        customerFields.querySelectorAll('input').forEach(i => { i.required = false; i.disabled = true; });
    } else {
        customerFields.style.display='none';
        ownerFields.style.display='none';
        customerFields.querySelectorAll('input').forEach(i => { i.required = false; i.disabled = true; });
        ownerFields.querySelectorAll('input').forEach(i => { i.required = false; i.disabled = true; });
    }
}

// Enable all fields before submit to avoid hidden field issue
function enableAllFields(){
    document.querySelectorAll('#customerFields input, #ownerFields input').forEach(i => i.disabled = false);
}
</script>
</body>
</html>
