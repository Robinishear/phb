<?php
session_start();

// If the admin is not logged in, redirect to login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}


// Include database connection
include('../includes/db.php');

// Fetch all branch records
$stmt = $conn->prepare("SELECT * FROM branches");
$stmt->execute();
$branches = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include'header.php' ?>;
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Branches Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div style="margin-left: 160px;" class="main-container mt-5">
        <h2 class="text-center mb-4">Branches List</h2>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Institute Name</th>
                        <th>Director Name</th>
                        <th>Father's Name</th>
                        <th>Mother's Name</th>
                        <th>Email</th>
                        <th>Mobile Number</th>
                        <th>Address</th>
                        <th>Post Office</th>
                        <th>Upazila</th>
                        <th>District</th>
                        <th>Director Photo</th>
                        <th>Institute Photo</th>
                        <th>NID Photo</th>
                        <th>Signature Photo</th>
                        <th>Username</th>
                        <th>Approval Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($branches as $index => $branch): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($branch['institute_name']) ?></td>
                        <td><?= htmlspecialchars($branch['director_name']) ?></td>
                        <td><?= htmlspecialchars($branch['fathers_name']) ?></td>
                        <td><?= htmlspecialchars($branch['mothers_name']) ?></td>
                        <td><?= htmlspecialchars($branch['email']) ?></td>
                        <td><?= htmlspecialchars($branch['mobile_number']) ?></td>
                        <td><?= htmlspecialchars($branch['address']) ?></td>
                        <td><?= htmlspecialchars($branch['post_office']) ?></td>
                        <td><?= htmlspecialchars($branch['upazila']) ?></td>
                        <td><?= htmlspecialchars($branch['district']) ?></td>
                        <td>
                            <img src="uploads/<?= htmlspecialchars($branch['director_photo']) ?>" alt="Director Photo" class="img-thumbnail" style="width: 80px; height: 80px;">
                        </td>
                        <td>
                            <img src="uploads/<?= htmlspecialchars($branch['institute_photo']) ?>" alt="Institute Photo" class="img-thumbnail" style="width: 80px; height: 80px;">
                        </td>
                        <td>
                            <img src="uploads/<?= htmlspecialchars($branch['nid_photo']) ?>" alt="NID Photo" class="img-thumbnail" style="width: 80px; height: 80px;">
                        </td>
                        <td>
                            <img src="uploads/<?= htmlspecialchars($branch['signature_photo']) ?>" alt="Signature Photo" class="img-thumbnail" style="width: 80px; height: 80px;">
                        </td>
                        <td><?= htmlspecialchars($branch['username']) ?></td>
                        <td><?= htmlspecialchars($branch['approval_status']) ?></td>
                        <td>
                            <a href="branch-edit.php?id=<?= $branch['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="branch-delete.php?id=<?= $branch['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this branch?');">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</html>
