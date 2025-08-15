<?php include 'header.php'; ?>
<?php
include('../includes/db.php');

$student = null;
$hideSearchForm = false; 
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = trim($_POST['student_info']);

    if (!empty($input)) {
        $stmt = $conn->prepare("
            SELECT *  
            FROM students 
            WHERE roll_number = :input 
              OR registration_number = :input
              OR passport_number = :input
            LIMIT 1
        ");
        $stmt->bindParam(':input', $input);
        $stmt->execute();
        $student = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($student) {
            $hideSearchForm = true;
        } else {
            $errorMessage = "আপনার তথ্য (রোল, রেজিস্ট্রেশন অথবা পাসপোর্ট নাম্বার) সঠিক নয়। দয়া করে পুনরায় দিন।";
        }
    } else {
        $errorMessage = "অনুগ্রহ করে রোল/রেজিস্ট্রেশন/পাসপোর্ট নাম্বার দিন।";
    }
}
?>

<!-- CSS -->
<style>
    .table th, .table td {
        font-size: 14px;
        width: 150px;
        word-wrap: break-word;
    }
    .table th {
        text-align: left;
    }

    /* মোবাইল ডিভাইসের জন্য zoom ও fullscreen */
    @media (max-width: 600px) {
        body.result-scale {
            zoom: 0.5;
        }

        body.fullscreen-mode {
            zoom: 0.75;
            overflow: hidden;
            background: white;
        }

        body.fullscreen-mode .container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 1000;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
        }

        .container {
            padding: 5px;
        }

        h1, p, .table th, .table td {
            font-size: 12px;
        }

        img {
            width: 100px;
            height: auto;
        }

        .card {
            width: 100%;
        }

        .card-header h3 {
            font-size: 16px;
        }
    }
</style>

<!-- JS -->
<script>
function expandSearch() {
    if (window.innerWidth <= 300) {
        document.body.classList.add("fullscreen-mode");
    }
}

function collapseSearch() {
    if (window.innerWidth <= 600) {
        document.body.classList.remove("fullscreen-mode");
    }
}

document.addEventListener("DOMContentLoaded", function() {
    var hasResult = <?php echo $student ? 'true' : 'false'; ?>;
    if (hasResult && window.innerWidth <= 600) {
        document.body.classList.add("result-scale");
    }
});
</script>

<!-- BODY -->
<div class="container mt-5">
    <?php if (!$hideSearchForm): ?>
        <!-- Search Form -->
        <div class="container my-4 d-flex justify-content-center">
            <div class="card shadow-sm border-0 w-100" style="max-width: 400px;">
                <div class="card-body p-3">
                    <h3 class="card-title text-center mb-3 fw-bold text-primary">Search Result</h3>

                    <?php if (!empty($errorMessage)): ?>
                        <div class="alert alert-danger p-2 text-center" role="alert">
                            <?php echo htmlspecialchars($errorMessage); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-2 input-group input-group-sm">
                            <input type="text" name="student_info" class="form-control text-center"
                                   placeholder="Enter Roll No / Reg No / Passport No"
                                   onfocus="expandSearch()" onblur="collapseSearch()">
                        </div>
                        <button class="btn btn-primary btn-sm w-100" type="submit">View Results</button>
                    </form>

                    <small class="d-block text-muted mt-3 text-center">
                        N.B.: If you encounter any technical issues or are unable to view your result,<br> please contact us: <strong>+880 1618731038</strong>
                    </small>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($student): ?>
        <div class="text-center mb-4">
            <h5 class="fw-bold mb-1">Center Name: <?= htmlspecialchars($student['institute']) ?></h5>
            <h6>Center Code: <?= htmlspecialchars($student['branch_id']) ?></h6>
        </div>

        <div class="card mb-5">
            <div class="card-header text-center">
                <img src="../uploads/<?= htmlspecialchars($student['picture']) ?>" alt="Student Picture" style="width: 150px; height: 180px; object-fit: cover; border-radius: 5px;">
            </div>
            <div class="card-body text-capitalize">
                <table class="table table-bordered table-responsive fs-6">
                    <tr>
                        <th>Reg No.</th>
                        <td><?= htmlspecialchars($student['registration_number']) ?></td>
                        <th>Roll No.</th>
                        <td><?= htmlspecialchars($student['roll_number']) ?></td>
                    </tr>
                    <tr>
                        <th>Student Name</th>
                        <td><?= htmlspecialchars($student['student_name']) ?></td>
                        <th>Father's Name</th>
                        <td><?= htmlspecialchars($student['father_name']) ?></td>
                    </tr>
                    <tr>
                        <th>Mother's Name</th>
                        <td><?= htmlspecialchars($student['mother_name']) ?></td>
                        <th>Session</th>
                        <td><?= htmlspecialchars($student['session']) ?></td>
                    </tr>
                    <tr>
                        <th>Course Name</th>
                        <td><?= htmlspecialchars($student['search_course']) ?></td>
                        <th>Duration</th>
                        <td><?= htmlspecialchars($student['duration']) ?></td>
                    </tr>
                    <tr>
                        <th>DOB</th>
                        <td><?= htmlspecialchars($student['date_of_birth']) ?></td>
                        <th>Passport/NID/Birth</th>
                        <td><?= htmlspecialchars($student['passport_number']) ?></td>
                    </tr>
                </table>

                <?php
                $semester_data = !empty($student['semester_data']) ? json_decode($student['semester_data'], true) : [];
                if (!empty($semester_data)) :
                ?>
                    <p class="fw-bold bg-success text-white py-2 mt-4 mb-2 text-center">Semester Wise Results</p>
                    <table class="table table-bordered table-responsive fs-6">
                        <tr style="text-align: center;" class="fw-bold bg-light">
                            <th style="text-align: center;">Sl</th>
                            <th style="text-align: center;">Semester Name</th>
                            <th style="text-align: center;">Marks</th>
                            <th style="text-align: center;">Grade</th>
                        </tr>
                        <?php foreach ($semester_data as $semester): ?>
                            <?php if (!empty($semester['no']) && !empty($semester['name']) && !empty($semester['marks']) && !empty($semester['grade'])): ?>
                            <tr>
                                <td style="text-align: center;"><?= htmlspecialchars($semester['no']) ?></td>
                                <td style="text-align: center;"><?= htmlspecialchars($semester['name']) ?></td>
                                <td style="text-align: center;"><?= htmlspecialchars($semester['marks']) ?></td>
                                <td style="text-align: center;"><?= htmlspecialchars($semester['grade']) ?></td>
                            </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </table>
                <?php endif; ?>

                <?php if (!empty($student['written']) || !empty($student['practical']) || !empty($student['viva']) || !empty($student['total'])): ?>
                    <p class="text-center fw-bold bg-success text-white py-2 mt-4 mb-2">Final Results</p>
                    <table class="table table-bordered table-responsive text-center fs-6">
                        <tr style="text-align: center;" class="fw-bold bg-light">
                            <th style="text-align: center;">Written</th>
                            <th style="text-align: center;">Practical</th>
                            <th style="text-align: center;">Viva</th>
                            <th style="text-align: center;">Total</th>
                            <th style="text-align: center;">Full Marks</th>
                            <th style="text-align: center;">Letter Grade</th>
                            <th style="text-align: center;">CGPA</th>
                        </tr>
                        <tr>
                            <td><?= htmlspecialchars($student['written']) ?></td>
                            <td><?= htmlspecialchars($student['practical']) ?></td>
                            <td><?= htmlspecialchars($student['viva']) ?></td>
                            <td><?= htmlspecialchars($student['total']) ?></td>
                            <td><?= htmlspecialchars($student['full_mark']) ?></td>
                            <td><?= htmlspecialchars($student['letter_grade']) ?></td>
                            <td><?= htmlspecialchars($student['cgpa']) ?></td>
                        </tr>
                    </table>
                <?php else: ?>
                    <p class="text-center text-danger fw-bold mt-4">Result Not Published Yet. Please Wait.</p>
                <?php endif; ?>
            </div>

            <?php if ($student['papers_allowed'] == 1): ?>
                <div class="my-4 text-center">
                    <h5 class="fw-bold mb-3 text-success">আপনার সকল ডকুমেন্টস ডাউনলোড করুন</h5>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a href="../admin/admit-card.php?id=<?= htmlspecialchars($student['id']) ?>" class="btn btn-outline-primary btn-sm" target="_blank">Admit Card</a>
                        <a href="../admin/registration-certificate.php?id=<?= htmlspecialchars($student['id']) ?>" class="btn btn-outline-success btn-sm" target="_blank">Registration</a>
                        <a href="../admin/id-card.php?id=<?= htmlspecialchars($student['id']) ?>" class="btn btn-outline-warning btn-sm" target="_blank">ID Card</a>
                        <a href="../admin/certificate.php?id=<?= htmlspecialchars($student['id']) ?>" class="btn btn-outline-danger btn-sm" target="_blank">Certificate</a>
                    </div>
                </div>
            <?php endif; ?>

            <div class="card-footer text-center">
                <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-primary btn-sm">Search Again</a>
            </div>
        </div>
    <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <div class="alert alert-warning text-center">
            No result found for the given Roll Number / Registration Number / Passport Number.
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<?php include 'footer.php'; ?>
