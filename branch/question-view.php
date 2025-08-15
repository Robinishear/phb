<?php
// Include database connection
include('../includes/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars($_POST['title']);
    $details = htmlspecialchars($_POST['details']);
    $published_date = htmlspecialchars($_POST['published_date']);

    // File handling for PDF upload
    $pdf_file = $_FILES['pdf_file']['name'];
    $upload_dir = 'uploads/';
    move_uploaded_file($_FILES['pdf_file']['tmp_name'], $upload_dir . $pdf_file);

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO questions (title, details, published_date, pdf_file) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $details, $published_date, $pdf_file]);

    // Redirect to avoid form resubmission
    header("Location: question.php");
    exit();
}

// Fetch all questions
$stmt = $conn->prepare("SELECT * FROM questions ORDER BY id DESC");
$stmt->execute();
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include'header.php'?>;

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Questions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Manage Questions</h2>

        <!-- Add Question Form -->
        <form action="" method="POST" enctype="multipart/form-data" class="mb-5">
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
                <input type="file" class="form-control" id="pdf_file" name="pdf_file" accept=".pdf" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Add Question</button>
        </form>

        <!-- Display Questions -->
        <h3>All Questions</h3>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Details</th>
                    <th>Published Date</th>
                    <th>PDF</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($questions as $question): ?>
                    <tr>
                        <td><?= htmlspecialchars($question['id']) ?></td>
                        <td><?= htmlspecialchars($question['title']) ?></td>
                        <td><?= htmlspecialchars($question['details']) ?></td>
                        <td><?= htmlspecialchars($question['published_date']) ?></td>
                        <td><a href="uploads/<?= htmlspecialchars($question['pdf_file']) ?>" target="_blank">View PDF</a></td>
                        <td>
                            <a href="question-edit.php?id=<?= $question['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="question-delete.php?id=<?= $question['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
