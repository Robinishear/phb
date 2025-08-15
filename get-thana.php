<?php
include('../includes/db.php');

if (isset($_GET['district'])) {
    $district = $_GET['district'];

    $stmt = $conn->prepare("SELECT thana FROM locations WHERE district = ?");
    $stmt->execute([$district]);
    $thanas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo '<option value="" disabled selected>Select Thana</option>';
    foreach ($thanas as $thana) {
        echo '<option value="' . htmlspecialchars($thana['thana']) . '">' . htmlspecialchars($thana['thana']) . '</option>';
    }
}
?>
