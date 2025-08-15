<?php include 'header.php' ?>

<?php
// Include database connection
include('../includes/db.php');

// Set number of records per page
$records_per_page = 10;

// Get the current page number from the URL, default to page 1
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $records_per_page;

// Fetch unique students from all branches
$stmt = $conn->prepare("SELECT DISTINCT id FROM students");
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get selected student id
$selected_student = isset($_GET['id']) ? trim($_GET['id']) : '';

// Fetch unique students from all branches (No change needed here)
$stmt = $conn->prepare("SELECT DISTINCT id FROM students");
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch students based on student id or fetch all students
if (!empty($selected_student)) {
    // Fetch specific student
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = :id ORDER BY id DESC LIMIT :offset, :records_per_page");
    $stmt->bindValue(':id', $selected_student, PDO::PARAM_STR);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->bindValue(':records_per_page', $records_per_page, PDO::PARAM_INT);
} else {
    // Fetch all students in descending order
    $stmt = $conn->prepare("SELECT * FROM students ORDER BY id DESC LIMIT :offset, :records_per_page");
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->bindValue(':records_per_page', $records_per_page, PDO::PARAM_INT);
}

$stmt->execute();
$students_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get total number of students to calculate total pages
$total_stmt = $conn->prepare("SELECT COUNT(*) FROM students");
$total_stmt->execute();
$total_students = $total_stmt->fetchColumn();
$total_pages = ceil($total_students / $records_per_page);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5 py-3">
        <h2 class="text-center mb-4">Students List</h2>

        <!-- Search Form -->
        <form method="GET" class="mb-4">
            <div class="row">
                <div class="col-md-8">
                    <select name="id" class="form-select">
                        <option value="">-- Select Student --</option>
                        <?php foreach ($students as $student): ?>
                            <option value="<?= htmlspecialchars($student['id']) ?>" 
                                <?= $selected_student === $student['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($student['id']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <br><br>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                </div>
            </div>
        </form>

        <!-- Students List -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-5 g-4">
            <?php if (!empty($students_data)): ?>
                <?php foreach ($students_data as $student): ?>
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="mb-3 text-center">
                                <img src="../uploads/<?= htmlspecialchars($student['picture'])?>" 
                                     alt="Student Photo" 
                                     class="img-thumbnail" 
                                     style="width: 100%; max-width: 200px; height: 250px;">
                            </div>
                            <div class="mb-3 text-center">
                                <h5 class="card-title"><?= htmlspecialchars($student['student_name']) ?></h5>
                                <a class="btn btn-primary" href="student_profile.php?id=<?= $student['id'] ?>">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center text-danger">No students found for the selected criteria.</p>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            <nav aria-label="Page navigation">
                <ul class="pagination">
                    <li class="page-item <?= $current_page <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $current_page - 1 ?>&id=<?= $selected_student ?>">Previous</a>
                    </li>
                    <?php for ($page = 1; $page <= $total_pages; $page++): ?>
                        <li class="page-item <?= $page === $current_page ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $page ?>&id=<?= $selected_student ?>"><?= $page ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= $current_page >= $total_pages ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $current_page + 1 ?>&id=<?= $selected_student ?>">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>

<?php include 'footer.php' ?>
