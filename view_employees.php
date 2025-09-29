<?php
// Fetch single employee data
$connection = new mysqli("localhost", "root", "", "db_ems");
$fetch_query = "SELECT * FROM tbl_users";
$result = $connection->query($fetch_query);
if ($result->num_rows > 0) {
    $employee = $result->fetch_assoc();
    $department_id = $employee['department_id'];
    $employee['department'] = $connection->query("SELECT * FROM tbl_departments WHERE id=$department_id")->fetch_assoc()['name'];
} else {
    header("location: list_employee.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Details</title>
    <style>
        /* General Page Styling */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        /* Main Admin Panel */
        .admin-main {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        /* Heading Panel */
        .heading-panel h1 {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
        }

        /* Table Styling */
        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .tableb-bordered th,
        .tableb-bordered td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .tableb-bordered th {
            width: 200px;
            background-color: #f8f8f8;
            font-weight: 500;
        }

        /* Table Data */
        .tableb-bordered td {
            font-size: 14px;
            color: #555;
        }

        /* Badge Styling */
        .badge {
            padding: 5px 10px;
            font-size: 14px;
            border-radius: 20px;
            display: inline-block;
        }

        .bg-success {
            background-color: #28a745;
            color: #fff;
        }

        .bg-danger {
            background-color: #dc3545;
            color: #fff;
        }

        /* Actions Button Styling */
        .bnt-actions-link {
            display: flex;
            gap: 10px;
        }

        .bnt-actions-link a,
        .bnt-actions-link button {
            display: inline-block;
            padding: 8px 15px;
            text-align: center;
            font-size: 14px;
            font-weight: 600;
            border-radius: 5px;
            text-decoration: none;
        }

        .bnt-actions-link a {
            background-color: #28a745;
            color: white;
            border: none;
        }

        .bnt-actions-link a:hover {
            background-color: #218838;
        }

        .bnt-actions-link button {
            background-color: #dc3545;
            color: white;
            border: none;
        }

        .bnt-actions-link button:hover {
            background-color: #c82333;
        }

        /* Form Elements Styling */
        form {
            display: inline-block;
        }

        /* Table Row Styling */
        tr {
            vertical-align: middle;
        }

        /* Media Query for Mobile */
        @media (max-width: 768px) {
            .admin-main {
                width: 100%;
                padding: 10px;
            }

            .tableb-bordered th,
            .tableb-bordered td {
                font-size: 12px;
                padding: 10px;
            }

            .heading-panel h1 {
                font-size: 20px;
            }
        }
    </style>
</head>
<body align="center">
<div class="admin-main">
    <div class="heading-panel">
        <h1>Employee Details</h1>
    </div>
    <div class="body-panel">
        <table class="table tableb-bordered">
            <thead>
                <tr style="vertical-align: middle;">
                    <th style="width: 200px;">ID <span style="float: right;">:</span></th>
                    <td><?php echo $employee['id']; ?></td>
                </tr>
                <tr style="vertical-align: middle;">
                    <th style="width: 200px;">Department <span style="float: right;">:</span></th>
                    <td><?php echo $employee['department']; ?></td>
                </tr>
                <tr style="vertical-align: middle;">
                    <th style="width: 200px;">Name <span style="float: right;">:</span></th>
                    <td><?php echo $employee['name']; ?></td>
                </tr>
                <tr style="vertical-align: middle;">
                    <th style="width: 200px;">Email <span style="float: right;">:</span></th>
                    <td><?php echo $employee['email']; ?></td>
                </tr>
                <tr style="vertical-align: middle;">
                    <th style="width: 200px;">Phone <span style="float: right;">:</span></th>
                    <td><?php echo $employee['phone']; ?></td>
                </tr>
                <tr style="vertical-align: middle;">
                    <th style="width: 200px;">Address <span style="float: right;">:</span></th>
                    <td><?php echo $employee['address']; ?></td>
                </tr>
                <tr style="vertical-align: middle;">
                    <th style="width: 200px;">Position <span style="float: right;">:</span></th>
                    <td><?php echo $employee['position']; ?></td>
                </tr>
                <tr style="vertical-align: middle;">
                    <th style="width: 200px;">Date of Birth <span style="float: right;">:</span></th>
                    <td><?php echo date("M d, Y", strtotime($employee['date_of_birth'])); ?></td>
                </tr>
                <tr style="vertical-align: middle;">
                    <th style="width: 200px;">Gender <span style="float: right;">:</span></th>
                    <td><?php echo $employee['gender']; ?></td>
                </tr>
                <tr style="vertical-align: middle;">
                    <th style="width: 200px;">Join Date <span style="float: right;">:</span></th>
                    <td><?php echo date("M d, Y", strtotime($employee['joint_date'])); ?></td>
                </tr>
                <tr style="vertical-align: middle;">
                    <th style="width: 200px;">Leave Date <span style="float: right;">:</span></th>
                    <td><?php echo date("M d, Y", strtotime($employee['leaved_date'])); ?></td>
                </tr>
                <tr style="vertical-align: middle;">
                    <th style="width: 200px;">Status <span style="float: right;">:</span></th>
                    <td>
                        <?php if ($employee['status'] == 1) { ?>
                            <span class="badge bg-success">Active</span>
                        <?php } else { ?>
                            <span class="badge bg-danger">Inactive</span>
                        <?php } ?>
                    </td>
                </tr>
                <tr style="vertical-align: middle;">
                    <th style="width: 200px;">Actions <span style="float: right;">:</span></th>
                    <td>
                        <div class="bnt-actions-link">
                            <a href="edit_employee.php?id=<?php echo $employee['id']; ?>" class="btn btn-success">
                                <i class="fa-solid fa-pen-to-square"></i>
                                <span>Edit</span>
                            </a>
                            <form action="delete_employee.php?id=<?php echo $employee['id']; ?>" method="POST">
                                <button type="submit" class="btn btn-danger">
                                    <i class="fa-solid fa-trash"></i>
                                    <span>Delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            </thead>
        </table>
    </div>
</div>

</body>
</html>