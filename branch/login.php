<?php
include('../includes/db.php');
session_start();

$message = ""; // মেসেজ ডিফল্টভাবে খালি থাকবে

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM branches WHERE username = ?");
    $stmt->execute([$username]);
    $branch = $stmt->fetch();

    if ($branch && password_verify($password, $branch['password'])) {
        if ($branch['approval_status'] === 'approved') {
            $_SESSION['branch_id'] = $branch['branch_id'];
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Your account is pending approval. Please wait for admin approval.";
        }
    } else {
        $message = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Branch Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow-lg" style="width: 100%; max-width: 400px;">
            <div class="card-body">
                <h3 class="text-center mb-4">Branch Login</h3>
                
                <!-- মেসেজ দেখানোর জন্য এখানে কোড -->
                <?php if (!empty($message)): ?>
                    <div class="alert alert-warning text-center" role="alert">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>
                
                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
                <div class="mt-3 text-center">
                    <a href="../frontend/registration.php" class="btn btn-link">Don't have an account? Register</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
