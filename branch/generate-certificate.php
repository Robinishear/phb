<?php
require_once('tcpdf/tcpdf.php');

// স্টুডেন্ট ইনফো (ডাইনামিক ডেটাবেস থেকেও আনতে পারো)
$student = [
    'id' => 'BYTI-198120',
    'registration_number' => '2024-REG-001',
    'session' => '2023-2024',
    'student_name' => 'Md. Imran Hossain',
    'father_name' => 'Md. Ruhul Amin',
    'mother_name' => 'Most. Sufia Khatun',
    'institute' => 'Dhaka Technical School',
    'roll_number' => '123456',
    'examination_held' => 'March 2024',
    'cgpa' => '3.87',
    'publication' => '15 April 2025',
];

// নতুন PDF তৈরি
$pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);

// মেটাডাটা
$pdf->SetCreator('BYTI');
$pdf->SetAuthor('BYTI');
$pdf->SetTitle('Certificate');

// মার্জিন এবং পেজ সেটিংস
$pdf->SetMargins(0, 0, 0);
$pdf->SetAutoPageBreak(false, 0);
$pdf->AddPage();

// ব্যাকগ্রাউন্ড ইমেজ বসাও
$pdf->Image('certificate.png', 0, 0, 297, 210, '', '', '', false, 300, '', false, false, 0);

// ফন্ট সেট করো
$pdf->SetFont('times', '', 12);
$pdf->SetTextColor(0, 0, 0); // কালো রঙ

// XY পজিশনে লেখা বসাও
$pdf->SetXY(25, 43.5);
$pdf->Write(0, $student['id']);

$pdf->SetXY(222, 43.5);
$pdf->Write(0, $student['registration_number']);

$pdf->SetXY(222, 54.5);
$pdf->Write(0, $student['session']);

$pdf->SetXY(85, 69);
$pdf->SetFont('times', 'B', 14);
$pdf->Write(0, $student['student_name']);

$pdf->SetXY(100, 78.2);
$pdf->SetFont('times', '', 12);
$pdf->Write(0, $student['father_name']);

$pdf->SetXY(100, 87.2);
$pdf->Write(0, $student['mother_name']);

$pdf->SetXY(55, 96);
$pdf->Write(0, $student['institute']);

$pdf->SetXY(85, 105.3);
$pdf->Write(0, $student['roll_number']);

$pdf->SetXY(118, 114);
$pdf->Write(0, $student['examination_held']);

$pdf->SetXY(170, 114);
$pdf->Write(0, $student['cgpa']);

$pdf->SetXY(57, 195.5);
$pdf->Write(0, $student['publication']);

// ফাইনাল আউটপুট (Download করতে চাইলে 'D', ব্রাউজারে দেখাতে চাইলে 'I')
$pdf->Output('certificate.pdf', 'I');
