<?php
include('../includes/owner_header.php');
require('../config.php');

if($_SERVER['REQUEST_METHOD']=='POST'){
    $RegNo = $_POST['RegNo'];
    $Alocation = $_POST['Alocation'];
    $CACategory = $_POST['CACategory'];
    $Brand = $_POST['Brand'];
    $Model = $_POST['Model'];
    $YOM = $_POST['YOM'];
    $Colour = $_POST['Colour'];
    $SCapacity = $_POST['SCapacity'];
    $RCStatus = $_POST['RCStatus'];
    $InsStatus = $_POST['InsStatus'];
    $ABag = $_POST['ABag'];
    $FType = $_POST['FType'];
    $MCharge = $_POST['MCharge'];
    $Charges = $_POST['Charges'];
    $RDate = date('Y-m-d');
    $Status = $_POST['Status'];

    $image = '';
    if(isset($_FILES['CarImage']) && $_FILES['CarImage']['error']==0){
        $image = time().'_'.$_FILES['CarImage']['name'];
        move_uploaded_file($_FILES['CarImage']['tmp_name'], "../uploads/cars/".$image);
    }

    $stmt = $conn->prepare("
        INSERT INTO Car_Details 
        (OID, RegNo, Alocation, CACategory, Brand, Model, YOM, Colour, SCapacity, RCStatus, InsStatus, ABag, FType, CarImage, MCharge, Charges, RDate, Status)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
    ");
    $stmt->bind_param("ssssssssissssssdds", $oid, $RegNo, $Alocation, $CACategory, $Brand, $Model, $YOM, $Colour, $SCapacity, $RCStatus, $InsStatus, $ABag, $FType, $image, $MCharge, $Charges, $RDate, $Status);
    $stmt->execute();
    header("Location: my_cars.php");
    exit();
}
?>

<style>
    h2 {
        color: #e81f23;
        text-align: center;
        margin-bottom: 20px;
    }

    form {
        width: 90%;
        max-width: 900px;
        margin: 0 auto;
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td {
        padding: 10px;
        vertical-align: middle;
    }

    label {
        font-weight: 500;
    }

    input[type="text"],
    input[type="number"],
    input[type="file"],
    select {
        width: 100%;
        padding: 8px 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 14px;
    }

    button.btn {
        background: #e81f23;
        color: #fff;
        font-weight: 600;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin-top: 10px;
        transition: background 0.3s ease;
    }

    button.btn:hover {
        background: #c4161a;
    }

    /* Responsive */
    @media (max-width: 768px) {
        table, td {
            display: block;
            width: 100%;
        }
        td {
            margin-bottom: 10px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
    }
</style>

<h2>Add New Car</h2>
<form method="POST" enctype="multipart/form-data">
    <table>
        <tr>
            <td><label>RegNo:</label></td>
            <td><input type="text" name="RegNo" required></td>
        </tr>
        <tr>
            <td><label>Available Location:</label></td>
            <td><input type="text" name="Alocation" required></td>
        </tr>
        <tr>
            <td><label>Car Category:</label></td>
            <td><input type="text" name="CACategory" required></td>
        </tr>
        <tr>
            <td><label>Brand:</label></td>
            <td><input type="text" name="Brand" required></td>
        </tr>
        <tr>
            <td><label>Model:</label></td>
            <td><input type="text" name="Model" required></td>
        </tr>
        <tr>
            <td><label>Year of Manufacture:</label></td>
            <td><input type="text" name="YOM"></td>
        </tr>
        <tr>
            <td><label>Colour:</label></td>
            <td><input type="text" name="Colour"></td>
        </tr>
        <tr>
            <td><label>Seating Capacity:</label></td>
            <td><input type="number" name="SCapacity"></td>
        </tr>
        <tr>
            <td><label>RC Status:</label></td>
            <td><input type="text" name="RCStatus"></td>
        </tr>
        <tr>
            <td><label>Insurance Status:</label></td>
            <td><input type="text" name="InsStatus"></td>
        </tr>
        <tr>
            <td><label>Air Bag:</label></td>
            <td><input type="text" name="ABag"></td>
        </tr>
        <tr>
            <td><label>Fuel Type:</label></td>
            <td><input type="text" name="FType"></td>
        </tr>
        <tr>
            <td><label>Minimum Charge:</label></td>
            <td><input type="number" step="0.01" name="MCharge"></td>
        </tr>
        <tr>
            <td><label>Charge per Km:</label></td>
            <td><input type="number" step="0.01" name="Charges"></td>
        </tr>
        <tr>
            <td><label>Car Image:</label></td>
            <td><input type="file" name="CarImage"></td>
        </tr>
        <tr>
            <td><label>Status:</label></td>
            <td>
                <select name="Status">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align:center;">
                <button type="submit" class="btn">Add Car</button>
            </td>
        </tr>
    </table>
</form>

<?php include('../includes/footer.php'); ?>
