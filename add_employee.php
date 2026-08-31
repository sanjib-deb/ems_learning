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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $employee_code = $_POST['employee_code'];
    $employee_name = $_POST['employee_name'];
    $department = $_POST['department'];
    $designation = $_POST['designation'];

$sql = "INSERT INTO employees
        (employee_code, employee_name, department, designation)
        VALUES (?, ?, ?, ?)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $employee_code,
    $employee_name,
    $department,
    $designation
]);

echo "Employee Saved Successfully!";

}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Add Employee</title>

</head>

<body>

    <h1>EMS Learning System</h1>

    <h2>Add New Employee</h2>

    <form method="POST">

        <label>Employee Code</label>
        <br>

        <input type="text" name="employee_code">

        <br><br>

        <label>Employee Name</label>
        <br>

        <input type="text" name="employee_name">

        <br><br>

        <label>Department</label>
        <br>

        <input type="text" name="department">

        <br><br>

        <label>Designation</label>
        <br>

        <input type="text" name="designation">

        <br><br>

        <button type="submit">
            Save Employee
        </button>

    </form>

</body>

</html>