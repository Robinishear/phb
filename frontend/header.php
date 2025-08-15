<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bangladesh Youth Technical Institute - বাংলাদেশ যুব  কারিগরি  ইন্সটিটিউট
    
     </title> 
     
    
    
    <!-- Meta Description -->
    <meta name="description" content="Welcome Bangladesh Youth Technical Institute - বাংলাদেশ যুব কারিগরি ইন্সটিটিউ. Join us to stay updated with the best tech resources and opportunities.">
    
    <link rel="icon" type="image/png" href="/frontend/favicon.jpg">

    
    <!-- Meta Keywords -->
    <meta name="keywords" content="BYTIBD, Technology, Courses, Professional Growth, Tech Resources, Learning Platform">
    
    <!-- Meta Author -->
    <meta name="author" content="Masud Gaanwala">
    
    <!-- Open Graph Meta Tags for better social media sharing -->
    <meta property="og:title" content="Bangladesh Youth Technical Institute - BYTIBD">
    <meta property="og:description" content="Bangladesh Youth Technical Institute. Join our community for professional growth.">
    <meta property="og:image" content="/frontend/favicon.jpg">
    <meta property="og:url" content="https://www.bytibd.com">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Home - BYTIBD">
    <meta name="twitter:description" content="Explore the latest in technology, courses, and career opportunities with BYTIBD.">
    <meta name="twitter:image" content="path_to_image.jpg">
        
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/custom.css">

    
  
</head>
<body>

<?php
// PHP Code for Dynamic Navbar এখানে বসাবে
include('../includes/db.php');

$menus = $conn->query("SELECT * FROM `f-navmenu` ORDER BY parent_id ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);

$menu_tree = [];
foreach ($menus as $menu) {
    if ($menu['parent_id'] === null) {
        $menu_tree[$menu['id']] = $menu;
        $menu_tree[$menu['id']]['children'] = [];
    }
}
foreach ($menus as $menu) {
    if ($menu['parent_id'] !== null && isset($menu_tree[$menu['parent_id']])) {
        $menu_tree[$menu['parent_id']]['children'][] = $menu;
    }
}
?>

<style>
        .banner-home img {
            width: 100%;
            height: 180px;
            object-fit: container;
            display: block;
        }
        
        /* মোবাইলের জন্য */
        @media (max-width: 576px) {
            .banner-home img {
                height: 60px;
            }
        }
</style>

<div class="banner-home">
    <a href="index.php">
        <img src="img/banner.png" alt="">
    </a>
</div>
<!-- Sticky Responsive Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm header-menu-bd fw-bold header-menu-text-color">
    <div class="container-fluid">
        <!--<a class="navbar-brand d-flex align-items-center" href="https://bytibd.com/frontend/index.php">-->
        <!--    <img src="img/logo2.png" alt="Logo" width="30" height="30" class="d-inline-block align-text-top me-2">-->
        <!--    <span>BYTI</span>-->
        <!--</a>-->

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="mainNavbar">
            <ul class="navbar-nav mb-2 mb-lg-0">
                <?php foreach ($menu_tree as $menu): ?>
                    <?php if (empty($menu['children'])): ?>
                        <li class="nav-item ">
                            <a class="nav-link" href="<?= $menu['link'] ?>"><?= htmlspecialchars($menu['title']) ?></a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="dropdown<?= $menu['id'] ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <?= htmlspecialchars($menu['title']) ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdown<?= $menu['id'] ?>">
                                <?php foreach ($menu['children'] as $child): ?>
                                    <li><a class="dropdown-item" href="<?= $child['link'] ?>"><?= htmlspecialchars($child['title']) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Logo banner -->



<!-- Bootstrap JS Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
