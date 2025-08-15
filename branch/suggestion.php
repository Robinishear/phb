


<?php
// Include database connection
include('../includes/db.php');

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars($_POST['title']);
    $details = htmlspecialchars($_POST['details']);
    $published_date = htmlspecialchars($_POST['published_date']);

    // Handle PDF file upload
    $pdf_file = $_FILES['pdf_file']['name'];
    $upload_dir = 'uploads/';
    move_uploaded_file($_FILES['pdf_file']['tmp_name'], $upload_dir . $pdf_file);

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO suggestions (title, details, published_date, pdf_file) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $details, $published_date, $pdf_file]);

    // Refresh the page
    header("Location: suggestion.php");
    exit();
}

// Fetch all suggestions
$stmt = $conn->prepare("SELECT * FROM suggestions ORDER BY created_at DESC");
$stmt->execute();
$suggestions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include'header.php'?> ;

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suggestions Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">

        <h3 class="mt-5">All Suggestions</h3>
        <table class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Details</th>
                    <th>Published Date</th>
                    <th>PDF</th>
                    
                </tr>
            </thead>
            <tbody>
                <?php foreach ($suggestions as $suggestion): ?>
                <tr>
                    <td><?= $suggestion['id'] ?></td>
                    <td><?= htmlspecialchars($suggestion['title']) ?></td>
                    <td><?= htmlspecialchars($suggestion['details']) ?></td>
                    <td><?= $suggestion['published_date'] ?></td>
                    <td><a href="../admin/uploads/<?= $suggestion['pdf_file'] ?>" target="_blank">View PDF</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
