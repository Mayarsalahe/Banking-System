<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include './db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // ✔️ Verify CAPTCHA
    $captcha = $_POST['g-recaptcha-response'];
    $secretKey = "6LewyTIrAAAAAJghmU5ki5nnWRlLQEGJqbaaIYAG";
    $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$captcha}");
    $captchaResult = json_decode($verify);

    if (!$captchaResult->success) {
        die("Please complete the CAPTCHA verification");
    }


    $name = htmlspecialchars(trim($_POST['USER_NAME']), ENT_QUOTES, 'UTF-8');
    $email = filter_var($_POST['EMAIL'], FILTER_VALIDATE_EMAIL);
    // ✔️ user have no option any account craeted with 'user' role
    $role = 'user' ;
    $password = $_POST['PASSWORD'];

    $checkStmt = $conn->prepare("SELECT ID FROM users WHERE EMAIL = ?");
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        die("Email or already registered. Please log in.");
    }

    $checkStmt1 = $conn->prepare("SELECT ID FROM users WHERE USERNAME = ?");
    $checkStmt1->bind_param("s", $name);
    $checkStmt1->execute();
    $checkStmt1->store_result();

    if ($checkStmt1->num_rows > 0) {
        die("Username already taken. Please choose another one.");
    }


    // ✔️ Password validation
    if (strlen($password) < 8) {
        die("Password must be at least 8 characters long");
    }

    // ✔️ Hash password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // ✔️ Prepare statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO users (USERNAME, EMAIL, ROLE, PASSWORD) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $role, $hashedPassword);

    if ($stmt->execute()) {
        header("location:./Users/dashboard.php");
        exit();
    } else {
        echo "Connection error: " . $conn->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank - Register</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <style>
        body {
            background: #f2f6fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-container {
            max-width: 500px;
            margin: 60px auto;
            background-color: #ffffff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        h1 {
            font-weight: 500;
            margin-bottom: 30px;
            color: black;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }

        .form-check-label {
            font-size: 0.9rem;
        }

        .form-select {
            display: block;
            width: 100%;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            background-color: #fff;
            background-clip: padding-box;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .form-select:focus {
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, .25);
        }

        .login-link {
            font-size: 0.95rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="form-container">
            <h1 class="text-center">Create Account</h1>
            <form method="POST">
                
                <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                
                <div class="form-group">
                    <label for="exampleInputname">User Name</label>
                    <input type="text" name="USER_NAME" class="form-control" id="exampleInputname" required>
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Email Address</label>
                    <input type="email" name="EMAIL" class="form-control" id="exampleInputEmail1" required>
                </div>
                <div class="form-group">
                    <label for="exampleInputPassword1">Password</label>
                    <input type="password" class="form-control" name="PASSWORD" id="exampleInputPassword1" required>
                </div>
                <div class="form-group">
                    <label for="role">Select Role</label>
                    <select class="form-select" id="role" name="ROLE" required>
                        <option value="user" selected>User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="form-group form-check">
                    <input type="checkbox" class="form-check-input" id="termsCheck" required>
                    <label class="form-check-label" for="termsCheck">I agree to all statements in the terms of
                        service</label>
                </div>

                <div class="g-recaptcha mb-3" data-sitekey="6LewyTIrAAAAAOGsV_9FQYE84K4OZh6jOV4z73w2"></div>

                <button type="submit" class="btn btn-primary btn-block">Register</button>
            </form>
            <p class="text-center login-link mt-3">Already have an account?
                <a href="./Users/login.php"><strong>Login here</strong></a>
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct"
        crossorigin="anonymous"></script>
</body>

</html>