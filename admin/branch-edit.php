<?php
// Include database connection
include('../includes/db.php');

// Initialize message variable
$message = "";

// Get branch ID from URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Branch ID");
}
$branch_id = $_GET['id'];

// Fetch existing branch data
$stmt = $conn->prepare("SELECT * FROM branches WHERE branch_id = ?");
$stmt->execute([$branch_id]);
$branch = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$branch) {
    die("Branch not found.");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/branch/';

    // Sanitize and update form inputs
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
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);

    // Update only if new file uploaded
    function uploadFile($file, $upload_dir, $existing_file = null) {
        if (!empty($file['name'])) {
            $file_name = preg_replace('/[^a-zA-Z0-9._-]/', '', basename($file['name']));
            $file_path = $upload_dir . $file_name;
            if (move_uploaded_file($file['tmp_name'], $file_path)) {
                return "uploads/branch/" . $file_name;
            }
        }
        return $existing_file; // Keep the existing file if no new file uploaded
    }

    $director_photo = uploadFile($_FILES['director_photo'], $upload_dir, $branch['director_photo']);
    $institute_photo = uploadFile($_FILES['institute_photo'], $upload_dir, $branch['institute_photo']);
    $nid_photo = uploadFile($_FILES['nid_photo'], $upload_dir, $branch['nid_photo']);
    $signature_photo = uploadFile($_FILES['signature_photo'], $upload_dir, $branch['signature_photo']);

    // Update branch record
    $stmt = $conn->prepare("
        UPDATE branches 
        SET 
            institute_name = ?, 
            director_name = ?, 
            fathers_name = ?, 
            mothers_name = ?, 
            email = ?, 
            mobile_number = ?, 
            address = ?, 
            post_office = ?, 
            upazila = ?, 
            district = ?, 
            username = ?, 
            password = ?, 
            director_photo = ?, 
            institute_photo = ?, 
            nid_photo = ?, 
            signature_photo = ? 
        WHERE branch_id = ?
    ");
    $stmt->execute([
        $institute_name, $director_name, $fathers_name, $mothers_name, $email,
        $mobile_number, $address, $post_office, $upazila, $district, 
        $username, $password, $director_photo, $institute_photo, $nid_photo, $signature_photo,
        $branch_id
    ]);

    $message = "Branch updated successfully!";

    // Refresh branch data after update
    $stmt = $conn->prepare("SELECT * FROM branches WHERE branch_id = ?");
    $stmt->execute([$branch_id]);
    $branch = $stmt->fetch(PDO::FETCH_ASSOC);
}

include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Branch</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center">Edit Branch</h2>
    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="institute_name" class="form-label">Institute Name</label>
                <input type="text" class="form-control" id="institute_name" name="institute_name" value="<?= htmlspecialchars($branch['institute_name']); ?>">
            </div>
            <div class="col-md-4">
                <label for="director_name" class="form-label">Director Name</label>
                <input type="text" class="form-control" id="director_name" name="director_name" value="<?= htmlspecialchars($branch['director_name']); ?>">
            </div>
            <div class="col-md-4">
                <label for="fathers_name" class="form-label">Father's Name</label>
                <input type="text" class="form-control" id="fathers_name" name="fathers_name" value="<?= htmlspecialchars($branch['fathers_name']); ?>">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="mothers_name" class="form-label">Mother's Name</label>
                <input type="text" class="form-control" id="mothers_name" name="mothers_name" value="<?= htmlspecialchars($branch['mothers_name']); ?>">
            </div>
            <div class="col-md-4">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($branch['email']); ?>">
            </div>
            <div class="col-md-4">
                <label for="mobile_number" class="form-label">Mobile Number</label>
                <input type="text" class="form-control" id="mobile_number" name="mobile_number" value="<?= htmlspecialchars($branch['mobile_number']); ?>">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="address" class="form-label">Address</label>
                <input type="text" class="form-control" id="address" name="address" value="<?= htmlspecialchars($branch['address']); ?>">
            </div>
            <div class="col-md-4">
                <label for="post_office" class="form-label">Post Office</label>
                <input type="text" class="form-control" id="post_office" name="post_office" value="<?= htmlspecialchars($branch['post_office']); ?>">
            </div>
            <div class="col-md-4">
                <label for="upazila" class="form-label">Upazila</label>
                <input type="text" class="form-control" id="upazila" name="upazila" value="<?= htmlspecialchars($branch['upazila']); ?>">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="district" class="form-label">District</label>
                <input type="text" class="form-control" id="district" name="district" value="<?= htmlspecialchars($branch['district']); ?>">
            </div>
            <div class="col-md-4">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($branch['username']); ?>">
            </div>
            <div class="col-md-4">
                <label for="password" class="form-label">Password</label>
                <input type="text" class="form-control" id="password" name="password" value="<?= htmlspecialchars($branch['password']); ?>">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-3">
                <label for="director_photo" class="form-label">Director Photo</label>
                <input type="file" class="form-control" id="director_photo" name="director_photo">
                <?php if ($branch['director_photo']): ?>
                    <img src="../<?= $branch['director_photo']; ?>" class="img-thumbnail mt-2" style="width: 100px;" alt="Director Photo">
                <?php endif; ?>
            </div>
            <div class="col-md-3">
                <label for="nid_photo" class="form-label">NID Photo</label>
                <input type="file" class="form-control" id="nid_photo" name="nid_photo">
                <?php if ($branch['nid_photo']): ?>
                    <img src="../<?= $branch['nid_photo']; ?>" class="img-thumbnail mt-2" style="width: 100px;" alt="NID Photo">
                <?php endif; ?>
            </div>
            <div class="col-md-3">
                <label for="signature_photo" class="form-label">Signature Photo</label>
                <input type="file" class="form-control" id="signature_photo" name="signature_photo">
                <?php if ($branch['signature_photo']): ?>
                    <img src="../<?= $branch['signature_photo']; ?>" class="img-thumbnail mt-2" style="width: 100px;" alt="Signature Photo">
                <?php endif; ?>
            </div>
            <div class="col-md-3">
                <label for="institute_photo" class="form-label">Institute Logo</label>
                <input type="file" class="form-control" id="institute_photo" name="institute_photo">
                <?php if ($branch['institute_photo']): ?>
                    <img src="../<?= $branch['institute_photo']; ?>" class="img-thumbnail mt-2" style="width: 100px;" alt="Institute Logo">
                <?php endif; ?>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Update Branch</button>
    </form>
</div>
</body>
</html>

<?php include 'footer.php'; ?>
