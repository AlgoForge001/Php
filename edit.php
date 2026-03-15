<?php
$conn = mysqli_connect("localhost", "root", "password", "Php");

$id = $_GET['id'];

// Pehle existing data lo
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// Form submit hua?
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name  = $_POST['name'];
    $email = $_POST['email'];

    // Update karo
    $stmt = mysqli_prepare($conn, "UPDATE users SET name=?, email=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssi", $name, $email, $id);
    mysqli_stmt_execute($stmt);

    // Wapas index pe bhejo
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        input { padding: 8px; width: 280px; margin: 5px 0; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 8px 18px; background: #FF9800; color: white; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Edit User</h2>

    <form method="POST">
        <label>Name:</label><br>
        <input type="text" name="name"
               value="<?= $user['name'] ?>"><br><br>

        <label>Email:</label><br>
        <input type="email" name="email"
               value="<?= $user['email'] ?>"><br><br>

        <button type="submit">Update</button>
        <a href="index.php">Cancel</a>
    </form>
</body>
</html>