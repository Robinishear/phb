<?php
include('../includes/db.php'); // ডাটাবেস কানেকশন

session_start(); // সেশন শুরু করুন

// চেক করুন ID পাস হয়েছে কিনা
if (!isset($_GET['id'])) {
    $_SESSION['error_message'] = "কোনো স্টুডেন্ট সিলেক্ট করা হয়নি।";
    header("Location: student-list.php");
    exit();
}

$student_id = $_GET['id'];

// স্টুডেন্টের তথ্য রিট্রিভ করুন
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// যদি স্টুডেন্টের তথ্য না পাওয়া যায়
if (!$student) {
    $_SESSION['error_message'] = "স্টুডেন্ট পাওয়া যায়নি।";
    header("Location: student-list.php");
    exit();
}

// ফর্ম সাবমিট চেক করুন
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ফর্ম ডাটা গ্রহণ
    $student_name = htmlspecialchars($_POST['student_name']);
    $father_name = htmlspecialchars($_POST['father_name']);
    $mother_name = htmlspecialchars($_POST['mother_name']);
    $date_of_birth = $_POST['date_of_birth'];
    $issue_date = $_POST['issue_date'];
    $expire_date = $_POST['expire_date'];
    $gender = $_POST['gender'];
    $passport_number = htmlspecialchars($_POST['passport_number']);
    $guardian_phone = htmlspecialchars($_POST['guardian_phone']);
    $student_address = htmlspecialchars($_POST['student_address']);
    $district = htmlspecialchars($_POST['district']);
    $thana = htmlspecialchars($_POST['thana']);
    $search_course = htmlspecialchars($_POST['search_course']);
    $duration = htmlspecialchars($_POST['duration']);
    $session = htmlspecialchars($_POST['session']);
    $education_qualification = htmlspecialchars($_POST['education_qualification']);
    $institute = htmlspecialchars($_POST['institute']);

    $examination_held = htmlspecialchars($_POST['examination_held']);
    $publication = $_POST['publication'];

    // ছবি আপলোড (যদি নতুন ছবি আপলোড করা হয়)
    if (!empty($_FILES['picture']['name'])) {
        // ফাইল নামকে ইউনিক করার জন্য time() ব্যবহার করা হয়েছে
        $picture = time() . '_' . basename($_FILES['picture']['name']);
        $upload_dir = '../uploads/';
        if (!move_uploaded_file($_FILES['picture']['tmp_name'], $upload_dir . $picture)) {
            die("ছবি আপলোড করতে সমস্যা হয়েছে।");
        }
    } else {
        $picture = $student['picture']; // পুরনো ছবি রাখুন
    }

    // ডাটাবেস আপডেট করুন (প্রস্তুত স্টেটমেন্টে অতিরিক্ত কমা সরিয়ে)
    $stmt = $conn->prepare("UPDATE students SET 
        student_name = ?, father_name = ?, mother_name = ?, date_of_birth = ?, issue_date = ?, expire_date = ?, 
        gender = ?, passport_number = ?, guardian_phone = ?, student_address = ?, district = ?, thana = ?, 
        search_course = ?, duration = ?, session = ?, education_qualification = ?, institute = ?, picture = ?, 
        examination_held = ?, publication = ?
        WHERE id = ?");
    $stmt->execute([
        $student_name, $father_name, $mother_name, $date_of_birth, $issue_date, $expire_date,
        $gender, $passport_number, $guardian_phone, $student_address, $district, $thana,
        $search_course, $duration, $session, $education_qualification, $institute, $picture,
        $examination_held, $publication, $student_id
    ]);

    // সাক্সেস মেসেজ এবং রিডাইরেক্ট
    $_SESSION['success_message'] = "স্টুডেন্ট সফলভাবে আপডেট হয়েছে।";
    header("Location: student-list.php");
    exit();
}

// AJAX: নির্বাচিত জেলার উপর ভিত্তি করে থানার তালিকা ফেচ করুন
if (isset($_GET['district'])) {
    $district = $_GET['district'];

    $stmt = $conn->prepare("SELECT thana FROM locations WHERE district = :district");
    $stmt->bindParam(':district', $district, PDO::PARAM_STR);
    $stmt->execute();
    $thanas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo '<option value="" disabled selected>Select Thana</option>';
    foreach ($thanas as $thanaRow) {
        echo '<option value="' . htmlspecialchars($thanaRow['thana']) . '">' . htmlspecialchars($thanaRow['thana']) . '</option>';
    }
    exit();
}

// জেলা ড্রপডাউনের জন্য জেলা সংগ্রহ করুন
$stmt = $conn->prepare("SELECT DISTINCT district FROM locations ORDER BY district ASC");
$stmt->execute();
$districts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// অন্যান্য ড্রপডাউন ডাটা সংগ্রহ (students, durations, sessions, qualifications, branches)
$stmt = $conn->prepare("SELECT * FROM students ORDER BY created_at DESC");
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT * FROM durations ORDER BY duration_name ASC");
$stmt->execute();
$durations = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT * FROM sessions ORDER BY session_name ASC");
$stmt->execute();
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT * FROM qualifications ORDER BY qualification_name ASC");
$stmt->execute();
$qualifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT * FROM branches ORDER BY institute_name ASC");
$stmt->execute();
$branches = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <!-- jQuery (AJAX এর জন্য) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
<?php include 'header.php'; ?>

<div class="container mt-5">
    <h2 class="py-4 mt-5">Edit Student</h2>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error_message'] ?></div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <!-- এডিট ফর্ম -->
    <form action="" method="POST" enctype="multipart/form-data" class="mb-4">
        <!-- স্টুডেন্ট নাম এবং বাবা-মার নাম -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="student_name" class="form-label">Student Name</label>
                <input type="text" class="form-control" id="student_name" name="student_name" value="<?= htmlspecialchars($student['student_name']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label for="father_name" class="form-label">Father Name</label>
                <input type="text" class="form-control" id="father_name" name="father_name" value="<?= htmlspecialchars($student['father_name']) ?>">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="mother_name" class="form-label">Mother Name</label>
                <input type="text" class="form-control" id="mother_name" name="mother_name" value="<?= htmlspecialchars($student['mother_name']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label for="date_of_birth" class="form-label">Date of Birth</label>
                <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" value="<?= $student['date_of_birth'] ?>">
            </div>
        </div>

        <!-- লিঙ্গ এবং পাসপোর্ট -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="gender" class="form-label">Gender</label>
                <select class="form-select" id="gender" name="gender" required>
                    <option value="Male" <?= $student['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= $student['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="passport_number" class="form-label">Passport/NID Number</label>
                <input type="text" class="form-control" id="passport_number" name="passport_number" value="<?= htmlspecialchars($student['passport_number']) ?>">
            </div>
        </div>

        <!-- অভিভাবকের মোবাইল এবং ঠিকানা -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="guardian_phone" class="form-label">Guardian Phone</label>
                <input type="text" class="form-control" id="guardian_phone" name="guardian_phone" value="<?= htmlspecialchars($student['guardian_phone']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label for="student_address" class="form-label">Address</label>
                <input type="text" class="form-control" id="student_address" name="student_address" value="<?= htmlspecialchars($student['student_address']) ?>">
            </div>
        </div>
        
        <!-- জেলা এবং থানা -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="district" class="form-label">District</label>
                <select class="form-control" id="district" name="district" required>
                    <option value="" disabled selected>Select District</option>
                    <?php
                    foreach ($districts as $dist) {
                        $selected = ($dist['district'] == $student['district']) ? 'selected' : '';
                        echo '<option value="' . htmlspecialchars($dist['district']) . '" ' . $selected . '>' . htmlspecialchars($dist['district']) . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="thana" class="form-label">Thana</label>
                <input class="form-control" id="thana" name="thana" value="<?= htmlspecialchars($student['thana']) ?>">
            </div>
        </div>
        
        <!-- কোর্স এবং মেয়াদ -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="search_course" class="form-label">Search Course</label>
                <select class="form-control" id="search_course" name="search_course">
                    <option value="" disabled>Select a course</option>
                    <?php
                    $stmt = $conn->prepare("SELECT course_name FROM courses ORDER BY course_name ASC");
                    $stmt->execute();
                    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($courses as $course) {
                        $selected = ($course['course_name'] == $student['search_course']) ? 'selected' : '';
                        echo '<option value="' . htmlspecialchars($course['course_name']) . '" ' . $selected . '>' . htmlspecialchars($course['course_name']) . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="duration" class="form-label">Duration</label>
                <select class="form-control" id="duration" name="duration">
                    <option value="" disabled>Select a duration</option>
                    <?php
                    foreach ($durations as $duration_option) {
                        $selected = ($duration_option['duration_name'] == $student['duration']) ? 'selected' : '';
                        echo '<option value="' . htmlspecialchars($duration_option['duration_name']) . '" ' . $selected . '>' . htmlspecialchars($duration_option['duration_name']) . '</option>';
                    }
                    ?>
                </select>
            </div>
        </div>
        
        <!-- সেশন এবং এডুকেশন কোয়ালিফিকেশন -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="session" class="form-label">Session</label>
                <select class="form-control" id="session" name="session">
                    <option value="" disabled>Select session</option>
                    <?php
                    foreach ($sessions as $session_option) {
                        $selected = ($session_option['session_name'] == $student['session']) ? 'selected' : '';
                        echo '<option value="' . htmlspecialchars($session_option['session_name']) . '" ' . $selected . '>' . htmlspecialchars($session_option['session_name']) . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="education_qualification" class="form-label">Education Qualification</label>
                <select class="form-control" id="education_qualification" name="education_qualification">
                    <option value="" disabled>Select qualification</option>
                    <?php
                    foreach ($qualifications as $qualification_option) {
                        $selected = ($qualification_option['qualification_name'] == $student['education_qualification']) ? 'selected' : '';
                        echo '<option value="' . htmlspecialchars($qualification_option['qualification_name']) . '" ' . $selected . '>' . htmlspecialchars($qualification_option['qualification_name']) . '</option>';
                    }
                    ?>
                </select>
            </div>
        </div>
        
        <!-- ইনস্টিটিউট এবং ছবি আপলোড -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="institute" class="form-label">Institute</label>
                <select class="form-control" id="institute" name="institute">
                    <option value="" disabled>Select Institute</option>
                    <?php
                    foreach ($branches as $branch) {
                        $selected = ($branch['institute_name'] == $student['institute']) ? 'selected' : '';
                        echo '<option value="' . htmlspecialchars($branch['institute_name']) . '" ' . $selected . '>' . htmlspecialchars($branch['institute_name']) . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label for="picture" class="form-label">Upload Picture</label>
                <input type="file" class="form-control" id="picture" name="picture">
                <img src="../uploads/<?= htmlspecialchars($student['picture']); ?>" alt="Student Picture" style="width: 50px; height: 50px; object-fit: cover;">
            </div>
        </div>
        
        <hr>
        <!-- ID Card Information -->
        <div class="row">
            <p>ID Card Information</p>
            <hr>
            <div class="col-md-6 mb-3">
                <label for="issue_date" class="form-label">Issue Date</label>
                <input type="date" class="form-control" id="issue_date" name="issue_date" value="<?= $student['issue_date'] ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label for="expire_date" class="form-label">Expire Date</label>
                <input type="date" class="form-control" id="expire_date" name="expire_date" value="<?= $student['expire_date'] ?>">
            </div>
        </div>
        <button type="submit" class="btn btn-primary w-100">Update</button>
    </form>
</div>

<!-- AJAX Script to fetch Thana based on selected District -->
<script>
    $(document).ready(function() {
        // AJAX for district change
        $('#district').change(function() {
            var district = $(this).val();
            if (district) {
                $.ajax({
                    url: '', // একই পেইজ থেকে থানা ফেচ করা হবে
                    type: 'GET',
                    data: { district: district },
                    success: function(response) {
                        $('#thana').html(response);
                    }
                });
            } else {
                $('#thana').html('<option value="">Select Thana</option>');
            }
        });
    });
</script>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
