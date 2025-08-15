<?php
session_start();
include('../includes/db.php');

// 🔹 Prevent duplicate insert on refresh
if (isset($_POST['save_menu']) && !isset($_SESSION['menu_submitted'])) {
    $title = $_POST['menu_title'];
    $link = $_POST['menu_link'];
    $parent_id = !empty($_POST['parent_id']) ? $_POST['parent_id'] : null;

    $stmt = $conn->prepare("INSERT INTO `f-navmenu` (title, link, parent_id) VALUES (?, ?, ?)");
    $stmt->execute([$title, $link, $parent_id]);

    $_SESSION['menu_submitted'] = true;
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// 🔹 Menu Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM `f-navmenu` WHERE id = $id");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// 🔹 Menu Edit Load
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $conn->query("SELECT * FROM `f-navmenu` WHERE id = $id");
    $editData = $stmt->fetch();
}

// 🔹 Menu Update
if (isset($_POST['update_menu'])) {
    $id = $_POST['edit_id'];
    $title = $_POST['menu_title'];
    $link = $_POST['menu_link'];
    $parent_id = !empty($_POST['parent_id']) ? $_POST['parent_id'] : null;

    $stmt = $conn->prepare("UPDATE `f-navmenu` SET title = ?, link = ?, parent_id = ? WHERE id = ?");
    $stmt->execute([$title, $link, $parent_id, $id]);

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Reset session flag after form reload
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    unset($_SESSION['menu_submitted']);
}
?>

<?php include 'header.php'; ?>

<div style="margin-left: 10px;" class="main-container mt-2">
    <h3>Navigation Menu</h3>
    <hr>

    <!-- 🔸 Nav Menu Form -->
    <form action="" method="POST" class="row g-3 mb-4">
        <div class="col-md-3">
            <input type="text" name="menu_title" placeholder="Menu Title" class="form-control" value="<?= $editData['title'] ?? '' ?>" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="menu_link" placeholder="Menu Link (e.g. about.php)" class="form-control" value="<?= $editData['link'] ?? '' ?>" required>
        </div>
        <div class="col-md-3">
            <select name="parent_id" class="form-control">
                <option value="">-- Main Menu --</option>
                <?php
                $parents = $conn->query("SELECT * FROM `f-navmenu` WHERE parent_id IS NULL");
                foreach ($parents as $parent) {
                    $selected = ($editData && $editData['parent_id'] == $parent['id']) ? 'selected' : '';
                    echo "<option value='{$parent['id']}' $selected>{$parent['title']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-3">
            <?php if ($editData): ?>
                <input type="hidden" name="edit_id" value="<?= $editData['id'] ?>">
                <button type="submit" name="update_menu" class="btn btn-warning form-control">Update</button>
            <?php else: ?>
                <button type="submit" name="save_menu" class="btn btn-success form-control">Add Menu</button>
            <?php endif; ?>
        </div>
    </form>

    <!-- 🔹 Menu Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Menu Title</th>
                    <th>Menu Link</th>
                    <th>Parent Menu</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $menus = $conn->query("SELECT m.*, p.title AS parent_title FROM `f-navmenu` m LEFT JOIN `f-navmenu` p ON m.parent_id = p.id ORDER BY m.id DESC");
                foreach ($menus as $i => $menu) {
                    echo "<tr>
                        <td>" . ($i + 1) . "</td>
                        <td>{$menu['title']}</td>
                        <td>{$menu['link']}</td>
                        <td>" . ($menu['parent_title'] ?? '-') . "</td>
                        <td>
                            <a href='?edit={$menu['id']}' class='btn btn-sm btn-warning'>Edit</a>
                            <a href='?delete={$menu['id']}' onclick='return confirm(\"Are you sure?\")' class='btn btn-sm btn-danger'>Delete</a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
