<?php
$host = 'localhost';
$db = 'bytibdco_maindb';
$user = 'bytibdco_maindb'; // Default user
$pass = 'bytibdco_maindb'; // Default password for localhost

try {
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>


