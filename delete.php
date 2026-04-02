<?php
$conn = mysqli_connect(
    "sql303.infinityfree.com",
    "if0_41429149",
    "Nashit1234562",
    "if0_41429149_registration"
);
$id = intval($_GET['id']);

$stmt = mysqli_prepare($conn, "DELETE FROM patients WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("Location: index.php");
exit;
?>