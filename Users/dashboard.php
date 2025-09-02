<?php
session_start();

// ✔️Authentication check
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_token'])) {
    header('Location: login.php');
    exit();
}

// ✔️Session timeout check
if (time() - $_SESSION['last_activity'] > 1800) {
    session_destroy();
    header('Location: login.php?timeout=1');
    exit();
}
$_SESSION['last_activity'] = time();

$user_id = htmlspecialchars($_SESSION['user_id'], ENT_QUOTES, 'UTF-8');
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>User Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous" />
    <style>
        body {
            background-color: #f8f9fa;
        }

        .dashboard-title {
            font-weight: 600;
        }

        .dashboard-subtitle {
            color: #6c757d;
            margin-bottom: 40px;
        }

        .card {
            transition: transform 0.2s ease-in-out;
            border-radius: 15px;
        }

        .card:hover {
            transform: scale(1.03);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 500;
        }

        .card-text {
            font-size: 0.95rem;
            color: #495057;
        }

        .card-link {
            font-weight: 500;
        }
    </style>
</head>

<body>
    <div class="container text-center mt-5">
        <h1 class="dashboard-title">User Dashboard</h1>
        <p class="dashboard-subtitle">Manage your accounts and activities</p>

        <div class="row justify-content-center">
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">View Statement</h5>
                        <p class="card-text">Check the balance and transaction history for your accounts.</p>
                        <a href="./view_statement.php" class="card-link">Go to Statement</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Transfer</h5>
                        <p class="card-text">Send money to another account securely.</p>
                        <a href="./transfer.php" class="card-link">Make a Transfer</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Complaints</h5>
                        <p class="card-text">File a complaint if you face any issues or need support.</p>
                        <a href="./complaints.php">Submit Complaint</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Messaging</h5>
                        <p class="card-text">Chat with the admin or send direct messages.</p>
                        <a href="./messages.php">Open Messaging</a>
                    </div>
                </div>
            </div>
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

