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
// 2. DATA FETCHING
// ==========================================

// Fetch all records from the employees table
$stmt = $pdo->query(
    "SELECT * FROM employees"
);

// Store the fetched data into an array
$employees = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>

<head>
    <!-- Page Meta & Title -->
    <title>Employee List</title>
</head>

<body>

    <!-- ==========================================
         3. PAGE HEADER & NAVIGATION
         ========================================== -->
    <h1>EMS Learning System</h1>
    <h2>Employee List</h2>

    <!-- Link to navigate to the Add Employee page -->
    <a href="add_employee.php">
        Add New Employee
    </a>

    <br><br>

    <!-- ==========================================
         4. EMPLOYEE DATA TABLE
         ========================================== -->
    <table border="1" cellpadding="10">

        <!-- Table Header Row -->
        <tr>
            <th>ID</th>
            <th>Employee Code</th>
            <th>Employee Name</th>
            <th>Department</th>
            <th>Designation</th>
            <th>Action</th>
        </tr>

        <!-- PHP Loop to display each employee row -->
        <?php foreach ($employees as $employee): ?>

            <tr>
                <!-- Employee ID -->
                <td>
                    <?= $employee['id'] ?>
                </td>

                <!-- Employee Code -->
                <td>
                    <?= $employee['employee_code'] ?>
                </td>

                <!-- Employee Name -->
                <td>
                    <?= $employee['employee_name'] ?>
                </td>

                <!-- Department -->
                <td>
                    <?= $employee['department'] ?>
                </td>

                <!-- Designation -->
                <td>
                    <?= $employee['designation'] ?>
                </td>

                <!-- Action Links -->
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