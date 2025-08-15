<?php
// Include database connection
include('../includes/db.php');

$id = $_GET['id'];

// Fetch the specific question
$stmt = $conn->prepare("SELECT * FROM questions WHERE id = ?");
$stmt->execute([$id]);
$question = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars($_POST['title']);
    $details = htmlspecialchars($_POST['details']);
    $published_date = $_POST['published_date'];

    // Handle PDF upload if new file is provided
    $pdf_file = $question['pdf_file'];
    if (!empty($_FILES['pdf_file']['name'])) {
        $pdf_file = $_FILES['pdf_file']['name'];
        move_uploaded_file($_FILES['pdf_file']['tmp_name'], 'uploads/' . $pdf_file);
    }

    // Update the question in the database
    $stmt = $conn->prepare("UPDATE questions SET title = ?, details = ?, published_date = ?, pdf_file = ? WHERE id = ?");
    $stmt->execute([$title, $details, $published_date, $pdf_file, $id]);

    // Redirect back to question.php
    header("Location: question.php");
    exit();
}
?>
<?php include'header.php'?>;
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Question</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Edit Question</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($question['title']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="details" class="form-label">Details</label>
                <textarea class="form-control" id="details" name="details" rows="3" required><?= htmlspecialchars($question['details']) ?></textarea>
            </div>
            <div class="mb-3">
                <label for="published_date" class="form-label">Published Date</label>
                <input type="date" class="form-control" id="published_date" name="published_date" value="<?= $question['published_date'] ?>" required>
            </div>
            <div class="mb-3">
                <label for="pdf_file" class="form-label">PDF File</label>
                <input type="file" class="form-control" id="pdf_file" name="pdf_file" accept="application/pdf">
                <small>Current: <?= htmlspecialchars($question['pdf_file']) ?></small>
            </div>
            <button type="submit" class="btn btn-primary">Update Question</button>
        </form>
    </div>
</body>
</html>
<?php include'footer.php'?>;