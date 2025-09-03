<?php
require 'db_connection.php';
session_start();

if ($_SESSION['user_name'] !== 'admin') {
    die("Access denied.");
}

// Get request ID and action
$request_id = $_POST['request_id'];
$action = $_POST['action'];

try {
    
    $stmt = $pdo->prepare("SELECT * FROM campaign_requests WHERE id = :request_id");
    $stmt->execute([':request_id' => $request_id]);
    $campaign = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if the campaign exists
    if (!$campaign) {
        echo "Campaign not found.";
        exit;
    }

    // Get user_id from the campaign details
    $user_id = $campaign['user_id'];
    $message = "";

    if ($action === 'approve') {
        // Retrieve the permission document from campaign_requests
        $permission_document = $campaign['permission_document'];

        // Approve the campaign by inserting it into the campaigns table, including the permission document
        $insertStmt = $pdo->prepare("INSERT INTO campaigns (user_id, title, description, target_amount, photo, place, phone, category, start_date, end_date, permission_document) 
                                    SELECT user_id, title, description, target_amount, photo, place, phone, category, start_date, end_date, permission_document 
                                    FROM campaign_requests WHERE id = :request_id");
        $insertStmt->execute([':request_id' => $request_id]);

        // Update the status to approved in the campaign_requests table
        $updateStmt = $pdo->prepare("UPDATE campaign_requests SET status = 'approved' WHERE id = :request_id");
        $updateStmt->execute([':request_id' => $request_id]);

        // Prepare notification message
        $message = "Your campaign '" . $campaign['title'] . "' has been approved!";

    } elseif ($action === 'disapprove') {
        // Disapprove the campaign by deleting it from the campaign_requests table
        $deleteStmt = $pdo->prepare("DELETE FROM campaign_requests WHERE id = :request_id");
        $deleteStmt->execute([':request_id' => $request_id]);

        // Prepare notification message for disapproval
        $message = "Your campaign '" . $campaign['title'] . "' has been disapproved.";
    }

    // Insert a notification for the user
    $notificationStmt = $pdo->prepare("INSERT INTO notifications (user_id, campaign_id, message, status) 
                                       VALUES (:user_id, :campaign_id, :message, 'unread')");
    $notificationStmt->execute([
        ':user_id' => $user_id,
        ':campaign_id' => $request_id,
        ':message' => $message
    ]);

    // Echo the result message to display to admin (success message)
    echo $message;  

    // Redirect back to the admin review page
    header('Location: admin_review.php');
    exit;

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
