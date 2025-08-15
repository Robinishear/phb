<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}
include '../includes/db.php';
include 'header.php';

// Insert
if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $image = $_FILES['image']['name'];
    $target = "../uploads/" . basename($image); // Change this to admin/uploads
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $stmt = $conn->prepare("INSERT INTO `f-banner` (title, image) VALUES (?, ?)");
        $stmt->bindValue(1, $title, PDO::PARAM_STR);
        $stmt->bindValue(2, $image, PDO::PARAM_STR);
        $stmt->execute();
    }
}

// Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM `f-banner` WHERE id=$id");
}

// Update
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "../uploads/" . basename($image); // Change this to admin/uploads
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $stmt = $conn->prepare("UPDATE `f-banner` SET title=?, image=? WHERE id=?");
        $stmt->bindValue(1, $title, PDO::PARAM_STR);
        $stmt->bindValue(2, $image, PDO::PARAM_STR);
        $stmt->bindValue(3, $id, PDO::PARAM_INT);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("UPDATE `f-banner` SET title=? WHERE id=?");
        $stmt->bindValue(1, $title, PDO::PARAM_STR);
        $stmt->bindValue(2, $id, PDO::PARAM_INT);
        $stmt->execute();
    }
}
?>

<div class="container mt-4">
    <h4 class="mb-4">Header Banner</h4>

    <!-- Add New Banner -->
    <form method="POST" enctype="multipart/form-data" class="mb-5">
        <div class="row mb-3">
            <div class="col-md-6">
                <input type="text" name="title" class="form-control" placeholder="Banner Title" required>
            </div>
            <div class="col-md-4">
                <input type="file" name="image" class="form-control" required>
            </div>
            <div class="col-md-2">
                <button type="submit" name="submit" class="btn btn-success w-100">Add Banner</button>
            </div>
        </div>
    </form>

    <!-- Show Banners -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM `f-banner` ORDER BY id DESC");
                while ($row = $result->fetch(PDO::FETCH_ASSOC)):
                ?>
                <tr>
                    <form method="POST" enctype="multipart/form-data">
                        <td><?= $row['id'] ?></td>
                        <td>
                            <input type="text" name="title" value="<?= $row['title'] ?>" class="form-control" required>
                        </td>
                        <td>
                            <img src="../uploads/<?= $row['image'] ?>" width="100" class="mb-2">
                            <input type="file" name="image" class="form-control">
                        </td>
                        <td>
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" name="update" class="btn btn-primary btn-sm">Update</button>
                            <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">Delete</a>
                        </td>
                    </form>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
