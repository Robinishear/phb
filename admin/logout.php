<?php
// Start session and destroy it
session_start();
session_destroy();

// Redirect to the login page
header("Location: index.php");
exit();
?>
