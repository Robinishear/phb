<?php
include('../includes/db.php');

$id = $_GET['id'];

// Fetch current notice data
$stmt = $conn->prepare("SELECT * FROM notices WHERE id = ?");
$stmt->execute([$id]);
$notice = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars($_POST['title']);
    $description = htmlspecialchars($_POST['description']);
    $notice_date = htmlspecialchars($_POST['notice_date']);

    $pdf_file = $notice['pdf_file'];
    if (!empty($_FILES['pdf_file']['name'])) {
        $pdf_file = $_FILES['pdf_file']['name'];
        move_uploaded_file($_FILES['pdf_file']['tmp_name'], '../../uploads/' . $pdf_file);
    }

    $stmt = $conn->prepare("UPDATE notices SET title = ?, description = ?, notice_date = ?, pdf_file = ? WHERE id = ?");
    $stmt->execute([$title, $description, $notice_date, $pdf_file, $id]);

    header("Location: notice.php");
    exit();
}
?>

<?php include('header.php');?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Notice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Edit Notice</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($notice['title']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3" required><?= htmlspecialchars($notice['description']) ?></textarea>
            </div>
            <div class="mb-3">
                <label for="notice_date" class="form-label">Date</label>
                <input type="date" class="form-control" id="notice_date" name="notice_date" value="<?= $notice['notice_date'] ?>" required>
            </div>
            <div class="mb-3">
                <label for="pdf_file" class="form-label">PDF File</label>
                <input type="file" class="form-control" id="pdf_file" name="pdf_file" accept="application/pdf">
                <small>Current file: <?= htmlspecialchars($notice['pdf_file']) ?></small>
            </div>
            <button type="submit" class="btn btn-primary">Update Notice</button>
        </form>
    </div>
</body>
</html>
<?php include('header.php');?>