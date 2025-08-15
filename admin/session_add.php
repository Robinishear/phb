<?php

session_start();

// If the admin is not logged in, redirect to login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}


// Include database connection
include('../includes/db.php');

// Handle form submission for adding/updating sessions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $session_name = htmlspecialchars($_POST['session_name'], ENT_QUOTES, 'UTF-8');
    $id = isset($_POST['id']) ? intval($_POST['id']) : null;

    if ($id) {
        // Update existing session
        $stmt = $conn->prepare("UPDATE sessions SET session_name = ? WHERE id = ?");
        $stmt->execute([$session_name, $id]);
    } else {
        // Insert new session
        $stmt = $conn->prepare("INSERT INTO sessions (session_name) VALUES (?)");
        $stmt->execute([$session_name]);
    }

    header("Location: session_add.php");
    exit();
}

// Handle delete request
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM sessions WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: session_add.php");
    exit();
}

// Pagination setup
$limit = 5; // Number of sessions per page
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Fetch sessions with pagination
$stmt = $conn->prepare("SELECT * FROM sessions ORDER BY id DESC LIMIT ? OFFSET ?");
$stmt->bindValue(1, $limit, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get total sessions for pagination
$totalStmt = $conn->prepare("SELECT COUNT(*) as total FROM sessions");
$totalStmt->execute();
$totalSessions = $totalStmt->fetch(PDO::FETCH_ASSOC)['total'];
$totalPages = ceil($totalSessions / $limit);
?>

<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Session Management</title>
</head>
<body>
<div class="fluid-container p-2">
    <h2 class="mb-4">Session Management</h2>

    <!-- Button to trigger modal -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#sessionModal">Add New Session</button>

    <!-- Table displaying sessions -->
    <h3>All Sessions</h3>
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Session Name</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($sessions as $session): ?>
            <tr>
                <td><?= htmlspecialchars($session['id']) ?></td>
                <td><?= htmlspecialchars($session['session_name']) ?></td>
                <td>
                    <button class="btn btn-sm btn-success" onclick="editSession(<?= htmlspecialchars(json_encode($session), ENT_QUOTES, 'UTF-8') ?>)">Edit</button>
                    <a href="?delete=<?= $session['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <nav>
        <ul class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
</div>

<!-- Modal -->
<div class="modal fade" id="sessionModal" tabindex="-1" aria-labelledby="sessionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="sessionModalLabel">Add/Edit Session</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="session-id">
                <div class="mb-3">
                    <label for="session_name" class="form-label">Session Name</label>
                    <input type="text" class="form-control" id="session_name" name="session_name" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
    function editSession(session) {
        document.getElementById('session-id').value = session.id;
        document.getElementById('session_name').value = session.session_name;
        var sessionModal = new bootstrap.Modal(document.getElementById('sessionModal'));
        sessionModal.show();
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
