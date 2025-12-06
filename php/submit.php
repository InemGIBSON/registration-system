<?php

$servername = "mysql";
$username = "root";
$password = "rootpassword";
$dbname = "registration_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$fullname = $_POST['fullname'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$gender = $_POST['gender'] ?? '';

$stmt = $conn->prepare("INSERT INTO registrations (fullname, email, phone, gender) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $fullname, $email, $phone, $gender);

if ($stmt->execute()) {
    echo "<h2 style='text-align:center; color:green;'>Registration successful!</h2>";
} else {
    echo "<h2 style='text-align:center; color:red;'>Error: " . $stmt->error . "</h2>";
}

$stmt->close();
$conn->close();
?>
