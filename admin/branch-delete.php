<?php
// Include database connection
include('../includes/db.php');

// Initialize a variable to hold the delete message
$delete_message = '';

// Check if 'id' parameter is passed in the URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $branch_id = intval($_GET['id']);

    // Fetch the branch to delete associated files
    $stmt = $conn->prepare("SELECT director_photo, nid_photo, signature_photo, institute_photo FROM branches WHERE branch_id = ?");
    $stmt->execute([$branch_id]);
    $branch = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($branch) {
        // Define the directory where files are stored
        $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/branch/';

        // Delete associated files if they exist
        if ($branch['director_photo'] && file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $branch['director_photo'])) {
            unlink($_SERVER['DOCUMENT_ROOT'] . '/' . $branch['director_photo']);
        }
        if ($branch['nid_photo'] && file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $branch['nid_photo'])) {
            unlink($_SERVER['DOCUMENT_ROOT'] . '/' . $branch['nid_photo']);
        }
        if ($branch['signature_photo'] && file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $branch['signature_photo'])) {
            unlink($_SERVER['DOCUMENT_ROOT'] . '/' . $branch['signature_photo']);
        }
        if ($branch['institute_photo'] && file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $branch['institute_photo'])) {
            unlink($_SERVER['DOCUMENT_ROOT'] . '/' . $branch['institute_photo']);
        }

        // Delete the branch from the database
        $delete_stmt = $conn->prepare("DELETE FROM branches WHERE branch_id = ?");
        $delete_stmt->execute([$branch_id]);

        // Set success message
        $delete_message = "Branch deleted successfully.";
    } else {
        // Set error message if branch not found
        $delete_message = "Branch not found.";
    }
}
