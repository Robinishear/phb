<?php
session_start();
include('../includes/db.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Insert or Update (only one row allowed)
if (isset($_POST['save_vc'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $description2 = $_POST['description2'];

    // Image Handling
    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "../uploads/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    // Check existing data
    $stmt = $conn->query("SELECT COUNT(*) FROM `f-vcmessage`");
    $exists = $stmt->fetchColumn();

    if ($exists > 0) {
        if (!empty($image)) {
            $stmt = $conn->prepare("UPDATE `f-vcmessage` SET title=?, description=?, image=?, description2=? WHERE id=1");
            $stmt->execute([$title, $description, $image, $description2]);
        } else {
            $stmt = $conn->prepare("UPDATE `f-vcmessage` SET title=?, description=?, description2=? WHERE id=1");
            $stmt->execute([$title, $description, $description2]);
        }
    } else {
        $stmt = $conn->prepare("INSERT INTO `f-vcmessage` (title, description, image, description2) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $description, $image, $description2]);
    }

    // Redirect to avoid resubmission
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Load existing data
$vc = $conn->query("SELECT * FROM `f-vcmessage` LIMIT 1")->fetch();
?>

<?php include 'header.php'; ?>

<div class="container mt-4">
    <h4>Manage VC Message</h4>
    <form method="POST" enctype="multipart/form-data">
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Title:</label>
                <input type="text" name="title" class="form-control" value="<?= $vc['title'] ?? '' ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Image:</label>
                <input type="file" name="image" class="form-control">
                <?php if (!empty($vc['image'])): ?>
                    <img src="../uploads/<?= $vc['image'] ?>" width="120" class="mt-2">
                <?php endif; ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Description:</label>
            <textarea name="description" class="form-control" rows="4" required><?= $vc['description'] ?? '' ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Description 2:</label>
            <textarea name="description2" class="form-control" rows="4"><?= $vc['description2'] ?? '' ?></textarea>
        </div>

        <div class="text-center">
            <button type="submit" name="save_vc" class="btn btn-success px-5">Save</button>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
