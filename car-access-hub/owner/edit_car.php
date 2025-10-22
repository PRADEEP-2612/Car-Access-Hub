<?php
include('../includes/owner_header.php');
require('../config.php');

$id = $_GET['id'] ?? 0;

// Fetch car
$stmt = $conn->prepare("SELECT * FROM Car_Details WHERE CAID=? AND OID=?");
$stmt->bind_param("is", $id, $oid);
$stmt->execute();
$car = $stmt->get_result()->fetch_assoc();
if(!$car){ echo "Car not found"; exit; }

if($_SERVER['REQUEST_METHOD']=='POST'){
    $RegNo = $_POST['RegNo'];
    $Alocation = $_POST['Alocation'];
    $Brand = $_POST['Brand'];
    $Model = $_POST['Model'];
    $Status = $_POST['Status'];

    $image = $car['CarImage'];
    if(isset($_FILES['CarImage']) && $_FILES['CarImage']['error']==0){
        $image = time().'_'.$_FILES['CarImage']['name'];
        move_uploaded_file($_FILES['CarImage']['tmp_name'], "../uploads/cars/".$image);
    }

    $stmt = $conn->prepare("UPDATE Car_Details SET RegNo=?, Alocation=?, Brand=?, Model=?, CarImage=?, Status=? WHERE CAID=? AND OID=?");
    $stmt->bind_param("ssssssii", $RegNo, $Alocation, $Brand, $Model, $image, $Status, $id, $oid);
    $stmt->execute();
    header("Location: my_cars.php");
    exit();
}
?>

<h2>Edit Car</h2>
<form method="POST" enctype="multipart/form-data">
<label>RegNo:</label><input type="text" name="RegNo" value="<?php echo htmlspecialchars($car['RegNo']);?>">
<label>Available Location:</label><input type="text" name="Alocation" value="<?php echo htmlspecialchars($car['Alocation']);?>">
<label>Brand:</label><input type="text" name="Brand" value="<?php echo htmlspecialchars($car['Brand']);?>">
<label>Model:</label><input type="text" name="Model" value="<?php echo htmlspecialchars($car['Model']);?>">
<label>Car Image:</label><input type="file" name="CarImage">
<label>Status:</label>
<select name="Status">
<option value="Active" <?php if($car['Status']=='Active') echo 'selected';?>>Active</option>
<option value="Inactive" <?php if($car['Status']=='Inactive') echo 'selected';?>>Inactive</option>
</select>
<button type="submit" class="btn">Update Car</button>
</form>

<?php include('../includes/footer.php'); ?>
