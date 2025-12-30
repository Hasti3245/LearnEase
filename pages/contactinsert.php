<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "learnease";
$conn = new mysqli($servername, $username, $password, $database);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$name = $_POST['name'];
$address = $_POST['address'];
$number = $_POST['number'];
$message = $_POST['message'];


$stmt = $conn->prepare("INSERT INTO contact (name, address, number, message) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssis", $name, $address, $number, $message);

if ($stmt->execute()) {

    header("Location: Home_page.php");
    exit(); 
} else {
    echo "Error: " . $stmt->error;
}


$stmt->close();
$conn->close();
?>
