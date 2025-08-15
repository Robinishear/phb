<?php

session_start();

// If the admin is not logged in, redirect to login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Include database connection
include('../includes/db.php');

// Set database connection to UTF-8
$conn->exec("SET NAMES 'utf8mb4'");
$conn->exec("SET CHARACTER SET utf8mb4");

// Directory for uploads
$upload_dir = 'uploads/';

// Handle form submission (Add/Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : null;
    $title = htmlspecialchars($_POST['title'], ENT_QUOTES, 'UTF-8');
    $details = htmlspecialchars($_POST['details'], ENT_QUOTES, 'UTF-8');
    $published_date = $_POST['published_date'];
    $pdf_file = null;

    try {
        // Handle file upload
        if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
            $pdf_file = basename($_FILES['pdf_file']['name']);
            $upload_path = $upload_dir . $pdf_file;

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            if (!move_uploaded_file($_FILES['pdf_file']['tmp_name'], $upload_path)) {
                die("File upload failed!");
            }
        }

        // Insert or Update logic
        if ($id) {
            // Update query
            $query = "UPDATE questions SET title=?, details=?, published_date=?";
            $params = [$title, $details, $published_date];

            if ($pdf_file) {
                $query .= ", pdf_file=?";
                $params[] = $pdf_file;
            }

            $query .= " WHERE id=?";
            $params[] = $id;

            $stmt = $conn->prepare($query);
            $stmt->execute($params);
        } else {
            // Insert query
            $stmt = $conn->prepare("INSERT INTO questions (title, details, published_date, pdf_file) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $details, $published_date, $pdf_file]);
        }

        header("Location: question.php");
        exit();
    } catch (PDOException $e) {
        die("Error occurred: " . $e->getMessage());
    }
}

// Handle delete request
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM questions WHERE id=?");
    $stmt->execute([$id]);
    header("Location: question.php");
    exit();
}

// Pagination setup
$limit = 5; // Questions per page
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Fetch questions with pagination
$stmt = $conn->prepare("SELECT * FROM questions ORDER BY created_at DESC LIMIT ? OFFSET ?");
$stmt->bindValue(1, $limit, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Total questions for pagination
$totalStmt = $conn->prepare("SELECT COUNT(*) as total FROM questions");
$totalStmt->execute();
$totalQuestions = $totalStmt->fetch(PDO::FETCH_ASSOC)['total'];
$totalPages = ceil($totalQuestions / $limit);
?>

<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Questions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="fluid-container p-2">
    <h2>Manage Questions</h2>

    <!-- Button to open modal -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#questionModal" onclick="resetForm()">Add Question</button>

    <!-- Questions Table -->
    <table class="table table-bordered table-striped">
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
                <td><?= $question['id'] ?></td>
                <td><?= htmlspecialchars_decode($question['title'], ENT_QUOTES) ?></td>
                <td><?= nl2br(htmlspecialchars_decode($question['details'], ENT_QUOTES)) ?></td>
                <td><?= $question['published_date'] ?></td>
                <td>
                    <?php if ($question['pdf_file']): ?>
                        <a href="uploads/<?= htmlspecialchars($question['pdf_file'], ENT_QUOTES) ?>" class="btn btn-success btn-sm" download>
                            <i class="bi bi-download"></i> Download
                        </a>
                    <?php endif; ?>
                </td>
                <td>
                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#questionModal" onclick='editQuestion(<?= json_encode($question) ?>)'>Edit</button>
                    <a href="question.php?delete=<?= $question['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <nav>
        <ul class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
</div>

<!-- Modal -->
<div class="modal fade" id="questionModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Add/Edit Question</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="id" name="id">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="details" class="form-label">Details</label>
                        <textarea class="form-control" id="details" name="details" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="published_date" class="form-label">Published Date</label>
                        <input type="date" class="form-control" id="published_date" name="published_date" required>
                    </div>
                    <div class="mb-3">
                        <label for="pdf_file" class="form-label">PDF File</label>
                        <input type="file" class="form-control" id="pdf_file" name="pdf_file" accept="application/pdf">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editQuestion(question) {
    document.getElementById('id').value = question.id;
    document.getElementById('title').value = question.title;
    document.getElementById('details').value = question.details;
    document.getElementById('published_date').value = question.published_date;
}

function resetForm() {
    document.getElementById('id').value = '';
    document.getElementById('title').value = '';
    document.getElementById('details').value = '';
    document.getElementById('published_date').value = '';
    document.getElementById('pdf_file').value = '';
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include 'footer.php'; ?> 
