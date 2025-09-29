<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit();
}

// Database connection
$connect = new mysqli("localhost", "root", "", "db_ems");

// Get total employees
$result = $connect->query("SELECT COUNT(*) AS total FROM tbl_users");
$data = $result->fetch_assoc();
$total_employees = $data['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - EMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f6f9;
        }

        .header {
            background-color: #4a69bd;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .container {
            padding: 30px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .card h2 {
            margin: 0;
        }

        .nav {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .nav a {
            text-decoration: none;
            color: #4a69bd;
            font-weight: bold;
        }

        .logout {
            float: right;
            margin-top: -40px;
            margin-right: 20px;
        }

        .logout a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        @media (max-width: 600px) {
            .nav {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Welcome, <?php echo $_SESSION['name']; ?>!</h1>
    <div class="logout"><a href="./logout.php">Logout</a></div>
</div>

<div class="container">
    <div class="nav">
        <a href="add_employee.php">➕ Add Employee</a>
        <a href="view_employees.php">👥 View Employees</a>
        <a href="departments.php">🏢 Manage Departments</a>
    </div>

    <div class="card">
        <h2>Total Employees: <?php echo $total_employees; ?></h2>
    </div>

    <!-- More dashboard widgets can go here -->
</div>

</body>
</html>
