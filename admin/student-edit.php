<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

include('../includes/db.php'); // ডাটাবেজ কানেকশন

session_start(); // সেশন চালু
$branch_id = $_SESSION['branch_id'] ?? 0;

// স্টুডেন্ট আইডি পেতে হবে URL থেকে
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: student-register.php");
    exit();
}

$student_id = intval($_GET['id']);

// স্টুডেন্টের তথ্য বের করা
$stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
$stmt->bindParam(':id', $student_id, PDO::PARAM_INT);
$stmt->execute();
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    $_SESSION['error_message'] = "Student not found!";
    header("Location: student-register.php");
    exit();
}

// ফর্ম সাবমিটের মাধ্যমে আপডেট
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_name = htmlspecialchars($_POST['student_name']);
    $father_name = htmlspecialchars($_POST['father_name']);
    $mother_name = htmlspecialchars($_POST['mother_name']);
    $date_of_birth = $_POST['date_of_birth'];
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

    $issue_date = !empty($_POST['issue_date']) ? $_POST['issue_date'] : NULL;
    $expire_date = !empty($_POST['expire_date']) ? $_POST['expire_date'] : NULL;
    $full_mark = isset($_POST['full_mark']) ? (int)$_POST['full_mark'] : 0;
    $written = isset($_POST['written']) ? (int)$_POST['written'] : 0;
    $practical = isset($_POST['practical']) ? (int)$_POST['practical'] : 0;
    $viva = isset($_POST['viva']) ? (int)$_POST['viva'] : 0;
    $total = $written + $practical + $viva;
    $letter_grade = htmlspecialchars($_POST['letter_grade']);
    $cgpa = htmlspecialchars($_POST['cgpa']);

    // ছবি আপডেট হলে নতুন ছবি নিবে
    $picture = $student['picture'];
    if (!empty($_FILES['picture']['name'])) {
        $picture = $_FILES['picture']['name'];
        $upload_dir = '../uploads/';
        move_uploaded_file($_FILES['picture']['tmp_name'], $upload_dir . $picture);
    }

    // ================================
    // 🌟 Semester Data Update শুরু 🌟
    // ================================
    $old_data = !empty($student['semester_data']) ? json_decode($student['semester_data'], true) : [];
    $new_data = $_POST['semester'] ?? [];

    $final_data = [];
    for ($i = 0; $i < 8; $i++) {
        $old = $old_data[$i] ?? ['no'=>'', 'name'=>'', 'marks'=>'', 'grade'=>''];
        $new = $new_data[$i] ?? ['no'=>'', 'name'=>'', 'marks'=>'', 'grade'=>''];

        $final_data[$i] = [
            'no'    => $new['no']    ?: $old['no'],
            'name'  => $new['name']  ?: $old['name'],
            'marks' => $new['marks'] ?: $old['marks'],
            'grade' => $new['grade'] ?: $old['grade'],
        ];
    }
    $semester_data = json_encode($final_data);
    // ================================
    // 🌟 Semester Data Update শেষ 🌟
    // ================================

    // আপডেট কোয়েরি (semester_data সহ)
    $stmt = $conn->prepare("UPDATE students SET student_name=?, father_name=?, mother_name=?, date_of_birth=?, gender=?, passport_number=?, guardian_phone=?, student_address=?, district=?, thana=?, search_course=?, duration=?, session=?, education_qualification=?, institute=?, picture=?, examination_held=?, publication=?, issue_date=?, expire_date=?, full_mark=?, written=?, practical=?, viva=?, total=?, letter_grade=?, cgpa=?, semester_data=? WHERE id=?");

    $stmt->execute([$student_name, $father_name, $mother_name, $date_of_birth, $gender, $passport_number, $guardian_phone, $student_address, $district, $thana, $search_course, $duration, $session, $education_qualification, $institute, $picture, $examination_held, $publication, $issue_date, $expire_date, $full_mark, $written, $practical, $viva, $total, $letter_grade, $cgpa, $semester_data, $student_id]);

    $_SESSION['success_message'] = "Successfully Student Updated";
    header("Location: student-register.php");
    exit();
}

// Dropdown এর জন্য অন্যান্য তথ্য নিয়ে আসা
$stmt = $conn->prepare("SELECT DISTINCT district FROM locations ORDER BY district ASC");
$stmt->execute();
$districts = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

$stmt = $conn->prepare("SELECT course_name FROM courses ORDER BY course_name ASC");
$stmt->execute();
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Student</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container-fluid p-4">
    <h2 class="mb-4">Edit Student</h2>

    <form action="" method="POST" enctype="multipart/form-data" class="mb-5">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Student Name</label>
                <input type="text" name="student_name" class="form-control" value="<?= htmlspecialchars($student['student_name']) ?>" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Father Name</label>
                <input type="text" name="father_name" class="form-control" value="<?= htmlspecialchars($student['father_name']) ?>" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Mother Name</label>
                <input type="text" name="mother_name" class="form-control" value="<?= htmlspecialchars($student['mother_name']) ?>" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Date of Birth</label>
                <input type="date" name="date_of_birth" class="form-control" value="<?= $student['date_of_birth'] ?>" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="Male" <?= $student['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= $student['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                    <option value="Other" <?= $student['gender'] == 'Other' ? 'selected' : '' ?>>Other</option>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Passport / NID / Birth</label>
                <input type="text" name="passport_number" class="form-control" value="<?= htmlspecialchars($student['passport_number']) ?>">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Guardian Phone</label>
                <input type="text" name="guardian_phone" class="form-control" value="<?= htmlspecialchars($student['guardian_phone']) ?>" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Address</label>
                <input type="text" name="student_address" class="form-control" value="<?= htmlspecialchars($student['student_address']) ?>" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">District</label>
                <select name="district" class="form-control" required>
                    <?php foreach ($districts as $d): ?>
                        <option value="<?= htmlspecialchars($d['district']) ?>" <?= $student['district'] == $d['district'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d['district']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="col-md-4 mb-3">
                <label for="thana" class="form-label">Thana</label>
                <input class="form-control" id="thana" name="thana"
                value="<?= htmlspecialchars($student['thana']) ?>" >
            </div>
            
            <div class="col-md-4 mb-3">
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
        
        <div class="col-md-4 mb-3">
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

        <!-- কোর্স এবং মেয়াদ -->
    <div class="row">
        <div class="col-md-4 mb-3">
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
        
        <div class="col-md-4 mb-3">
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
        
        <div class="col-md-4 mb-3">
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
        
    </div>
    
    <div class="row">
       
        <div class="col-md-4 mb-3">
                <label for="picture" class="form-label">Upload Picture</label>
                <input type="file" class="form-control" id="picture" name="picture">
                <img src="../uploads/<?= htmlspecialchars($student['picture']) ?>" alt="Student Picture" style="width: 50px; height: 50px; object-fit: cover;">
        </div>

    </div>
    
    <hr>
        <!-- ইস্যু এবং মেয়াদ শেষের তারিখ -->
            <div class="row">
                <p class="btn btn-success"> ID Card Information </p>
                <hr>
                <div class="col-md-3 mb-3">
                    <label for="issue_date" class="form-label">Issue Date</label>
                    <input type="date" class="form-control" id="issue_date" name="issue_date" value="<?= $student['issue_date'] ?>" >
                </div>
                <div class="col-md-3 mb-3">
                    <label for="expire_date" class="form-label">Expire Date</label>
                    <input type="date" class="form-control" id="expire_date" name="expire_date" value="<?= $student['expire_date'] ?>" >
                </div>
            </div>
            
            <!-- Semester Section Start -->
            
            <div class="row">
                <p class="btn btn-danger">Semester Section</p>
                <hr>
            
                <div class="col-12">
                    <label class="form-label fw-bold">Semester Results</label>
                    <div id="semester-section">

                    <?php
                    $semesters = !empty($student['semester_data']) ? json_decode($student['semester_data'], true) : [];
                    $total_semesters = 8;
                    $semester_options = [
                        '1st Semester', '2nd Semester', '3rd Semester', '4th Semester',
                        '5th Semester', '6th Semester', '7th Semester', '8th Semester'
                    ];
                    $grade_options = ['A+', 'A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'D', 'F'];
        
                    for ($i = 0; $i < $total_semesters; $i++):
                        $no = $semesters[$i]['no'] ?? ($i + 1);
                        $name = $semesters[$i]['name'] ?? '';
                        $marks = $semesters[$i]['marks'] ?? '';
                        $grade = $semesters[$i]['grade'] ?? '';
                    ?>
                    <div class="row g-2 align-items-end semester-row mb-2">
                        <div class="col-md-1 col-2">
                            <input type="number" class="form-control" name="semester[<?= $i ?>][no]" placeholder="No" value="<?= $no ?>">
                        </div>
        
                        <div class="col-md-2 col-4">
                            <select class="form-select" name="semester[<?= $i ?>][name]">
                                <option value="">Select Semester</option>
                                <?php foreach ($semester_options as $option): ?>
                                    <option value="<?= $option ?>" <?= ($option == $name) ? 'selected' : '' ?>><?= $option ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
        
                        <div class="col-md-2 col-3">
                            <input type="number" class="form-control" name="semester[<?= $i ?>][marks]" placeholder="Marks" value="<?= $marks ?>">
                        </div>
        
                        <div class="col-md-2 col-3">
                            <select class="form-select" name="semester[<?= $i ?>][grade]">
                                <option value="">Select Grade</option>
                                <?php foreach ($grade_options as $option): ?>
                                    <option value="<?= $option ?>" <?= ($option == $grade) ? 'selected' : '' ?>><?= $option ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <?php endfor; ?>
        
                </div>
            </div>
        </div>

            
        
            <!-- রেজাল্ট প্রকাশ এবং মোট নম্বর -->
            <div class="row">
            <p class="btn btn-success"> Detailed Marks </p>
    <hr>
    
        <div class="row">
            <div class="col-md-4 mb-3">

            <label for="examination_held" class="form-label">Examination Held</label>
            <select class="form-control" id="examination_held" name="examination_held">
                <option value="" disabled>Select a month</option>
                <option value="January" <?php echo ($student['examination_held'] == 'January') ? 'selected' : ''; ?>>January</option>
                <option value="February" <?php echo ($student['examination_held'] == 'February') ? 'selected' : ''; ?>>February</option>
                <option value="March" <?php echo ($student['examination_held'] == 'March') ? 'selected' : ''; ?>>March</option>
                <option value="April" <?php echo ($student['examination_held'] == 'April') ? 'selected' : ''; ?>>April</option>
                <option value="May" <?php echo ($student['examination_held'] == 'May') ? 'selected' : ''; ?>>May</option>
                <option value="June" <?php echo ($student['examination_held'] == 'June') ? 'selected' : ''; ?>>June</option>
                <option value="July" <?php echo ($student['examination_held'] == 'July') ? 'selected' : ''; ?>>July</option>
                <option value="August" <?php echo ($student['examination_held'] == 'August') ? 'selected' : ''; ?>>August</option>
                <option value="September" <?php echo ($student['examination_held'] == 'September') ? 'selected' : ''; ?>>September</option>
                <option value="October" <?php echo ($student['examination_held'] == 'October') ? 'selected' : ''; ?>>October</option>
                <option value="November" <?php echo ($student['examination_held'] == 'November') ? 'selected' : ''; ?>>November</option>
                <option value="December" <?php echo ($student['examination_held'] == 'December') ? 'selected' : ''; ?>>December</option>
            </select>
        </div>
            <div class="col-md-4 mb-3">
                <label for="publication">Publication Date</label>
                <input type="date" class="form-control" name="publication" id="publication"
                       value="<?php echo htmlspecialchars($student['publication']); ?>">
            </div>
            
            <div class="col-md-4 mb-3">
                <label for="full_mark" class="form-label">Full Mark</label>
                <input type="number" class="form-control" id="full_mark" name="full_mark" value="<?= htmlspecialchars($student['full_mark']) ?>" >
            </div>
        </div>
        
        <div class="row">
        <div class="col-md-2 mb-3">
            <label for="written" class="form-label">Written</label>
            <input type="number" class="form-control" id="written" name="written" value="<?= htmlspecialchars($student['written']) ?>" >
        </div>
        <div class="col-md-2 mb-3">
            <label for="practical" class="form-label">Practical</label>
            <input type="number" class="form-control" id="practical" name="practical" value="<?= htmlspecialchars($student['practical']) ?>" >

        </div>
        <div class="col-md-2 mb-3">
            <label for="viva" class="form-label">Viva</label>
            <input type="number" class="form-control" id="viva" name="viva" value="<?= htmlspecialchars($student['viva']) ?>" >
        </div>
        <div class="col-md-2 mb-3">
            <label for="total" class="form-label">Total Mark</label>
            <input type="number" class="form-control" id="total" name="total" value="<?= htmlspecialchars($student['total']) ?>" readonly>
        </div>
        <div class="col-md-2 mb-3">
        <label for="letter_grade" class="form-label">Letter Grade</label>
        <select class="form-control" id="letter_grade" name="letter_grade">
                        <option value="" disabled selected>Select a Grade</option>
                        <option value="A+" <?= $student['letter_grade'] == 'A+' ? 'selected' : '' ?>>A+</option>
                        <option value="A" <?= $student['letter_grade'] == 'A' ? 'selected' : '' ?>>A</option>
                        <option value="A-" <?= $student['letter_grade'] == 'A-' ? 'selected' : '' ?>>A-</option>
                        <option value="B+" <?= $student['letter_grade'] == 'B+' ? 'selected' : '' ?>>B+</option>
                        <option value="B-" <?= $student['letter_grade'] == 'B-' ? 'selected' : '' ?>>B-</option>
                        <option value="C+" <?= $student['letter_grade'] == 'C+' ? 'selected' : '' ?>>C+</option>
                        <option value="C" <?= $student['letter_grade'] == 'C' ? 'selected' : '' ?>>C</option>
                </select>
        </div>
        <div class="col-md-2 mb-3">
            <label for="cgpa" class="form-label">CGPA</label>
            <input type="text" class="form-control" id="cgpa" name="cgpa" value="<?= htmlspecialchars($student['cgpa']) ?>" >
        </div>
    </div>

        <button type="submit" class="btn btn-primary">Update Student</button>
    </form>

</div>

<script>
// জেলা অনুযায়ী থানা লোড
$(document).ready(function(){
    $('#district').on('change', function(){
        var district = $(this).val();
        $.ajax({
            url: 'student-register.php',
            type: 'GET',
            data: {district: district},
            success: function(data){
                $('#thana').html(data);
            }
        });
    });
});
</script>

<script>
    document.getElementById('written').addEventListener('input', calculateTotal);
    document.getElementById('practical').addEventListener('input', calculateTotal);
    document.getElementById('viva').addEventListener('input', calculateTotal);

    function calculateTotal() {
        const written = parseInt(document.getElementById('written').value) || 0;
        const practical = parseInt(document.getElementById('practical').value) || 0;
        const viva = parseInt(document.getElementById('viva').value) || 0;
        document.getElementById('total').value = written + practical + viva;
    }
</script>

</body>
</html>
