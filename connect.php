<?php
// Database configuration
$host = 'localhost';       // Replace with your database host
$dbname = 'pet_shop'; // Replace with your database name
$username = 'rucha'; // Replace with your database username
$password = 'rucha123'; // Replace with your database password

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


try {
    // Establish a PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    // Set PDO error mode to exception for better error handling
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Prepare the SQL statement with named placeholders
    $sql = "INSERT INTO booking (fullname, email, mobile, address, landmark, area, pincode, town, state, productname, quantity, payment, platform, upiId)
            VALUES (:fullname, :email, :mobile, :address, :landmark, :area, :pincode, :town, :state, :productname, :quantity, :payment, :platform, :upiId)";

    // Prepare the statement
    $stmt = $pdo->prepare($sql);

    // Bind parameters to statement
    $stmt->bindParam(':fullname', $_POST['fullname']);
    $stmt->bindParam(':email', $_POST['email']);
    $stmt->bindParam(':mobile', $_POST['mobile']);
    $stmt->bindParam(':address', $_POST['address']);
    $stmt->bindParam(':landmark', $_POST['landmark']);
    $stmt->bindParam(':area', $_POST['area']);
    $stmt->bindParam(':pincode', $_POST['pincode']);
    $stmt->bindParam(':town', $_POST['town']);
    $stmt->bindParam(':state', $_POST['state']);
    $stmt->bindParam(':productname', $productname);
    $stmt->bindParam(':quantity', $_POST['quantity']);
    $stmt->bindParam(':payment', $_POST['payment']);
    $stmt->bindParam(':platform', $_POST['platform']);
    $stmt->bindParam(':upiId', $_POST['upiId']);

    // Execute the statement
    $stmt->execute();

    echo "Order Placed Successfully.";
} catch (PDOException $e) {
    // Handle any errors during the connection or insertion
    echo "Error: " . $e->getMessage();
}
?>
