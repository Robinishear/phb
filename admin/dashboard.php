<?php
session_start();

// If the admin is not logged in, redirect to login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}
?>

<?php include'header.php'?>

<!-- Add some padding to prevent content from being hidden under the navbar -->
<div style="margin-left: 10px;" class="main-container mt-2">
    <h3>Welcome to the Admin Dashboard</h3>
    <p>Hello, [User]!</p>
</div>

    

 

<?php include'footer.php'?>