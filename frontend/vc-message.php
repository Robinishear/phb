<?php
include('../includes/db.php');

// VC message লোড
$stmt = $conn->query("SELECT * FROM `f-vcmessage` LIMIT 1");
$vc = $stmt->fetch();
?>

<link rel="stylesheet" href="css/custom.css">
<section class="vc-bg">
    <div class="container py-5">
        <div class="row align-items-start">
            <!-- Text Section -->
            <div class="col-md-8 mb-4 mb-md-0">
                <h4 class="mb-3"><?= htmlspecialchars($vc['title']) ?></h4>
                <hr>
                <p id="description"><?= nl2br(htmlspecialchars($vc['description'])) ?></p>
            </div>

            <!-- Image & Description2 Section -->
            <?php if (!empty($vc['image'])): ?>
            <div class="col-md-4 text-center">
                <img src="../uploads/<?= htmlspecialchars($vc['image']) ?>" alt="VC Image" class="vc-image-custom mb-3">
                
                <?php if (!empty($vc['description2'])): ?>
                    <p class="mt-2"><?= nl2br(htmlspecialchars($vc['description2'])) ?></p>
                <?php endif; ?>
                <span style="color: rgb(102, 186, 255); font-weight: 500;">Vice Chancellor</span>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>


