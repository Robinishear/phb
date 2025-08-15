<?php include 'header.php'; ?>

<?php
// Include database connection
include('../includes/db.php');

// Check if 'id' is provided in the URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Get the branch ID from URL (sanitize it)

    // Fetch the specific branch record based on the ID
    $stmt = $conn->prepare("SELECT * FROM branches WHERE id = ?");
    $stmt->execute([$id]);
    $branch = $stmt->fetch(PDO::FETCH_ASSOC);

    // If no branch found, show an error message
    if (!$branch) {
        echo "<p>Branch not found.</p>";
        exit();
    }
} else {
    echo "<p>No branch ID provided.</p>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Branch Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Branch Profile</h2>

        <!-- Display the branch details -->
        <div class="card">
            <div class="card-body">
                <div class="mb-3 text-center">
                    <!-- Display Director Photo -->
                    <img src="../admin/uploads/<?= htmlspecialchars($branch['director_photo']) ?>" alt="Director Photo" class="img-thumbnail" style="width: 200px; height: 200px;">                    
                </div>

                <h5 class="card-title text-center"><?= htmlspecialchars($branch['institute_name']) ?></h5>

                <div class="mb-3">
                    <p class="card-text"><strong>Director:</strong> <?= htmlspecialchars($branch['director_name']) ?></p>
                    <p class="card-text"><strong>Email:</strong> <?= htmlspecialchars($branch['email']) ?></p>
                    <p class="card-text"><strong>Address:</strong> <?= htmlspecialchars($branch['address']) ?></p>
                    <p class="card-text"><strong>Upazila:</strong> <?= htmlspecialchars($branch['upazila']) ?></p>
                    <p class="card-text"><strong>District:</strong> <?= htmlspecialchars($branch['district']) ?></p>
                </div>

                <div class="text-center">
                    <a href="branches_list.php" class="btn btn-secondary">Back to Branches List</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<?php include 'footer.php'; ?>
