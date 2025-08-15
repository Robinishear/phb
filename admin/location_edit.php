<?php
include('../includes/db.php'); // Include your database connection file

// Check if the edit ID is provided
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];

    // Fetch location data for the specific id
    $stmt = $conn->prepare("SELECT * FROM locations WHERE id = ?");
    $stmt->execute([$edit_id]);
    $location = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$location) {
        // If no location is found, redirect or show an error message
        echo "Location not found.";
        exit();
    }
} else {
    // If no edit ID is provided, redirect or show an error message
    echo "Invalid request.";
    exit();
}

// Handle form submission to update location
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $district = htmlspecialchars($_POST['district']);
    $thana = htmlspecialchars($_POST['thana']);

    // Update location details in the database
    $stmt = $conn->prepare("UPDATE locations SET district = ?, thana = ? WHERE id = ?");
    $stmt->execute([$district, $thana, $edit_id]);

    // Redirect to location management page after successful update
    header("Location: location_add.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Location</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'header.php'; ?>
<div class="container mt-5">
    <h2 class="mb-4">Edit Location</h2>

    <!-- Edit Location Form -->
    <form action="" method="POST" class="mb-4">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="district" class="form-label">District</label>
                <input type="text" class="form-control" id="district" name="district" value="<?= htmlspecialchars($location['district']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="thana" class="form-label">Thana</label>
                <input type="text" class="form-control" id="thana" name="thana" value="<?= htmlspecialchars($location['thana']) ?>" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary w-100">Update Location</button>
    </form>
</div>
</body>
</html>
