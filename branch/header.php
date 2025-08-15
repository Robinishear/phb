
<?php
include('../includes/db.php');

// Fetch the latest description from your notices or other relevant table
$stmt = $conn->prepare("SELECT description FROM notices ORDER BY created_at DESC LIMIT 1");
$stmt->execute();
$notice = $stmt->fetch(PDO::FETCH_ASSOC);
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Branch Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    
    /* Sidebar Styles */
      <style>
          .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 200px;
            background-color: #343a40;
            padding-top: 10px;
            z-index: 1000;
            transform: translateX(-100%);
            transition: transform 0.3s ease-in-out;
        }
        
        /* যখন show class active হবে তখন দেখাবে */
        .sidebar.show {
            transform: translateX(0);
        }

      </style>
    
</head>

<body>

<!-- Navbar (Top Navigation) -->
<nav class="navbar navbar-expand-xl navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="../branch/dashboard.php">Branch Dashboard</a>

        <!-- Toggle Button -->
        <button class="navbar-toggler d-block" type="button">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <!-- Navbar Links -->
            </ul>

            <div class="text-white">
                <!-- Marquee for Description -->
                <?php if ($notice): ?>
                    <marquee behavior="scroll" direction="left" scrollamount="5">
                        <?= htmlspecialchars($notice['description']) ?>
                    </marquee>
                <?php else: ?>
                    No description available.
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Custom CSS -->
<style>
    @media (max-width: 1100px) {
        .navbar-toggler {
            display: block !important;
        }
    }
</style>


<!-- Sidebar -->
<div class="sidebar" id="sidebar">
        <ul class="nav flex-column">
            <br> <br>
            
            <li class="nav-item">
                <a class="nav-link" href="profile.php">Profile</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="student-register.php">New Student</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="student-list.php">Student List</a>
            </li> 
            
            <li class="nav-item">
                <a class="nav-link" href="question.php">Exam Question</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="suggestion.php">Exam Suggestion</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="omr.php">OMR Sheet</a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link" href="#">Update Password</a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link" href="logout.php">Logout</a>
            </li>
        </ul>
</div>

<!-- JS File *************************************-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Navigation JS *******************************-->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const sidebar = document.getElementById("sidebar");
        const navbarToggler = document.querySelector(".navbar-toggler");

        navbarToggler.addEventListener("click", function () {
            sidebar.classList.toggle("show");
        });

        // Close the sidebar when clicking outside
        document.addEventListener("click", function (event) {
            if (!sidebar.contains(event.target) && !navbarToggler.contains(event.target)) {
                sidebar.classList.remove("show");
            }
        });
    });
</script>
