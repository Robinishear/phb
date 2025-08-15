<?php
include('../includes/db.php');

$id = $_GET['id'];

// Fetch and delete associated PDF file
$stmt = $conn->prepare("SELECT pdf_file FROM omr WHERE id = ?");
$stmt->execute([$id]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);
unlink('uploads/' . $record['pdf_file']);

// Delete record from database
$stmt = $conn->prepare("DELETE FROM omr WHERE id = ?");
$stmt->execute([$id]);

header("Location: omr.php");
exit();
?>
