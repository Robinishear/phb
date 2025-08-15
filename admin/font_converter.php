<?php
require_once('../tcpdf/tcpdf.php');
require_once('../tcpdf/include/tcpdf_fonts.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fontFile = $_FILES['font_file']['tmp_name'];
    $fontName = pathinfo($_FILES['font_file']['name'], PATHINFO_FILENAME);

    if (!file_exists($fontFile)) {
        die('Font file not uploaded properly.');
    }

    $output = TCPDF_FONTS::addTTFfont($fontFile, 'TrueTypeUnicode', '', 32);

    if ($output) {
        echo "Font converted successfully!<br>";
        echo "Font Name: " . $output;
    } else {
        echo "Font conversion failed.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Font Converter - TCPDF</title>
</head>
<body>
    <h2>Upload TTF Font to Convert</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="file" name="font_file" required><br><br>
        <button type="submit">Convert Font</button>
    </form>
</body>
</html>
