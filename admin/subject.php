<?php
session_start();

// If the admin is not logged in, redirect to login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}
?>

<?php include'header.php'?>;

<!-- Add some padding to prevent content from being hidden under the navbar -->
<div class="container mt-5 pt-4">
    <h3>Subject List</h3>
    
</div>

    

 

<?php include'footer.php'?>;