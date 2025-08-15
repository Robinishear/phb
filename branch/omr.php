<?php
// Include database connection
include('../includes/db.php');
include'header.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars($_POST['title']);
    $details = htmlspecialchars($_POST['details']);
    $published_date = $_POST['published_date'];

    // Handle PDF file upload
    $pdf_file = $_FILES['pdf_file']['name'];
    $upload_dir = '../uploads/';
    move_uploaded_file($_FILES['pdf_file']['tmp_name'], $upload_dir . $pdf_file);

    // Insert data into the database
    $stmt = $conn->prepare("INSERT INTO omr (title, details, published_date, pdf_file) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $details, $published_date, $pdf_file]);

    // Redirect to the same page to avoid form resubmission
    header("Location: omr.php");
    exit();
}

// Fetch all OMR records
$stmt = $conn->query("SELECT * FROM omr ORDER BY created_at DESC");
$omr_records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OMR Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5 py-4">




    <!-- Display OMR Records -->
    <h3 class="mb-3">OMR Sheet</h3>
    <table class="table table-bordered table-responsive">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Details</th>
                <th>Published Date</th>
                <th>PDF File</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($omr_records as $record): ?>
                <tr>
                    <td><?= htmlspecialchars($record['id']) ?></td>
                    <td><?= htmlspecialchars($record['title']) ?></td>
                    <td><?= htmlspecialchars($record['details']) ?></td>
                    <td><?= htmlspecialchars($record['published_date']) ?></td>
                    <td><a href="../admin/uploads/<?= htmlspecialchars($record['pdf_file']) ?>" target="_blank">View PDF</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
