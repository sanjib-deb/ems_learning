<?php
// ==========================================
// 1. DATABASE CONFIGURATION & CONNECTION
// ==========================================

// Database Credentials
$host = "localhost";
$db   = "ems_learning";
$user = "root";
$pass = "";

// Create PDO Instance for Database Connection
$pdo = new PDO(
    "mysql:host=$host;dbname=$db;charset=utf8mb4",
    $user,
    $pass
);

// ==========================================
// 2. HANDLE FORM SUBMISSION (INSERT LOGIC)
// ==========================================

// Check if the form was submitted via POST method
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Retrieve submitted form inputs
    $employee_code = $_POST['employee_code'];
    $employee_name = $_POST['employee_name'];
    $department    = $_POST['department'];
    $designation   = $_POST['designation'];

    // Prepare SQL query to insert new employee record
    $sql = "INSERT INTO employees
            (employee_code, employee_name, department, designation)
            VALUES (?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    // Execute the insertion query with form data
    $stmt->execute([
        $employee_code,
        $employee_name,
        $department,
        $designation
    ]);

    // Display confirmation message
    echo "Employee Saved Successfully!";

}

?>

<!DOCTYPE html>
<html>

<head>
    <!-- Page Meta & Title -->
    <title>Add Employee</title>
</head>

<body>

    <!-- ==========================================
         3. PAGE HEADER & ADD EMPLOYEE FORM
         ========================================== -->
    <h1>EMS Learning System</h1>

    <h2>Add New Employee</h2>

    <!-- Form to add a new employee (submits to itself via POST) -->
    <form method="POST">

        <!-- Input: Employee Code -->
        <label>Employee Code</label>
        <br>

        <input type="text" name="employee_code">

        <br><br>

        <!-- Input: Employee Name -->
        <label>Employee Name</label>
        <br>

        <input type="text" name="employee_name">

        <br><br>

        <!-- Input: Department -->
        <label>Department</label>
        <br>

        <input type="text" name="department">

        <br><br>

        <!-- Input: Designation -->
        <label>Designation</label>
        <br>

        <input type="text" name="designation">

        <br><br>

        <!-- Submit Button -->
        <button type="submit">
            Save Employee
        </button>

    </form>

</body>

</html>