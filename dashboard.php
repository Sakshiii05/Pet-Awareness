<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Database configuration
$host = 'localhost';
$db   = 'pet_shop';
$user = 'rucha';
$pass = 'rucha123';

// Create a new MySQLi connection
$conn = new mysqli($host, $user, $pass, $db);

// Check for connection errors
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Retrieve the user's bookings along with the new fields
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT id, created_at, quantity, fullname, email, mobile, address, landmark, area, pincode, town, state, productname, payment, platform, upiId 
                        FROM booking WHERE id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <style>
        body {
            background-color: #ffffff;
            color: #2e7d32;
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h1 {
            color: #2e7d32;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #2e7d32;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #a5d6a7;
        }
        tr:nth-child(even) {
            background-color: #e8f5e9;
        }
    </style>
</head>
<body>
    <h1>Welcome to Your Dashboard</h1>
    <h2>Your Booking History</h2>
    <table>
        <tr>
            <th>Booking ID</th>
            <th>Date</th>
            <th>Quantity</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Address</th>
            <th>Product Name</th>
            <th>Payment Method</th>
            <th>Platform</th>
            <th>UPI ID</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td>#<?php echo htmlspecialchars($row['id']); ?></td>
            <td><?php echo htmlspecialchars(date('d M Y, h:i A', strtotime($row['created_at']))); ?></td>
            <td><?php echo htmlspecialchars($row['quantity']); ?></td>
            <td><?php echo htmlspecialchars($row['fullname']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['mobile']); ?></td>
            <td><?php echo htmlspecialchars($row['address'] . ', ' . $row['landmark'] . ', ' . $row['area'] . ', ' . $row['town'] . ', ' . $row['state'] . ' - ' . $row['pincode']); ?></td>
            <td><?php echo htmlspecialchars($row['productname']); ?></td>
            <td><?php echo htmlspecialchars($row['payment']); ?></td>
            <td><?php echo htmlspecialchars($row['platform']); ?></td>
            <td><?php echo htmlspecialchars($row['upi_id']); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
