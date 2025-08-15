<?php include('../includes/db.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Branch Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Branch Registration</h2>
        <form action="../branch/login.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="institute_name" class="form-label">Institute Name</label>
                <input type="text" class="form-control" id="institute_name" name="institute_name" required>
            </div>
            <div class="mb-3">
                <label for="director_name" class="form-label">Director Name</label>
                <input type="text" class="form-control" id="director_name" name="director_name" required>
            </div>
            <!-- Repeat similar structure for other fields -->
            <div class="mb-3">
                <label for="director_photo" class="form-label">Director Photo</label>
                <input type="file" class="form-control" id="director_photo" name="director_photo" required>
            </div>
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Register</button>
        </form>
    </div>
</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $institute_name = $_POST['institute_name'];
    $director_name = $_POST['director_name'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    // Handle file uploads and save paths, then insert
    $stmt = $conn->prepare("INSERT INTO branches (institute_name, director_name, username, password) VALUES (?, ?, ?, ?)");
    $stmt->execute([$institute_name, $director_name, $username, $password]);
    header('Location: ../branch/login.php');
}
?>