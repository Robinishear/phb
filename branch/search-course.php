<?php
include('../includes/db.php');

$search = $_POST['search'] ?? '';

$stmt = $conn->prepare("SELECT course_name FROM courses WHERE course_name LIKE ? LIMIT 10");
$stmt->execute(["%$search%"]);

$data = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $data[] = [
        "id" => $row['course_name'],
        "text" => $row['course_name']
    ];
}

echo json_encode($data);
?>
