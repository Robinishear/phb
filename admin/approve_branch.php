<?php

session_start();

// If the admin is not logged in, redirect to login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

include('../includes/db.php');

// Fetch branches with 'pending' approval status
$stmt = $conn->prepare("SELECT * FROM branches WHERE approval_status = 'pending'");
$stmt->execute();
$branches = $stmt->fetchAll();

// Handle approval or rejection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['approve'])) {
        $branch_id = $_POST['branch_id'];
        $stmt = $conn->prepare("UPDATE branches SET approval_status = 'approved' WHERE branch_id = ?");
        $stmt->execute([$branch_id]);
    } elseif (isset($_POST['reject'])) {
        $branch_id = $_POST['branch_id'];
        $stmt = $conn->prepare("UPDATE branches SET approval_status = 'rejected' WHERE branch_id = ?");
        $stmt->execute([$branch_id]);
    }
}
?>

<?php include'header.php'?>;

<div class="fluid-container">
    <h2 class="text-center mb-4">Branch Approval</h2>
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Institute Name</th>
            <th>Director Name</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($branches as $branch): ?>
            <tr>
                <td><?php echo htmlspecialchars($branch['institute_name']); ?></td>
                <td><?php echo htmlspecialchars($branch['director_name']); ?></td>
                <td><?php echo htmlspecialchars($branch['email']); ?></td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="branch_id" value="<?php echo $branch['branch_id']; ?>">
                        <button type="submit" name="approve" class="btn btn-success">Approve</button>
                    </form>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="branch_id" value="<?php echo $branch['branch_id']; ?>">
                        <button type="submit" name="reject" class="btn btn-danger">Reject</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>