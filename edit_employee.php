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
// 2. FETCH EXISTING EMPLOYEE DATA
// ==========================================

// Get employee ID from URL parameters
$id = $_GET['id'];

// Prepare SQL query to fetch employee details by ID
$stmt = $pdo->prepare(
    "SELECT * FROM employees WHERE id = ?"
);

// Execute query with the specific ID
$stmt->execute([$id]);

// Fetch the existing employee record
$employee = $stmt->fetch();

// ==========================================
// 3. HANDLE FORM SUBMISSION (UPDATE LOGIC)
// ==========================================

// Check if the form was submitted via POST method
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Retrieve submitted form inputs
    $employee_code = $_POST['employee_code'];
    $employee_name = $_POST['employee_name'];
    $department    = $_POST['department'];
    $designation   = $_POST['designation'];

    // Prepare SQL query to update the employee record
    $sql = "UPDATE employees
            SET employee_code = ?,
                employee_name = ?,
                department = ?,
                designation = ?
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);

    // Execute the update query with sanitized values
    $stmt->execute([
        $employee_code,
        $employee_name,
        $department,
        $designation,
        $id
    ]);

    // Display confirmation message
    echo "Employee Updated Successfully!";

}

?>

<!DOCTYPE html>
<html>

<head>
    <!-- Page Meta & Title -->
    <title>Edit Employee</title>
</head>

<body>

    <!-- ==========================================
         4. PAGE HEADER & EDIT FORM
         ========================================== -->
    <h1>EMS Learning System</h1>

    <h2>Edit Employee</h2>

    <!-- Form to edit employee details (submits to itself via POST) -->
    <form method="POST">

        <!-- Input: Employee Code -->
        <label>Employee Code</label>
        <br>

        <input
            type="text"
            name="employee_code"
            value="<?= $employee['employee_code'] ?>"
        >

        <br><br>

        <!-- Input: Employee Name -->
        <label>Employee Name</label>
        <br>

        <input
            type="text"
            name="employee_name"
            value="<?= $employee['employee_name'] ?>"
        >

        <br><br>

        <!-- Input: Department -->
        <label>Department</label>
        <br>

        <input
            type="text"
            name="department"
            value="<?= $employee['department'] ?>"
        >

        <br><br>

        <!-- Input: Designation -->
        <label>Designation</label>
        <br>

        <input
            type="text"
            name="designation"
            value="<?= $employee['designation'] ?>"
        >

        <br><br>

        <!-- Submit Button -->
        <button type="submit">
            Update Employee
        </button>

    </form>

</body>

</html>