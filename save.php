<?php

// Step 1: Database se connect karo
$conn = mysqli_connect("localhost", "root", "password", "Php");

// Step 2: Check karo connection hua ya nahi
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Step 3: Form se data lo
$name  = $_POST['name'];
$email = $_POST['email'];

// Step 4: Database mein save karo
$stmt = mysqli_prepare($conn, "INSERT INTO users (name, email) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, "ss", $name, $email);
mysqli_stmt_execute($stmt);

// Step 5: Confirm karo
header("Location: index.php");
exit;
?>
