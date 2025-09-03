<?php
// Start session
session_start();

if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to access this page.");
}

// Get the logged-in user's info
$user_id = $_SESSION['user_id'];

// Include database connection
require 'db_connection.php';

// Fetch notifications for the logged-in user
try {
    $stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = :user_id ORDER BY created_at DESC");
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching notifications: " . $e->getMessage());
}

// Mark a notification as read
if (isset($_GET['mark_read'])) {
    $notification_id = $_GET['mark_read'];

    try {
        $updateStmt = $pdo->prepare("UPDATE notifications SET status = 'read' WHERE id = :notification_id AND user_id = :user_id");
        $updateStmt->bindParam(':notification_id', $notification_id, PDO::PARAM_INT);
        $updateStmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $updateStmt->execute();
    } catch (PDOException $e) {
        die("Error marking notification as read: " . $e->getMessage());
    }

    // Redirect to the same page to avoid resubmitting the form
    header("Location: notifications.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FundHive - Notifications</title>

  <style>
    /* Basic Reset */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background-color: #f9f9f9;
        color: #333;
        margin: 0;
    }

    .container {
        width: 80%;
        margin: 0 auto;
    }

    header {
        background-color: #333;
        color: white;
        padding: 10px 0;
        text-align: center;
    }

    header h1 {
        font-size: 2rem;
        margin-left: 20px; /* Shift the title to the left */
        display: inline-block;
    }

    /* Notifications Section */
    .notifications {
        background-color: white;
        padding: 20px;
        border-radius: 5px;
        margin-top: 20px;
    }

    .notifications h2 {
        font-size: 1.8rem;
        margin-bottom: 20px;
    }

    .notifications ul {
        list-style-type: none;
        padding: 0;
    }

    .notifications li {
        padding: 15px;
        margin-bottom: 10px;
        border-radius: 5px;
        background-color: #f7f7f7;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
    }

    .notifications li.unread {
        background-color: #e8f7e8; /* Light green background for unread notifications */
        font-weight: bold;
    }

    .notifications li.read {
        background-color: #f7f7f7;
    }

    .notifications .time {
        font-size: 0.85rem;
        color: #888;
        display: block;
        margin-top: 5px;
    }

    .notifications .mark-read {
        color: #007bff;
        text-decoration: none;
        font-size: 0.9rem;
        margin-top: 10px;
        display: inline-block;
    }

    .notifications .mark-read:hover {
        text-decoration: underline;
    }

    /* Back Button at Bottom Right */
    .back-button {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background-color: #007bff;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 5px;
        font-size: 1rem;
    }

    .back-button:hover {
        background-color: #0056b3;
    }

    /* Responsive Layout */
    @media (max-width: 768px) {
        .container {
            width: 95%;
        }

        .notifications h2 {
            font-size: 1.5rem;
        }

        .notifications li {
            font-size: 0.9rem;
        }
    }
  </style>

</head>
<body>

  <!-- Header Section -->
  <header>
    <div class="container">
      <h1>FundHive</h1>
    </div>
  </header>

  <!-- Notifications Section -->
  <section class="notifications">
    <div class="container">
      <h2>Your Notifications</h2>
      <?php if ($notifications): ?>
        <ul>
          <?php foreach ($notifications as $notification): ?>
            <li class="<?php echo $notification['status'] == 'unread' ? 'unread' : 'read'; ?>">
              <p><?php echo htmlspecialchars($notification['message']); ?></p>
              <span class="time"><?php echo date('F j, Y, g:i a', strtotime($notification['created_at'])); ?></span>
              <?php if ($notification['status'] == 'unread'): ?>
                <a href="notifications.php?mark_read=<?php echo $notification['id']; ?>" class="mark-read">Mark as read</a>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p>You have no notifications.</p>
      <?php endif; ?>
    </div>
  </section>

  <!-- Back Button -->
  <a href="dashboard.php" class="back-button">Back to Dashboard</a>

</body>
</html>
