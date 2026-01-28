<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "EventTicket_db";

// $host="localhost";
// $user = "np03cs4a240259";
// $pass = "nluPZuf3Ji";
// $db="np03cs4a240259";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "database connected successfully";
} catch (PDOException $e) {
    die("connection failed: " . $e->getMessage());
}
