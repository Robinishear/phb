<?php
session_start();
ob_start();

require_once('../tcpdf/tcpdf.php');
include('../includes/db.php');

// Fetch the student's details using the ID
if (isset($_GET['id'])) {
    $student_id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$student_id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$student) {
        die("Student not found!");
    }
} else {
    die("Invalid request!");
}

// Fetch the branch's signature using branch_id
if (isset($student['branch_id'])) {
    $branch_id = intval($student['branch_id']); // branch_id students টেবিল থেকে আসবে
    $stmt = $conn->prepare("SELECT signature_photo FROM branches WHERE branch_id = ?");
    $stmt->execute([$branch_id]);
    $branch = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$branch) {
        die("Branch not found!");
    }
} else {
    die("Branch ID not provided!");
}

// Custom TCPDF class
class MYPDF extends TCPDF {
    public function Header() {
        // Header if required
    }
    public function Footer() {
        // Footer if required
    }
}

// Create new PDF
$pdf = new MYPDF('P', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetAutoPageBreak(false, 0);
$pdf->SetMargins(0, 0, 0);
$pdf->AddPage();

// Background Image
$bg_image = '../branch/registration.png';
$pdf->Image($bg_image, 0, 0, 210, 297, '', '', '', false, 300, '', false, false, 0);

// Set Font
$pdf->SetFont('phpjsgdjj', '', 14);
$pdf->SetTextColor(0, 0, 0);

// Student Details
$pdf->SetXY(41, 62.8);
$pdf->Cell(100, 10, '' . $student['id_card_number'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(60, 72.8);
$pdf->Cell(100, 10, '' . $student['search_course'], 0, 1, 'C', 0, '', 0);

$pdf->SetXY(60, 105);
$pdf->Cell(100, 10, '' . $student['student_name'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(60, 116.8);
$pdf->Cell(100, 10, '' . $student['father_name'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(60, 128.5);
$pdf->Cell(100, 10, '' . $student['mother_name'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(60, 93.7);
$pdf->Cell(100, 10, '' . $student['registration_number'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(60, 140.3);
$pdf->Cell(100, 10, '' . $student['gender'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(60, 151.7);
$pdf->Cell(100, 10, '' . $student['institute'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(60, 162.6);
$pdf->Cell(100, 10, '' . $student['thana'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(60, 176.4);
$pdf->Cell(100, 10, '' . $student['district'], 0, 1, 'L', 0, '', 0);


// $pdf->SetXY(62, 166);
// $pdf->Cell(100, 10, html_entity_decode($student['thana'], ENT_QUOTES, 'UTF-8'), 0, 1, 'L', 0, '', 0);

// $pdf->SetXY(62, 179);
// $pdf->Cell(100, 10, html_entity_decode($student['district'], ENT_QUOTES, 'UTF-8'), 0, 1, 'L', 0, '', 0);

$pdf->SetXY(60, 187);
$pdf->Cell(100, 10, '' . $student['search_course'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(60, 198.9);
$pdf->Cell(100, 10, '' . $student['duration'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(60, 210.9);
$pdf->Cell(100, 10, '' . $student['session'], 0, 1, 'L', 0, '', 0);

// Student Picture
if (!empty($student['picture'])) {
    $picture_path = '../uploads/' . $student['picture'];
    if (file_exists($picture_path)) {
        $pdf->Image($picture_path, 160, 68, 30, 30, '', '', '', false, 300, '', false, false, 0);
    }
}

// Branch Signature (Check if branch signature exists and is available)
if (!empty($branch['signature_photo'])) {
    $signature_path = '../' . $branch['signature_photo'];
    if (file_exists($signature_path)) {
        $pdf->Image($signature_path, 90, 225, 50, 25, '', '', '', false, 300, '', false, false, 0);
    }
}

// QR Code (Optional)
$qr_text = 'https://bytibd.com/frontend/qr-verification.php?id=' . $student['id'];
$style = array(
    'border' => 0,
    'padding' => 2,
    'fgcolor' => array(0,0,0),
    'bgcolor' => false
);
$pdf->write2DBarcode($qr_text, 'QRCODE,H', 162, 100, 26, 26, $style, 'N');

// PDF আউটপুট
ob_end_clean();

$student_name = preg_replace('/[^A-Za-z0-9\-]/', '_', $student['student_name']);
$pdf->SetTitle('Reg of ' . $student['student_name']);
$pdf->Output('Reg_' . $student_name . '.pdf', 'D'); // 'I' = Inline View


$pdf->Output('Reg_' . $student['student_name'] . '.pdf', 'D'); // 'D' দিলে অটো ডাউনলোড
?>
