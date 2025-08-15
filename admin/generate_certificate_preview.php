<?php
session_start();
ob_start();

// Custom Font Add (Font file আগে convert করে tcpdf/fonts ফোল্ডারে রাখতে হবে)
$pdf->AddFont('dmseriftext', '', 'dmseriftext.php');
$pdf->SetFont('dmseriftext', '', 16);

require_once('../tcpdf/tcpdf.php');
include('../includes/db.php');

if (!isset($_GET['id'])) {
    die("Invalid request!");
}

$student_id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found!");
}

// Custom PDF Class
class MYPDF extends TCPDF {
    public function Header() {}
    public function Footer() {}
}

// PDF Setup
$pdf = new MYPDF('L', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetAutoPageBreak(false, 0);
$pdf->SetMargins(0, 0, 0);
$pdf->AddPage();

// Background Image
$pdf->Image('../branch/certificate.png', 0, 0, 297, 210, '', '', '', false, 300, '', false, false, 0);




// Text Color
$pdf->SetTextColor(0, 0, 0);

// Student Name
$pdf->SetXY(90, 80); // X,Y পজিশন কাস্টমাইজ করে দিবে
$pdf->Cell(120, 10, $student['student_name'], 0, 1, 'C');

// Father Name
$pdf->SetXY(90, 90);
$pdf->Cell(120, 10, 'Father: ' . $student['father_name'], 0, 1, 'C');

// Mother Name (যদি লাগে)
$pdf->SetXY(90, 100);
$pdf->Cell(120, 10, 'Mother: ' . $student['mother_name'], 0, 1, 'C');

// Course Name
$pdf->SetXY(90, 110);
$pdf->Cell(120, 10, 'Course: ' . $student['search_course'], 0, 1, 'C');

// Roll Number
$pdf->SetXY(90, 120);
$pdf->Cell(120, 10, 'Roll: ' . $student['roll_number'], 0, 1, 'C');

// CGPA (যদি cgpa কলাম থাকে)
$pdf->SetXY(90, 130);
$pdf->Cell(120, 10, 'CGPA: ' . $student['cgpa'], 0, 1, 'C');

// QR Code
$qr_text = 'https://bytibd.com/frontend/qr-verification.php?id=' . $student['id'];
$style = array(
    'border' => 0,
    'padding' => 1,
    'fgcolor' => array(0, 0, 0),
    'bgcolor' => false
);
$pdf->write2DBarcode($qr_text, 'QRCODE,H', 10, 150, 30, 30, $style, 'N');

// Output
ob_end_clean();
$pdf->Output('Certificate.pdf', 'I');
?>
