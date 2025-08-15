<?php
include('../includes/db.php'); // Include your database connection file

// Fetch course data for editing
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->execute([$id]);
    $course = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$course) {
        echo "Course not found.";
        exit;
    }
} else {
    echo "Invalid request.";
    exit;
}

// Handle form submission to update the course
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_name = htmlspecialchars($_POST['course_name']);
    $course_duration = htmlspecialchars($_POST['course_duration']);
    $course_rate = htmlspecialchars($_POST['course_rate']);
    $educational_qualification = htmlspecialchars($_POST['educational_qualification']);
    $course_details = htmlspecialchars($_POST['course_details']);
    $imagePath = $course['course_image']; // Keep the old image path if no new image is uploaded

    // Handle image upload
    if (isset($_FILES['course_image']) && $_FILES['course_image']['error'] === UPLOAD_ERR_OK) {
        $imageDir = '../uploads/';
        $imagePath = $imageDir . basename($_FILES['course_image']['name']);
        move_uploaded_file($_FILES['course_image']['tmp_name'], $imagePath);
    }

    // Update the course in the database
    $stmt = $conn->prepare("UPDATE courses SET course_name=?, course_duration=?, course_rate=?, educational_qualification=?, course_details=?, course_image=? WHERE id=?");
    $stmt->execute([$course_name, $course_duration, $course_rate, $educational_qualification, $course_details, $imagePath, $id]);

    header("Location: courses.php");
    exit;
}
?>
<?php include'header.php'?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Edit Course</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="course_name" class="form-label">Course Name</label>
            <input type="text" class="form-control" name="course_name" id="course_name" value="<?= htmlspecialchars($course['course_name']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="course_duration" class="form-label">Course Duration</label>
            <input type="text" class="form-control" name="course_duration" id="course_duration" value="<?= htmlspecialchars($course['course_duration']) ?>" >
        </div>
        <div class="mb-3">
            <label for="course_rate" class="form-label">Course Rate</label>
            <input type="number" class="form-control" name="course_rate" id="course_rate" value="<?= htmlspecialchars($course['course_rate']) ?>" >
        </div>
        <div class="mb-3">
            <label for="educational_qualification" class="form-label">Educational Qualification</label>
            <input type="text" class="form-control" name="educational_qualification" id="educational_qualification" value="<?= htmlspecialchars($course['educational_qualification']) ?>" >
        </div>
        <div class="mb-3">
            <label for="course_details" class="form-label">Course Details</label>
            <textarea class="form-control" name="course_details" id="course_details" rows="3" ><?= htmlspecialchars($course['course_details']) ?></textarea>
        </div>
        <div class="mb-3">
            <label for="course_image" class="form-label">Course Image</label>
            <input type="file" class="form-control" name="course_image" id="course_image" accept="image/*">
            <?php if (!empty($course['course_image'])): ?>
                <p>Current Image:</p>
                <img src="<?= htmlspecialchars($course['course_image']) ?>" alt="Course Image" style="width: 150px; height: auto;">
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary">Update Course</button>
        <a href="courses.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
