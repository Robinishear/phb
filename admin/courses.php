<?php

session_start();

// If the admin is not logged in, redirect to login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

include('../includes/db.php'); // আপনার ডাটাবেস কানেকশন ফাইল

// Directory to store uploaded images
$imageDir = '../uploads/';

// Handle form submission for CREATE and UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_name = $_POST['course_name'];
    $course_duration = $_POST['course_duration'];
    $course_rate = $_POST['course_rate'];
    $educational_qualification = $_POST['educational_qualification'];
    $course_details = $_POST['course_details'];
    $id = isset($_POST['id']) ? intval($_POST['id']) : null;

    // Handle image upload
    $imagePath = null;
    if (isset($_FILES['course_image']) && $_FILES['course_image']['error'] === UPLOAD_ERR_OK) {
        // Optional: ফাইলের নামকে ইউনিক করার জন্য timestamp ব্যবহার করা
        $imageName = time() . '_' . basename($_FILES['course_image']['name']);
        $imagePath = $imageDir . $imageName;
        if (!move_uploaded_file($_FILES['course_image']['tmp_name'], $imagePath)) {
            die("Image upload failed! Check folder permissions.");
        }
    }

    try {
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
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }

    header("Location: courses.php");
    exit;
}

// Handle DELETE
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $conn->prepare("DELETE FROM courses WHERE id=?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        die("Delete Error: " . $e->getMessage());
    }
    header("Location: courses.php");
    exit;
}

// Pagination setup
$limit = 5; // প্রতি পেজে কতগুলো কোর্স দেখানো হবে
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Fetch courses with pagination
try {
    $stmt = $conn->prepare("SELECT * FROM courses ORDER BY created_at DESC LIMIT ? OFFSET ?");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->bindValue(2, $offset, PDO::PARAM_INT);
    $stmt->execute();
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get total courses for pagination
    $totalStmt = $conn->prepare("SELECT COUNT(*) as total FROM courses");
    $totalStmt->execute();
    $totalCourses = $totalStmt->fetch(PDO::FETCH_ASSOC)['total'];
    $totalPages = ceil($totalCourses / $limit);
} catch (PDOException $e) {
    die("Fetch Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Courses</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<?php include 'header.php'; ?>
<div class="fluid-container p-2">
    <br>
    <!-- Button to trigger modal -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#courseModal">Add New Course</button>

    <!-- List of courses -->
    <h3>All Courses</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Course Name</th>
                <th>Duration</th>
                <th>Rate</th>
                <th>Educational Qualification</th>
                <th>Details</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($courses as $course): ?>
            <tr>
                <td><?= htmlspecialchars($course['id']) ?></td>
                <td>
                    <?php if (!empty($course['course_image'])): ?>
                        <img src="<?= htmlspecialchars($course['course_image']) ?>" alt="Course Image" style="width: 100px; height: auto;">
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($course['course_name']) ?></td>
                <td><?= htmlspecialchars($course['course_duration']) ?></td>
                <td><?= htmlspecialchars($course['course_rate']) ?></td>
                <td><?= htmlspecialchars($course['educational_qualification']) ?></td>
                <td><?= htmlspecialchars($course['course_details']) ?></td>
                <td>
                    <button class="btn btn-sm btn-success" onclick="editCourse(<?= htmlspecialchars(json_encode($course)) ?>)">Edit</button>
                    <a href="courses.php?delete=<?= $course['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <nav>
        <ul class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
</div>

<!-- Modal -->
<div class="modal fade" id="courseModal" tabindex="-1" aria-labelledby="courseModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="courseModalLabel">Add/Edit Course</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="id">
                <div class="mb-3">
                    <label for="course_name" class="form-label">Course Name</label>
                    <input type="text" class="form-control" name="course_name" id="course_name" required>
                </div>
                <div class="mb-3">
                    <label for="course_duration" class="form-label">Course Duration</label>
                    <input type="text" class="form-control" name="course_duration" id="course_duration">
                </div>
                <div class="mb-3">
                    <label for="course_rate" class="form-label">Course Rate</label>
                    <input type="number" class="form-control" name="course_rate" id="course_rate" min="0" step="0.01" placeholder="Enter course rate" required>

                </div>
                <div class="mb-3">
                    <label for="educational_qualification" class="form-label">Educational Qualification</label>
                    <input type="text" class="form-control" name="educational_qualification" id="educational_qualification">
                </div>
                <div class="mb-3">
                    <label for="course_details" class="form-label">Course Details</label>
                    <textarea class="form-control" name="course_details" id="course_details" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label for="course_image" class="form-label">Course Image</label>
                    <input type="file" class="form-control" name="course_image" id="course_image" accept="image/*" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
function editCourse(course) {
    document.getElementById('id').value = course.id;
    document.getElementById('course_name').value = course.course_name;
    document.getElementById('course_duration').value = course.course_duration;
    document.getElementById('course_rate').value = course.course_rate;
    document.getElementById('educational_qualification').value = course.educational_qualification;
    document.getElementById('course_details').value = course.course_details;
    var courseModal = new bootstrap.Modal(document.getElementById('courseModal'));
    courseModal.show();
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
