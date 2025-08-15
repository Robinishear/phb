<?php
// Include database connection
include('../includes/db.php');

session_start();

// If the admin is not logged in, redirect to login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars($_POST['title']);
    $details = htmlspecialchars($_POST['details']);
    $published_date = $_POST['published_date'];

    // Handle PDF upload
    $pdf_file = $_FILES['pdf_file']['name'];
    $upload_dir = 'uploads/';
    move_uploaded_file($_FILES['pdf_file']['tmp_name'], $upload_dir . $pdf_file);

    // Insert data into database
    $stmt = $conn->prepare("INSERT INTO omr (title, details, published_date, pdf_file) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $details, $published_date, $pdf_file]);

    // Redirect to the same page
    header("Location: omr.php");
    exit();
}

// Fetch all records
$stmt = $conn->prepare("SELECT * FROM omr ORDER BY created_at DESC");
$stmt->execute();
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<?php include'header.php'?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OMR Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="fluid-container p-2">
        <h2 class="mb-4">OMR Management</h2>

        <!-- Form to add new OMR -->
        <form action="" method="POST" enctype="multipart/form-data" class="mb-4">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="mb-3">
                <label for="details" class="form-label">Details</label>
                <textarea class="form-control" id="details" name="details" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="published_date" class="form-label">Published Date</label>
                <input type="date" class="form-control" id="published_date" name="published_date" required>
            </div>
            <div class="mb-3">
                <label for="pdf_file" class="form-label">PDF File</label>
                <input type="file" class="form-control" id="pdf_file" name="pdf_file" accept="application/pdf" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Add OMR</button>
        </form>

        <!-- Display all OMR records -->
        <h3>All OMR Records</h3>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Details</th>
                    <th>Published Date</th>
                    <th>PDF File</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $record): ?>
                    <tr>
                        <td><?= $record['id'] ?></td>
                        <td><?= htmlspecialchars($record['title']) ?></td>
                        <td><?= htmlspecialchars($record['details']) ?></td>
                        <td><?= htmlspecialchars($record['published_date']) ?></td>
                        <td><a href="uploads/<?= htmlspecialchars($record['pdf_file']) ?>" target="_blank">View PDF</a></td>
                        <td>
                            <a href="omr-edit.php?id=<?= $record['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="omr-delete.php?id=<?= $record['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
