<?php

session_start();

// If the admin is not logged in, redirect to login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

include('../includes/db.php');

// Fetch all student records from the database
$stmt = $conn->prepare("SELECT * FROM students ORDER BY created_at DESC");
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all branches records from the database
$stmt2 = $conn->prepare("SELECT * FROM branches ORDER BY created_at DESC");
$stmt2->execute();
$branches = $stmt2->fetchAll(PDO::FETCH_ASSOC);

?>

<?php include 'header.php' ?>

<div class="fluid-container">

    <!-- সার্চ বক্স শুরু -->
    <div class="row my-3">
        <div class="col-md-4 col-sm-6 col-12">
            <input type="text" id="rollSearch" class="form-control" placeholder="Roll Number দিয়ে সার্চ করুন">
        </div>
    </div>
    <!-- সার্চ বক্স শেষ -->

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Allow Papers</th>
                    <th>Admit</th>
                    <th>Registration</th>
                    <th>ID Card</th>
                    <th>Certificate</th>
                    <th>Approval</th>
                    <th>Branch ID</th>
                    <th>Branch Name</th>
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
            <tbody id="studentTable">
                <?php if (count($students) > 0): ?>
                    <?php foreach ($students as $index => $student): ?>
                        <tr>
                            <td><?= $student['id']; ?></td>

                            <td>
                                <?php if ($student['papers_allowed'] == 1): ?>
                                    <span class="badge bg-success w-100">Done</span>
                                <?php else: ?>
                                    <a href="allow-papers.php?id=<?= htmlspecialchars($student['id']) ?>" class="btn btn-primary btn-sm w-100">Allow</a>
                                <?php endif; ?>
                            </td>

                            <td>
                                <a href="admit-card.php?id=<?= htmlspecialchars($student['id']) ?>" class="btn btn-warning btn-sm">Admit</a>
                            </td>

                            <td>
                                <a href="registration-certificate.php?id=<?= htmlspecialchars($student['id']) ?>" class="btn btn-warning btn-sm">Registration</a>
                            </td>
                            <td>
                                <a href="id-card.php?id=<?= htmlspecialchars($student['id']) ?>" class="btn btn-warning btn-sm">ID Card</a>
                            </td>
                            <td>
                                <a href="certificate.php?id=<?= htmlspecialchars($student['id']) ?>" class="btn btn-danger btn-sm">Download</a>
                            </td>
                            <td>
                                <?php if ($student['certificate_approved'] == 1): ?>
                                    <span class="badge bg-success">Approved</span>
                                <?php else: ?>
                                    <a href="approve-certificate.php?id=<?= htmlspecialchars($student['id']) ?>" class="btn btn-warning btn-sm">Pending</a>
                                <?php endif; ?>
                            </td>

                            <td><?= $student['branch_id']; ?></td>
                            <td><?= $student['institute']; ?></td>
                            <td><?= $student['roll_number']; ?></td>
                            <td><?= htmlspecialchars($student['registration_number']) ?></td>
                            <td><?= htmlspecialchars($student['id_card_number']) ?></td>
                            <td><?= htmlspecialchars($student['student_name']) ?></td>
                            <td><?= htmlspecialchars($student['father_name']) ?></td>
                            <td><?= htmlspecialchars($student['mother_name']) ?></td>
                            <td><?= htmlspecialchars($student['search_course']) ?></td>
                            <td><?= htmlspecialchars($student['duration']) ?></td>
                            <td><?= htmlspecialchars($student['session']) ?></td>
                            <td>
                                <img src="../uploads/<?= htmlspecialchars($student['picture']); ?>" alt="Student Picture" style="width: 50px; height: 50px; object-fit: cover;">
                            </td>

                            <td>
                                <a href="/admin/student-edit.php?id=<?= htmlspecialchars($student['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="student-delete.php?id=<?= htmlspecialchars($student['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="16" class="text-center">No students registered yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- সার্চ ফিল্টার স্ক্রিপ্ট -->
<script>
document.getElementById('rollSearch').addEventListener('keyup', function() {
    var input = this.value.toUpperCase();
    var table = document.getElementById('studentTable');
    var tr = table.getElementsByTagName('tr');

    for (var i = 0; i < tr.length; i++) {
        var td = tr[i].getElementsByTagName('td')[9]; // Roll No. column
        if (td) {
            var textValue = td.textContent || td.innerText;
            if (textValue.toUpperCase().indexOf(input) > -1) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
});
</script>

</body>
</html>
