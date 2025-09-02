<?php
include '../db.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$id = $_SESSION['user_id']; // ✔️Enforce access control
$error = ""; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $msg = trim($_POST['message']);
    $msg = strip_tags($msg); // Basic input sanitization to strip tags

    $stmt = $conn->prepare("INSERT INTO messages (USER_ID, message) VALUES (?, ?)");
    $stmt->bind_param("is", $id, $msg);
    $stmt->execute();

    header("Location: messages.php");
    exit();
}

// ✔️ Only fetch messages belonging to logged-in user
$stmt = $conn->prepare("SELECT * FROM messages WHERE USER_ID = ? ORDER BY id ASC");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$messages = $result->fetch_all(MYSQLI_ASSOC);
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Chat</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .chat-container {
            max-width: 700px;
            margin: 50px auto;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            height: 80vh;
        }

        .chat-header {
            padding: 15px 20px;
            font-size: 1.5rem;
            background-color: #007bff;
            color: white;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }

        .chat-body {
            padding: 20px;
            flex: 1;
            overflow-y: auto;
        }

        .chat-message {
            margin-bottom: 15px;
            max-width: 70%;
            padding: 10px 15px;
            border-radius: 15px;
            position: relative;
        }

        .chat-message.user {
            background-color: #dcf8c6;
            align-self: flex-end;
            border-bottom-right-radius: 0;
        }

        .chat-message.admin {
            background-color: #f1f0f0;
            align-self: flex-start;
            border-bottom-left-radius: 0;
        }

        .timestamp {
            font-size: 0.75rem;
            color: #999;
            margin-top: 5px;
            text-align: right;
        }

        .chat-footer {
            padding: 10px 20px;
            border-top: 1px solid #ddd;
        }

        .chat-footer form {
            display: flex;
            gap: 10px;
        }

        .chat-footer input[type="text"] {
            flex: 1;
        }
    </style>
</head>

<body>

    <div class="chat-container">
        <div class="chat-header">User Chat</div>

        <div class="chat-body" id="chat-body">
            <?php foreach ($messages as $msg): ?>
                <div class="chat-message user">
                    <?= htmlspecialchars($msg['message'], ENT_QUOTES, 'UTF-8') ?>
                    <div class="timestamp"><?= date("H:i", strtotime($msg['timestamp'] ?? 'now')) ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="chat-footer">
            <form method="POST">
                <input type="text" name="message" class="form-control" placeholder="Type your message..." required />
                <button class="btn btn-primary">Send</button>
            </form>
        </div>
    </div>

    <script>
        // Scroll to bottom on load
        const chatBody = document.getElementById("chat-body");
        chatBody.scrollTop = chatBody.scrollHeight;
    </script>

</body>

</html>