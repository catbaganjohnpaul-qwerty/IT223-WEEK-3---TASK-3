<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Details</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; padding: 40px; color: #333; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 1200px; margin: auto; }
        h1 { text-align: center; margin-bottom: 30px; }
        .table-box { border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th { background: #222; color: #fff; padding: 15px; text-align: left; }
        td { padding: 15px; border-bottom: 1px solid #eee; }
        tr:hover { background: #fcfcfc; }
        .null-indicator { color: #030303; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <h1>Employee List</h1>
    <div class="table-box">
        <?php
        $conn = new mysqli("localhost", "root", "", "hr");
        $employees = $conn->query("SELECT * FROM emp_view")->fetch_all(MYSQLI_ASSOC);
        $conn->close();
        ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Job Title</th>
                    <th>Employment Date</th>
                    <th>Manager</th>
                    <th>Department</th>
                    <th>Location</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($employees as $emp): ?>
                <tr>
                    <td><?= $emp['Employee ID'] ?></td>
                    <td><?= $emp['Name'] ?></td>
                    <td><?= $emp['Job Title'] ?></td>
                    <td><?= $emp['Employment Date'] ?></td>
                    <td class="<?= !$emp['Manager Name'] ? 'null-indicator' : '' ?>">
                        <?= $emp['Manager Name'] ?: 'NULL' ?>
                    </td>
                    <td class="<?= !$emp['Department Name'] ? 'null-indicator' : '' ?>">
                        <?= $emp['Department Name'] ?: 'NULL' ?>
                    </td>
                    <td class="<?= !$emp['Location'] ? 'null-indicator' : '' ?>">
                        <?= $emp['Location'] ?: 'NULL' ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>