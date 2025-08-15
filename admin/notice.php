<?php
session_start();

// If the admin is not logged in, redirect to login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Include database connection
include('../includes/db.php');

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars($_POST['title']);
    $description = htmlspecialchars($_POST['description']);
    $notice_date = htmlspecialchars($_POST['notice_date']);

    // Handle PDF file upload
    $pdf_file = $_FILES['pdf_file']['name'];
    $upload_dir = '../uploads';
    move_uploaded_file($_FILES['pdf_file']['tmp_name'], $upload_dir . $pdf_file);

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO notices (title, description, notice_date, pdf_file) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $description, $notice_date, $pdf_file]);

    // Refresh the page
    header("Location: notice.php");
    exit();
}

// Fetch all notices
$stmt = $conn->prepare("SELECT * FROM notices ORDER BY created_at DESC");
$stmt->execute();
$notices = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include('header.php');?>


    <div class="fluid-container">
        <h2 class="text-center">Notices Management</h2>
        
        <!-- Form for Adding a New Notice -->
        <form action="" method="POST" enctype="multipart/form-data" class="mb-4 p-2">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="notice_date" class="form-label">Date</label>
                <input type="date" class="form-control" id="notice_date" name="notice_date" required>
            </div>
            <div class="mb-3">
                <label for="pdf_file" class="form-label">PDF File</label>
                <input type="file" class="form-control" id="pdf_file" name="pdf_file" accept="application/pdf" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Add Notice</button>
        </form>

        <!-- Display All Notices -->
        <h3 class="mt-5 p-2">All Notices</h3>
        <table class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Date</th>
                    <th>PDF</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($notices as $notice): ?>
                <tr>
                    <td><?= $notice['id'] ?></td>
                    <td><?= htmlspecialchars($notice['title']) ?></td>
                    <td><?= htmlspecialchars($notice['description']) ?></td>
                    <td><?= $notice['notice_date'] ?></td>
                    <td><a href="../../uploads/<?= $notice['pdf_file'] ?>" target="_blank">Download</a></td>
                    <td>
                        <a href="notice-edit.php?id=<?= $notice['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="notice-delete.php?id=<?= $notice['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this notice?');">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>


<?php include('footer.php');?>