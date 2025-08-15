<?php 

session_start();

// If the admin is not logged in, redirect to login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('../includes/db.php'); // Include your database connection file

// Handle form submission to add or update a location
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Retrieve input data without sanitizing for special characters
        $district = $_POST['district'];
        $thana = $_POST['thana'];

        // Check if the district and thana already exist in the database
        $stmt = $conn->prepare("SELECT * FROM locations WHERE district = ? AND thana = ?");
        $stmt->execute([$district, $thana]);
        $existing_location = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing_location) {
            // If the location already exists, show an error message
            $error_message = "The district and thana already exist!";
        } else {
            if (!isset($_POST['edit_id']) || empty($_POST['edit_id'])) {
                // Insert new location
                $stmt = $conn->prepare("INSERT INTO locations (district, thana) VALUES (?, ?)");
                $stmt->execute([$district, $thana]);
            } else {
                // Update location
                $edit_id = intval($_POST['edit_id']);
                $stmt = $conn->prepare("UPDATE locations SET district = ?, thana = ? WHERE id = ?");
                $stmt->execute([$district, $thana, $edit_id]);
            }

            // Redirect to prevent form resubmission on page refresh
            header("Location: location_add.php");
            exit();
        }
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
}

// Handle delete location
if (isset($_GET['delete_id'])) {
    try {
        $delete_id = intval($_GET['delete_id']); // Cast to integer for safety
        $stmt = $conn->prepare("DELETE FROM locations WHERE id = ?");
        $stmt->execute([$delete_id]);

        // Redirect to avoid re-submission of the deletion query
        header("Location: location_add.php");
        exit();
    } catch (PDOException $e) {
        die("Delete Error: " . $e->getMessage());
    }
}

// Pagination
$limit = 15; // Number of rows per page
$page = isset($_GET['page']) ? intval($_GET['page']) : 1; // Current page
$offset = ($page - 1) * $limit;

// Fetch locations with pagination
$stmt = $conn->prepare("SELECT * FROM locations ORDER BY district, thana LIMIT ? OFFSET ?");
$stmt->bindValue(1, $limit, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$locations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get total number of rows for pagination
$total_stmt = $conn->prepare("SELECT COUNT(*) as total FROM locations");
$total_stmt->execute();
$total_rows = $total_stmt->fetch(PDO::FETCH_ASSOC)['total'];
$total_pages = ceil($total_rows / $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Location Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<?php include 'header.php'; ?>

<div class="fluid-container p-2">
<br>

    <!-- Show error message if district and thana already exist -->
    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
    <?php endif; ?>

    <!-- Add Location Button -->
    <button class="btn btn-primary mb-4" data-bs-toggle="modal" data-bs-target="#locationModal" id="addLocationButton">Add Location</button>

    <!-- Modal for Add/Edit Location -->
    <div class="modal fade" id="locationModal" tabindex="-1" aria-labelledby="locationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="locationModalLabel">Add Location</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="" method="POST" id="locationForm">
                        <input type="hidden" name="edit_id" id="edit_id">
                        <div class="mb-3">
                            <label for="district" class="form-label">District</label>
                            <input type="text" class="form-control" id="district" name="district" required>
                        </div>
                        <div class="mb-3">
                            <label for="thana" class="form-label">Thana</label>
                            <input type="text" class="form-control" id="thana" name="thana" required>
                        </div>
                        <button type="submit" class="btn btn-primary" id="submitButton">Add Location</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Locations Table -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>District</th>
                <th>Thana</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($locations as $location): ?>
                <tr>
                    <td><?= htmlspecialchars($location['id']) ?></td>
                    <td><?= htmlspecialchars($location['district']) ?></td>
                    <td><?= htmlspecialchars($location['thana']) ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm editButton" 
                                data-id="<?= $location['id'] ?>" 
                                data-district="<?= htmlspecialchars($location['district']) ?>" 
                                data-thana="<?= htmlspecialchars($location['thana']) ?>">Edit</button>
                        <a href="?delete_id=<?= $location['id'] ?>" class="btn btn-danger btn-sm" 
                           onclick="return confirm('Are you sure you want to delete this location?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <nav>
        <ul class="pagination">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
</div>

<script>
    $(document).ready(function () {
        // Handle Add Location Button
        $('#addLocationButton').click(function () {
            $('#locationModalLabel').text('Add Location');
            $('#edit_id').val('');
            $('#district').val('');
            $('#thana').val('');
            $('#submitButton').text('Add Location');
        });

        // Handle Edit Button
        $('.editButton').click(function () {
            const id = $(this).data('id');
            const district = $(this).data('district');
            const thana = $(this).data('thana');

            $('#locationModalLabel').text('Edit Location');
            $('#edit_id').val(id);
            $('#district').val(district);
            $('#thana').val(thana);
            $('#submitButton').text('Update Location');
            $('#locationModal').modal('show');
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
