<?php

session_start();

// If the admin is not logged in, redirect to login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}


include('../includes/db.php');

// Check if ID is provided
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Update the certificate_approved field
    $stmt = $conn->prepare("UPDATE students SET certificate_approved = 1 WHERE id = ?");
    $stmt->execute([$id]);
    
    // Redirect back to student list with success message
    header("Location: student-list.php?approval=success");
    exit();
} else {
    // Redirect if no ID is provided
    header("Location: student-list.php?error=missing_id");
    exit();
}
?>
