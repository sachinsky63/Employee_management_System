<?php
session_start(); // Add this to start the session

if (isset($_POST['btn_submit'])) {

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

    if (isset($email) && isset($password)) {
        $connect = new mysqli("localhost", "root", "", "db_ems");

        if ($connect->connect_error) {
            die("Connection failed: " . $connect->connect_error);
        }

        // Avoid SQL injection - use prepared statements
        $stmt = $connect->prepare("SELECT * FROM tbl_admin WHERE email=? AND password=?");
        $stmt->bind_param("ss", $email, $password); // Use proper password hashing in production
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            $_SESSION['id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];

            header("Location: dashboard.php");
            exit();
        } else {
            $error_login = "Invalid email or password";
        }

        $stmt->close();
        $connect->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        /* Reset and styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .main {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(to right, #667eea, #764ba2);
        }

        .auth {
            background-color: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .auth h1 {
            margin-bottom: 30px;
            color: #333;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            margin: 10px 0 20px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }

        .btn-primary {
            background-color: #5a67d8;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #434190;
        }

        .alert {
            margin-top: -10px;
            margin-bottom: 20px;
            padding: 10px;
            border-radius: 6px;
            font-size: 14px;
        }

        .alert-danger {
            background-color: #ffe5e5;
            color: #d8000c;
            border: 1px solid #d8000c;
        }
    </style>
</head>
<body>
    <div class="main">
        <div class="auth">
            <h1>Login</h1>
            <form action="" method="post">
                <label for="email">Email</label>
                <input type="text" name="email" class="form-control" placeholder="Enter Email">
                <?php if (isset($error_email)) { ?>
                    <p class='alert alert-danger'><?php echo $error_email; ?></p>
                <?php } ?>

                <label for="password">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter Password">
                <?php if (isset($error_password)) { ?>
                    <p class='alert alert-danger'><?php echo $error_password; ?></p>
                <?php } ?>

                <button type="submit" name="btn_submit" class="btn-primary">Login</button>
                <?php if (isset($error_login)) { ?>
                    <p class='alert alert-danger'><?php echo $error_login; ?></p>
                <?php } ?>
            </form>
        </div>
    </div>
</body>
</html>
