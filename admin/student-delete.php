<?php
include('../includes/db.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $deleted = $stmt->execute([$id]);

    if ($deleted) {
        header("Location: student-list.php?msg=Student deleted successfully");
        exit;
    } else {
        echo "Error deleting student.";
    }
} else {
    echo "Invalid request.";
}
?>
