<?php
$conn = mysqli_connect(
    "sql303.infinityfree.com",
    "if0_41429149",
    "Nashit1234562",
    "if0_41429149_registration"
);
$id = intval($_GET['id']);

$stmt = mysqli_prepare($conn, "SELECT * FROM patients WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$p = mysqli_fetch_assoc($result);

if (!$p) { die("Patient not found."); }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id  = htmlspecialchars(trim($_POST['patient_id']));
    $name        = htmlspecialchars(trim($_POST['name']));
    $age         = intval($_POST['age']);
    $dob         = $_POST['dob'];
    $gender      = $_POST['gender'];
    $phone       = htmlspecialchars(trim($_POST['phone']));
    $address     = htmlspecialchars(trim($_POST['address']));
    $blood_group = $_POST['blood_group'];

    $stmt = mysqli_prepare($conn,
        "UPDATE patients SET patient_id=?, name=?, age=?, dob=?, gender=?, phone=?, address=?, blood_group=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssisssssi",
        $patient_id, $name, $age, $dob, $gender, $phone, $address, $blood_group, $id);
    mysqli_stmt_execute($stmt);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Patient</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f6f8; padding: 40px 20px; }
        .card { background: #fff; padding: 40px; border-radius: 12px; border: 1px solid #e0e0e0; width: 100%; max-width: 550px; margin: 0 auto; }
        h2 { font-size: 22px; color: #1a1a1a; margin-bottom: 6px; }
        .subtitle { font-size: 13px; color: #999; margin-bottom: 28px; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .field { margin-bottom: 18px; }
        label { display: block; font-size: 13px; color: #555; margin-bottom: 6px; }
        input, select, textarea { width: 100%; padding: 10px 14px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; color: #1a1a1a; outline: none; transition: border 0.2s; font-family: Arial, sans-serif; }
        input:focus, select:focus, textarea:focus { border-color: #27ae60; }
        textarea { resize: vertical; min-height: 80px; }
        .btn-update { width: 100%; padding: 12px; background: #27ae60; color: white; border: none; border-radius: 8px; font-size: 15px; cursor: pointer; margin-top: 6px; }
        .btn-update:hover { background: #219150; }
        .back-link { display: block; text-align: center; margin-top: 16px; font-size: 13px; color: #4A90E2; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Edit Patient</h2>
        <p class="subtitle">Update patient details</p>

        <form method="POST">
            <div class="field">
                <label>Patient ID</label>
                <input type="text" name="patient_id" value="<?= htmlspecialchars($p['patient_id']) ?>" required>
            </div>
            <div class="field">
                <label>Full Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($p['name']) ?>" required>
            </div>
            <div class="row">
                <div class="field">
                    <label>Age</label>
                    <input type="number" name="age" value="<?= $p['age'] ?>">
                </div>
                <div class="field">
                    <label>Date of Birth</label>
                    <input type="date" name="dob" value="<?= $p['dob'] ?>">
                </div>
            </div>
            <div class="row">
                <div class="field">
                    <label>Gender</label>
                    <select name="gender">
                        <option value="Male" <?= $p['gender']=='Male'?'selected':'' ?>>Male</option>
                        <option value="Female" <?= $p['gender']=='Female'?'selected':'' ?>>Female</option>
                        <option value="Other" <?= $p['gender']=='Other'?'selected':'' ?>>Other</option>
                    </select>
                </div>
                <div class="field">
                    <label>Blood Group</label>
                    <select name="blood_group">
                        <?php foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
                            <option value="<?= $bg ?>" <?= $p['blood_group']==$bg?'selected':'' ?>><?= $bg ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="field">
                <label>Phone Number</label>
                <input type="tel" name="phone" value="<?= htmlspecialchars($p['phone']) ?>">
            </div>
            <div class="field">
                <label>Address</label>
                <textarea name="address"><?= htmlspecialchars($p['address']) ?></textarea>
            </div>
            <button type="submit" class="btn-update">Update Patient</button>
        </form>
        <a href="index.php" class="back-link">← Back to list</a>
    </div>
</body>
</html>