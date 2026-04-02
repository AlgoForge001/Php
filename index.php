<?php
$conn = mysqli_connect(
    "sql303.infinityfree.com",
    "if0_41429149",
    "Nashit1234562",
    "if0_41429149_registration"
);
$result = mysqli_query($conn, "SELECT * FROM patients ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Patient List</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 40px 20px;
        }

        .container { max-width: 1000px; margin: 0 auto; }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        h2 { font-size: 22px; color: #1a1a1a; }

        .btn-add {
            padding: 9px 18px;
            background: #4A90E2;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-add:hover { background: #357ABD; }

        table {
            width: 100%;
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e0e0e0;
            border-collapse: collapse;
            overflow: hidden;
        }

        th {
            background: #f8f9fa;
            padding: 12px 14px;
            text-align: left;
            font-size: 12px;
            color: #555;
            border-bottom: 1px solid #e0e0e0;
            text-transform: uppercase;
        }

        td {
            padding: 12px 14px;
            font-size: 13px;
            color: #1a1a1a;
            border-bottom: 1px solid #f0f0f0;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fafafa; }

        .badge {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-blood {
            background: #fff0f0;
            color: #e74c3c;
            border: 1px solid #f8c8c8;
        }

        .btn-edit {
            padding: 4px 10px;
            background: #f0f7ff;
            color: #4A90E2;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            border: 1px solid #c8e0f8;
            margin-right: 4px;
        }

        .btn-del {
            padding: 4px 10px;
            background: #fff0f0;
            color: #e74c3c;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            border: 1px solid #f8c8c8;
        }

        .btn-edit:hover { background: #ddeeff; }
        .btn-del:hover { background: #ffe0e0; }

        .empty {
            text-align: center;
            padding: 40px;
            color: #999;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Patient Records</h2>
            <a href="form.html" class="btn-add">+ Add Patient</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Patient ID</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Phone</th>
                    <th>Blood Group</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) == 0): ?>
                    <tr><td colspan="7" class="empty">No patients found.</td></tr>
                <?php else: ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['patient_id']) ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= $row['age'] ?></td>
                        <td><?= $row['gender'] ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td><span class="badge badge-blood"><?= $row['blood_group'] ?></span></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn-del"
                               onclick="return confirm('Delete this patient?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>