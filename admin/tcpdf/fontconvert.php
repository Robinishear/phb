<?php
require_once('tcpdf.php');

$fontfile = dirname(__FILE__) . '/fonts/DMSerifText-Regular.ttf';
$fontname = TCPDF_FONTS::addTTFfont($fontfile, 'TrueTypeUnicode', '', 96);

echo 'Font created successfully! Font name: ' . $fontname;
?>
