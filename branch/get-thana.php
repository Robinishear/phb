
<?php
if (isset($_GET['district'])) {
    $district = $_GET['district'];

    // Database connection (আপনার ডাটাবেজ তথ্য দিন)
    $conn = new mysqli("localhost", "bytibdco_maindb", "bytibdco_maindb", "bytibdco_maindb");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT thana_name FROM thana_table WHERE district_name='$district'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<option value='" . $row['thana_name'] . "'>" . $row['thana_name'] . "</option>";
        }
    } else {
        echo "<option value=''>No Thana Found</option>";
    }
    $conn->close();
}
?>

