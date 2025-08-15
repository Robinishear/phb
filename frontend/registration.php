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

    // Define the uploads directory (absolute path)
    $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/branch/';

    // Ensure the uploads directory exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Handle file uploads with original filenames
    $director_photo = basename($_FILES['director_photo']['name']);
    $institute_photo = basename($_FILES['institute_photo']['name']);
    $nid_photo = basename($_FILES['nid_photo']['name']);
    $signature_photo = basename($_FILES['signature_photo']['name']);

    // Move uploaded files to the uploads/branch directory
    move_uploaded_file($_FILES['director_photo']['tmp_name'], $uploadDir . $director_photo);
    move_uploaded_file($_FILES['institute_photo']['tmp_name'], $uploadDir . $institute_photo);
    move_uploaded_file($_FILES['nid_photo']['tmp_name'], $uploadDir . $nid_photo);
    move_uploaded_file($_FILES['signature_photo']['tmp_name'], $uploadDir . $signature_photo);

    // Prepare username and hashed password
    $username = htmlspecialchars($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Insert into database
    $stmt = $conn->prepare("
        INSERT INTO branches (
            institute_name, director_name, fathers_name, mothers_name, email, mobile_number, address, post_office, upazila, district, director_photo, institute_photo, nid_photo, signature_photo, username, password, approval_status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
    ");
    $stmt->execute([
        $institute_name,
        $director_name,
        $fathers_name,
        $mothers_name,
        $email,
        $mobile_number,
        $address,
        $post_office,
        $upazila,
        $district,
        "uploads/branch/" . $director_photo, // Save relative paths in DB
        "uploads/branch/" . $institute_photo,
        "uploads/branch/" . $nid_photo,
        "uploads/branch/" . $signature_photo,
        $username,
        $password
    ]);

    // Redirect to login page with success message
    header("Location: ../branch/login.php?message=Registration submitted, waiting for admin approval.");
    exit();
}
?>

<?php include 'header.php'; ?>

<body>

<div class="container mt-5">
    <h2 class="text-center mb-4">Branch Registration</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="row">
            <!-- Input fields -->
            <div class="col-md-6 mb-3">
                <label for="institute_name" class="form-label">Institute Name</label>
                <input type="text" class="form-control" id="institute_name" name="institute_name" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="director_name" class="form-label">Director Name</label>
                <input type="text" class="form-control" id="director_name" name="director_name" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="fathers_name" class="form-label">Father's Name</label>
                <input type="text" class="form-control" id="fathers_name" name="fathers_name" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="mothers_name" class="form-label">Mother's Name</label>
                <input type="text" class="form-control" id="mothers_name" name="mothers_name" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="mobile_number" class="form-label">Mobile Number</label>
                <input type="text" class="form-control" id="mobile_number" name="mobile_number" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
            </div>
            <div class="col-md-6 mb-3">
                <label for="post_office" class="form-label">Post Office</label>
                <input type="text" class="form-control" id="post_office" name="post_office" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="upazila" class="form-label">Upazila</label>
                <input type="text" class="form-control" id="upazila" name="upazila" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="district" class="form-label">District</label>
                <input type="text" class="form-control" id="district" name="district" required>
            </div>
            <!-- File Uploads -->
            <div class="col-md-6 mb-3">
                <label for="director_photo" class="form-label">Director Photo</label>
                <input type="file" class="form-control" id="director_photo" name="director_photo" accept="image/*" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="institute_photo" class="form-label">Institute Photo</label>
                <input type="file" class="form-control" id="institute_photo" name="institute_photo" accept="image/*" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="nid_photo" class="form-label">National ID Photo</label>
                <input type="file" class="form-control" id="nid_photo" name="nid_photo" accept="image/*" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="signature_photo" class="form-label">Signature Photo</label>
                <input type="file" class="form-control" id="signature_photo" name="signature_photo" accept="image/*" required>
            </div>
            <!-- Username and Password -->
            <div class="col-md-6 mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-primary w-100">Submit</button>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
