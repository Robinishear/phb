<?php
// Include database connection
include('../includes/db.php');

// Get the record ID from the URL
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: omr.php");
    exit();
}

// Fetch the record to edit
$stmt = $conn->prepare("SELECT * FROM omr WHERE id = ?");
$stmt->execute([$id]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
    header("Location: omr.php");
    exit();
}

// Handle form submission for updating the record
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars($_POST['title']);
    $details = htmlspecialchars($_POST['details']);
    $published_date = $_POST['published_date'];

    // Handle optional PDF upload
    $pdf_file = $record['pdf_file'];
    if (!empty($_FILES['pdf_file']['name'])) {
        $pdf_file = $_FILES['pdf_file']['name'];
        $upload_dir = 'uploads/';
        move_uploaded_file($_FILES['pdf_file']['tmp_name'], $upload_dir . $pdf_file);
        
        // Delete old PDF file if a new one is uploaded
        if (file_exists($upload_dir . $record['pdf_file'])) {
            unlink($upload_dir . $record['pdf_file']);
        }
    }

    // Update record in the database
    $stmt = $conn->prepare("UPDATE omr SET title = ?, details = ?, published_date = ?, pdf_file = ? WHERE id = ?");
    $stmt->execute([$title, $details, $published_date, $pdf_file, $id]);

    // Redirect back to omr.php
    header("Location: omr.php");
    exit();
}
?>


<?php include'header.php'?>;
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit OMR Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Edit OMR Record</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($record['title']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="details" class="form-label">Details</label>
                <textarea class="form-control" id="details" name="details" rows="3" required><?= htmlspecialchars($record['details']) ?></textarea>
            </div>
            <div class="mb-3">
                <label for="published_date" class="form-label">Published Date</label>
                <input type="date" class="form-control" id="published_date" name="published_date" value="<?= htmlspecialchars($record['published_date']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="pdf_file" class="form-label">PDF File</label>
                <input type="file" class="form-control" id="pdf_file" name="pdf_file" accept="application/pdf">
                <p class="mt-2">Current File: <a href="uploads/<?= htmlspecialchars($record['pdf_file']) ?>" target="_blank"><?= htmlspecialchars($record['pdf_file']) ?></a></p>
            </div>
            <button type="submit" class="btn btn-primary w-100">Update Record</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
