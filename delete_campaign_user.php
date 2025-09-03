<?php

session_start();
require 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to access this page.");
}

$campaign_id = $_GET['campaign_id'] ?? null;

if (!$campaign_id) {
    die("Campaign not specified.");
}

// Delete campaign from database
try {
    $stmt = $pdo->prepare("DELETE FROM campaigns WHERE campaign_id = :campaign_id AND user_id = :user_id");
    $stmt->bindParam(':campaign_id', $campaign_id, PDO::PARAM_INT);
    $stmt->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
    $stmt->execute();

    $message = "Campaign deleted successfully.";
} catch (PDOException $e) {
    $message = "Error deleting campaign: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campaign Deleted</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            text-align: center;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
            max-width: 450px;
            animation: fadeIn 0.5s ease-in-out;
        }
        .message {
            font-size: 1.6rem;
            font-weight: bold;
            color: #28a745;
            margin-bottom: 20px;
        }
        .btn-back {
            background-color: #007bff;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
            font-size: 1rem;
        }
        .btn-back:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <a href="dashboard.php" class="btn-back">Back to Dashboard</a>
    </div>
</body>
</html>
