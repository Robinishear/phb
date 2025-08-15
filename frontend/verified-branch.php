<?php include 'header.php' ?>

<?php
// Include database connection
include('../includes/db.php');

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and retrieve form inputs
    $institute_name = htmlspecialchars($_POST['institute_name']);
    $director_name = htmlspecialchars($_POST['director_name']);
    $fathers_name = htmlspecialchars($_POST['fathers_name']);
    $mothers_name = htmlspecialchars($_POST['mothers_name']);
    $email = htmlspecialchars($_POST['email']);
    $mobile_number = htmlspecialchars($_POST['mobile_number']);
    $address = htmlspecialchars($_POST['address']);
    $post_office = htmlspecialchars($_POST['post_office']);
    $upazila = htmlspecialchars($_POST['upazila']);
    $district = htmlspecialchars($_POST['district']);

    // File uploads
    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/branch/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true); // Ensure the folder exists
    }

    // Upload Director photo
    $director_photo_name = basename($_FILES['director_photo']['name']);
    $director_photo_name = preg_replace('/[^a-zA-Z0-9_-]/', '', $director_photo_name); // Special chars remove

    $director_photo_path = $upload_dir . $director_photo_name;
    move_uploaded_file($_FILES['director_photo']['tmp_name'], $director_photo_path);

    // Upload Institute photo
    $institute_photo_name = basename($_FILES['institute_photo']['name']);
    $institute_photo_path = $upload_dir . $institute_photo_name;
    move_uploaded_file($_FILES['institute_photo']['tmp_name'], $institute_photo_path);

    // Upload National ID photo
    $nid_photo_name = basename($_FILES['nid_photo']['name']);
    $nid_photo_path = $upload_dir . $nid_photo_name;
    move_uploaded_file($_FILES['nid_photo']['tmp_name'], $nid_photo_path);

    // Upload Signature photo
    $signature_photo_name = basename($_FILES['signature_photo']['name']);
    $signature_photo_path = $upload_dir . $signature_photo_name;
    move_uploaded_file($_FILES['signature_photo']['tmp_name'], $signature_photo_path);

    // Hash password
    $username = htmlspecialchars($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Insert into database
    $stmt = $conn->prepare("
        INSERT INTO branches (
            institute_name, director_name, fathers_name, mothers_name, email, mobile_number, address, post_office, upazila, district,
            director_photo, institute_photo, nid_photo, signature_photo, username, password, approval_status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
    ");
    $stmt->execute([
        $institute_name, $director_name, $fathers_name, $mothers_name, $email, $mobile_number, $address, $post_office,
        $upazila, $district, $director_photo_name, $institute_photo_name, $nid_photo_name, $signature_photo_name, $username, $password
    ]);

    // Redirect to login page
    header("Location: ../branch/login.php?message=Registration submitted, waiting for admin approval.");
    exit();
}

// Fetch branches for display
$records_per_page = 10;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $records_per_page;

// Fetch districts for filter
$stmt = $conn->prepare("SELECT DISTINCT district FROM branches");
$stmt->execute();
$districts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$selected_district = isset($_GET['district']) ? trim($_GET['district']) : '';

// Fetch branches
if (!empty($selected_district)) {
    $stmt = $conn->prepare("
        SELECT * FROM branches 
        WHERE district = :district 
        ORDER BY created_at DESC 
        LIMIT :offset, :records_per_page
    ");
    $stmt->bindValue(':district', $selected_district, PDO::PARAM_STR);
} else {
    $stmt = $conn->prepare("
        SELECT * FROM branches 
        ORDER BY created_at DESC 
        LIMIT :offset, :records_per_page
    ");
}
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':records_per_page', $records_per_page, PDO::PARAM_INT);
$stmt->execute();
$branches = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate total pages
$total_stmt = $conn->prepare("SELECT COUNT(*) FROM branches");
$total_stmt->execute();
$total_branches = $total_stmt->fetchColumn();
$total_pages = ceil($total_branches / $records_per_page);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Branches List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center">Branches List</h2>

    <!-- Search Form -->
    <form method="GET" class="mb-4">
        <div class="row">
            <div class="col-md-8">
                <select name="district" class="form-select">
                    <option value="">-- Select District --</option>
                    <?php foreach ($districts as $district): ?>
                        <option value="<?= htmlspecialchars($district['district']) ?>" <?= $selected_district === $district['district'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($district['district']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">Search</button>
            </div>
        </div>
    </form>

    <!-- Branches List -->
    <div class="row">
        <?php if (!empty($branches)): ?>
            <?php foreach ($branches as $branch): ?>
                <?php
                        $director_photo = $branch['director_photo'];
                        if (!empty($director_photo) && file_exists($_SERVER['DOCUMENT_ROOT'] . "/$director_photo")) {
                            echo '';
                        } else {
                            echo '';
                        }
                        ?>
                <div class="col-md-4 mb-4 col-lg-3">
                    <div class="card text-center">
                        <!-- Director Photo -->
                        <img src="../<?= htmlspecialchars($branch['director_photo']) ?>" 
                             class="card-img-top mx-auto" 
                             alt="Director Photo" 
                             style="width: 150px; height: 200px; object-fit: cover; border: 0px solid #ddd; border-radius: 2%; margin-top: 15px;">
                             
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($branch['institute_name']) ?></h5>
                            <a href="branch_profile.php?branch_id=<?= $branch['branch_id'] ?>" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                </div>

            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center text-danger">No branches found!</p>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <nav>
        <ul class="pagination justify-content-center">
            <li class="page-item <?= $current_page <= 1 ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?= $current_page - 1 ?>&district=<?= urlencode($selected_district) ?>">Previous</a>
            </li>
            <?php for ($page = 1; $page <= $total_pages; $page++): ?>
                <li class="page-item <?= $page == $current_page ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $page ?>&district=<?= urlencode($selected_district) ?>"><?= $page ?></a>
                </li>
            <?php endfor; ?>
            <li class="page-item <?= $current_page >= $total_pages ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?= $current_page + 1 ?>&district=<?= urlencode($selected_district) ?>">Next</a>
            </li>
        </ul>
    </nav>
</div>
</body>
</html>

<?php include 'footer.php' ?>
