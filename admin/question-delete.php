<?php
// Include database connection
include('../includes/db.php');

$id = $_GET['id'];

// Fetch and delete the associated PDF file
$stmt = $conn->prepare("SELECT pdf_file FROM questions WHERE id = ?");
$stmt->execute([$id]);
$question = $stmt->fetch(PDO::FETCH_ASSOC);

unlink('uploads/' . $question['pdf_file']);

// Delete the question from the database
$stmt = $conn->prepare("DELETE FROM questions WHERE id = ?");
$stmt->execute([$id]);

// Redirect back to question.php
header("Location: question.php");
exit();
?>
