
<?php
include 'config.php';

header('Content-Type: application/json');

$name = trim($_POST['patientName'] ?? '');

$sql = "SELECT id FROM patients WHERE patientName = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "s", $name);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if(mysqli_stmt_num_rows($stmt) > 0) {
    echo json_encode([
        "exists" => true,
        "message" => "Name already exists!"
    ]);
}
else {
    echo json_encode([
        "exists" => false,
        "message" => "Name available!"
    ]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
