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

// TCPDF পেপার সাইজ এবং অটো পেজ ব্রেক সেট
$pdf = new MYPDF('P', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetAutoPageBreak(false, 0); // নতুন লাইন যোগ করো
$pdf->SetMargins(0, 0, 0);        // নতুন লাইন যোগ করো
$pdf->AddPage();

// ব্যাকগ্রাউন্ড ছবি (সার্টিফিকেট টেমপ্লেট)
$bg_image = '../branch/registration.png';
// ব্যাকগ্রাউন্ড ইমেজকে পুরো A4 পোর্ট্রেট পেইজে ফিট করার জন্য 210mm x 297mm পরিমাপ ব্যবহার করা হয়েছে।
$pdf->Image($bg_image, 0, 0, 210, 297, '', '', '', false, 300, '', false, false, 0);


// ফন্ট সেট
$pdf->SetFont('phpjsgdjj', '', 14);

// ডেটা বসানো
$pdf->SetTextColor(0, 0, 0);

// উদাহরণ হিসেবে কিছু ডেটা পজিশন নিচ্ছি, চাইলে তুমি CSS অনুযায়ী সাজিয়ে নিতে পারো

$pdf->SetXY(41, 62.8);
$pdf->Cell(100, 10, '' . $student['id_card_number'], 0, 1, 'L', 0, '', 0);

$pdf->SetXY(60, 72.8); // X এবং Y কোঅর্ডিনেট সেট
$pdf->Cell(100, 10, '' . $student['search_course'], 0, 1, 'C', 0, '', 0); // 'C' দিয়ে টেক্সট মাঝখানে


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


// $pdf->SetXY(62, 168);
// $pdf->Cell(100, 10, html_entity_decode($student['thana'], ENT_QUOTES, 'UTF-8'), 0, 1, 'L', 0, '', 0);

// $pdf->SetXY(62, 181.5);
// $pdf->Cell(100, 10, html_entity_decode($student['district'], ENT_QUOTES, 'UTF-8'), 0, 1, 'L', 0, '', 0);


$pdf->SetXY(60, 187);
$pdf->Cell(100, 10, '' . $student['search_course'], 0, 1, 'L', 0, '', 0);


$pdf->SetXY(60, 198.9);
$pdf->Cell(100, 10, '' . $student['duration'], 0, 1, 'L', 0, '', 0);


$pdf->SetXY(60, 210.9);
$pdf->Cell(100, 10, '' . $student['session'], 0, 1, 'L', 0, '', 0);


// স্টুডেন্টের ছবি যোগ করা
if (!empty($student['picture'])) {
    $picture_path = '../uploads/' . $student['picture'];
    if (file_exists($picture_path)) {
        // ছবি পিডিএফে যুক্ত করা
        $pdf->Image($picture_path, 160, 68, 30, 30, '', '', '', false, 300, '', false, false, 0);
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

// QR কোডকে পৃষ্ঠার ডানদিকে রাখার জন্য X কোঅর্ডিনেট পরিবর্তন করেছি
$pdf->write2DBarcode($qr_text, 'QRCODE,H', 162, 100, 26, 26, $style, 'N'); 


// ব্রাঞ্চ সিগনেচার ছবি যোগ করা
if (!empty($branch['signature_photo'])) {
    $signature_path = 'https://bytibd.com/' . htmlspecialchars($branch['signature_photo']);
    // URL থেকে ছবি পিডিএফে যুক্ত করা
    $pdf->Image($signature_path, 86, 225, 30, 20, '', '', '', false, 300, '', false, false, 0);
}



// PDF আউটপুট
ob_end_clean();

$student_name = preg_replace('/[^A-Za-z0-9\-]/', '_', $student['student_name']);
$pdf->SetTitle('Reg of ' . $student['student_name']);
$pdf->Output('Reg_' . $student_name . '.pdf', 'D'); // 'I' = Inline View


$pdf->Output('Reg_' . $student['student_name'] . '.pdf', 'D'); // 'D' দিলে অটো ডাউনলোড
?>


