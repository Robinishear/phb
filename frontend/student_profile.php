<?php include 'header.php' ?>

<?php
// Include database connection
include('../includes/db.php');

// Validate student ID
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    // Fetch student details
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    // If student not found
    if (!$student) {
        echo "<h3 class='text-center mt-5'>Student not found!</h3>";
        exit;
    }
} else {
    echo "<h3 class='text-center mt-5'>Invalid Student ID!</h3>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
<div class="container mt-5 py-5">
    <div class="card">
        <div class="card-header text-center bg-light">
            <h3>Student Information</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Left: Photo Section -->
                <div class="col-md-4 text-center mb-4">
                    <?php
                    $photo_path = "../uploads/" . (!empty($student['picture']) ? $student['picture'] : "default.jpg");
                    if (!file_exists($photo_path)) {
                        $photo_path = "../branch/uploads/default.jpg"; // Default image
                    }
                    ?>
                    <img src="<?= $photo_path ?>" alt="Student Photo" class="img-thumbnail rounded" style="width: 100%; max-width: 200px; height: 250px;">
                </div>

                <!-- Right: Details Section -->
                <div class="col-md-8">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th>Student Name</th>
                                <td><?= htmlspecialchars($student['student_name']) ?></td>
                            </tr>
                            <tr>
                                <th>Father Name</th>
                                <td><?= htmlspecialchars($student['father_name']) ?></td>
                            </tr>
                            <tr>
                                <th>Mother Name</th>
                                <td><?= htmlspecialchars($student['mother_name']) ?></td>
                            </tr>
                            <tr>
                                <th>Gender</th>
                                <td><?= htmlspecialchars($student['gender']) ?></td>
                            </tr>
                            <tr>
                                <th>Present Address</th>
                                <td><?= htmlspecialchars($student['student_address']) ?></td>
                            </tr>
                            <tr>
                                <th>Student Thana</th>
                                <td><?= $student['thana'] ?></td>
                                
                            </tr>
                            <tr>
                                <th>Student District</th>
                                <td><?= $student['district'] ?></td>
                            </tr>
                            <tr>
                                <th>Institute Name</th>
                                <td><?= htmlspecialchars($student['institute']) ?></td>
                            </tr>
                            <tr>
                                <th>Course Name</th>
                                <td><?= htmlspecialchars($student['search_course']) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>

<?php include 'footer.php' ?>
