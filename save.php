<?php
$conn = mysqli_connect(
    "sql303.infinityfree.com",
    "if0_41429149",
    "Nashit1234562",
    "if0_41429149_registration"
);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$patient_id  = htmlspecialchars(trim($_POST['patient_id']));
$name        = htmlspecialchars(trim($_POST['name']));
$age         = intval($_POST['age']);
$dob         = $_POST['dob'];
$gender      = $_POST['gender'];
$phone       = htmlspecialchars(trim($_POST['phone']));
$address     = htmlspecialchars(trim($_POST['address']));
$blood_group = $_POST['blood_group'];

$stmt = mysqli_prepare($conn,
    "INSERT INTO patients (patient_id, name, age, dob, gender, phone, address, blood_group)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

mysqli_stmt_bind_param($stmt, "ssisssss",
    $patient_id, $name, $age, $dob, $gender, $phone, $address, $blood_group);

mysqli_stmt_execute($stmt);

header("Location: index.php");
exit;
?>