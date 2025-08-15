<?php
include('../includes/db.php');

$id = $_GET['id'];

// Fetch and delete associated file
$stmt = $conn->prepare("SELECT pdf_file FROM notices WHERE id = ?");
$stmt->execute([$id]);
$notice = $stmt->fetch(PDO::FETCH_ASSOC);

if ($notice) {
    unlink('../../uploads/' . $notice['pdf_file']);
}

// Delete notice from database
$stmt = $conn->prepare("DELETE FROM notices WHERE id = ?");
$stmt->execute([$id]);

header("Location: notice.php");
exit();
?>
