<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('../includes/db.php'); // Database connection

session_start(); // Ensure session is started
$branch_id = $_SESSION['branch_id']; // Assuming branch_id is set during login

$branch_id = $_SESSION['branch_id'] ?? null;

$institute_name = '';
if ($branch_id) {
    // যদি আপনার টেবিলে 'branch_id' কলাম থাকে
    $stmt = $conn->prepare("SELECT institute_name FROM branches WHERE branch_id = ?");
    $stmt->execute([$branch_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result) {
        $institute_name = $result['institute_name'];
    }
}

// Handle form submission to register student
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_name = ucwords(htmlspecialchars($_POST['student_name']));
    $father_name = ucwords(htmlspecialchars($_POST['father_name']));
    $mother_name = ucwords(htmlspecialchars($_POST['mother_name']));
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
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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


   