<?php include'header.php' ?>

<?php
// Include database connection
include('../includes/db.php');

// Validate branch ID
if (isset($_GET['branch_id']) && is_numeric($_GET['branch_id'])) {
    $branch_id = intval($_GET['branch_id']);

    // Fetch branch details
    $stmt = $conn->prepare("SELECT * FROM branches WHERE branch_id = :branch_id");
    $stmt->bindParam(':branch_id', $branch_id, PDO::PARAM_INT);
    $stmt->execute();
    $branch = $stmt->fetch(PDO::FETCH_ASSOC);

    // If branch not found
    if (!$branch) {
        echo "<h3 class='text-center mt-5'>Branch not found!</h3>";
        exit;
    }
} else {
    echo "<h3 class='text-center mt-5'>Invalid branch ID!</h3>";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Branch Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5 py-5">
    <div class="card">
        <div class="card-header text-center bg-light">
            <h3>Branch Profile</h3>
        </div>
        <div class="card-body">
            <div class="row align-items-center">
                <!-- Left: Photo Section -->
                <div class="col-md-4 text-center mb-4">
                    <?php
                        $director_photo = $branch['director_photo'];
                        if (!empty($director_photo) && file_exists($_SERVER['DOCUMENT_ROOT'] . "/$director_photo")) {
                            echo '';
                        } else {
                            echo '';
                        }
                    ?>
                    <?php echo '<img src="../' . $director_photo . '" class="card-img-top" alt="Director Photo" style="width: 160px; height: 200px; object-fit: cover;">'; ?>
                </div>

                <!-- Right: Details Section -->
                <div class="col-md-8">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th>Institute</th>
                                <td><?= htmlspecialchars($branch['institute_name']) ?></td>
                            </tr>
                            <tr>
                                <th>Director</th>
                                <td><?= !empty($branch['director_name']) ? htmlspecialchars($branch['director_name']) : 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td><?= htmlspecialchars($branch['email']) ?></td>
                            </tr>
                           
                            <tr>
                                <th>Address</th>
                                <td><?= htmlspecialchars($branch['address']) ?></td>
                            </tr>
                            <tr>
                                <th>Upazila</th>
                                <td><?= htmlspecialchars($branch['upazila']) ?></td>
                            </tr>
                            <tr>
                                <th>District</th>
                                <td><?= htmlspecialchars($branch['district']) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>



</body>
</html>

<?php include'footer.php' ?>
