<?php

include('../includes/db.php'); // Include your database connection file

// Directory to store uploaded images
$imageDir = '../uploads/';

// Handle form submission for CREATE and UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $course_name = htmlspecialchars($_POST['course_name']);
    $course_duration = htmlspecialchars($_POST['course_duration']);
    $course_rate = htmlspecialchars($_POST['course_rate']);
    $educational_qualification = htmlspecialchars($_POST['educational_qualification']);
    $course_details = htmlspecialchars($_POST['course_details']);
    $id = isset($_POST['id']) ? intval($_POST['id']) : null;

    // Handle image upload
    $imagePath = null;
    if (isset($_FILES['course_image']) && $_FILES['course_image']['error'] === UPLOAD_ERR_OK) {
        $imagePath = $imageDir . basename($_FILES['course_image']['name']);
        move_uploaded_file($_FILES['course_image']['tmp_name'], $imagePath);
    }

    if ($id) {
        // Update existing course
        $query = "UPDATE courses SET course_name=?, course_duration=?, course_rate=?, educational_qualification=?, course_details=?";
        $params = [$course_name, $course_duration, $course_rate, $educational_qualification, $course_details];

        if ($imagePath) {
            $query .= ", course_image=?";
            $params[] = $imagePath;
        }

        $query .= " WHERE id=?";
        $params[] = $id;

        $stmt = $conn->prepare($query);
        $stmt->execute($params);
    } else {
        // Insert new course
        $stmt = $conn->prepare("INSERT INTO courses (course_name, course_duration, course_rate, educational_qualification, course_details, course_image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$course_name, $course_duration, $course_rate, $educational_qualification, $course_details, $imagePath]);
    }

    header("Location: courses.php");
    exit;
}

// Handle DELETE
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM courses WHERE id=?");
    $stmt->execute([$id]);
    header("Location: courses.php");
    exit;
}

// Fetch all courses
$stmt = $conn->prepare("SELECT * FROM courses ORDER BY created_at DESC");
$stmt->execute();
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

 include'header.php'

?>      
        <!-- Google Fonts: Hind Siliguri -->
        <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">
        <!-- FontAwesome Icon -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        
        h2, h6 {
            font-weight: 700;
        }

        p {
            font-size: 16px;
        }
            marquee {
            font-weight: 500;
            font-size: 16px;
        }
    </style>
    <style>
                .carousel-item img {
                width: 100%;
                height: 600px;
                object-fit: container;
            }
            
            /* মোবাইল ডিভাইসের জন্য height কমিয়ে দিচ্ছি */
            @media (max-width: 576px) {
                .carousel-item img {
                    height: 200px;
                }
            
                .carousel-caption {
                    bottom: 10px;
                    padding: 10px;
                }
            
                .carousel-caption h1,
                .carousel-caption h6 {
                    font-size: 1rem;
                }
            }
            
            /* ট্যাবলেট ডিভাইসের জন্য */
            @media (min-width: 577px) and (max-width: 768px) {
                .carousel-item img {
                    height: 200px;
                }
            }

    </style>
    
    

        <!-- Carousel Start -->
        <div class="container-fluid px-0">
            <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
              
                <div class="carousel-inner" role="listbox">
                    <div class="carousel-item active">
                        <img src="img/carousel-1.jpg" class="img-fluid" alt="First slide">
                        <div class="carousel-caption">
                            <div class="container carousel-content">
                                <h6 class="text-secondary h4 animated fadeInUp bfont">
                               
                                </h6>
                              
                               
                            </div>                           
                        </div>                        
                    </div>
                    <div class="carousel-item">
                        <img src="img/carousel-2.jpg" class="img-fluid" alt="Second slide">
                        <div class="carousel-caption">
                            <div class="container carousel-content">
                                <h6 class="text-secondary h4 animated fadeInUp bfont">
                              
                                </h6>
                           
                                
                            </div>
                        </div>
                    </div>
                </div>
                
               
                
            </div>

        </div>
        <!-- Carousel End -->
        
            <!-- Admission and Notice Start -->
            <div class="container-fluid py-1 bg-primary text-white admission-section">
                        <div style="font-family: 'Hind Siliguri', sans-serif;" class="container">
                            <div class="row align-items-end">
                                <!-- Left Side: Admission Form Download -->
                                <div style="font-family: 'Hind Siliguri', sans-serif;" class="col-md-4 mb-md-0">
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <h5 class="mb-0">এডমিশন ফরম</h5>
                                        <a class="btn btn-danger px-1 py-1" href="./form.pdf" download>ডাউনলোড</a>
                                    </div>
                                </div>
                    
                                <!-- Right Side: Marquee Notice -->
                                <div class="col-md-8 marquee-container">
                                    <?php include 'notice.php'; ?>
                                </div>
                            </div>
                        </div>
            </div>




        
        <!-- About Section -->
        <div style="font-family: 'Hind Siliguri', sans-serif;" class="container my-5">
            <div class="row align-items-center border rounded p-4 shadow-sm">
                <!-- Text Section -->
                <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
                    <h6 class="text-primary">আমাদের সম্পর্কে</h6>
                    <h2 class="fw-bold mb-3">সর্বোচ্চ মানের ট্রেইনিং সল্যুশন এবং বিশ্বমানের কোর্স</h2>
                    <p class="mb-2">
                        আমাদের ট্রেইনিং ইনস্টিটিউট শিক্ষার্থীদের আইটি এবং অন্যান্য স্কিল ভিত্তিক প্রশিক্ষণ প্রদান করে।
                        এখানে শিক্ষার্থীরা প্র্যাকটিক্যাল অভিজ্ঞতার মাধ্যমে তাদের ক্যারিয়ার গড়তে পারে।
                    </p>
                    <p class="mb-4">
                        দক্ষতা অর্জনের পাশাপাশি তারা আধুনিক প্রযুক্তির ব্যবহার শিখে নিজেদের পেশাগত জীবন গড়ে তোলে।
                        আমরা প্রতিটি শিক্ষার্থীর জন্য একটি স্বপ্নপূরণের পথ তৈরি করি।
                    </p>
                    <a href="https://bytibd.com/frontend/registration.php" class="btn btn-primary"> 
                    রেজিস্ট্রেশন করুন
                    
                    </a>
                </div>
        
                <!-- Image Section -->
                <div class="col-lg-6 col-md-12 text-center">
                    <img src="img/about.png" alt="About Us Image" class="img-fluid rounded" style="max-height: 350px; object-fit: cover;">
                </div>
            </div>
        </div>
        
        <?php  include'news.php' ?>
        

        
        


        <!-- Courses Start -->
<div style="background-color:#f4f5f4;" class="container-fluid py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Success Institutes Card -->
            <div class="col-lg-3 col-md-6 wow fadeIn" data-wow-delay=".1s">
                <div class="card text-center bg-white text-black h-100 border-0 shadow-sm card-hover">
                    <div class="card-body">
                        <i class="fa fa-building fa-3x mb-3 text-primary"></i>
                        <h1 class="counter-value">2500</h1>
                        <h5 class="mt-3">Institutes</h5>
                    </div>
                </div>
            </div>

            <!-- Successful Students Card -->
            <div class="col-lg-3 col-md-6 wow fadeIn" data-wow-delay=".3s">
                <div class="card text-center bg-white text-black h-100 border-0 shadow-sm card-hover">
                    <div class="card-body">
                        <i class="fa fa-user-graduate fa-3x mb-3 text-primary"></i>
                        <h1 class="counter-value">78890</h1>
                        <h5 class="mt-3">Students</h5>
                    </div>
                </div>
            </div>

            <!-- Courses Card -->
            <div class="col-lg-3 col-md-6 wow fadeIn" data-wow-delay=".5s">
                <div class="card text-center bg-white text-black h-100 border-0 shadow-sm card-hover">
                    <div class="card-body">
                        <i class="fa fa-book-open fa-3x mb-3 text-primary"></i>
                        <h1 class="counter-value">450</h1>
                        <h5 class="mt-3">Courses</h5>
                    </div>
                </div>
            </div>

            <!-- Exam Card -->
            <div class="col-lg-3 col-md-6 wow fadeIn" data-wow-delay=".7s">
                <div class="card text-center bg-white text-black h-100 border-0 shadow-sm card-hover">
                    <div class="card-body">
                        <i class="fa fa-clipboard-check fa-3x mb-3 text-primary"></i>
                        <h1 class="counter-value">1200</h1>
                        <h5 class="mt-3">Exams</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<br> <br>

<div class="text-center">
    <h1>Our Courses</h1>
</div>
        
<div class="container mt-4">
    <hr>
    <div class="row" id="courses-container">
        <?php 
        $counter = 0; // Counter to limit courses displayed
        foreach ($courses as $course): 
            if ($counter >= 8) break; // Stop loop after showing 8 courses
            $counter++;
        ?>
            <div class="col-md-3 mb-4">
                <div class="card shadow-sm">
                    <?php if (!empty($course['course_image'])): ?>
                        <img src="<?= htmlspecialchars($course['course_image']) ?>" class="card-img-top" alt="Course Image" style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <img src="img/placeholder.png" class="card-img-top" alt="No Image" style="height: 200px; object-fit: cover;">
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($course['course_name']) ?></h5>
                        <!--<p class="card-text"><strong>Duration:</strong> <?= htmlspecialchars($course['course_duration']) ?></p>-->
                        <!--<p class="card-text"><strong>Rate:</strong> <?= htmlspecialchars($course['course_rate']) ?></p>-->
                        <!--<p class="card-text"><strong>Qualification:</strong> <?= htmlspecialchars($course['educational_qualification']) ?></p>-->
                        <!--<p class="card-text"><?= htmlspecialchars($course['course_details']) ?></p>-->
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Button to show all courses -->
    <div class="text-center mt-4">
        <a href="courses.php" class="btn btn-primary px-4 py-2">All Courses</a>
    </div>
</div>

<br> <br> <br>

<?php  include'tab-section.php' ?>

<?php  include'f-branches.php' ?>

<br> <br>

<!-- Sticky WhatsApp Button -->
<!--<a href="https://wa.me/8801618731038" target="_blank" class="whatsapp-sticky">-->
<!--    <img src="https://img.icons8.com/color/48/000000/whatsapp--v1.png" alt="WhatsApp Icon">-->
    
<!--</a>-->

<!-- Style for Sticky WhatsApp -->
<style>
    .whatsapp-sticky {
        position: fixed;
        bottom: 80px;
        right: 20px;
        z-index: 9999;
        background-color: #25D366;
        color: white;
        padding: 10px 10px;
        border-radius: 50px;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.3);
        text-decoration: none;
        font-weight: bold;
        transition: background-color 0.3s;
    }

    .whatsapp-sticky:hover {
        background-color: #1ebd5a;
        text-decoration: none;
    }

    .whatsapp-sticky img {
        width: 24px;
        height: 24px;
    }

    @media (max-width: 576px) {
        .whatsapp-sticky {
            padding: 8px 12px;
            font-size: 14px;
        }

        .whatsapp-sticky img {
            width: 20px;
            height: 20px;
        }
    }
</style>


<?php include'footer.php' ?> 