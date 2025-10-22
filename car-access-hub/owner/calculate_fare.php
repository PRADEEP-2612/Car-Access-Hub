<?php
include('../includes/owner_header.php');
require('../config.php');

$oid = $_SESSION['OID'];

// Validate BID
$BID = isset($_GET['BID']) ? intval($_GET['BID']) : 0;
if ($BID <= 0) {
    echo "<p style='color:red; text-align:center;'>Invalid Booking ID.</p>";
    exit;
}

// Fetch booking info
$stmt = $conn->prepare("
    SELECT b.*, c.RegNo, c.Brand, c.Model, c.MCharge, c.Charges, cu.Cname
    FROM Booking_Details b
    JOIN Car_Details c ON b.CAID=c.CAID
    JOIN customer_details cu ON b.CID=cu.CID
    WHERE b.BID=? AND c.OID=?
");
$stmt->bind_param("ii", $BID, $oid);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

if (!$booking) {
    echo "<p style='color:red; text-align:center;'>Booking not found.</p>";
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $TKilometers = floatval($_POST['TKilometers']);
    $WCharges = floatval($_POST['WCharges']);
    $OCharges = floatval($_POST['OCharges']);

    $MCharge = floatval($booking['MCharge']);
    $Charges = floatval($booking['Charges']);

    $TCharges = max($MCharge, $TKilometers * $Charges);
    $GTotal = $TCharges + $WCharges + $OCharges;

    $stmt2 = $conn->prepare("INSERT INTO FareCalculation_Details 
        (BID,Cname,CAID,RegNo,MCharge,Charges,TKilometers,TCharges,WCharges,OCharges,GTotal)
        VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    $stmt2->bind_param(
        "sisdddddddd",
        $BID,
        $booking['Cname'],
        $booking['CAID'],
        $booking['RegNo'],
        $MCharge,
        $Charges,
        $TKilometers,
        $TCharges,
        $WCharges,
        $OCharges,
        $GTotal
    );

    if ($stmt2->execute()) {
        echo "<p style='color:green; text-align:center;'>Fare details saved successfully!</p>";
    } else {
        echo "<p style='color:red; text-align:center;'>Error: ".$conn->error."</p>";
    }
}
?>

<style>
main.content {
    width: 95%;
    max-width: 600px;
    margin: 20px auto;
    font-family: Arial, sans-serif;
}
h1 { text-align: center; color: #e81f23; margin-bottom: 20px; }
form { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 12px rgba(0,0,0,0.1); display: flex; flex-direction: column; gap: 15px; }
form label { font-weight: 600; color: #333; }
form input { padding: 10px; border-radius: 6px; border: 1px solid #ccc; font-size: 14px; width: 100%; }
form button { background: #e81f23; color: #fff; padding: 12px; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; transition: background 0.3s; }
form button:hover { background: #c4161a; }
input[readonly] { background: #f1f1f1; }
</style>

<main class="content">
<h1>Calculate Fare for Booking #<?php echo $booking['BID']; ?></h1>

<form method="post" id="fareForm">
    <label>Customer</label>
    <input type="text" value="<?php echo htmlspecialchars($booking['Cname']); ?>" readonly>

    <label>Car</label>
    <input type="text" value="<?php echo htmlspecialchars($booking['Brand'].' '.$booking['Model'].' ('.$booking['RegNo'].')'); ?>" readonly>

    <label>Minimum Charge (MCharge)</label>
    <input type="number" name="MCharge" value="<?php echo $booking['MCharge']; ?>" readonly>

    <label>Charge per Km</label>
    <input type="number" name="Charges" value="<?php echo $booking['Charges']; ?>" readonly>

    <label>Travelled Kilometers</label>
    <input type="number" step="0.01" name="TKilometers" id="TKilometers" required>

    <label>Total Charges (Calculated)</label>
    <input type="number" step="0.01" id="TCharges" readonly>

    <label>Waiting Charges</label>
    <input type="number" step="0.01" name="WCharges" id="WCharges" value="0">

    <label>Other Charges</label>
    <input type="number" step="0.01" name="OCharges" id="OCharges" value="0">

    <label>Grand Total</label>
    <input type="number" step="0.01" id="GTotal" readonly>

    <button type="submit">Submit Fare</button>
</form>
</main>

<script>
// JS to auto-calculate charges
const MCharge = parseFloat(<?php echo $booking['MCharge']; ?>);
const Charges = parseFloat(<?php echo $booking['Charges']; ?>);

const TKilometers = document.getElementById('TKilometers');
const WCharges = document.getElementById('WCharges');
const OCharges = document.getElementById('OCharges');
const TCharges = document.getElementById('TCharges');
const GTotal = document.getElementById('GTotal');

function calculateFare() {
    const tk = parseFloat(TKilometers.value) || 0;
    const w = parseFloat(WCharges.value) || 0;
    const o = parseFloat(OCharges.value) || 0;

    const tCharge = Math.max(MCharge, tk * Charges);
    const grandTotal = tCharge + w + o;

    TCharges.value = tCharge.toFixed(2);
    GTotal.value = grandTotal.toFixed(2);
}

TKilometers.addEventListener('input', calculateFare);
WCharges.addEventListener('input', calculateFare);
OCharges.addEventListener('input', calculateFare);
</script>

<?php include('../includes/footer.php'); ?>
