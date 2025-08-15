<?php
include('../includes/db.php');

// সব নিউজ রিড করে আনা
$newsList = $conn->query("SELECT * FROM `f-news` ORDER BY id DESC")->fetchAll();
?>

<style>
    .news-card {
        transition: transform 0.3s ease-in-out;
    }
    .news-card:hover {
        transform: scale(1.02);
    }
    .news-img {
        height: 250px;
        object-fit: container;
        border-radius: 5px 5px 0 0;
    }
    @media (max-width: 576px) {
        .news-img {
            height: 200px;
        }
        .card-title {
            font-size: 1.1rem;
        }
        .card-text {
            font-size: 0.95rem;
        }
    }
</style>


<div class="container my-5">
    <div class="row">
        <?php if (!empty($newsList)): ?>
            <?php foreach ($newsList as $index => $news): ?>
                <?php 
                    // ডেসক্রিপশন কাটা (২৫ শব্দ পর্যন্ত)
                    $description_words = explode(" ", strip_tags($news['description']));
                    $short_description = implode(" ", array_slice($description_words, 0, 25));
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm news-card">
                        <?php if (!empty($news['image'])): ?>
                            <img src="../uploads/<?= htmlspecialchars($news['image']) ?>" class="card-img-top news-img" alt="News Image">
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($news['title']) ?></h5>
                            <p class="card-text"><?= $short_description ?>...</p>
                            <div class="mt-auto">
                                
                                <!-- Read More Button -->
                                <button type="button" class="btn btn-sm btn-outline-primary mt-2" data-bs-toggle="modal" data-bs-target="#newsModal<?= $index ?>">
                                    Read More
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="newsModal<?= $index ?>" tabindex="-1" aria-labelledby="newsModalLabel<?= $index ?>" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="newsModalLabel<?= $index ?>"><?= htmlspecialchars($news['title']) ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <?= nl2br(htmlspecialchars($news['description'])) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <p>No news found.</p>
            </div>
        <?php endif; ?>
    </div>
</div>


