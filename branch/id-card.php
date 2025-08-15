<?php
include('../includes/db.php');

// Fetch the student's details using the ID
if (isset($_GET['id'])) {
    $student_id = intval($_GET['id']);
    
    // Fetch student data from students table
    $stmt_student = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt_student->execute([$student_id]);
    $student = $stmt_student->fetch(PDO::FETCH_ASSOC);

    if (!$student) {
        die("Student not found!");
    }

    // Fetch branch data from branches table
    $branch_id = $student['branch_id'];
    $stmt_branch = $conn->prepare("SELECT * FROM branches WHERE branch_id = ?");
    $stmt_branch->execute([$branch_id]);
    $branch = $stmt_branch->fetch(PDO::FETCH_ASSOC);

    if (!$branch) {
        die("Branch not found!");
    }
} else {
    die("Invalid request!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>ID Card</title>
    <link rel="stylesheet" href="../branch/css/certificate.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>

    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #dddbdb;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
        }

        .button-container {
            width: 100%;
            text-align: center;
            position: fixed;
            top: 0;
            left: 0;
            background: #fff;
            padding: 10px 0;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        button {
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            background-color: #007bff;
            color: white;
            cursor: pointer;
            border-radius: 5px;
        }

        button:hover {
            background-color: #0056b3;
        }

        .certificate-container {
            position: relative;
            width: 100%;
            max-width: 1350px;
            height: auto;
            aspect-ratio: 1350 / 966;
            background-image: url('../branch/idcard.png');
            background-size: contain;
            background-repeat: no-repeat;
            margin-top: 80px;
        }

        .certificate-text {
            position: absolute;
            font-size: 16px;
            color: white;
            font-family: "Roboto", serif;
            font-weight: 400;
            font-style: normal;
        }

        .id { left: 16%; top: 40%; }
        .institute { left: 16%; top: 51.2%; }
        .student-name { left: 16%; top: 44.5%; }
        .father-name { left: 16%; top: 60%; } 
        .mother-name { left: 16%; top: 64%; } 
        .search_course { left: 16%; top: 68.5%; }
        .session { left: 16%; top: 73%; }
        .student_address { left: 16%; top: 77%; }
        .number { left: 16%; top: 81.3%; }
        .roll_number { left: 16%; top: 55.5%; }
        .mobile_number { left: 60.5%; top: 39.3%; }
        .issue_date { left: 55.5%; top: 53.1%; }
        .expire_date { left: 55.5%; top: 57.3%; }

        /* স্টুডেন্ট ইমেজ রেস্পনসিভ এবং রাউন্ডেড */
        .student-picture {
            position: absolute;
            left: 33.2%;
            top: 22%;
            width: 100px; /* ডিফল্ট সাইজ */
            height: 100px; /* ডিফল্ট সাইজ */
            border-radius: 50%; /* সম্পূর্ণ রাউন্ড */
            object-fit: cover; /* ইমেজ যেন ফিট হয়ে থাকে */
            aspect-ratio: 1 / 1; /* সব ইমেজ স্কয়ার হবে */
            border: 2px solid #fff; /* সুন্দর দেখানোর জন্য বর্ডার */
        }
    </style>
</head>
<body>
    <div class="button-container">
        <button onclick="downloadPDF()">Download PDF</button>
    </div>

    <div class="certificate-container" id="certificate">
        <div style="color: black;" class="certificate-text id"><?= htmlspecialchars($student['id']); ?></div>
        <div style="color: black;" class="certificate-text student-name"><?= htmlspecialchars($student['student_name']); ?></div>
        <div class="certificate-text father-name"><?= htmlspecialchars($student['father_name']); ?></div>
        <div class="certificate-text mother-name"><?= htmlspecialchars($student['mother_name']); ?></div>
        <div class="certificate-text search_course"><?= htmlspecialchars($student['search_course']); ?></div>
        <div class="certificate-text session"><?= htmlspecialchars($student['session']); ?></div>
        <div class="certificate-text student_address"><?= htmlspecialchars($student['thana']) . ', ' . htmlspecialchars($student['district']); ?></div>
        <div class="certificate-text number"><?= htmlspecialchars($student['guardian_phone']); ?></div>
        <div class="certificate-text institute"><?= htmlspecialchars($student['institute']); ?></div>
        <div class="certificate-text roll_number"><?= htmlspecialchars($student['roll_number']); ?></div>

        <img class="student-picture" 
            src="../branch/uploads/<?= htmlspecialchars($student['picture']) ?>" 
            alt="Student Picture">

        <div style="color: black;" class="certificate-text mobile_number"><?= htmlspecialchars($branch['mobile_number']); ?></div>
        <div class="certificate-text issue_date"><?= htmlspecialchars($student['issue_date']); ?></div>
        <div class="certificate-text expire_date"><?= htmlspecialchars($student['expire_date']); ?></div>
    </div>

    <script>
        async function downloadPDF() {
            const { jsPDF } = window.jspdf;
            const certificate = document.getElementById('certificate');

            const canvas = await html2canvas(certificate, {
                scale: 3, // কোয়ালিটি ভালো রাখতে ৩ সেট করা হয়েছে
                useCORS: true, 
                scrollY: -window.scrollY,
            });

            const imgData = canvas.toDataURL('image/jpeg', 0.8); // JPEG 80% কোয়ালিটি ব্যবহার করা হয়েছে
            const pdf = new jsPDF('landscape', 'mm', 'a4'); 
            
            const imgWidth = 277; // A4 ল্যান্ডস্কেপে ফিট করানোর জন্য
            const imgHeight = 190;

            pdf.addImage(imgData, 'JPEG', 10, 10, imgWidth, imgHeight);
            pdf.save('Registration_Certificate.pdf');
        }
    </script>
</body>
</html>
