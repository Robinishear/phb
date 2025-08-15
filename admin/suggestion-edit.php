<?php
include('../includes/db.php');

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM suggestions WHERE id = ?");
$stmt->execute([$id]);
$suggestion = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars($_POST['title']);
    $details = htmlspecialchars($_POST['details']);
    $published_date = $_POST['published_date'];

    $pdf_file = $suggestion['pdf_file'];
    if (!empty($_FILES['pdf_file']['name'])) {
        $pdf_file = $_FILES['pdf_file']['name'];
        move_uploaded_file($_FILES['pdf_file']['tmp_name'], 'uploads/' . $pdf_file);
    }

    $stmt = $conn->prepare("UPDATE suggestions SET title = ?, details = ?, published_date = ?, pdf_file = ? WHERE id = ?");
    $stmt->execute([$title, $details, $published_date, $pdf_file, $id]);

    header("Location: suggestion.php");
    exit();
}
?>


<?php include'header.php'?>;
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Suggestion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Suggestion</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($suggestion['title']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="details" class="form-label">Details</label>
            <textarea class="form-control" id="details" name="details" rows="4" required><?= htmlspecialchars($suggestion['details']) ?></textarea>
        </div>
        <div class="mb-3">
            <label for="published_date" class="form-label">Published Date</label>
            <input type="date" class="form-control" id="published_date" name="published_date" value="<?= $suggestion['published_date'] ?>" required>
        </div>
        <div class="mb-3">
            <label for="pdf_file" class="form-label">Upload PDF</label>
            <input type="file" class="form-control" id="pdf_file" name="pdf_file" accept="application/pdf">
            <small>Current File: <?= $suggestion['pdf_file'] ?></small>
        </div>
        <button type="submit" class="btn btn-primary w-100">Update Suggestion</button>
    </form>
</div>
</body>
</html>
