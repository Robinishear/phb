<?php
session_start();
include('../includes/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && $admin['password'] === $password) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['username'] = $admin['username'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error_message = "Invalid username or password.";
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
    <style>
        body {
            background-color: #f4f7fc;
        }
        .login-wrapper {
            min-height: 100vh;
        }
        .login-card {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .login-title {
            color: #4a2c8a;
            font-weight: bold;
        }
        .btn-login {
            background-color: #4a2c8a;
            color: #fff;
        }
        .btn-login:hover {
            background-color: blue;
            color: white;
        }
        .form-control {
            background-color: #f0f4ff;
        }
        .form-label {
            font-weight: 600;
        }

        .logo-img {
            width: 200px; /* কাস্টম সাইজ */
            height: auto;
        }

        @media (max-width: 768px) {
            .order-md-1 {
                order: 1 !important; /* মোবাইলে লোগো আগে */
            }
            .order-md-2 {
                order: 2 !important; /* মোবাইলে ফর্ম পরে */
            }

            .logo-img {
                width: 150px; /* মোবাইলের জন্য সাইজ ছোট */
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container login-wrapper d-flex align-items-center justify-content-center">
    <div class="row w-100 align-items-center">
        <!-- Logo -->
        <div class="col-md-6 text-center order-md-1">
            <img src="logo.jpg" alt="Logo" class="logo-img">
        </div>

        <!-- Login Form -->
        <div class="col-md-6 order-md-2">
            <div class="login-card">
                <h3 class="text-center login-title mb-4">Admin Login</h3>

                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger"><?php echo $error_message; ?></div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username:</label>
                        <input type="text" name="username" id="username" class="form-control" placeholder="Enter your username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password:</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" required>
                        <div class="text-end mt-1">
                            <a href="forgotPassword.php" class="text-decoration-none text-primary" style="font-size: 0.9rem;">Forgot Password?</a>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-login w-100 mt-3">Login</button>
                    
                </form>

                <div class="text-center mt-4">
                    <a href="changePassword.php" class="btn btn-outline-secondary">Change Password</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
