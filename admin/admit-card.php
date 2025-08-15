<?php
session_start();
ob_start();

require_once('../tcpdf/tcpdf.php');
include('../includes/db.php');

// Fetch the student's details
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

// Fetch the branch's signature
$branch_id = intval($student['branch_id']);
$stmt = $conn->prepare("SELECT signature_photo FROM branches WHERE branch_id = ?");
$stmt->execute([$branch_id]);
$branch = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$branch) {
    die("Branch not found!");
}

// Custom TCPDF class
class MYPDF extends TCPDF {
    public function Header() {}
    public function Footer() {}
}

// Create new PDF
$pdf = new MYPDF('L', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetAutoPageBreak(false, 0);
$pdf->SetMargins(0, 0, 0);
$pdf->AddPage();

// Background Image
$bg_image = '../branch/admit.png';
$pdf->Image($bg_image, 0, 0, 297, 210, '', '', '', false, 300, '', false, false, 0);

// Set Font
$pdf->SetFont('phpjsgdjj', '', 14);
$pdf->SetTextColor(0, 0, 0);

// Student Details
$pdf->SetXY(47, 69);
$pdf->Cell(100, 10, $student['id_card_number'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(82, 78.4);
$pdf->Cell(100, 10, $student['branch_id'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(82, 87);
$pdf->Cell(100, 10, $student['institute'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(82, 95.5);
$pdf->Cell(100, 10, $student['student_name'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(82, 104.9);
$pdf->Cell(100, 10, $student['father_name'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(82, 113.6);
$pdf->Cell(100, 10, $student['mother_name'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(82, 122.2);
$pdf->Cell(100, 10, $student['roll_number'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(82, 130.9);
$pdf->Cell(100, 10, $student['registration_number'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(82, 140);
$pdf->Cell(100, 10, 'Regular', 0, 1, 'L', 0, '', 0);

// Student Picture
if (!empty($student['picture'])) {
    $picture_path = '../uploads/' . $student['picture'];
    if (file_exists($picture_path)) {
        $pdf->Image($picture_path, 238, 68, 30, 30, '', '', '', false, 300, '', false, false, 0);
    }
}

// QR Code
$qr_text = 'https://bytibd.com/frontend/qr-verification.php?id=' . $student['id'];
$style = array(
    'border' => 0,
    'padding' => 2,
    'fgcolor' => array(0,0,0),
    'bgcolor' => false
);
$pdf->write2DBarcode($qr_text, 'QRCODE,H', 240, 100, 28, 28, $style, 'N');


// Output PDF inline (Browser Preview)
ob_end_clean();
$student_name = preg_replace('/[^A-Za-z0-9\-]/', '_', $student['student_name']);
$pdf->SetTitle('Admit of ' . $student['student_name']);
$pdf->Output('Admit_' . $student_name . '.pdf', 'D'); // 'I' = Inline View

exit;
?>
