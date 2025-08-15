<?php
include('../includes/db.php');

// ডেটা লোড
$about = $conn->query("SELECT * FROM `f-about` LIMIT 1")->fetch();
?>

<!-- Google Fonts: Poppins -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<!-- About Section -->
<div class="container py-5">
    <?php if (!empty($about['title'])): ?>
        <div class="row">
            <div class="col-12">
                <h2 class="about-title"><?= htmlspecialchars($about['title']) ?></h2>
                <hr class="about-hr">
            </div>
        </div>
    <?php endif; ?>

    <div class="row align-items-center">
        <?php if (!empty($about['image'])): ?>
        <div class="col-md-6 mb-4 mb-md-0 text-center">
            <img src="../uploads/<?= $about['image'] ?>" alt="About Image" class="about-image shadow">
        </div>
        <?php endif; ?>

        <div class="col-md-6 shadow p-3 about-description">
            <?php if (!empty($about['description'])): ?>
                <p class="text-muted" style="text-align: justify;"><?= nl2br(htmlspecialchars($about['description'])) ?></p>
            <?php endif; ?>

            <div class="mt-4">
                <a href="https://bup.edu.bd/about" class="btn btn-primary about-btn px-4 py-2">Find More</a>
            </div>
        </div>
    </div>
</div>



