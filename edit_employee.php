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

$id = $_GET['id'];

$stmt = $pdo->prepare(
    "SELECT * FROM employees WHERE id = ?"
);

$stmt->execute([$id]);

$employee = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $employee_code = $_POST['employee_code'];
    $employee_name = $_POST['employee_name'];
    $department = $_POST['department'];
    $designation = $_POST['designation'];

    $sql = "UPDATE employees
            SET employee_code = ?,
                employee_name = ?,
                department = ?,
                designation = ?
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $employee_code,
        $employee_name,
        $department,
        $designation,
        $id
    ]);

    echo "Employee Updated Successfully!";

}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Employee</title>

</head>

<body>

    <h1>EMS Learning System</h1>

    <h2>Edit Employee</h2>

    <form method="POST">

        <label>Employee Code</label>
        <br>

        <input
            type="text"
            name="employee_code"
            value="<?= $employee['employee_code'] ?>"
        >

        <br><br>

        <label>Employee Name</label>
        <br>

        <input
            type="text"
            name="employee_name"
            value="<?= $employee['employee_name'] ?>"
        >

        <br><br>

        <label>Department</label>
        <br>

        <input
            type="text"
            name="department"
            value="<?= $employee['department'] ?>"
        >

        <br><br>

        <label>Designation</label>
        <br>

        <input
            type="text"
            name="designation"
            value="<?= $employee['designation'] ?>"
        >

        <br><br>

        <button type="submit">
            Update Employee
        </button>

    </form>

</body>

</html>