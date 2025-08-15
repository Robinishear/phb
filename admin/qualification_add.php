<?php 
// Include database connection
include('../includes/db.php');

session_start();

// If the admin is not logged in, redirect to login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Handle form submission for adding a qualification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qualification_name = htmlspecialchars($_POST['qualification_name']);

    // Insert data into the database (remove the duration part)
    $stmt = $conn->prepare("INSERT INTO qualifications (qualification_name) VALUES (?)");
    $stmt->execute([$qualification_name]);

    // Redirect to the same page
    header("Location: qualification_add.php");
    exit();
}

// Fetch all qualifications
$stmt = $conn->prepare("SELECT * FROM qualifications ORDER BY created_at DESC");
$stmt->execute();
$qualifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php
// Handle delete request
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM qualifications WHERE id = ?");
    $stmt->execute([$id]);

    // Redirect to the same page
    header("Location: qualification_add.php");
    exit();
}
?>


<?php include 'header.php' ?>

<!DOCTYPE html>
<html>
<head>
    <title>Qualification Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
</head>
<body>
<div class="fluid-container p-2">
    <br> <br>
    <h2 class="mb-4">Add Qualification</h2>

    <!-- Form to add a new qualification -->
    <form action="" method="POST" class="mb-4">
        <div class="mb-3">
            <label for="qualification_name" class="form-label">Qualification Name</label>
            <input type="text" class="form-control" id="qualification_name" name="qualification_name" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Qualification</button>
    </form>

    <!-- Display qualifications -->

    <h3 class="mb-3">All Qualifications</h3>
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Qualification Name</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($qualifications as $qualification): ?>
            <tr>
                <td><?= htmlspecialchars($qualification['id']) ?></td>
                <td><?= htmlspecialchars($qualification['qualification_name']) ?></td>
                <td>
                    <a href="qualification_edit.php?id=<?= $qualification['id'] ?>" class="btn btn-sm btn-success">Edit</a>
                    <a href="qualification_add.php?delete=<?= $qualification['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>

