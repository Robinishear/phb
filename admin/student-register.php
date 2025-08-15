<?php
session_start();

// If the admin is not logged in, redirect to login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: student-register.php");
    exit();
}

include('../includes/db.php'); // Database connection

session_start(); // Ensure session is started
$branch_id = $_SESSION['branch_id']; // Assuming branch_id is set during login


// Handle form submission to register student
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_name = ucwords(htmlspecialchars($_POST['student_name']));
    $father_name = ucwords(htmlspecialchars($_POST['father_name']));
    $mother_name = ucwords(htmlspecialchars($_POST['mother_name']));
    $date_of_birth = $_POST['date_of_birth'];
    // $issue_date = $_POST['issue_date'];
    // $expire_date = $_POST['expire_date'];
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

    $picture = $_FILES['picture']['name'];
    $upload_dir = '../uploads/';
    move_uploaded_file($_FILES['picture']['tmp_name'], $upload_dir . $picture);

    $full_mark = isset($_POST['full_mark']) && is_numeric($_POST['full_mark']) ? (int)$_POST['full_mark'] : 0;
    $written = isset($_POST['written']) && is_numeric($_POST['written']) ? (int)$_POST['written'] : 0;
    $practical = isset($_POST['practical']) && is_numeric($_POST['practical']) ? (int)$_POST['practical'] : 0;
    $viva = isset($_POST['viva']) && is_numeric($_POST['viva']) ? (int)$_POST['viva'] : 0;
        
        // ✅ Total Marks হিসাব করা
    $total = $written + $practical + $viva;
        
    $letter_grade = htmlspecialchars($_POST['letter_grade']);
    
    // **Issue Date & Expire Date Validation**
    $issue_date = !empty($_POST['issue_date']) ? $_POST['issue_date'] : NULL;
    $expire_date = !empty($_POST['expire_date']) ? $_POST['expire_date'] : NULL;

    $cgpa = htmlspecialchars($_POST['cgpa']);

    // Generate unique IDs
    $roll_number = rand(10000, 99999);
    $registration_number = rand(100000, 999999);
    $id_card_number = rand(10000, 99999);

    // Ensure unique roll, registration, and ID card numbers
    $stmt = $conn->prepare("SELECT COUNT(*) FROM students WHERE roll_number = ? OR registration_number = ? OR id_card_number = ?");
    $stmt->execute([$roll_number, $registration_number, $id_card_number]);
    while ($stmt->fetchColumn() > 0) {
        $roll_number = rand(10000, 99999);
        $registration_number = rand(100000, 999999);
        $id_card_number = rand(10000, 99999);
        $stmt->execute([$roll_number, $registration_number, $id_card_number]);
    }

    // Insert student data with branch_id
    $stmt = $conn->prepare("INSERT INTO students (roll_number, registration_number, id_card_number, student_name, father_name, mother_name, date_of_birth, issue_date, expire_date, gender, passport_number, guardian_phone, student_address, district, thana, search_course, duration, session, education_qualification, institute, picture, branch_id, full_mark, written, practical, viva, total, 
    letter_grade, cgpa) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$roll_number, $registration_number, $id_card_number, $student_name, $father_name, $mother_name, $date_of_birth, $issue_date, $expire_date, $gender, $passport_number, $guardian_phone, $student_address, $district, $thana, $search_course, $duration, $session, $education_qualification, $institute, $picture, $branch_id, $full_mark, $written, $practical, $viva, $total, 
    $letter_grade, $cgpa]);

    // সাক্সেস মেসেজ সেট করুন
    $_SESSION['success_message'] = "Successfully Student Added";

    // Redirect to prevent form resubmission
    header("Location: student-register.php");
    exit();
}


// AJAX call to get thana information based on district
if (isset($_GET['district'])) {
    $district = $_GET['district'];

    // SQL Query for fetching thana based on the selected district
    $stmt = $conn->prepare("SELECT thana FROM locations WHERE district = :district");
    $stmt->bindParam(':district', $district, PDO::PARAM_STR);
    $stmt->execute();
    $thanas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Generate options for thana dropdown
    echo '<option value="" disabled selected>Select Thana</option>';
    foreach ($thanas as $thana) {
        echo '<option value="' . htmlspecialchars($thana['thana']) . '">' . htmlspecialchars($thana['thana']) . '</option>';
    }
}

// Fetch students, durations, sessions, and qualifications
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

// Institute name from branches table
$stmt = $conn->prepare("SELECT * FROM branches ORDER BY institute_name ASC");
$stmt->execute();
$branches = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch districts for the dropdown
$stmt = $conn->prepare("SELECT DISTINCT district FROM locations ORDER BY district ASC");
$stmt->execute();
$districts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="">
<?php include 'header.php'; ?>
<div class="fluid-container  p-3"> <br>

        <?php
        if (isset($_SESSION['success_message'])) {
            echo '<div class="alert alert-success">' . $_SESSION['success_message'] . '</div>';
            unset($_SESSION['success_message']); // মেসেজ মুছে ফেলুন যাতে রিফ্রেশের পরে আবার না দেখায়
        }
        ?>
    <h2 class="mb-4">Student Registration</h2>

    
    <!-- Student Registration Form -->
    <form action="" method="POST" enctype="multipart/form-data" class="mb-4">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="student_name" class="form-label">Student Name</label>
                <input type="text" class="form-control" id="student_name" name="student_name" required autofocus>
            </div>
            <div class="col-md-4 mb-3">
                <label for="father_name" class="form-label">Father Name</label>
                <input type="text" class="form-control" id="father_name" name="father_name" required autofocus>
            </div>
            <div class="col-md-4 mb-3">
                <label for="mother_name" class="form-label">Mother Name</label>
                <input type="text" class="form-control" id="mother_name" name="mother_name" required autofocus>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-3 mb-3">
                <label for="date_of_birth" class="form-label">Date of Birth</label>
                <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" required autofocus>
            </div>
            <div class="col-md-3 mb-3">
                <label for="gender" class="form-label">Gender</label>
                <select class="form-control" id="gender" name="gender" required>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label for="passport_number" class="form-label">Passport/NID No.</label>
                <input type="text" class="form-control" id="passport_number" name="passport_number">
            </div>
            <div class="col-md-3 mb-3">
                <label for="guardian_phone" class="form-label">Guardian Phone Number</label>
                <input type="text" class="form-control" id="guardian_phone" name="guardian_phone" required>
            </div>
        </div>
        <!-- District and Thana Selection -->
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="student_address" class="form-label">Student Address</label>
                <input type="text" class="form-control" id="student_address" name="student_address" required>
            </div>
            <div class="col-md-4 mb-3">
                <label for="district" class="form-label">District</label>
                <select class="form-control" id="district" name="district" required>
                    <option value="" disabled selected>Select District</option>
                    <?php
                    foreach ($districts as $district) {
                        echo '<option value="' . htmlspecialchars($district['district']) . '">' . htmlspecialchars($district['district']) . '</option>';
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label for="thana" class="form-label">Thana</label>
                <select class="form-control" id="thana" name="thana" required>
                    <option value="" disabled selected>Select Thana</option>
                </select>
            </div>
        </div>

        <!-- Course, Duration, Session, Qualification -->
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="search_course" class="form-label">Search Course</label>
                <select class="form-control" id="search_course" name="search_course" required>
                    <option value="" disabled selected>Select a course</option>
                    <?php
                    $stmt = $conn->prepare("SELECT course_name FROM courses ORDER BY course_name ASC");
                    $stmt->execute();
                    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($courses as $course) {
                        echo '<option value="' . htmlspecialchars($course['course_name']) . '">' . htmlspecialchars($course['course_name']) . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label for="duration" class="form-label">Duration</label>
                <select class="form-control" id="duration" name="duration" required>
                    <option value="" disabled selected>Select a duration</option>
                    <?php
                    foreach ($durations as $duration_option) {
                        echo '<option value="' . htmlspecialchars($duration_option['duration_name']) . '">' . htmlspecialchars($duration_option['duration_name']) . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label for="session" class="form-label">Session</label>
                <select class="form-control" id="session" name="session" required>
                    <option value="" disabled selected>Select session</option>
                    <?php
                    foreach ($sessions as $session_option) {
                        echo '<option value="' . htmlspecialchars($session_option['session_name']) . '">' . htmlspecialchars($session_option['session_name']) . '</option>';
                    }
                    ?>
                </select>
            </div>
        </div>
        <!-- Institute and Picture -->
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="education_qualification" class="form-label">Education Qualification</label>
                <select class="form-control" id="education_qualification" name="education_qualification" required>
                    <option value="" disabled selected>Select qualification</option>
                    <?php
                    foreach ($qualifications as $qualification_option) {
                        echo '<option value="' . htmlspecialchars($qualification_option['qualification_name']) . '">' . htmlspecialchars($qualification_option['qualification_name']) . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label for="institute" class="form-label">Institute</label>
                <select class="form-control" id="institute" name="institute" required>
                    <option value="" disabled selected>Select Institute</option>
                    <?php
                    foreach ($branches as $branch) {
                        echo '<option value="' . htmlspecialchars($branch['institute_name']) . '">' . htmlspecialchars($branch['institute_name']) . '</option>';
                    }
                    ?>
                </select>
            </div>
            <!--<div class="col-md-4 mb-3">-->
                <!--<label for="picture" class="form-label">Picture</label>-->
                <!--<input type="file" class="form-control" id="picture" name="picture" required>-->
            <!--</div>-->
            
           <div class="col-md-4 mb-3">
                <label for="picture" class="form-label">Upload Picture</label>
                <input type="file" name="picture" class="form-control" id="picture" required>
                <?php
                if (isset($_POST['submit'])) {
                    if (isset($_FILES['picture']) && $_FILES['picture']['error'] == 0) {
                        
                        $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '../uploads/'; // ensures file is uploaded to 'bytibd.com/uploads'

                        if (!is_dir($upload_dir)) {
                            mkdir($upload_dir, 0777, true); // Create directory with permissions if it doesn't exist
                        }

                
                        // Get file name and create a unique name for the uploaded file
                        $file_name = basename($_FILES["picture"]["name"]);
                        $unique_name = time() . '_' . $file_name; // Create a unique name using the current timestamp
                        $target_file = $upload_dir . $unique_name;
                
                        // Move uploaded file to the target directory
                        if (move_uploaded_file($_FILES["picture"]["tmp_name"], $target_file)) {
                            $picture = $unique_name; // Save the unique name of the file
                        } else {
                            $picture = null; // If file upload fails, set $picture to null
                        }
                    } else {
                        $picture = null; // If no file is uploaded, set $picture to null
                    }
                
                    // If the file was uploaded successfully, save the file name into the database
                    if ($picture !== null) {
                        $insert = "INSERT INTO students (picture) VALUES ('$picture')";
                        if (mysqli_query($conn, $insert)) {
                            echo '<div class="alert alert-success">Image uploaded and saved successfully!</div>';
                        } else {
                            echo '<div class="alert alert-danger">Database error: ' . mysqli_error($conn) . '</div>';
                        }
                    } else {
                        echo '<div class="alert alert-warning">No image uploaded!</div>';
                    }
                }
                ?>
            </div>


            
        </div>

        <div class="row">
            <p class=""> ID Card Information </p>
            <hr>
            <div class="col-md-6 mb-3">
                <label for="issue_date" class="form-label">Issue Date</label>
                <input type="date" class="form-control" id="issue_date" name="issue_date">
            </div>
            <div class="col-md-6 mb-3">
                <label for="expire_date" class="form-label">Expire Date</label>
                <input type="date" class="form-control" id="expire_date" name="expire_date">
            </div>
            
        </div>

        <div class="row">
            <p class=""> Results Details </p>
            <hr>
            
            <div class="col-md-4 mb-3">
                <label for="examination_held" class="form-label">Examination Held</label>
                <input type="month" class="form-control" id="examination_held" name="examination_held" >
            </div>
            
            <div class="col-md-4 mb-3">
                <label for="publication" class="form-label">Publication Result</label>
                <input type="date" class="form-control" id="publication" name="publication" >
            </div>
            
            <div class="col-md-4 mb-3">
                <label for="full_mark" class="form-label">Full Mark</label>
                <input type="number" class="form-control" id="full_mark" name="full_mark" >
            </div>
            
        </div>
        <div class="row">
            <div class="col-md-2 mb-3">
                <label for="written" class="form-label">Written</label>
                <input type="number" class="form-control" id="written" name="written" >
            </div>
            <div class="col-md-2 mb-3">
                <label for="practical" class="form-label">Practical</label>
                <input type="number" class="form-control" id="practical" name="practical" >
            </div>
            <div class="col-md-2 mb-3">
                <label for="viva" class="form-label">Viva</label>
                <input type="number" class="form-control" id="viva" name="viva" >
            </div>
            <div class="col-md-2 mb-3">
                <label for="total" class="form-label">Total</label>
                <input type="number" class="form-control" id="total" name="total" readonly >
            </div>
            <div class="col-md-2 mb-3">
                <label for="letter_grade" class="form-label">Letter Grade</label>
                <select class="form-control" id="letter_grade" name="letter_grade">
                        <option value="" disabled selected>Select a Grade</option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B">B</option>
                        <option value="B-">B-</option>
                        <option value="C">C</option>
                        <option value="C-">C-</option>
                        <option value="D">D</option>
                        <option value="F">F</option>
                </select>
            </div>
            <div class="col-md-2 mb-3">
                <label for="cgpa" class="form-label">CGPA</label>
                <input type="number" class="form-control" id="cgpa" name="cgpa" >
            </div>
            
        </div>
        

        <button type="submit" class="btn btn-danger w-100">Submit</button>
    </form>
</div>

<!-- AJAX Script to fetch Thana based on selected District -->
<script>
    $(document).ready(function() {
    $('#district').change(function() {
        var district = $(this).val(); // Get selected district
        if (district) {
            $.ajax({
                url: '', // Same page for fetching thanas
                type: 'GET',
                data: { district: district }, // Send selected district to PHP script
                success: function(response) {
                    $('#thana').html(response); // Populate thana dropdown
                }
            });
        } else {
            $('#thana').html('<option value="">Select Thana</option>'); // Default option if district is empty
        }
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
