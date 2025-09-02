<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../db.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$error = ""; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $from_account = $_POST['FROM_ACCOUNT'];
    $to_account = $_POST['TO_ACCOUNT'];
    $amount = floatval($_POST['AMOUNT']);

    // ✔️ Validate amount
    if ($amount <= 0) {
        $error = "Amount must be greater than 0.";
    } else {
        // ✔️ Check if sender's account exists
        $stmt1 = $conn->prepare("SELECT * FROM accounts WHERE ACCOUNT_NUMBER = ?");
        $stmt1->bind_param("s", $from_account);
        $stmt1->execute();
        $from = $stmt1->get_result();
        $s1 = $from->fetch_assoc();

        // ✔️ Check if receiver's account exists
        $stmt2 = $conn->prepare("SELECT * FROM accounts WHERE ACCOUNT_NUMBER = ?");
        $stmt2->bind_param("s", $to_account);
        $stmt2->execute();
        $to = $stmt2->get_result();
        $s2 = $to->fetch_assoc();

        // ✔️print messages
        if ($from->num_rows == 0) {
            $error = "Sender account not found.";
        } elseif ($to->num_rows == 0) {
            $error = "Receiver account not found.";
        } elseif ($s1['BALANCE'] < $amount) {
            $error = "Insufficient balance.";
        } else {
            $conn->begin_transaction();

            try {
                // Deduct from sender
                $stmt3 = $conn->prepare("UPDATE accounts SET BALANCE = BALANCE - ? WHERE ACCOUNT_NUMBER = ?");
                $stmt3->bind_param("ds", $amount, $from_account);
                $stmt3->execute();

                // Add to receiver
                $stmt4 = $conn->prepare("UPDATE accounts SET BALANCE = BALANCE + ? WHERE ACCOUNT_NUMBER = ?");
                $stmt4->bind_param("ds", $amount, $to_account);
                $stmt4->execute();

                // Insert into transactions
                $stmt5 = $conn->prepare("INSERT INTO transactions (FROM_ACCOUNT, TO_ACCOUNT, AMOUNT) VALUES (?, ?, ?)");
                $stmt5->bind_param("ssd", $from_account, $to_account, $amount);
                $stmt5->execute();

                // Commit
                $conn->commit();

                header("Location: dashboard.php");
                exit();
            } catch (Exception $e) {
                $conn->rollback();
                $error = "Transaction failed: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Transfer</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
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
            <h1 class="form-title text-center">Transfer Funds</h1>

            <form method="POST">
                <div class="form-group">
                    <label for="FROM_ACCOUNT" class="form-label">Sender Account Number</label>
                    <input type="text" name="FROM_ACCOUNT" class="form-control" required />
                </div>
                <div class="form-group">
                    <label for="TO_ACCOUNT" class="form-label">Receiver Account Number</label>
                    <input type="text" name="TO_ACCOUNT" class="form-control" required />
                </div>
                <div class="form-group">
                    <label for="AMOUNT" class="form-label">Amount</label>
                    <input type="number" class="form-control" name="AMOUNT" required min="1" step="0.01" />
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger text-center"><?php echo $error; ?></div>
                <?php endif; ?>

                <button type="submit" class="btn btn-primary btn-block">Confirm Transfer</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>
</body>

</html>
