<?php
session_start();
include('../includes/db.php');

if (!isset($_GET['id'])) {
    die('Invalid Request');
}

$student_id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die('Student not found');
}
?>

<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>Admit Card Preview</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        iframe {
            width: 100%;
            height: 90vh;
            border: none;
        }
    </style>
</head>
<body>

<div class="container my-4">
    <!--<h3 class="text-center mb-4">Admit Card Preview</h3>-->
    <!-- ডাউনলোড বাটন -->
    <div class="text-center mt-4 py-3">
        <a href="download-admit.php?id=<?= htmlspecialchars($student['id']) ?>" class="btn btn-success btn-lg" target="_blank">
            Download
        </a>
    </div>

    <!-- এখানে প্রিভিউ দেখবে -->
    <iframe src="admit-preview-pdf.php?id=<?= htmlspecialchars($student['id']) ?>"></iframe>

    
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
