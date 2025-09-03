<link rel="stylesheet" href="confirmation.css">
<?php

require 'db_connection.php';

session_start();


if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to view this page.");
}


if (!isset($_GET['campaign_id'])) {
    die("No campaign ID provided.");
}

$campaign_id = $_GET['campaign_id'];

try {
    // Fetch the campaign details from the database
    $stmt = $pdo->prepare("SELECT * FROM campaigns WHERE campaign_id = :campaign_id");
    $stmt->execute([':campaign_id' => $campaign_id]);
    $campaign = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($campaign) {
        
        echo "<h1>Campaign Created Successfully!</h1>";
        echo "<h3>Campaign Title: " . htmlspecialchars($campaign['title']) . "</h3>";
        echo "<p><strong>Target Amount:</strong> " . htmlspecialchars($campaign['target_amount']) . "</p>";
        echo "<p><strong>Location:</strong> " . htmlspecialchars($campaign['place']) . "</p>";
        echo "<p><strong>Category:</strong> " . htmlspecialchars($campaign['category']) . "</p>";
        echo "<p><strong>Phone:</strong> " . htmlspecialchars($campaign['phone']) . "</p>";
        echo "<p><strong>Start Date:</strong> " . htmlspecialchars($campaign['start_date']) . "</p>";
        echo "<p><strong>End Date:</strong> " . htmlspecialchars($campaign['end_date']) . "</p>";
        
        
        echo "<form action='dashboard.php' method='get' style='margin-top: 20px;'>";
        echo "<button type='submit' style='padding: 10px 20px; font-size: 16px;'>Back to Dashboard</button>";
        echo "</form>";
    } else {
        echo "Campaign not found.";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
