<?php
require 'db_connection.php';
session_start();


if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to donate.");
}

$user_id = $_SESSION['user_id'];


if (!isset($_POST['campaign_id']) || !isset($_POST['amount']) || $_POST['amount'] <= 0) {
    die("Invalid donation details.");
}

$campaign_id = $_POST['campaign_id'];
$amount = $_POST['amount'];

try {
    
    $stmt = $pdo->prepare("SELECT c.*, u.name AS creator_name 
                           FROM campaigns c
                           JOIN users u ON c.user_id = u.id
                           WHERE c.campaign_id = :campaign_id");
    $stmt->execute([':campaign_id' => $campaign_id]);
    $campaign = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$campaign) {
        die("Campaign not found.");
    }

    // Generate unique transaction ID for eSewa
    $transaction_id = "TXN_" . time() . "_" . $user_id;

    // Insert donation record into the database (mocking donation)
    $stmt = $pdo->prepare("INSERT INTO donation (user_id, campaign_id, amount, transaction_id) 
                           VALUES (:user_id, :campaign_id, :amount, :transaction_id)");
    $stmt->execute([
        ':user_id' => $user_id,
        ':campaign_id' => $campaign_id,
        ':amount' => $amount,
        ':transaction_id' => $transaction_id
    ]);

    // Redirect to eSewa payment page
    header("Location: https://rc.esewa.com.np/epay/main?amt=" . $amount . "&txAmt=0&psc=0&pdc=0&tAmt=" . $amount . "&pid=" . $transaction_id . "&scd=EPAYTEST&su=http://localhost/project/success.php?transaction_id=" . $transaction_id . "&oid=" . $campaign_id . "&fu=http://localhost/fundhive/my_campaigns.php");
    exit;
} catch (PDOException $e) {
    die("Error processing donation: " . $e->getMessage());
}
?>
