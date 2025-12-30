<?php
$servername = "localhost";
$username   = "DB_USERNAME";
$password   = "DB_PASSWORD";
$dbname     = "DB_NAME";

try {
    $conn = new PDO(
        "mysql:host=$servername;dbname=$dbname",
        $username,
        $password
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed");
}
?>
