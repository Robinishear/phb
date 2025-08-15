<?php 
include('../includes/db.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Update the student record, setting papers_allowed to 1
    $stmt = $conn->prepare("UPDATE students SET papers_allowed = 1 WHERE id = ?");
    $stmt->execute([$id]);

    // Redirect back to student list with success message
    header("Location: student-list.php?msg=AllowedSuccessfully");
    exit;
}
?>
