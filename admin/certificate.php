<?php
session_start();
ob_start();

// if (!isset($_SESSION['admin_logged_in'])) {
//     die("Unauthorized access!");
// }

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

$pdf = new MYPDF('L', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetAutoPageBreak(false, 0); // নতুন লাইন যোগ করো
$pdf->SetMargins(0, 0, 0);        // নতুন লাইন যোগ করো
$pdf->AddPage();

// $pdf->AddFont('dmseriftextregular', '', 'dmseriftextregular.php');
// $pdf->SetFont('dmseriftextregular', '', 12);


// ব্যাকগ্রাউন্ড ছবি (সার্টিফিকেট টেমপ্লেট)
$bg_image = '../branch/certificate.png';
$pdf->Image($bg_image, 0, 0, 297, 210, '', '', '', false, 300, '', false, false, 0);

// ফন্ট সেট
$pdf->SetFont('phpjsgdjj', '', 14);

// ডেটা বসানো
$pdf->SetTextColor(0, 0, 0);

// উদাহরণ হিসেবে কিছু ডেটা পজিশন নিচ্ছি, চাইলে তুমি CSS অনুযায়ী সাজিয়ে নিতে পারো

$pdf->SetXY(96, 84);
$pdf->Cell(100, 10, '' . $student['id_card_number'], 0, 1, 'L', 0, '', 0);


$pdf->SetXY(230, 76);
$pdf->Cell(100, 10, '' . $student['registration_number'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(222, 84);
$pdf->Cell(100, 10, '' . $student['session'], 0, 1, 'L', 0, '', 0);


$pdf->SetXY(115, 94);
$pdf->Cell(100, 10, '' . $student['student_name'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(115, 105);
$pdf->Cell(100, 10, '' . $student['father_name'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(115, 115.1);
$pdf->Cell(100, 10, '' . $student['mother_name'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(100, 125.5);
$pdf->Cell(100, 10, '' . $student['institute'], 0, 1, 'L', 0, '', 0);


$pdf->SetXY(155, 136);
$pdf->Cell(100, 10, '' . $student['search_course'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(146, 147.3);
$pdf->Cell(100, 10, '' . $student['examination_held'], 0, 1, 'L', 0, '', 0);


$pdf->SetXY(226, 147.5);
$pdf->Cell(100, 10, '' . $student['cgpa'], 0, 1, 'L', 0, '', 0);


$pdf->SetXY(108, 137);
$pdf->Cell(100, 10, '' . $student['roll_number'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(71, 184);
$pdf->Cell(100, 10, '' . $student['publication'], 0, 1, 'L', 0, '', 0);


// QR Code (চাইলে এখানে TCPDF দিয়ে করতে পারো)
$qr_text = 'https://bytibd.com/frontend/qr-verification.php?id=' . $student['id'];
$style = array(
    'border' => 0,
    'padding' => 2,
    'fgcolor' => array(0,0,0),
    'bgcolor' => false
);
$pdf->write2DBarcode($qr_text, 'QRCODE,H', 35, 120, 25, 25, $style, 'N');


// PDF আউটপুট
ob_end_clean();
$student_name = preg_replace('/[^A-Za-z0-9\-]/', '_', $student['student_name']);
$pdf->SetTitle('certificate of ' . $student['student_name']);
$pdf->Output('certificate_' . $student_name . '.pdf', 'D'); // 'I' = Inline View


$pdf->Output('certificate_' . $student['student_name'] . '.pdf', 'D'); // 'D' দিলে অটো ডাউনলোড
?>
