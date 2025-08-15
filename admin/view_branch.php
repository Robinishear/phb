<?php

session_start();

// If the admin is not logged in, redirect to login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}


// Include database connection
include('../includes/db.php');

// Set items per page
$items_per_page = 50;

// Get the current page from URL, default is 1
$current_page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;

// Calculate offset for the query
$offset = ($current_page - 1) * $items_per_page;

// Fetch total branch count for pagination
$total_items_query = $conn->query("SELECT COUNT(*) AS total FROM branches");
$total_items = $total_items_query->fetch(PDO::FETCH_ASSOC)['total'];
$total_pages = ceil($total_items / $items_per_page);

// Fetch branch records for the current page
$stmt = $conn->prepare("SELECT * FROM branches ORDER BY branch_id DESC LIMIT :offset, :items_per_page");
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':items_per_page', $items_per_page, PDO::PARAM_INT);
$stmt->execute();
$branches = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Branches List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        table.table-bordered th, table.table-bordered td {
            text-align: center;
            vertical-align: middle;
        }
        .img-thumbnail {
            border-radius: 8px;
            width: 80px;
            height: 80px;
            object-fit: cover;
        }
        .pagination {
            justify-content: center;
        }
    </style>
</head>
<body>
<div class="fluid-container">
    <h2 class="text-center mb-4">Branches List</h2>
    
    <!-- Show delete message -->
        <?php if (!empty($delete_message)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($delete_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

    <!-- Branches Table -->
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Institute Name</th>
                <th>Director Name</th>
                <th>Father's Name</th>
                <th>Mother's Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Address</th>
                <th>Post Office</th>
                <th>Upazila</th>
                <th>District</th>
                <th>Director Photo</th>
                <th>NID Photo</th>
                <th>Signature Photo</th>
                <th>Institute Photo</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($branches) > 0): ?>
                <?php foreach ($branches as $branch): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($branch['branch_id']); ?></td>
                        <td><?php echo htmlspecialchars($branch['institute_name']); ?></td>
                        <td><?php echo htmlspecialchars($branch['director_name']); ?></td>
                        <td><?php echo htmlspecialchars($branch['fathers_name']); ?></td>
                        <td><?php echo htmlspecialchars($branch['mothers_name']); ?></td>
                        <td><?php echo htmlspecialchars($branch['email']); ?></td>
                        <td><?php echo htmlspecialchars($branch['mobile_number']); ?></td>
                        <td><?php echo htmlspecialchars($branch['address']); ?></td>
                        <td><?php echo htmlspecialchars($branch['post_office']); ?></td>
                        <td><?php echo htmlspecialchars($branch['upazila']); ?></td>
                        <td><?php echo htmlspecialchars($branch['district']); ?></td>
                        <td>
                            <?php if ($branch['director_photo']): ?>
                                <img src="../<?php echo htmlspecialchars($branch['director_photo']); ?>" class="img-thumbnail" alt="Director Photo">
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($branch['nid_photo']): ?>
                                <img src="../<?php echo htmlspecialchars($branch['nid_photo']); ?>" class="img-thumbnail" alt="NID Photo">
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($branch['signature_photo']): ?>
                                <img src="../<?php echo htmlspecialchars($branch['signature_photo']); ?>" class="img-thumbnail" alt="Signature Photo">
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($branch['institute_photo']): ?>
                                <img src="../<?php echo htmlspecialchars($branch['institute_photo']); ?>" class="img-thumbnail" alt="Institute Photo">
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="branch-edit.php?id=<?php echo $branch['branch_id']; ?>" class="btn btn-sm btn-warning w-100">Edit</a>
                            <a href="branch-delete.php?id=<?php echo $branch['branch_id']; ?>" class="btn btn-sm btn-danger w-100" onclick="return confirm('Are you sure you want to delete this branch?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="16" class="text-center">No branches found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <nav>
        <ul class="pagination">
            <li class="page-item <?php if ($current_page <= 1) echo 'disabled'; ?>">
                <a class="page-link" href="?page=<?php echo $current_page - 1; ?>">Previous</a>
            </li>
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?php if ($i == $current_page) echo 'active'; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>
            <li class="page-item <?php if ($current_page >= $total_pages) echo 'disabled'; ?>">
                <a class="page-link" href="?page=<?php echo $current_page + 1; ?>">Next</a>
            </li>
        </ul>
    </nav>
</div>
</body>
</html>

<?php include 'footer.php'; ?>
