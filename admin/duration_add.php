<?php
session_start();

// If the admin is not logged in, redirect to login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}


include('../includes/db.php'); // Include your database connection file

// Handle form submission for CREATE and UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $duration_name = htmlspecialchars($_POST['duration_name']);
    $id = isset($_POST['id']) ? intval($_POST['id']) : null;

    if ($id) {
        // Update existing duration
        $stmt = $conn->prepare("UPDATE durations SET duration_name=? WHERE id=?");
        $stmt->execute([$duration_name, $id]);
    } else {
        // Insert new duration
        $stmt = $conn->prepare("INSERT INTO durations (duration_name) VALUES (?)");
        $stmt->execute([$duration_name]);
    }

    header("Location: duration_add.php");
    exit;
}

// Handle DELETE
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM durations WHERE id=?");
    $stmt->execute([$id]);
    header("Location: duration_add.php");
    exit;
}

// Fetch all durations
$stmt = $conn->prepare("SELECT * FROM durations ORDER BY created_at DESC");
$stmt->execute();
$durations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Durations</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'header.php'; ?>
<br><br>
<div class="fluid-container p-2">
    <h2 class="mb-4">Manage Durations</h2>

    <!-- Form for adding/updating durations -->
    <form method="POST" class="card mb-4 p-4">
        <input type="hidden" name="id" id="id">
        <div class="mb-3">
            <label for="duration_name" class="form-label">Duration Name</label>
            <input type="text" class="form-control" name="duration_name" id="duration_name" required>
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>

    <!-- List of durations -->
    <h3>All Durations</h3>
    <ul class="list-group">
        <?php foreach ($durations as $duration): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <?= htmlspecialchars($duration['duration_name']) ?>
                <div>
                    <a href="duration_edit.php?id=<?= $duration['id'] ?>" class="btn btn-sm btn-success">Edit</a>
                    <a href="duration_add.php?delete=<?= $duration['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
<?php include 'footer.php'; ?>
</body>
</html>
