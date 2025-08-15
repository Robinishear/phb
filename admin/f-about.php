<?php
session_start();
include('../includes/db.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Insert or Update (only one row allowed)
if (isset($_POST['save_about'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];

    // Image handling
    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "../uploads/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    $stmt = $conn->query("SELECT COUNT(*) FROM `f-about`");
    $exists = $stmt->fetchColumn();

    if ($exists > 0) {
        if (!empty($image)) {
            $stmt = $conn->prepare("UPDATE `f-about` SET image=?, title=?, description=? WHERE id=1");
            $stmt->execute([$image, $title, $description]);
        } else {
            $stmt = $conn->prepare("UPDATE `f-about` SET title=?, description=? WHERE id=1");
            $stmt->execute([$title, $description]);
        }
    } else {
        $stmt = $conn->prepare("INSERT INTO `f-about` (image, title, description) VALUES (?, ?, ?)");
        $stmt->execute([$image, $title, $description]);
    }

    // Redirect to avoid resubmission
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Load existing data
$about = $conn->query("SELECT * FROM `f-about` LIMIT 1")->fetch();
?>

<?php include 'header.php'; ?>

<div class="container mt-4">
    <h4>Manage About Section</h4>
    <form method="POST" enctype="multipart/form-data">
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Title:</label>
                <input type="text" name="title" class="form-control" value="<?= $about['title'] ?? '' ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Image:</label>
                <input type="file" name="image" class="form-control">
                <?php if (!empty($about['image'])): ?>
                    <img src="../uploads/<?= $about['image'] ?>" width="120" class="mt-2">
                <?php endif; ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Description:</label>
            <textarea name="description" class="form-control" rows="5" required><?= $about['description'] ?? '' ?></textarea>
        </div>

        <div class="text-center">
            <button type="submit" name="save_about" class="btn btn-success px-5">Save</button>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
