<?php
session_start();
ob_start();

require_once('../tcpdf/tcpdf.php'); // TCPDF লাইব্রেরি লিংক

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


// ব্যাকগ্রাউন্ড ছবি (সার্টিফিকেট টেমপ্লেট)
$bg_image = '../branch/admit.png';
$pdf->Image($bg_image, 0, 0, 297, 210, '', '', '', false, 300, '', false, false, 0);

// ফন্ট সেট
$pdf->SetFont('phpjsgdjj', '', 14);

// ডেটা বসানো
$pdf->SetTextColor(0, 0, 0);

// উদাহরণ হিসেবে কিছু ডেটা পজিশন নিচ্ছি, চাইলে তুমি CSS অনুযায়ী সাজিয়ে নিতে পারো

$pdf->SetXY(47, 69);
$pdf->Cell(100, 10, '' . $student['id_card_number'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(82, 78.4);
$pdf->Cell(100, 10, '' . $student['branch_id'], 0, 1, 'L', 0, '', 0);



$pdf->SetXY(82, 95.5);
$pdf->Cell(100, 10, '' . $student['student_name'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(82, 104.9);
$pdf->Cell(100, 10, '' . $student['father_name'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(82, 113.6);
$pdf->Cell(100, 10, '' . $student['mother_name'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(82, 87);
$pdf->Cell(100, 10, '' . $student['institute'], 0, 1, 'L', 0, '', 0);


$pdf->SetXY(82, 122.2);
$pdf->Cell(100, 10, '' . $student['roll_number'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(82, 130.9);
$pdf->Cell(100, 10, '' . $student['registration_number'], 0, 1, 'L', 0, '', 0);

// নিচে ম্যানুয়াল টেক্সট বসানোর জন্য নতুন পজিশনে যাওয়ার পরে
$pdf->SetXY(82, 140); // নতুন পজিশন সেট
$pdf->Cell(100, 10, 'Regular', 0, 1, 'L', 0, '', 0);


// স্টুডেন্টের ছবি যোগ করা
if (!empty($student['picture'])) {
    $picture_path = '../branch/uploads/' . $student['picture'];
    if (file_exists($picture_path)) {
        // ছবি পিডিএফে যুক্ত করা
        $pdf->Image($picture_path, 238, 68, 30, 30, '', '', '', false, 300, '', false, false, 0);
    }
}


// QR Code (চাইলে এখানে TCPDF দিয়ে করতে পারো)
$qr_text = 'https://bytibd.com/frontend/qr-verification.php?id=' . $student['id'];
$style = array(
    'border' => 0,
    'padding' => 2,
    'fgcolor' => array(0,0,0),
    'bgcolor' => false
);
$pdf->write2DBarcode($qr_text, 'QRCODE,H', 240, 100, 28, 28, $style, 'N');




// PDF আউটপুট
ob_end_clean();
$pdf->Output('certificate_' . $student['id'] . '.pdf', 'I'); // 'D' দিলে অটো ডাউনলোড
?>