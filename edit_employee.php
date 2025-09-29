<?php
// Fetch single employee data
include("connection.php");
$get_id = $_GET['id'];
$fetch_query = "SELECT * FROM tbl_users WHERE id = $get_id";
$fetch_result = $connection->query($fetch_query);
if ($fetch_result->num_rows > 0) {
    $employee = $fetch_result->fetch_assoc();
} else {
    header("location: list_employee.php");
    exit;
}

// Fetch all departments data
$fetch_all_query = "SELECT * FROM tbl_departments";
$result = $connection->query($fetch_all_query);
$departments = [];
while ($data = $result->fetch_assoc()) {
    array_push($departments, $data);
}

if (isset($_POST['btn_edit_employee'])) {
    // Validate and sanitize input data
    $department = $_POST['department'] ?? $employee['department_id'];
    $name = $_POST['name'] ?? $employee['name'];
    $email = $_POST['email'] ?? $employee['email'];
    $password = !empty($_POST['password']) ? md5($_POST['password']) : $employee['password'];
    $phone = $_POST['phone'] ?? $employee['phone'];
    $address = $_POST['address'] ?? $employee['address'];
    $position = $_POST['position'] ?? $employee['position'];
    $gender = $_POST['gender'] ?? $employee['gender'];
    $date_of_birth = $_POST['date_of_birth'] ?? $employee['date_of_birth'];
    $joint_date = $_POST['joint_date'] ?? $employee['joint_date'];
    $status = $_POST['status'] ?? $employee['status'];

    // Check if new email is provided and is unique
    if ($email != $employee['email']) {
        $checkEmailQuery = "SELECT * FROM tbl_users WHERE email = ?";
        $stmt = $connection->prepare($checkEmailQuery);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $resultCheckEmailQuery = $stmt->get_result();
        if ($resultCheckEmailQuery->num_rows > 0) {
            $result_failed = "This email is already in use!";
        } else {
            // Update query if no duplicate email
            $update_query = "UPDATE tbl_users SET department_id = ?, name = ?, email = ?, password = ?, phone = ?, address = ?, gender = ?, position = ?, joint_date = ?, date_of_birth = ?, status = ? WHERE id = ?";
            $stmt = $connection->prepare($update_query);
            $stmt->bind_param('isssssssss', $department, $name, $email, $password, $phone, $address, $gender, $position, $joint_date, $date_of_birth, $status, $get_id);
            if ($stmt->execute()) {
                $result_success = "Employee updated successfully!";
            } else {
                $result_failed = "Error updating employee data.";
            }
        }
    } else {
        // No email change, just update other fields
        $update_query = "UPDATE tbl_users SET department_id = ?, name = ?, phone = ?, address = ?, gender = ?, position = ?, joint_date = ?, date_of_birth = ?, status = ? WHERE id = ?";
        $stmt = $connection->prepare($update_query);
        $stmt->bind_param('isssssssss', $department, $name, $phone, $address, $gender, $position, $joint_date, $date_of_birth, $status, $get_id);

        if ($stmt->execute()) {
            $result_success = "Employee updated successfully!";
        } else {
            $result_failed = "Error updating employee data.";
        }
    }

    // Refresh the employee data after update
    $updated_fetch_query = "SELECT * FROM tbl_users WHERE id = $get_id";
    $updated_fetch_result = $connection->query($updated_fetch_query);
    $employee = $updated_fetch_result->fetch_assoc();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee Details</title>
    <style>
        /* Basic Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            color: #333;
        }

        /* Container for the Admin Panel */
        .admin-main {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
        }

        /* Heading Panel */
        .heading-panel {
            text-align: center;
            margin-bottom: 30px;
        }

        .heading-panel h1 {
            font-size: 32px;
            color: #333;
        }

        /* Body Panel */
        .body-panel {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        /* Form styling */
        .add-employee-form .form-group {
            margin-bottom: 20px;
        }

        .add-employee-form .row {
            display: flex;
            align-items: center;
        }

        .add-employee-form .col-sm-3 {
            width: 30%;
            font-weight: bold;
            font-size: 14px;
        }

        .add-employee-form .col-sm-9 {
            width: 70%;
        }

        .add-employee-form label {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .add-employee-form input, 
        .add-employee-form select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            margin-top: 5px;
        }

        .add-employee-form input[type="date"] {
            font-size: 14px;
        }

        .add-employee-form .form-control:focus {
            border-color: #4caf50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.3);
        }

        .add-employee-form .form-group .status-container {
            display: flex;
            justify-content: space-around;
        }

        .add-employee-form .status {
            display: inline-block;
            margin-right: 20px;
        }

        .add-employee-form button {
            background-color: #4caf50;
            color: white;
            font-size: 16px;
            font-weight: bold;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        .add-employee-form button:hover {
            background-color: #45a049;
        }

        /* Alert Styles */
        .alert {
            margin-top: 20px;
            padding: 10px;
            border-radius: 5px;
            font-size: 14px;
        }

        .alert-success {
            background-color: #4caf50;
            color: white;
        }

        .alert-danger {
            background-color: #f44336;
            color: white;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .admin-main {
                width: 95%;
            }

            .add-employee-form .row {
                flex-direction: column;
            }

            .add-employee-form .col-sm-3 {
                width: 100%;
            }

            .add-employee-form .col-sm-9 {
                width: 100%;
            }

            .add-employee-form button {
                width: auto;
            }
        }
    </style>
</head>
<body>

<div class="admin-main">
    <div class="heading-panel">
        <h1>Edit Employee Details</h1>
    </div>
    <div class="body-panel">
        <?php if (isset($result_success)) { ?>
            <p class="alert alert-success">
                <?php echo $result_success; ?>
            </p>
        <?php } ?>
        <?php if (isset($result_failed)) { ?>
            <p class="alert alert-danger">
                <?php echo $result_failed; ?>
            </p>
        <?php } ?>
        <form action="" method="POST" class="add-employee-form">
            <div class="form-group">
                <div class="row">
                    <div class="col-sm-3">
                        <label>Department :</label>
                    </div>
                    <div class="col-sm-9">
                        <select name="department" class="form-control">
                            <option value="">Select Department</option>
                            <?php foreach ($departments as $department) { ?>
                                <option value="<?php echo $department['id']; ?>" <?php if ($department['id'] == $employee['department_id']) { echo "selected"; } ?>>
                                    <?php echo $department['name']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-sm-3">
                        <label>Name :</label>
                    </div>
                    <div class="col-sm-9">
                        <input type="text" name="name" class="form-control" placeholder="Enter Name" value="<?php echo $employee['name']; ?>">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-sm-3">
                        <label>Email :</label>
                    </div>
                    <div class="col-sm-9">
                        <input type="text" name="email" class="form-control" placeholder="Enter Email" value="<?php echo $employee['email']; ?>">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-sm-3">
                        <label>Password :</label>
                    </div>
                    <div class="col-sm-9">
                        <input type="text" name="password" class="form-control" placeholder="Enter Password" value="<?php echo $employee['password'];?>">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-sm-3">
                        <label>Phone :</label>
                    </div>
                    <div class="col-sm-9">
                        <input type="text" name="phone" class="form-control" placeholder="Enter Phone" value="<?php echo $employee['phone']; ?>">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-sm-3">
                        <label>Address :</label>
                    </div>
                    <div class="col-sm-9">
                        <input type="text" name="address" class="form-control" placeholder="Enter Address" value="<?php echo $employee['address']; ?>">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-sm-3">
                        <label>Position :</label>
                    </div>
                    <div class="col-sm-9">
                        <input type="text" name="position" class="form-control" placeholder="Enter Position" value="<?php echo $employee['position']; ?>">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-sm-3">
                        <label>Birth Date :</label>
                    </div>
                    <div class="col-sm-9">
                        <input type="date" name="date_of_birth" class="form-control" value="<?php echo $employee['date_of_birth']; ?>">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-sm-3">
                        <label>Gender :</label>
                    </div>
                    <div class="col-sm-9">
                        <select name="gender" class="form-control">
                            <option value="">Select Gender</option>
                            <option value="Male" <?php if ($employee['gender'] == 'Male') { echo 'selected'; } ?>>Male</option>
                            <option value="Female" <?php if ($employee['gender'] == 'Female') { echo 'selected'; } ?>>Female</option>
                            <option value="Other" <?php if ($employee['gender'] == 'Other') { echo 'selected'; } ?>>Other</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-sm-3">
                        <label>Joint Date :</label>
                    </div>
                    <div class="col-sm-9">
                        <input type="date" name="joint_date" class="form-control" value="<?php echo $employee['joint_date']; ?>">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-sm-3">
                        <label>Status :</label>
                    </div>
                    <div class="col-sm-9 status-container">
                        <div>
                            <label for="active" class="status">
                                <input type="radio" id="active" name="status" value="1" <?php if ($employee['status'] == 1) { echo 'checked'; } ?>> Active
                            </label>
                        </div>
                        <div>
                            <label for="deactive" class="status">
                                <input type="radio" id="deactive" name="status" value="0" <?php if ($employee['status'] == 0) { echo 'checked'; } ?>> Deactive
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <button type="submit" name="btn_edit_employee" class="btn btn-success">
                    <i class="fa-solid fa-edit"></i>
                    Edit Employee Details
                </button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
<?php include("footer.php"); ?>
