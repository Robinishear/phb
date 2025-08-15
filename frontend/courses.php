<?php
include('../includes/db.php'); // Include your database connection file

// Directory to store uploaded images
$imageDir = '../uploads/';

// Handle form submission for CREATE and UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Courses</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        .card {
            height: 100%; /* Ensure cards stretch to the same height */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .card img {
            height: 200px; /* Fixed height for images */
            object-fit: cover; /* Ensures images fit without distortion */
        }
        .card-body {
            flex-grow: 1; /* Ensures body takes remaining space */
        }
    </style>

</head>
<body>
<?php include 'header.php'; ?>
<div class="container mt-4">
    <hr>
    <!-- List of courses -->
    <div class="row" id="courses-container">
        <?php foreach ($courses as $course): ?>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <?php if (!empty($course['course_image'])): ?>
                        <img src="<?= htmlspecialchars($course['course_image']) ?>" class="card-img-top" alt="Course Image">
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($course['course_name']) ?></h5>
                        <p class="card-text"><strong>Duration:</strong> <?= htmlspecialchars($course['course_duration']) ?></p>
                        <p class="card-text"><strong>Rate:</strong> <?= htmlspecialchars($course['course_rate']) ?></p>
                        <p class="card-text"><strong>Qualification:</strong> <?= htmlspecialchars($course['educational_qualification']) ?></p>
                        <p class="card-text"><?= htmlspecialchars($course['course_details']) ?></p>
                       
                        
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
$(document).ready(function() {
    let courses = <?= json_encode($courses) ?>;
    let offset = 8; // Number of courses to display initially

    $(window).scroll(function() {
        if ($(window).scrollTop() + $(window).height() >= $(document).height()) {
            loadMoreCourses();
        }
    });

    function loadMoreCourses() {
        const newCourses = courses.slice(offset, offset + 8);
        offset += 8;

        newCourses.forEach(course => {
            const courseHtml = `
                <div class="col-md-3 mb-4">
                    <div class="card">
                        ${course.course_image ? `<img src="${course.course_image}" class="card-img-top" alt="Course Image">` : ''}
                        <div class="card-body">
                            <h5 class="card-title">${course.course_name}</h5>
                            <p class="card-text"><strong>Duration:</strong> ${course.course_duration}</p>
                            <p class="card-text"><strong>Rate:</strong> ${course.course_rate}</p>
                            <p class="card-text"><strong>Qualification:</strong> ${course.educational_qualification}</p>
                            <p class="card-text">${course.course_details}</p>
                        
                        </div>
                    </div>
                </div>`;
            $('#courses-container').append(courseHtml);
        });
    }
});
</script>
<?php include 'footer.php'; ?>
</body>
</html>
