<?php
include('../includes/db.php');

if (isset($_GET['id'])) {
    $student_id = intval($_GET['id']);
    // Check if student exists in the database
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$student_id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$student) {
        die("Student not found!"); // If no student data found
    }
} else {
    die("Invalid request!");
}
?>
<?php include 'header.php' ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .student-info-container {
            width: 90%;
            max-width: 600px;
            margin: 20px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .student-info-header {
            text-align: center;
            background: #0056b3;
            color: #fff;
            padding: 20px 0;
            font-size: 1.5em;
        }
        .student-photo {
            display: block;
            width: 150px;
            height: 200px;
            margin: 20px auto;
            border-radius: 2%;
            object-fit: cover;
            border: 1px solid #0056b3;
        }
        .student-details {
            padding: 20px;
        }
        .student-details table {
            width: 100%;
            border-collapse: collapse;
        }
        .student-details td {
            padding: 10px;
            border-bottom: 1px solid #ccc;
        }
        .student-details td:first-child {
            font-weight: bold;
            color: #333;
            width: 40%;
        }
        .student-details td:last-child {
            text-align: left;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="student-info-container">
        <div class="student-info-header">Student Information</div>
        <img class="student-photo" src="../uploads/<?= htmlspecialchars($student['picture']); ?>" alt="Student Photo">
        <div class="student-details">
            <table>
                <tr>
                    <td>Registration Number:</td>
                    <td><?= htmlspecialchars($student['registration_number']); ?></td>
                </tr>
                <tr>
                    <td>Student Name:</td>
                    <td><?= htmlspecialchars($student['student_name']); ?></td>
                </tr>
                <tr>
                    <td>Father's Name:</td>
                    <td><?= htmlspecialchars($student['father_name']); ?></td>
                </tr>
                <tr>
                    <td>Mother's Name:</td>
                    <td><?= htmlspecialchars($student['mother_name']); ?></td>
                </tr>
                <tr>
                    <td>Gender:</td>
                    <td><?= htmlspecialchars($student['gender']); ?></td>
                </tr>
                <tr>
                    <td>District:</td>
                    <td><?= htmlspecialchars($student['district']); ?></td>
                </tr>
                <tr>
                    <td>Institute:</td>
                    <td><?= htmlspecialchars($student['institute']); ?></td>
                </tr>
                <tr>
                    <td>Course:</td>
                    <td><?= htmlspecialchars($student['search_course']); ?></td>
                </tr>
                <tr>
                    <td>Duration:</td>
                    <td><?= htmlspecialchars($student['duration']); ?></td>
                </tr>
                <tr>
                    <td>Session:</td>
                    <td><?= htmlspecialchars($student['session']); ?></td>
                </tr>
                <tr>
                    <td>Thana:</td>
                    <td><?= htmlspecialchars($student['thana']); ?></td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>

<?php include 'footer.php' ?>
