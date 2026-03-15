<?php
$conn = mysqli_connect("localhost", "root", "password", "Php");

// URL se id lo
$id = $_GET['id'];

// Delete karo
$stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

// Wapas index pe bhejo
header("Location: index.php");
exit;
?>