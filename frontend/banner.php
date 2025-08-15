<?php
include '../includes/db.php';
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .carousel-item {
              transition: opacity 1s ease-in-out; /* Smooth fade effect */
          }
        .carousel-item img {
            width: 100%;
            height: auto;
            max-height: 650px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<div class="fluid-container">
    <div id="bannerCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner">
            <?php
            $stmt = $conn->query("SELECT * FROM `f-banner` ORDER BY id DESC");
            $banners = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($banners as $index => $banner):
                $active = $index === 0 ? 'active' : '';
            ?>
                <div class="carousel-item <?= $active ?>">
                    <img src="../uploads/<?= htmlspecialchars($banner['image']) ?>" class="d-block w-100" alt="<?= htmlspecialchars($banner['title']) ?>">
                    <div class="carousel-caption d-none d-md-block">
                        <!-- <h5><?= htmlspecialchars($banner['title']) ?></h5> -->
                    </div>
                </div>
            <?php endforeach; ?>
        </div>




<!-- Autoplay স্ক্রিপ্ট (অতিরিক্তভাবে দিলাম যেন নিশ্চিতভাবে কাজ করে) -->
<script>
    const carousel = document.querySelector('#bannerCarousel');
    const bsCarousel = new bootstrap.Carousel(carousel, {
        interval: 3000, // 3 সেকেন্ডে একবার পরিবর্তন
        ride: 'carousel',
        pause: false,
        wrap: true
    });
</script>

