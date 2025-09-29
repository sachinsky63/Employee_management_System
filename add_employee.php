<?php
// database connection
$connection = new mysqli("localhost", "root", "", "db_ems");

// fetch all departments data
$fetch_all_query = "SELECT * FROM tbl_departments";
$result = $connection->query($fetch_all_query);
$departments = [];
while ($data = $result->fetch_assoc()) {
    array_push($departments, $data);
}

if (isset($_POST['btn_add_employee'])) {

    // form validation
    if (isset($_POST['department']) && !empty($_POST['department'])) {
        $department = $_POST['department'];
    } else {
        $error_department = "Department is required!";
    }

    if (isset($_POST['name']) && !empty($_POST['name'])) {
        $name = $_POST['name'];
    } else {
        $error_name = "Name is required!";
    }

    if (isset($_POST['email']) && !empty($_POST['email'])) {
        $email = $_POST['email'];
    } else {
        $error_email = "Email is required!";
    }

    if (isset($_POST['password']) && !empty($_POST['password'])) {
        $password = $_POST['password'];
    } else {
        $error_password = "Password is required!";
    }

    if (isset($_POST['phone']) && !empty($_POST['phone'])) {
        $phone = $_POST['phone'];
    } else {
        $error_phone = "Phone is required!";
    }

    if (isset($_POST['address']) && !empty($_POST['address'])) {
        $address = $_POST['address'];
    } else {
        $error_address = "Address is required!";
    }

    if (isset($_POST['position']) && !empty($_POST['position'])) {
        $position = $_POST['position'];
    } else {
        $error_position = "Position is required!";
    }

    if (isset($_POST['gender']) && !empty($_POST['gender'])) {
        $gender = $_POST['gender'];
    } else {
        $error_gender = "Gender is required!";
    }

    if (isset($_POST['date_of_birth']) && !empty($_POST['date_of_birth'])) {
        $date_of_birth = $_POST['date_of_birth'];
    } else {
        $error_date_of_birth = "Date of Birth is required!";
    }

    if (isset($_POST['joint_date']) && !empty($_POST['joint_date'])) {
        $joint_date = $_POST['joint_date'];
    } else {
        $error_joint_date = "Joint Date is required!";
    }

    // if (isset($_POST['leaved_date']) && !empty($_POST['leaved_date'])) {
    //     $leaved_date = $_POST['leaved_date'];
    // } else {
    //     $error_leaved_date = "Leaved Date is required!";
    // }

    $role = "Employee";

    // Check if all required fields are provided
    if (
        isset($department) &&
        isset($name) &&
        isset($email) &&
        isset($password) &&
        isset($phone) &&
        isset($address) &&
        isset($position) &&
        isset($gender) &&
        isset($date_of_birth) &&
        isset($joint_date) &&
        isset($role)
    ) {
        $checkEmailQuery = "SELECT * FROM tbl_users where email='$email'";
        $result = $connection->query($checkEmailQuery);

        if ($result->num_rows > 0) {
            $result_failed = "This email is already in use!";
        } else {
            $sql = "INSERT INTO tbl_users (department_id, name, email, password, phone, address, gender, role, position, joint_date, date_of_birth) 
                    VALUES ($department, '$name', '$email', '$password', '$phone', '$address', '$gender', '$role', '$position', '$joint_date', '$date_of_birth')";
            $connection->query($sql);

            if ($connection->insert_id > 0) {
                $result_success = "New employee added successfully!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee</title>
    <!-- Include Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <style>
        /* Custom Styles */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            padding-top: 20px;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        label {
            font-weight: bold;
            color: #495057;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.25);
        }
        .alert {
            border-radius: 8px;
            padding: 15px;
            margin-top: 10px;
            font-size: 1.1rem;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
        .status-container label {
            font-size: 1rem;
            padding-right: 10px;
        }
        .status-container input[type="radio"] {
            margin-right: 5px;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="heading-panel text-center mb-4">
            <h1>Add Employee</h1>
        </div>
        <div class="body-panel">
            <!-- Success and Error Messages -->
            <?php if (isset($result_success)) { ?>
                <p class="alert alert-success"><?php echo $result_success; ?></p>
            <?php } ?>
            <?php if (isset($result_failed)) { ?>
                <p class="alert alert-danger"><?php echo $result_failed; ?></p>
            <?php } ?>

            <form action="" method="POST" class="add-employee-form">
                <div class="form-group">
                    <label>Department:</label>
                    <select name="department" class="form-control">
                        <option value="">Select Department</option>
                        <?php foreach ($departments as $department) { ?>
                            <option value="<?php echo $department['id']; ?>"><?php echo $department['name']; ?></option>
                        <?php } ?>
                    </select>
                    <?php if (isset($error_department)) { ?>
                        <p class='alert alert-danger'><?php echo $error_department; ?></p>
                    <?php } ?>
                </div>

                <div class="form-group">
                    <label>Name:</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter Name">
                    <?php if (isset($error_name)) { ?>
                        <p class='alert alert-danger'><?php echo $error_name; ?></p>
                    <?php } ?>
                </div>

                <div class="form-group">
                    <label>Email:</label>
                    <input type="text" name="email" class="form-control" placeholder="Enter Email">
                    <?php if (isset($error_email)) { ?>
                        <p class='alert alert-danger'><?php echo $error_email; ?></p>
                    <?php } ?>
                </div>

                <div class="form-group">
                    <label>Password:</label>
                    <input type="text" name="password" class="form-control" placeholder="Enter Password">
                    <?php if (isset($error_password)) { ?>
                        <p class='alert alert-danger'><?php echo $error_password; ?></p>
                    <?php } ?>
                </div>

                <div class="form-group">
                    <label>Phone:</label>
                    <input type="text" name="phone" class="form-control" placeholder="Enter Phone">
                    <?php if (isset($error_phone)) { ?>
                        <p class='alert alert-danger'><?php echo $error_phone; ?></p>
                    <?php } ?>
                </div>

                <div class="form-group">
                    <label>Address:</label>
                    <input type="text" name="address" class="form-control" placeholder="Enter Address">
                    <?php if (isset($error_address)) { ?>
                        <p class='alert alert-danger'><?php echo $error_address; ?></p>
                    <?php } ?>
                </div>

                <div class="form-group">
                    <label>Position:</label>
                    <input type="text" name="position" class="form-control" placeholder="Enter Position">
                    <?php if (isset($error_position)) { ?>
                        <p class='alert alert-danger'><?php echo $error_position; ?></p>
                    <?php } ?>
                </div>

                <div class="form-group">
                    <label>Gender:</label>
                    <select name="gender" class="form-control">
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                    <?php if (isset($error_gender)) { ?>
                        <p class='alert alert-danger'><?php echo $error_gender; ?></p>
                    <?php } ?>
                </div>

                <div class="form-group">
                    <label>Date of Birth:</label>
                    <input type="date" name="date_of_birth" class="form-control">
                    <?php if (isset($error_date_of_birth)) { ?>
                        <p class='alert alert-danger'><?php echo $error_date_of_birth; ?></p>
                    <?php } ?>
                </div>

                <div class="form-group">
                    <label>Joining Date:</label>
                    <input type="date" name="joint_date" class="form-control">
                    <?php if (isset($error_joint_date)) { ?>
                        <p class='alert alert-danger'><?php echo $error_joint_date; ?></p>
                    <?php } ?>
                </div>
            

                <button type="submit" name="btn_add_employee" class="btn btn-primary">Add Employee</button>
            </form>
        </div>
    </div>

    <!-- Include Bootstrap JS and Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
