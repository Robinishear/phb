<?php
session_start();
include('../includes/db.php');

// Check if the branch user is logged in
if (!isset($_SESSION['branch_id'])) {
    header("Location: login.php"); // Redirect to login page if not logged in
    exit();
}

// Get branch ID from session
$branch_id = $_SESSION['branch_id'];

// Fetch students associated with the branch
$stmt = $conn->prepare("SELECT * FROM students WHERE branch_id = ?");
$stmt->execute([$branch_id]);
$students = $stmt->fetchAll();
?>
<?php include 'header.php'; ?>
<div class="container mt-5">
    <br><br>
    <h2 class="text-center">Welcome, <?= htmlspecialchars($_SESSION['username']) ?></h2>
    <div class="d-flex justify-content-between mb-3">
        <a href="student-register.php" class="btn btn-primary">Add New Student</a>
        <a href="logout.php" class="btn btn-secondary">Logout</a>
    </div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <!--<th>Student ID</th>-->
                <th>Student Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $student): ?>
                <tr>
                     <!--<td><?= htmlspecialchars($student['id']) ?></td> -->
                    <td><?= htmlspecialchars($student['student_name']) ?></td>
                    <td>
                        <a href="edit_student.php?id=<?= $student['id'] ?>" class="btn btn-warning">Edit</a>
                        <a href="delete_student.php?id=<?= $student['id'] ?>" class="btn btn-danger">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
