<?php
session_start();
include('../includes/db.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Insert News
if (isset($_POST['save_news'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];

    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "../uploads/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    $stmt = $conn->prepare("INSERT INTO `f-news` (title, description, image) VALUES (?, ?, ?)");
    $stmt->execute([$title, $description, $image]);

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Delete News
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM `f-news` WHERE id=?");
    $stmt->execute([$id]);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Fetch all news
$newsList = $conn->query("SELECT * FROM `f-news` ORDER BY id DESC")->fetchAll();
?>

<?php include 'header.php'; ?>

<div class="container mt-4">
    <h4>Add News</h4>
    <form method="POST" enctype="multipart/form-data" class="mb-5">
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Title:</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Image:</label>
                <input type="file" name="image" class="form-control">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Description:</label>
            <textarea name="description" class="form-control" rows="4" required></textarea>
        </div>
        <div class="text-center">
            <button type="submit" name="save_news" class="btn btn-success px-5">Save</button>
        </div>
    </form>

    <h4>All News</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($newsList as $index => $news): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td>
                        <?php if ($news['image']): ?>
                            <img src="../uploads/<?= $news['image'] ?>" width="100">
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($news['title']) ?></td>
                    <td><?= nl2br(htmlspecialchars($news['description'])) ?></td>
                    <td><?= $news['created_at'] ?></td>
                    <td>
                        <a href="?delete=<?= $news['id'] ?>" class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure to delete this news?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($newsList)): ?>
                <tr>
                    <td colspan="6" class="text-center">No news found.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
