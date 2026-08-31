<?php

$host = "localhost";
$db   = "ems_learning";
$user = "root";
$pass = "";

$pdo = new PDO(
    "mysql:host=$host;dbname=$db;charset=utf8mb4",
    $user,
    $pass
);

$stmt = $pdo->query(
    "SELECT * FROM employees"
);

$employees = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>

<head>

    <title>Employee List</title>

</head>

<body>

    <h1>EMS Learning System</h1>

    <h2>Employee List</h2>

    <a href="add_employee.php">
        Add New Employee
    </a>

    <br><br>

    <table border="1" cellpadding="10">

        <tr>

            <th>ID</th>
            <th>Employee Code</th>
            <th>Employee Name</th>
            <th>Department</th>
            <th>Designation</th>
            <th>Action</th>

        </tr>

        <?php foreach ($employees as $employee): ?>

            <tr>

                <td>
                    <?= $employee['id'] ?>
                </td>

                <td>
                    <?= $employee['employee_code'] ?>
                </td>

                <td>
                    <?= $employee['employee_name'] ?>
                </td>

                <td>
                    <?= $employee['department'] ?>
                </td>

                <td>
                    <?= $employee['designation'] ?>
                </td>

                <td>

                 <a href="edit_employee.php?id=<?= $employee['id'] ?>">
                  Edit
                 </a>

                </td>

            </tr>

        <?php endforeach; ?>

    </table>

</body>

</html>