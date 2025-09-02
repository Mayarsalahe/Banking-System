<?php
session_start();
include '../db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $_POST['USER_NAME'];
  $password = $_POST['PASSWORD'];

  // ✔️ SQL Injection fixed
  $stmt = $conn->prepare("SELECT * FROM users WHERE USERNAME = ? AND PASSWORD = ?");
  $stmt->bind_param("ss", $username, $password);
  $stmt->execute();
  $result = $stmt->get_result();


  if ($result && $result->num_rows === 1) {
    $user = $result->fetch_assoc();
    $_SESSION['user_id'] = $user['ID']; 
    $_SESSION['user_token'] = bin2hex(random_bytes(16)); 
    $_SESSION['username'] = $user['USERNAME'];
    $_SESSION['role'] = $user['ROLE'];
    $_SESSION['last_activity'] = time(); 


    // $id = $user['ID'];

    if ($user['ROLE'] === 'admin') {
      header("Location: ./admin_dashboard.php");
    } else {
      session_regenerate_id(true);
      header("Location: ./dashboard.php");
    }
    exit();
  } else {
    $error = "Invalid username or password!";
  }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | MyBank</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />

  <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" /> -->

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .form-container {
      background-color: #ffffff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      max-width: 500px;
      margin: 60px auto;
    }

    h1 {
      font-size: 2rem;
      font-weight: 500;
      color: black;
      text-align: center;
      margin-bottom: 30px;
    }

    .form-label {
      font-weight: 500;
    }

    .btn-primary {
      background-color: #007bff;
      border-color: #007bff;
    }

    .btn-primary:hover {
      background-color: #0056b3;
      border-color: #004085;
    }

    .alert {
      font-size: 14px;
      text-align: center;
    }

    .register-link {
      margin-top: 20px;
      text-align: center;
      font-size: 0.95rem;
    }

    .register-link a {
      color: #007bff;
      text-decoration: none;
      font-weight: 600;
    }

    .register-link a:hover {
      text-decoration: underline;
      color: rgb(24, 81, 143);
    }
  </style>
</head>

<body>

  <div class="container">
    <div class="form-container">
      <h1>Login to Your Account</h1>

      <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label for="username" class="form-label">User Name</label>
          <input type="text" name="USER_NAME" class="form-control" id="username" required />
        </div>

        <div class="form-group">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control" name="PASSWORD" id="password" required />
        </div>

        <button type="submit" class="btn btn-primary btn-block">Login</button>
      </form>

      <div class="register-link">
        <p class="mt-3">Don't have an account? <a href="../index.php"><strong>Create one here</strong></a></p>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> -->



</body>

</html>