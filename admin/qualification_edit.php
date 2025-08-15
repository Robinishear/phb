<?php 
// Include database connection
include('../includes/db.php');

// Handle form submission for editing a qualification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qualification_id = intval($_POST['id']);
    $qualification_name = htmlspecialchars($_POST['qualification_name']);

    // Update the qualification in the database
    $stmt = $conn->prepare("UPDATE qualifications SET qualification_name = ? WHERE id = ?");
    $stmt->execute([$qualification_name, $qualification_id]);

    // Redirect to the qualification list page
    header("Location: qualification_add.php");
    exit();
}

// Fetch the qualification to edit
if (isset($_GET['id'])) {
    $qualification_id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM qualifications WHERE id = ?");
    $stmt->execute([$qualification_id]);
    $qualification = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if the qualification exists
    if (!$qualification) {
        echo "Qualification not found.";
        exit();
    }
} else {
    echo "No qualification ID provided.";
    exit();
}
?>

<?php include 'header.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Qualification</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Edit Qualification</h2>

    <!-- Form to edit the qualification -->
    <form action="" method="POST" class="mb-4">
        <input type="hidden" name="id" value="<?= htmlspecialchars($qualification['id']) ?>">
        <div class="mb-3">
            <label for="qualification_name" class="form-label">Qualification Name</label>
            <input type="text" class="form-control" id="qualification_name" name="qualification_name" value="<?= htmlspecialchars($qualification['qualification_name']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>

    <a href="qualification_add.php" class="btn btn-secondary">Back to Qualifications</a>
</div>
</body>
</html>
