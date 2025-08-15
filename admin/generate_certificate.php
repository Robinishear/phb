<?php
session_start();
ob_start();

if (!isset($_SESSION['admin_logged_in'])) {
    die("Unauthorized access!");
}

require_once('../tcpdf/tcpdf.php'); // TCPDF লাইব্রেরি লিংক

include('../includes/db.php');

// ছাত্রের তথ্য আনা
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

// Custom TCPDF ক্লাস তৈরি
class MYPDF extends TCPDF {
    public function Header() {
        // চাইলে হেডার বাদ দিতে পারো
    }
    public function Footer() {
        // চাইলে ফুটারও বাদ দিতে পারো
    }
}

// PDF তৈরি
$pdf = new MYPDF('L', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetMargins(0, 0, 0, true);
$pdf->AddPage();

// ব্যাকগ্রাউন্ড ছবি (সার্টিফিকেট টেমপ্লেট)
$bg_image = '../branch/certificate.png';
$pdf->Image($bg_image, 0, 0, 297, 210, '', '', '', false, 300, '', false, false, 0);

// ফন্ট সেট
$pdf->SetFont('helvetica', '', 12);

// ডেটা বসানো
$pdf->SetTextColor(0, 0, 0);

// উদাহরণ হিসেবে কিছু ডেটা পজিশন নিচ্ছি, চাইলে তুমি CSS অনুযায়ী সাজিয়ে নিতে পারো
$pdf->SetXY(100, 80);
$pdf->Cell(100, 10, 'Name: ' . $student['student_name'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(100, 90);
$pdf->Cell(100, 10, 'Father\'s Name: ' . $student['father_name'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(100, 100);
$pdf->Cell(100, 10, 'Mother\'s Name: ' . $student['mother_name'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(100, 110);
$pdf->Cell(100, 10, 'Course: ' . $student['search_course'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(100, 120);
$pdf->Cell(100, 10, 'Roll No: ' . $student['roll_number'], 0, 1, 'L', 0, '', 0);

// QR Code (চাইলে এখানে TCPDF দিয়ে করতে পারো)
$qr_text = 'https://bytibd.com/frontend/qr-verification.php?id=' . $student['id'];
$style = array(
    'border' => 0,
    'padding' => 2,
    'fgcolor' => array(0,0,0),
    'bgcolor' => false
);
$pdf->write2DBarcode($qr_text, 'QRCODE,H', 20, 150, 40, 40, $style, 'N');

// PDF আউটপুট
ob_end_clean();
$pdf->Output('certificate_' . $student['id'] . '.pdf', 'I'); // 'D' দিলে অটো ডাউনলোড
?>
