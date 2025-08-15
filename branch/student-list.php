<?php
session_start();
include('../includes/db.php');

// সেশন চেক এবং ব্রাঞ্চ আইডি সঠিকভাবে সেট করা
if (!isset($_SESSION['branch_id'])) {
    echo "Session Branch ID not set!";
    exit();
}

$branch_id = $_SESSION['branch_id'];

// SQL কোয়েরি ব্যবহার করে ব্রাঞ্চ আইডি অনুযায়ী স্টুডেন্ট ডাটা ফেচ করা
try {
    $stmt = $conn->prepare("SELECT * FROM students WHERE branch_id = :branch_id ORDER BY created_at DESC");
    $stmt->bindParam(':branch_id', $branch_id, PDO::PARAM_INT);
    $stmt->execute();
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
    exit();
}

?>

<?php include 'header.php'; ?>

<div class="container mt-5">
    <?php if (empty($students)): ?>
        <p>No students found for branch ID: <?= htmlspecialchars($branch_id); ?></p>
    <?php else: ?>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Admit</th>
                    <th>Registration</th>
                    <th>ID Card</th>
                    <th>Certificate</th>
                    <th>Roll No.</th>
                    <th>Reg No.</th>
                    <th>ID</th>
                    <th>Student Name</th>
                    <th>Father's Name</th>
                    <th>Mother's Name</th>
                    <th>Course</th>
                    <th>Duration</th>
                    <th>Session</th>
                    <th>Picture</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?= htmlspecialchars($student['id']); ?></td>
                        <td>
                                <a href="admit-card.php?id=<?= htmlspecialchars($student['id']) ?>" class="btn btn-warning btn-sm">Admit</a>
                        </td>
                        <td>
                            <a href="registration-certificate.php?id=<?= htmlspecialchars($student['id']); ?>" class="btn btn-warning btn-sm">Registration</a>
                        </td>
                        <td>
                            <a href="id-card.php?id=<?= htmlspecialchars($student['id']); ?>" class="btn btn-warning btn-sm">ID Card</a>
                        </td>
                        <td>
                            <?php if ($student['certificate_approved'] == 1): ?>
                                <a href="../admin/certificate.php?id=<?= htmlspecialchars($student['id']); ?>" class="btn btn-danger btn-sm">Download</a>
                            <?php else: ?>
                                <span class="text-muted">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($student['roll_number']); ?></td>
                        <td><?= htmlspecialchars($student['registration_number']); ?></td>
                        <td><?= htmlspecialchars($student['id_card_number']); ?></td>
                        <td><?= htmlspecialchars($student['student_name']); ?></td>
                        <td><?= htmlspecialchars($student['father_name']); ?></td>
                        <td><?= htmlspecialchars($student['mother_name']); ?></td>
                        <td><?= htmlspecialchars($student['search_course']); ?></td>
                        <td><?= htmlspecialchars($student['duration']); ?></td>
                        <td><?= htmlspecialchars($student['session']); ?></td>
                        <td>
                            <img src="../uploads/<?= htmlspecialchars($student['picture']); ?>" alt="Student Picture" style="width: 50px; height: 50px; object-fit: cover;">
                        </td>
                        <td>
                            <a href="student-edit.php?id=<?= htmlspecialchars($student['id']); ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="student-delete.php?id=<?= htmlspecialchars($student['id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
