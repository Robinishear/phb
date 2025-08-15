<?php
include('../includes/db.php');

// ব্রাঞ্চের সব ডেটা নিয়ে আসা
$stmt = $conn->prepare("SELECT * FROM branches ORDER BY branch_id DESC");
$stmt->execute();
$branches = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

<style>
    .branch-card {
        background-color: #fff;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 5px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        height: 100%;
    }
    .branch-card img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 8px;
    }
</style>

<div class="container my-5">
    <h2 class="text-center mb-4">Our Branches</h2>
    <hr>

    <!-- Swiper container -->
    <div class="swiper mySwiper">
        <div class="swiper-wrapper">
            <?php foreach ($branches as $branch): ?>
                <div class="swiper-slide">
                    <div class="branch-card">
                        <img src="../<?php echo htmlspecialchars($branch['institute_photo']); ?>" alt="Institute">
                        <h5 class="mt-2"><?php echo htmlspecialchars($branch['institute_name']); ?></h5>
                        <p><strong>Director:</strong> <?php echo htmlspecialchars($branch['director_name']); ?></p>
                        
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Swiper Init -->
<script>
    var swiper = new Swiper(".mySwiper", {
        slidesPerView: 4,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 3000,
        },
        breakpoints: {
            0: {
                slidesPerView: 1,
            },
            576: {
                slidesPerView: 2,
            },
            768: {
                slidesPerView: 3,
            },
            992: {
                slidesPerView: 4,
            }
        }
    });
</script>

