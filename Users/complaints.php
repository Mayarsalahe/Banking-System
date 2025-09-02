<?php
include '../db.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$error = ""; 


if (isset($_FILES['files']) && $_FILES['files']['error'] === 0) {
    $allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
    $fileTmpPath = $_FILES['files']['tmp_name'];
    $fileName = $_FILES['files']['name'];
    $fileSize = $_FILES['files']['size'];
    $fileType = mime_content_type($fileTmpPath);
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // ✔️ Validate file type
    if (!in_array($fileType, $allowedTypes)) {
        $error = "Invalid file type. Only JPEG, PNG, and PDF files are allowed.";
    }

    $newFileName = uniqid('upload_', true) . '.' . $fileExtension;

    $uploadDir = __DIR__ . '/../secure_uploads/';
    $destPath = $uploadDir . $newFileName;

    if (move_uploaded_file($fileTmpPath, $destPath)) {
        $stmt = $conn->prepare("INSERT INTO complaints (USER_ID, description, files) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $id, $des, $newFileName);
        $stmt->execute();

        header("Location: ./dashboard.php");
        exit();
    } else {
        echo "<div class='alert alert-danger'>There was an error moving the uploaded file.</div>";
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Complaints</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous" />
    <style>
        body {
            background-color: #f8f9fa;
        }

        .form-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .form-title {
            font-size: 2rem;
            font-weight: 600;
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
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="form-container mx-auto" style="max-width: 500px;">
            <h1 class="form-title text-center">Submit a Complaint</h1>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <label for="file" class="form-label">Upload File</label>
                    <input type="file" name="files" class="form-control-file" id="file" required>
                </div>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger text-center"><?php echo $error; ?></div>
                <?php endif; ?>
                <button type="submit" class="btn btn-primary btn-block">Send Complaint</button>
            </form>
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