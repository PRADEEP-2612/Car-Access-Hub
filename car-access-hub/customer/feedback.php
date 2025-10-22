<?php
require "../config.php";
require "../includes/customer_header.php"; // header includes session_start()

$CID = $_SESSION['CID'] ?? 0;
if (!$CID) {
    header("Location: ../auth/login.php");
    exit();
}

// Handle feedback submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $BID = $_POST['BID'];
    $Rating = $_POST['Rating'];
    $Feedback = $_POST['Feedback'];

    $stmt = $conn->prepare("INSERT INTO Feedback_Details (BID, CID, Rating, Feedback) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiis", $BID, $CID, $Rating, $Feedback);
    if($stmt->execute()){
        echo "<p class='success-msg'>Feedback submitted successfully!</p>";
    } else {
        echo "<p class='error-msg'>Error: " . $conn->error . "</p>";
    }
}

// Fetch customer bookings
$bookings = $conn->prepare("
    SELECT b.BID, c.RegNo, c.Brand, c.Model 
    FROM Booking_Details b
    JOIN Car_Details c ON b.CAID = c.CAID
    WHERE b.CID = ?
    ORDER BY b.BDate DESC
");
$bookings->bind_param("i", $CID);
$bookings->execute();
$bookingsResult = $bookings->get_result();

// Fetch customer feedbacks
$feedbacks = $conn->prepare("
    SELECT f.FID, f.BID, f.Rating, f.Feedback, f.CreatedAt,
           c.RegNo, c.Brand, c.Model
    FROM Feedback_Details f
    JOIN Booking_Details b ON f.BID = b.BID
    JOIN Car_Details c ON b.CAID = c.CAID
    WHERE f.CID = ?
    ORDER BY f.FID DESC
");
$feedbacks->bind_param("i", $CID);
$feedbacks->execute();
$feedbackResult = $feedbacks->get_result();
?>

<style>
/* Main content */
main.content {
    width: 90%;
    margin: 20px auto;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Headings */
h1, h2 {
    text-align: center;
    color: #e81f23;
    margin: 20px 0;
}

/* Form Styling */
form {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    width: 100%;
    max-width: 600px;
    margin: 0 auto 40px;
    display: flex;
    flex-direction: column;
    gap: 15px;
}
form label {
    font-weight: 600;
    color: #333;
}
form input, form select, form textarea {
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
    width: 100%;
    box-sizing: border-box;
}
form textarea {
    resize: vertical;
    min-height: 80px;
}
form button {
    background: #e81f23;
    color: #fff;
    padding: 12px;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}
form button:hover {
    background: #c4161a;
}

/* Success/Error Messages */
.success-msg {
    text-align: center;
    color: green;
    font-weight: 600;
    margin-bottom: 10px;
}
.error-msg {
    text-align: center;
    color: red;
    font-weight: 600;
    margin-bottom: 10px;
}

/* Table Styling */
table {
    width: 100%;
    border-collapse: collapse;
    margin: 0 auto 40px;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    background: #fff;
}
th, td {
    padding: 12px 15px;
    text-align: center;
}
th {
    background-color: #e81f23;
    color: #fff;
    font-weight: 600;
    text-transform: uppercase;
}
tr:nth-child(even) {
    background-color: #f9f9f9;
}
tr:hover {
    background-color: #ffe5e5;
}

/* Responsive Table */
@media (max-width:768px){
    table, thead, tbody, th, td, tr { display:block; }
    thead { display:none; }
    tr { margin-bottom:15px; border-bottom:2px solid #e81f23; }
    td {
        text-align:right;
        padding-left:50%;
        position:relative;
    }
    td::before {
        content:attr(data-label);
        position:absolute;
        left:15px;
        width:45%;
        text-align:left;
        font-weight:600;
        color:#333;
    }
}
</style>

<main class="content">
    <h1>Submit Feedback</h1>
    <form method="post">
        <label>Select Booking</label>
        <select name="BID" required>
            <option value="">-- Select Booking --</option>
            <?php while($b = $bookingsResult->fetch_assoc()): ?>
                <option value="<?php echo $b['BID']; ?>">
                    <?php echo "Booking #" . $b['BID'] . " - " . htmlspecialchars($b['RegNo'] . " - " . $b['Brand'] . " " . $b['Model']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Rating (1-5)</label>
        <input type="number" name="Rating" min="1" max="5" required>

        <label>Feedback</label>
        <textarea name="Feedback" required></textarea>

        <button type="submit">Submit Feedback</button>
    </form>

    <h2>My Feedbacks</h2>
    <?php if($feedbackResult->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Booking ID</th>
                <th>Car</th>
                <th>Rating</th>
                <th>Feedback</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
        <?php while($f = $feedbackResult->fetch_assoc()): ?>
            <tr>
                <td data-label="Booking ID"><?php echo $f['BID']; ?></td>
                <td data-label="Car"><?php echo htmlspecialchars($f['RegNo'] . " - " . $f['Brand'] . " " . $f['Model']); ?></td>
                <td data-label="Rating"><?php echo $f['Rating']; ?> / 5</td>
                <td data-label="Feedback"><?php echo htmlspecialchars($f['Feedback']); ?></td>
                <td data-label="Date"><?php echo $f['CreatedAt']; ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p style="text-align:center;">No feedback submitted yet.</p>
    <?php endif; ?>
</main>

<?php require "../includes/footer.php"; ?>
